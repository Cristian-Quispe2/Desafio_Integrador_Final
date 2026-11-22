<?php

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once __DIR__ . '/config.php';

function responder(array $data, int $status = 200): void {
    http_response_code($status);
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );
    exit;
}

function leerEntrada(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '', true);

    if (!is_array($data)) {
        responder([
            'success' => false,
            'message' => 'La solicitud no contiene datos JSON válidos.'
        ], 400);
    }

    return $data;
}

function jsonSeguro($value): string {
    return json_encode(
        $value,
        JSON_UNESCAPED_UNICODE |
        JSON_INVALID_UTF8_SUBSTITUTE |
        JSON_THROW_ON_ERROR
    );
}

$action = $_GET['action'] ?? '';

try {

    /* GUARDAR EXPERIMENTO */
    if ($action === 'save') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            responder(['success' => false, 'message' => 'Método no permitido.'], 405);
        }

        $data = leerEntrada();

        $caseCode = $data['case'] ?? '';
        $scenario = $data['scenario'] ?? '';
        $parameters = $data['parameters'] ?? [];
        $input = $data['input'] ?? [];
        $result = $data['result'] ?? [];

        $validCases = ['DETENCION', 'DETERIORO', 'OSCILACIONES', 'SENSORES'];
        $validScenarios = ['NORMAL', 'ESTRES', 'MAL_CONDICIONADO'];

        if (
            !in_array($caseCode, $validCases, true) ||
            !in_array($scenario, $validScenarios, true) ||
            !is_array($parameters) ||
            !is_array($input) ||
            !is_array($result)
        ) {
            responder([
                'success' => false,
                'message' => 'Los datos del experimento están incompletos o no son válidos.'
            ], 422);
        }

        if (!isset($result['summary']) || !is_array($result['summary'])) {
            responder([
                'success' => false,
                'message' => 'El resultado de la simulación está incompleto.'
            ], 422);
        }

        $stmt = $pdo->prepare(
            "SELECT e.id AS escenario_id
             FROM escenario e
             INNER JOIN caso_estudio c ON c.id = e.caso_id
             WHERE c.codigo = ? AND e.tipo = ?"
        );

        $stmt->execute([$caseCode, $scenario]);
        $scenarioRow = $stmt->fetch();

        if (!$scenarioRow) {
            responder([
                'success' => false,
                'message' => 'No se encontró el escenario seleccionado en la base de datos.'
            ], 404);
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "INSERT INTO simulacion
             (escenario_id, estado, usuario_equipo, parametros_json, entrada_json)
             VALUES (?, 'COMPLETADA', ?, ?, ?)"
        );

        $stmt->execute([
            $scenarioRow['escenario_id'],
            substr((string)($input['team'] ?? 'Equipo de desarrollo'), 0, 100),
            jsonSeguro($parameters),
            jsonSeguro($input)
        ]);

        $simulationId = (int)$pdo->lastInsertId();

        $methods = $result['methods'] ?? [];

        if (!is_array($methods)) {
            throw new RuntimeException('La lista de métodos tiene un formato incorrecto.');
        }

        foreach ($methods as $method) {
            if (!is_array($method)) {
                continue;
            }

            $stmt = $pdo->prepare(
                "INSERT INTO ejecucion_metodo
                 (simulacion_id, metodo, tolerancia, paso, max_iter,
                  convergio, tiempo_ms, resultado_json)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $simulationId,
                substr((string)($method['name'] ?? 'Método'), 0, 80),
                $method['tolerance'] ?? null,
                $method['step'] ?? null,
                $method['maxIterations'] ?? null,
                isset($method['converged']) ? (int)(bool)$method['converged'] : null,
                $method['timeMs'] ?? null,
                jsonSeguro($method)
            ]);

            $executionId = (int)$pdo->lastInsertId();

            $iterations = $method['iterations'] ?? [];

            if (!is_array($iterations)) {
                continue;
            }

            $iterationStmt = $pdo->prepare(
                "INSERT INTO iteracion_resultado
                 (ejecucion_id, numero, aproximacion_json,
                  residual, error_abs, error_rel)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            foreach ($iterations as $iteration) {
                if (!is_array($iteration)) {
                    continue;
                }

                $approximation = $iteration['approximation'] ?? null;

                $iterationStmt->execute([
                    $executionId,
                    max(0, (int)($iteration['number'] ?? 0)),
                    jsonSeguro($approximation),
                    $iteration['residual'] ?? null,
                    $iteration['absoluteError'] ?? null,
                    $iteration['relativeError'] ?? null
                ]);
            }
        }

        $stmt = $pdo->prepare(
            "INSERT INTO resultado_resumen
             (simulacion_id, referencia_json, valor_json,
              metrica_error_json, interpretacion)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $simulationId,
            jsonSeguro($result['reference'] ?? null),
            jsonSeguro($result),
            jsonSeguro($result['errors'] ?? []),
            (string)($result['interpretation'] ?? '')
        ]);

        $pdo->commit();

        responder([
            'success' => true,
            'message' => 'Experimento guardado correctamente.',
            'id' => $simulationId
        ]);
    }

    /* HISTORIAL */
    if ($action === 'history') {
        $stmt = $pdo->query(
            "SELECT
                s.id,
                s.fecha,
                s.estado,
                s.usuario_equipo,
                c.codigo AS caso,
                c.nombre AS nombre_caso,
                e.tipo AS escenario
             FROM simulacion s
             INNER JOIN escenario e ON e.id = s.escenario_id
             INNER JOIN caso_estudio c ON c.id = e.caso_id
             ORDER BY s.fecha DESC
             LIMIT 100"
        );

        responder([
            'success' => true,
            'items' => $stmt->fetchAll()
        ]);
    }

    /* RECUPERAR EXPERIMENTO */
    if ($action === 'get') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            responder([
                'success' => false,
                'message' => 'El identificador del experimento no es válido.'
            ], 400);
        }

        $stmt = $pdo->prepare(
            "SELECT
                s.id,
                s.fecha,
                s.estado,
                s.usuario_equipo,
                s.parametros_json,
                s.entrada_json,
                e.tipo AS escenario,
                c.codigo AS caso,
                c.nombre AS nombre_caso,
                r.referencia_json,
                r.valor_json,
                r.metrica_error_json,
                r.interpretacion
             FROM simulacion s
             INNER JOIN escenario e ON e.id = s.escenario_id
             INNER JOIN caso_estudio c ON c.id = e.caso_id
             LEFT JOIN resultado_resumen r ON r.simulacion_id = s.id
             WHERE s.id = ?"
        );

        $stmt->execute([$id]);
        $simulation = $stmt->fetch();

        if (!$simulation) {
            responder([
                'success' => false,
                'message' => 'El experimento solicitado no existe o fue eliminado.'
            ], 404);
        }

        $stmt = $pdo->prepare(
            "SELECT id, metodo, tolerancia, paso, max_iter,
                    convergio, tiempo_ms, resultado_json
             FROM ejecucion_metodo
             WHERE simulacion_id = ?
             ORDER BY id"
        );

        $stmt->execute([$id]);
        $methods = $stmt->fetchAll();

        foreach ($methods as &$method) {
            $stmt = $pdo->prepare(
                "SELECT numero, aproximacion_json, residual, error_abs, error_rel
                 FROM iteracion_resultado
                 WHERE ejecucion_id = ?
                 ORDER BY numero"
            );

            $stmt->execute([$method['id']]);

            $method['iterations'] = $stmt->fetchAll();

            foreach ($method['iterations'] as &$iteration) {
                $iteration['approximation'] = json_decode(
                    $iteration['aproximacion_json'],
                    true
                );
            }
            unset($iteration);

            $method['resultado'] = json_decode(
                $method['resultado_json'],
                true
            );
        }
        unset($method);

        $simulation['parametros'] = json_decode($simulation['parametros_json'], true);
        $simulation['entrada'] = json_decode($simulation['entrada_json'], true);
        $simulation['referencia'] = json_decode($simulation['referencia_json'] ?? 'null', true);
        $simulation['valor'] = json_decode($simulation['valor_json'] ?? 'null', true);
        $simulation['errores'] = json_decode($simulation['metrica_error_json'] ?? '[]', true);
        $simulation['methods'] = $methods;

        responder([
            'success' => true,
            'simulation' => $simulation
        ]);
    }

    /* ELIMINAR UN EXPERIMENTO */
    if ($action === 'delete') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            responder(['success' => false, 'message' => 'Método no permitido.'], 405);
        }

        $data = leerEntrada();
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            responder([
                'success' => false,
                'message' => 'El identificador del registro no es válido.'
            ], 400);
        }

        $stmt = $pdo->prepare("DELETE FROM simulacion WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            responder([
                'success' => false,
                'message' => 'El registro ya no existe o fue eliminado anteriormente.'
            ], 404);
        }

        responder([
            'success' => true,
            'message' => 'Experimento eliminado correctamente.'
        ]);
    }

    /* ELIMINAR TODO EL HISTORIAL */
    if ($action === 'deleteAll') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            responder(['success' => false, 'message' => 'Método no permitido.'], 405);
        }

        $pdo->beginTransaction();
        $pdo->exec("DELETE FROM simulacion");
        $pdo->commit();

        responder([
            'success' => true,
            'message' => 'El historial de experimentos fue eliminado.'
        ]);
    }

    responder([
        'success' => false,
        'message' => 'La acción solicitada no existe.'
    ], 404);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('SIMTELE-RISK API: ' . $e->getMessage());

    responder([
        'success' => false,
        'message' => 'No se pudo completar la operación. Verifica los datos e inténtalo nuevamente.'
    ], 500);
}
