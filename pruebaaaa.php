Okey la pagina ya funciona en linea, ahora como no me diste completo la pagina debes darmela ahora ya listo todo lo que indica el documento para la semana dos okey, pero hice unos cambies para que quede bien, api.php: 
<?php declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once 'config.php';

function responder(array $data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function leerEntrada(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        responder(['success' => false, 'message' => 'Solicitud JSON inválida.'], 400);
    }
    return $data;
}

$action = $_GET['action'] ?? '';

try {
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

        if (!in_array($caseCode, $validCases, true) ||
            !in_array($scenario, $validScenarios, true) ||
            !is_array($parameters) ||
            !is_array($input) ||
            !is_array($result)) {
            responder(['success' => false, 'message' => 'Datos incompletos o no válidos.'], 422);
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
            responder(['success' => false, 'message' => 'Escenario no encontrado.'], 404);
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
            json_encode($parameters, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            json_encode($input, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        ]);

        $simulationId = (int)$pdo->lastInsertId();

        foreach (($result['methods'] ?? []) as $method) {
            $stmt = $pdo->prepare(
                "INSERT INTO ejecucion_metodo
                 (simulacion_id, metodo, tolerancia, paso, max_iter,
                  convergio, tiempo_ms, resultado_json)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $simulationId,
                substr((string)($method['name'] ?? 'Método no especificado'), 0, 80),
                $method['tolerance'] ?? null,
                $method['step'] ?? null,
                $method['maxIterations'] ?? null,
                isset($method['converged']) ? (int)$method['converged'] : null,
                $method['timeMs'] ?? null,
                json_encode($method, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
            ]);

            $executionId = (int)$pdo->lastInsertId();

            foreach (($method['iterations'] ?? []) as $iteration) {
                $approximation = $iteration['approximation'] ?? null;

                $stmt = $pdo->prepare(
                    "INSERT INTO iteracion_resultado
                     (ejecucion_id, numero, aproximacion_json, residual, error_abs, error_rel)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $executionId,
                    (int)($iteration['number'] ?? 0),
                    json_encode($approximation, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    $iteration['residual'] ?? null,
                    $iteration['absoluteError'] ?? null,
                    $iteration['relativeError'] ?? null
                ]);
            }
        }

        $stmt = $pdo->prepare(
            "INSERT INTO resultado_resumen
             (simulacion_id, referencia_json, valor_json, metrica_error_json, interpretacion)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $simulationId,
            json_encode($result['reference'] ?? null, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            json_encode($result['errors'] ?? [], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            (string)($result['interpretation'] ?? '')
        ]);

        $pdo->commit();

        responder([
            'success' => true,
            'message' => 'Experimento guardado correctamente.',
            'id' => $simulationId
        ]);
    }

    if ($action === 'history') {
        $stmt = $pdo->query(
            "SELECT s.id, s.fecha, s.estado, s.usuario_equipo,
                    c.codigo AS caso, c.nombre AS nombre_caso,
                    e.tipo AS escenario
             FROM simulacion s
             INNER JOIN escenario e ON e.id = s.escenario_id
             INNER JOIN caso_estudio c ON c.id = e.caso_id
             ORDER BY s.fecha DESC
             LIMIT 100"
        );

        responder(['success' => true, 'items' => $stmt->fetchAll()]);
    }

    if ($action === 'get') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            responder(['success' => false, 'message' => 'Identificador no válido.'], 400);
        }

        $stmt = $pdo->prepare(
            "SELECT s.id, s.fecha, s.estado, s.usuario_equipo,
                    s.parametros_json, s.entrada_json,
                    e.tipo AS escenario, c.codigo AS caso,
                    c.nombre AS nombre_caso,
                    r.referencia_json, r.valor_json,
                    r.metrica_error_json, r.interpretacion
             FROM simulacion s
             INNER JOIN escenario e ON e.id = s.escenario_id
             INNER JOIN caso_estudio c ON c.id = e.caso_id
             LEFT JOIN resultado_resumen r ON r.simulacion_id = s.id
             WHERE s.id = ?"
        );
        $stmt->execute([$id]);
        $simulation = $stmt->fetch();

        if (!$simulation) {
            responder(['success' => false, 'message' => 'Experimento no encontrado.'], 404);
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
            $method['resultado'] = json_decode($method['resultado_json'], true);
        }
        unset($method);

        $simulation['parametros'] = json_decode($simulation['parametros_json'], true);
        $simulation['entrada'] = json_decode($simulation['entrada_json'], true);
        $simulation['referencia'] = json_decode($simulation['referencia_json'] ?? 'null', true);
        $simulation['valor'] = json_decode($simulation['valor_json'] ?? 'null', true);
        $simulation['errores'] = json_decode($simulation['metrica_error_json'] ?? 'null', true);
        $simulation['methods'] = $methods;

        responder(['success' => true, 'simulation' => $simulation]);
    }

    responder(['success' => false, 'message' => 'Acción no reconocida.'], 404);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    responder([
        'success' => false,
        'message' => 'Error al procesar la operación.',
        'detail' => $e->getMessage()
    ], 500);
}
Config.php:
<?php
declare(strict_types=1);

$host = 'sql103.infinityfree.com';
$dbname = 'if0_43498787_simtele_risk';
$username = 'if0_43498787';
$password = 'PRIVADO';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    error_log('Error de conexión SIMTELE-RISK: ' . $e->getMessage());

    http_response_code(500);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => false,
        'message' => 'No se pudo conectar con la base de datos.'
    ]);

    exit;
}
index.php:

<?php
// SIMTELE-RISK - Aplicación educativa de Métodos Numéricos
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIMTELE-RISK | Métodos Numéricos</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root {
    --bg:#f5f7fa; --panel:#ffffff; --ink:#182230; --muted:#687586;
    --line:#e5eaf0; --accent:#2457d6; --accent-soft:#edf2ff;
    --green:#16845b; --red:#c33d4b; --amber:#a96b12;
}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:Inter,Segoe UI,Arial,sans-serif}
button,input,select{font:inherit}
button{cursor:pointer}
.topbar{background:#fff;border-bottom:1px solid var(--line);padding:17px 5%;display:flex;align-items:center;justify-content:space-between;gap:20px}
.brand{font-size:19px;font-weight:800;letter-spacing:.5px}
.brand span{color:var(--accent)}
.topnote{font-size:12px;color:var(--muted)}
.layout{max-width:1440px;margin:28px auto;padding:0 24px;display:grid;grid-template-columns:245px minmax(0,1fr);gap:24px}
.sidebar,.panel,.module-card{background:var(--panel);border:1px solid var(--line);border-radius:14px}
.sidebar{padding:18px;height:max-content;position:sticky;top:18px}
.side-title{font-size:11px;color:var(--muted);font-weight:700;letter-spacing:1px;margin:5px 8px 12px}
.navbtn{display:block;width:100%;text-align:left;padding:12px;border:0;background:transparent;border-radius:9px;color:#465365;margin:3px 0;font-size:13px}
.navbtn:hover,.navbtn.active{background:var(--accent-soft);color:var(--accent);font-weight:700}
.content{min-width:0}
.page-head{margin:2px 0 20px}
.page-head h1{font-size:26px;margin:0 0 7px}
.page-head p{color:var(--muted);margin:0;font-size:14px;line-height:1.5}
.notice{background:#fff8e9;border:1px solid #f1dfb9;color:#75511c;border-radius:10px;padding:12px 15px;font-size:12px;line-height:1.5;margin-bottom:18px}
.grid-cases{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-bottom:20px}
.module-card{padding:18px;text-align:left;color:var(--ink);transition:.15s}
.module-card:hover{border-color:#a9bdf5;transform:translateY(-2px)}
.module-card .num{font-size:11px;color:var(--accent);font-weight:800;letter-spacing:1px}
.module-card h3{margin:9px 0 6px;font-size:16px}
.module-card p{font-size:12px;color:var(--muted);line-height:1.5;margin:0}
.panel{padding:20px;margin-bottom:16px}
.panel h2{font-size:16px;margin:0 0 14px}
.panel h3{font-size:14px;margin:0 0 12px}
.row{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
.field{display:flex;flex-direction:column;gap:6px;min-width:145px;flex:1}
.field label{font-size:11px;color:var(--muted);font-weight:700}
.field input,.field select{width:100%;border:1px solid var(--line);border-radius:8px;padding:10px;background:#fff;color:var(--ink);outline:none}
.field input:focus,.field select:focus{border-color:var(--accent)}
.primary,.secondary{border:0;border-radius:8px;padding:11px 16px;font-weight:700;font-size:12px}
.primary{background:var(--accent);color:#fff}
.secondary{background:#eef1f5;color:#354255}
.primary:hover{filter:brightness(.95)}
.actions{display:flex;gap:9px;flex-wrap:wrap;margin-top:16px}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
.stat{border:1px solid var(--line);border-radius:10px;padding:13px}
.stat small{display:block;color:var(--muted);font-size:10px;margin-bottom:7px}
.stat strong{font-size:18px;overflow-wrap:anywhere}
.stat em{font-size:10px;color:var(--muted);font-style:normal}
.charts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.chartbox{height:260px;position:relative}
table{width:100%;border-collapse:collapse;font-size:12px}
th,td{padding:10px 9px;border-bottom:1px solid var(--line);text-align:left}
th{color:var(--muted);font-size:10px;text-transform:uppercase;letter-spacing:.4px}
.tablewrap{overflow-x:auto}
.result-text{font-size:13px;line-height:1.6;color:#475467}
.status{padding:9px 12px;border-radius:8px;background:#eef7f2;color:var(--green);font-size:12px;margin-top:12px;display:none}
.status.error{background:#fff0f1;color:var(--red)}
.history-item{border-bottom:1px solid var(--line);padding:12px 0;display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:12px}
.history-item:last-child{border-bottom:0}
.smallbtn{border:1px solid var(--line);background:#fff;border-radius:7px;padding:7px 10px;font-size:11px}
.hidden{display:none!important}
.footer{text-align:center;color:var(--muted);font-size:11px;padding:20px}
@media(max-width:850px){.layout{grid-template-columns:1fr}.sidebar{position:static}.grid-cases,.charts{grid-template-columns:1fr}.stats{grid-template-columns:repeat(2,1fr)}.topbar{padding:15px 20px}}
</style>
</head>
<body>
<header class="topbar">
    <div class="brand">SIMTELE<span>-RISK</span></div>
    <div class="topnote">Proyecto integrador · Métodos Numéricos · Desarrollo de Software</div>
</header>

<div class="layout">
<aside class="sidebar">
    <div class="side-title">PLATAFORMA</div>
    <button class="navbtn active" data-view="home">⌂   Panel principal</button>
    <div class="side-title" style="margin-top:22px">CASOS DE ESTUDIO</div>
    <button class="navbtn" data-case="DETENCION">01   Detención</button>
    <button class="navbtn" data-case="DETERIORO">02   Deterioro mecánico</button>
    <button class="navbtn" data-case="OSCILACIONES">03   Oscilaciones</button>
    <button class="navbtn" data-case="SENSORES">04   Sensores</button>
    <div class="side-title" style="margin-top:22px">REGISTROS</div>
    <button class="navbtn" data-view="history">▤   Historial de experimentos</button>
</aside>

<main class="content">
<section id="homeView">
    <div class="page-head">
        <h1>Panel de simulación</h1>
        <p>Analiza escenarios hipotéticos de un sistema de transporte por cable mediante métodos numéricos verificables.</p>
    </div>
    <div class="notice">
        <strong>Alcance educativo:</strong> todos los parámetros y escenarios son sintéticos. Esta plataforma no se conecta a equipos reales ni representa fallas verificadas de Mi Teleférico.
    </div>
    <div class="grid-cases">
        <button class="module-card" data-open-case="DETENCION">
            <div class="num">MÓDULO 01</div><h3>Detención de emergencia</h3>
            <p>Tiempo, distancia de reacción y frenado. EDO, integración y búsqueda de raíces.</p>
        </button>
        <button class="module-card" data-open-case="DETERIORO">
            <div class="num">MÓDULO 02</div><h3>Deterioro mecánico</h3>
            <p>Estimación del tiempo para alcanzar un umbral. Métodos de raíces y sistemas lineales.</p>
        </button>
        <button class="module-card" data-open-case="OSCILACIONES">
            <div class="num">MÓDULO 03</div><h3>Oscilaciones por viento</h3>
            <p>Respuesta de un modelo masa-resorte-amortiguador. RK2, RK4 e integración.</p>
        </button>
        <button class="module-card" data-open-case="SENSORES">
            <div class="num">MÓDULO 04</div><h3>Reconstrucción de sensores</h3>
            <p>Reconstrucción de datos sintéticos mediante Lagrange, Newton y splines cúbicos.</p>
        </button>
    </div>
    <div class="panel">
        <h2>Alcance matemático integrado</h2>
        <p class="result-text">Sistemas lineales: Jacobi, Gauss-Seidel, LU y gradiente conjugado. Interpolación: Lagrange, Newton por diferencias divididas y splines cúbicos. Raíces: bisección, Newton-Raphson y secante. Integración: trapecio compuesto, Simpson 1/3 y Romberg. Ecuaciones diferenciales: Runge-Kutta de segundo y cuarto orden. La teoría de errores se aplica transversalmente.</p>
    </div>
</section>

<section id="caseView" class="hidden">
    <div class="page-head">
        <button class="secondary" id="backHome">← Volver al panel</button>
        <h1 id="caseTitle" style="margin-top:15px">Módulo</h1>
        <p id="caseDescription"></p>
    </div>
    <div class="notice" id="caseNotice"></div>

    <div class="panel">
        <h2>Configuración del experimento</h2>
        <div class="row">
            <div class="field">
                <label>ESCENARIO</label>
                <select id="scenario">
                    <option value="NORMAL">NORMAL</option>
                    <option value="ESTRES">ESTRÉS</option>
                    <option value="MAL_CONDICIONADO">MAL CONDICIONADO</option>
                </select>
            </div>
            <div class="field">
                <label>ETIQUETA DEL EQUIPO (opcional)</label>
                <input id="teamName" value="Equipo de desarrollo" maxlength="100">
            </div>
        </div>
        <div id="parameters" class="row" style="margin-top:15px"></div>
        <div class="actions">
            <button class="primary" id="runButton">Ejecutar simulación</button>
            <button class="secondary" id="saveButton" disabled>Guardar experimento</button>
        </div>
        <div id="status" class="status"></div>
    </div>

    <div id="output" class="hidden">
        <div class="panel">
            <h2>Indicadores principales</h2>
            <div class="stats" id="stats"></div>
        </div>
        <div class="panel">
            <h2>Visualización de resultados</h2>
            <div class="charts">
                <div><h3>Gráfico 1 · Evolución del modelo</h3><div class="chartbox"><canvas id="chartMain"></canvas></div></div>
                <div><h3>Gráfico 2 · Error / comparación</h3><div class="chartbox"><canvas id="chartError"></canvas></div></div>
            </div>
        </div>
        <div class="panel">
            <h2>Tabla de resultados y comparación</h2>
            <div class="tablewrap"><table id="resultsTable"></table></div>
        </div>
        <div class="panel">
            <h2>Interpretación del experimento</h2>
            <div id="interpretation" class="result-text"></div>
        </div>
    </div>
</section>

<section id="historyView" class="hidden">
    <div class="page-head">
        <h1>Historial de experimentos</h1>
        <p>Registros almacenados permanentemente en MySQL. Selecciona un experimento para recuperar sus entradas y resultados.</p>
    </div>
    <div class="panel">
        <div class="row" style="justify-content:space-between">
            <h2>Simulaciones guardadas</h2>
            <button class="secondary" id="refreshHistory">Actualizar historial</button>
        </div>
        <div id="historyList" class="result-text">Cargando...</div>
    </div>
</section>
</main>
</div>
<div class="footer">SIMTELE-RISK · Aplicación educativa · Mención Desarrollo de Software</div>

<script>
"use strict";

const CASES = {
 DETENCION: {
  title:"Detención de emergencia de cabinas",
  description:"Estudia el tiempo y la distancia de detención a partir de la velocidad inicial, el tiempo de reacción y la desaceleración.",
  note:"Modelo de referencia: dv/dt = -a y dx/dt = v. Se supone desaceleración constante durante el frenado.",
  fields:[
   {id:"v0",label:"Velocidad inicial (m/s)",value:12,min:.1,max:40,step:.1},
   {id:"reaction",label:"Tiempo de reacción (s)",value:1.5,min:0,max:10,step:.1},
   {id:"a",label:"Desaceleración (m/s²)",value:2,min:.1,max:10,step:.1},
   {id:"available",label:"Distancia disponible (m)",value:70,min:1,max:1000,step:1},
   {id:"dt",label:"Paso temporal (s)",value:.1,min:.01,max:1,step:.01}
  ]
 },
 DETERIORO: {
  title:"Deterioro mecánico y mantenimiento",
  description:"Estima cuándo un indicador sintético de deterioro alcanza el umbral de inspección y compara métodos de búsqueda de raíces.",
  note:"Modelo supuesto: D(t) = D₀ + αt + βt². El tiempo se expresa en días y el indicador es adimensional.",
  fields:[
   {id:"D0",label:"Deterioro inicial",value:20,min:0,max:100,step:.1},
   {id:"alpha",label:"Coeficiente α (1/día)",value:.8,min:.001,max:10,step:.01},
   {id:"beta",label:"Coeficiente β (1/día²)",value:.02,min:.0001,max:1,step:.001},
   {id:"threshold",label:"Umbral de inspección",value:60,min:1,max:200,step:.1},
   {id:"days",label:"Horizonte (días)",value:50,min:1,max:500,step:1}
  ]
 },
 OSCILACIONES: {
  title:"Oscilaciones por viento",
  description:"Simula la respuesta de un modelo masa-resorte-amortiguador ante vibración libre y compara RK2 con RK4.",
  note:"Modelo: m·x'' + c·x' + k·x = 0. La fuerza externa se considera nula en esta prueba analítica.",
  fields:[
   {id:"mass",label:"Masa m (kg)",value:1000,min:10,max:100000,step:10},
   {id:"damping",label:"Amortiguamiento c (Ns/m)",value:200,min:0,max:10000,step:10},
   {id:"stiffness",label:"Rigidez k (N/m)",value:10000,min:10,max:1000000,step:10},
   {id:"x0",label:"Desplazamiento inicial (m)",value:.1,min:.001,max:5,step:.01},
   {id:"duration",label:"Tiempo de simulación (s)",value:10,min:1,max:60,step:1},
   {id:"dt",label:"Paso temporal (s)",value:.05,min:.005,max:.5,step:.005}
  ]
 },
 SENSORES: {
  title:"Reconstrucción de señales de sensores",
  description:"Reconstruye puntos retirados de una señal sintética conocida y compara interpolación de Lagrange, Newton y splines cúbicos.",
  note:"Señal de referencia: y(t) = sin(t). Los nodos de prueba se ocultan al interpolar y se usan después para medir el error real.",
  fields:[
   {id:"noise",label:"Ruido agregado",value:0,min:0,max:.5,step:.01},
   {id:"nodes",label:"Cantidad de nodos",value:6,min:4,max:12,step:1},
   {id:"end",label:"Extremo del intervalo",value:6.28,min:3.2,max:12,step:.1}
  ]
 }
};

let currentCase = "DETENCION";
let lastPayload = null;
let chart1 = null;
let chart2 = null;

const $ = id => document.getElementById(id);
const num = id => Number($(id).value);
const fmt = (v,d=6) => Number.isFinite(Number(v)) ? Number(v).toFixed(d) : "No definido";
const clone = obj => JSON.parse(JSON.stringify(obj));

function showStatus(message,error=false){
 const el=$("status"); el.textContent=message; el.style.display="block";
 el.className=error?"status error":"status";
}
function showView(name){
 $("homeView").classList.toggle("hidden",name!=="home");
 $("caseView").classList.toggle("hidden",name!=="case");
 $("historyView").classList.toggle("hidden",name!=="history");
 document.querySelectorAll(".navbtn").forEach(b=>b.classList.remove("active"));
 const nav=document.querySelector(`[data-view="${name}"]`);
 if(nav)nav.classList.add("active");
}
function openCase(code){
 currentCase=code;
 const c=CASES[code];
 $("caseTitle").textContent=c.title;
 $("caseDescription").textContent=c.description;
 $("caseNotice").textContent=c.note;
 $("parameters").innerHTML=c.fields.map(f=>`
  <div class="field">
   <label for="${f.id}">${f.label}</label>
   <input id="${f.id}" type="number" value="${f.value}" min="${f.min}" max="${f.max}" step="${f.step}">
  </div>`).join("");
 $("output").classList.add("hidden");
 $("saveButton").disabled=true;
 $("status").style.display="none";
 showView("case");
}
function readParameters(){
 const result={};
 for(const f of CASES[currentCase].fields){
  const el=$(f.id),v=Number(el.value);
  if(!Number.isFinite(v)||v<f.min||v>f.max)throw new Error(`El parámetro "${f.label}" debe estar entre ${f.min} y ${f.max}.`);
  result[f.id]=v;
 }
 return result;
}
function errorMetrics(approx,reference){
 const absolute=Math.abs(approx-reference);
 const relative=Math.abs(reference)>1e-14?absolute/Math.abs(reference):null;
 return {absolute,relative,percentage:relative===null?null:relative*100};
}
function simpson(f,a,b,n){
 if(n%2)n++;
 const h=(b-a)/n;let s=f(a)+f(b);
 for(let i=1;i<n;i++)s+=(i%2?4:2)*f(a+i*h);
 return s*h/3;
}
function trapezoid(f,a,b,n){
 const h=(b-a)/n;let s=(f(a)+f(b))/2;
 for(let i=1;i<n;i++)s+=f(a+i*h);
 return s*h;
}
function romberg(f,a,b,levels=5){
 const R=Array.from({length:levels},()=>Array(levels).fill(0));
 for(let k=0;k<levels;k++){
  const n=2**k;R[k][0]=trapezoid(f,a,b,n);
  for(let j=1;j<=k;j++)R[k][j]=R[k][j-1]+(R[k][j-1]-R[k-1][j-1])/(4**j-1);
 }
 return {value:R[levels-1][levels-1],table:R};
}
function bisection(f,a,b,tol=1e-9,max=100){
 let fa=f(a),fb=f(b),rows=[];
 if(fa*fb>0)throw new Error("Bisección necesita un intervalo con cambio de signo.");
 let mid=a;
 for(let i=1;i<=max;i++){
  mid=(a+b)/2;const fm=f(mid);
  rows.push({number:i,approximation:mid,residual:Math.abs(fm),absoluteError:Math.abs(b-a)/2,relativeError:null});
  if(Math.abs(fm)<tol||Math.abs(b-a)/2<tol)break;
  if(fa*fm<0){b=mid;fb=fm}else{a=mid;fa=fm}
 }
 return {value:mid,iterations:rows};
}
function newtonRoot(f,df,x,tol=1e-9,max=100){
 let rows=[];
 for(let i=1;i<=max;i++){
  const fx=f(x),d=df(x);
  if(Math.abs(d)<1e-14)break;
  const next=x-fx/d;
  rows.push({number:i,approximation:next,residual:Math.abs(f(next)),absoluteError:Math.abs(next-x),relativeError:Math.abs(next)>1e-14?Math.abs(next-x)/Math.abs(next):null});
  if(Math.abs(next-x)<tol){x=next;break}
  x=next;
 }
 return {value:x,iterations:rows};
}
function secantRoot(f,x0,x1,tol=1e-9,max=100){
 let rows=[];
 for(let i=1;i<=max;i++){
  const f0=f(x0),f1=f(x1),den=f1-f0;
  if(Math.abs(den)<1e-14)break;
  const x2=x1-f1*(x1-x0)/den;
  rows.push({number:i,approximation:x2,residual:Math.abs(f(x2)),absoluteError:Math.abs(x2-x1),relativeError:Math.abs(x2)>1e-14?Math.abs(x2-x1)/Math.abs(x2):null});
  if(Math.abs(x2-x1)<tol){x1=x2;break}
  x0=x1;x1=x2;
 }
 return {value:x1,iterations:rows};
}
function lagrange(xs,ys,x){
 let sum=0;
 for(let i=0;i<xs.length;i++){
  let term=ys[i];
  for(let j=0;j<xs.length;j++)if(i!==j)term*=(x-xs[j])/(xs[i]-xs[j]);
  sum+=term;
 }
 return sum;
}
function newtonCoefficients(xs,ys){
 const n=xs.length,dd=ys.slice(),coef=[dd[0]];
 for(let j=1;j<n;j++){
  for(let i=n-1;i>=j;i--)dd[i]=(dd[i]-dd[i-1])/(xs[i]-xs[i-j]);
  coef.push(dd[j]);
 }
 return coef;
}
function newtonInterpolate(xs,coef,x){
 let value=coef[coef.length-1];
 for(let i=coef.length-2;i>=0;i--)value=coef[i]+(x-xs[i])*value;
 return value;
}
function splineSecondDerivatives(xs,ys){
 const n=xs.length,M=Array.from({length:n},()=>Array(n).fill(0)),rhs=Array(n).fill(0);
 M[0][0]=1;M[n-1][n-1]=1;
 for(let i=1;i<n-1;i++){
  const h0=xs[i]-xs[i-1],h1=xs[i+1]-xs[i];
  M[i][i-1]=h0;M[i][i]=2*(h0+h1);M[i][i+1]=h1;
  rhs[i]=6*((ys[i+1]-ys[i])/h1-(ys[i]-ys[i-1])/h0);
 }
 return solveLinear(M,rhs).x;
}
function splineEvaluate(xs,ys,second,x){
 let i=xs.length-2;
 for(let j=0;j<xs.length-1;j++)if(x>=xs[j]&&x<=xs[j+1]){i=j;break}
 const h=xs[i+1]-xs[i],a=(xs[i+1]-x)/h,b=(x-xs[i])/h;
 return a*ys[i]+b*ys[i+1]+((a**3-a)*second[i]+(b**3-b)*second[i+1])*h*h/6;
}
function solveLinear(A,b){
 const n=b.length,M=A.map((r,i)=>r.concat([b[i]]));
 for(let k=0;k<n;k++){
  let p=k;
  for(let i=k+1;i<n;i++)if(Math.abs(M[i][k])>Math.abs(M[p][k]))p=i;
  if(Math.abs(M[p][k])<1e-14)throw new Error("Sistema singular o numéricamente inestable.");
  [M[k],M[p]]=[M[p],M[k]];
  for(let i=k+1;i<n;i++){const q=M[i][k]/M[k][k];for(let j=k;j<=n;j++)M[i][j]-=q*M[k][j]}
 }
 const x=Array(n).fill(0);
 for(let i=n-1;i>=0;i--){let s=M[i][n];for(let j=i+1;j<n;j++)s-=M[i][j]*x[j];x[i]=s/M[i][i]}
 return {x,residual:Math.sqrt(A.reduce((s,r,i)=>s+(r.reduce((v,a,j)=>v+a*x[j],0)-b[i])**2,0))};
}
function jacobi(A,b,tol=1e-10,max=100){
 const n=b.length;let x=Array(n).fill(0),rows=[];
 for(let k=1;k<=max;k++){
  const nx=Array(n).fill(0);
  for(let i=0;i<n;i++){let s=b[i];for(let j=0;j<n;j++)if(i!==j)s-=A[i][j]*x[j];if(Math.abs(A[i][i])<1e-14)throw new Error("Diagonal nula en Jacobi.");nx[i]=s/A[i][i]}
  const err=Math.max(...nx.map((v,i)=>Math.abs(v-x[i])));
  const res=Math.sqrt(A.reduce((s,r,i)=>s+(r.reduce((v,a,j)=>v+a*nx[j],0)-b[i])**2,0));
  rows.push({number:k,approximation:nx.slice(),residual:res,absoluteError:err,relativeError:null});
  x=nx;if(err<tol)break;
 }
 return {x,iterations:rows};
}
function gaussSeidel(A,b,tol=1e-10,max=100){
 const n=b.length;let x=Array(n).fill(0),rows=[];
 for(let k=1;k<=max;k++){
  const old=x.slice();
  for(let i=0;i<n;i++){let s=b[i];for(let j=0;j<n;j++)if(i!==j)s-=A[i][j]*x[j];if(Math.abs(A[i][i])<1e-14)throw new Error("Diagonal nula en Gauss-Seidel.");x[i]=s/A[i][i]}
  const err=Math.max(...x.map((v,i)=>Math.abs(v-old[i])));
  const res=Math.sqrt(A.reduce((s,r,i)=>s+(r.reduce((v,a,j)=>v+a*x[j],0)-b[i])**2,0));
  rows.push({number:k,approximation:x.slice(),residual:res,absoluteError:err,relativeError:null});
  if(err<tol)break;
 }
 return {x:x.slice(),iterations:rows};
}
function conjugateGradient(A,b,tol=1e-10,max=100){
 const n=b.length,dot=(a,c)=>a.reduce((s,v,i)=>s+v*c[i],0);
 const mv=(v)=>A.map(r=>dot(r,v));
 let x=Array(n).fill(0),r=b.slice(),p=r.slice(),rr=dot(r,r),rows=[];
 for(let k=1;k<=max;k++){
  const Ap=mv(p),den=dot(p,Ap);
  if(den<=0)throw new Error("Gradiente conjugado requiere matriz simétrica definida positiva.");
  const alpha=rr/den;
  x=x.map((v,i)=>v+alpha*p[i]);
  const rn=r.map((v,i)=>v-alpha*Ap[i]),rrn=dot(rn,rn);
  rows.push({number:k,approximation:x.slice(),residual:Math.sqrt(rrn),absoluteError:Math.sqrt(rrn),relativeError:null});
  if(Math.sqrt(rrn)<tol){r=rn;break}
  const beta=rrn/rr;p=rn.map((v,i)=>v+beta*p[i]);r=rn;rr=rrn;
 }
 return {x,iterations:rows};
}
function luSolve(A,b){
 const n=b.length,L=Array.from({length:n},(_,i)=>Array.from({length:n},(_,j)=>i===j?1:0)),U=A.map(r=>r.slice());
 for(let k=0;k<n;k++){
  if(Math.abs(U[k][k])<1e-14)throw new Error("Pivote nulo en LU sin pivoteo.");
  for(let i=k+1;i<n;i++){const q=U[i][k]/U[k][k];L[i][k]=q;for(let j=k;j<n;j++)U[i][j]-=q*U[k][j]}
 }
 const y=Array(n).fill(0),x=Array(n).fill(0);
 for(let i=0;i<n;i++){let s=b[i];for(let j=0;j<i;j++)s-=L[i][j]*y[j];y[i]=s}
 for(let i=n-1;i>=0;i--){let s=y[i];for(let j=i+1;j<n;j++)s-=U[i][j]*x[j];x[i]=s/U[i][i]}
 return {x,L,U};
}
function rkIntegrate(derivative,y0,t0,tEnd,h,order){
 const rows=[];let t=t0,y=y0.slice();
 rows.push({t,y:y.slice()});
 while(t<tEnd-1e-12){
  const step=Math.min(h,tEnd-t),k1=derivative(t,y);
  let yn;
  if(order===2){
   const mid=y.map((v,i)=>v+step*k1[i]/2),k2=derivative(t+step/2,mid);
   yn=y.map((v,i)=>v+step*k2[i]);
  }else{
   const y2=y.map((v,i)=>v+step*k1[i]/2),k2=derivative(t+step/2,y2);
   const y3=y.map((v,i)=>v+step*k2[i]/2),k3=derivative(t+step/2,y3);
   const y4=y.map((v,i)=>v+step*k3[i]),k4=derivative(t+step,y4);
   yn=y.map((v,i)=>v+step*(k1[i]+2*k2[i]+2*k3[i]+k4[i])/6);
  }
  t+=step;y=yn;rows.push({t,y:y.slice()});
  if(rows.length>20000)throw new Error("Demasiados pasos de integración.");
 }
 return rows;
}
function methodRecord(name,rows,extra={}){
 return {name,iterations:rows.map(r=>({
  number:r.number,approximation:r.approximation,residual:r.residual,
  absoluteError:r.absoluteError,relativeError:r.relativeError
 })),converged:true,tolerance:1e-9,maxIterations:rows.length,...extra};
}

function runDetencion(p,scenario){
 let {v0,reaction,a,available,dt}=p;
 if(scenario==="ESTRES"){v0*=1.5;reaction*=1.3;a*=.75}
 if(scenario==="MAL_CONDICIONADO"){a=.0001;dt=Math.min(dt,.01)}
 const tStop=v0/a,brakeDistance=v0*v0/(2*a),reactionDistance=v0*reaction;
 const totalDistance=reactionDistance+brakeDistance;
 const end=tStop+reaction;
 const f=t=>Math.max(v0-a*t,0);
 const rootB=bisection(t=>v0-a*t,0,Math.max(tStop*1.5,.1));
 const rootN=newtonRoot(t=>v0-a*t,()=>-a,Math.max(tStop*.7,.01));
 const rootS=secantRoot(t=>v0-a*t,0,Math.max(tStop*1.5,.1));
 const n=Math.max(10,Math.ceil(tStop/dt));
 const rk2=rkIntegrate((t,y)=>[y[1],-a],[0,v0],0,tStop,dt,2);
 const rk4=rkIntegrate((t,y)=>[y[1],-a],[0,v0],0,tStop,dt,4);
 const integralT=trapezoid(f,0,tStop,n),integralS=simpson(f,0,tStop,n),integralR=romberg(f,0,tStop,5);
 const points=rk4.map(r=>({x:r.t,y:r.y[0]}));
 const errors=[
  {method:"Bisección",value:rootB.value,reference:tStop,error:errorMetrics(rootB.value,tStop).absolute,iterations:rootB.iterations.length},
  {method:"Newton-Raphson",value:rootN.value,reference:tStop,error:errorMetrics(rootN.value,tStop).absolute,iterations:rootN.iterations.length},
  {method:"Secante",value:rootS.value,reference:tStop,error:errorMetrics(rootS.value,tStop).absolute,iterations:rootS.iterations.length},
  {method:"Trapecio compuesto",value:integralT,reference:brakeDistance,error:Math.abs(integralT-brakeDistance)},
  {method:"Simpson 1/3",value:integralS,reference:brakeDistance,error:Math.abs(integralS-brakeDistance)},
  {method:"Romberg",value:integralR.value,reference:brakeDistance,error:Math.abs(integralR.value-brakeDistance)}
 ];
 const methods=[
  methodRecord("Bisección",rootB.iterations),
  methodRecord("Newton-Raphson",rootN.iterations),
  methodRecord("Secante",rootS.iterations),
  {name:"RK2",iterations:rk2.map((r,i)=>({number:i+1,approximation:r.y,residual:null,absoluteError:null,relativeError:null})),converged:true,step:dt},
  {name:"RK4",iterations:rk4.map((r,i)=>({number:i+1,approximation:r.y,residual:null,absoluteError:null,relativeError:null})),converged:true,step:dt},
  {name:"Trapecio / Simpson / Romberg",iterations:[],converged:true,step:dt}
 ];
 return {
  summary:[
   ["Tiempo de frenado",fmt(tStop)+" s"],
   ["Distancia de frenado",fmt(brakeDistance)+" m"],
   ["Distancia de reacción",fmt(reactionDistance)+" m"],
   ["Distancia total",fmt(totalDistance)+" m"],
   ["Distancia disponible",fmt(available)+" m"],
   ["¿Cabe en la distancia?",totalDistance<=available?"Sí":"No"]
  ],
  reference:{stoppingTime:tStop,brakingDistance:brakeDistance,totalDistance},
  errors,methods,points,
  errorPoints:errors.map(e=>({x:e.method,y:e.error??0})),
  table:errors,
  interpretation:`Con los parámetros utilizados, el tiempo de frenado calculado es ${fmt(tStop)} s y la distancia total incluyendo reacción es ${fmt(totalDistance)} m. La distancia disponible es ${fmt(available)} m; ${totalDistance<=available?"el resultado queda dentro del límite supuesto":"el resultado supera el límite supuesto"}. Es una simulación idealizada con desaceleración constante, no una predicción operativa real.`
 };
}

function runDeterioro(p,scenario){
 let {D0,alpha,beta,threshold,days}=p;
 if(scenario==="ESTRES"){alpha*=1.5;beta*=1.8}
 if(scenario==="MAL_CONDICIONADO"){beta=1e-7;alpha=1e-5;D0=threshold-1e-4}
 const f=t=>D0+alpha*t+beta*t*t-threshold;
 const df=t=>alpha+2*beta*t;
 const roots=[];
 let bis=null;
 try{bis=bisection(f,0,days)}catch(e){}
 const nr=newtonRoot(f,df,Math.max(days*.5,.01));
 const sr=secantRoot(f,0,days);
 const analytic=beta!==0?(-alpha+Math.sqrt(alpha*alpha-4*beta*(D0-threshold)))/(2*beta):(threshold-D0)/alpha;
 const valid=Number.isFinite(analytic)&&analytic>=0?analytic:null;
 if(bis)roots.push({method:"Bisección",value:bis.value,reference:valid,error:valid===null?null:Math.abs(bis.value-valid),iterations:bis.iterations.length});
 roots.push({method:"Newton-Raphson",value:nr.value,reference:valid,error:valid===null?null:Math.abs(nr.value-valid),iterations:nr.iterations.length});
 roots.push({method:"Secante",value:sr.value,reference:valid,error:valid===null?null:Math.abs(sr.value-valid),iterations:sr.iterations.length});
 const A=[[10,2,1,0],[2,9,1,1],[1,1,8,2],[0,1,2,7]],b=[17,27,35,36];
 const j=jacobi(A,b),gs=gaussSeidel(A,b),lu=luSolve(A,b),cg=conjugateGradient(A,b);
 const methods=[methodRecord("Bisección",bis?.iterations||[]),methodRecord("Newton-Raphson",nr.iterations),methodRecord("Secante",sr.iterations),
  methodRecord("Jacobi",j.iterations),methodRecord("Gauss-Seidel",gs.iterations),
  {name:"LU",iterations:[],converged:true},{name:"Gradiente conjugado",iterations:cg.iterations.map(r=>({...r})),converged:true}];
 const points=Array.from({length:51},(_,i)=>{const t=days*i/50;return{x:t,y:D0+alpha*t+beta*t*t}});
 return {
  summary:[
   ["Tiempo estimado al umbral",valid===null?"No real":fmt(valid)+" días"],
   ["Indicador inicial",fmt(D0)],
   ["Umbral",fmt(threshold)],
   ["Coeficiente α",fmt(alpha)],
   ["Coeficiente β",fmt(beta)],
   ["Residuo sistema SPD",fmt(lu.residual)]
  ],
  reference:{thresholdTime:valid,linearSystemSolution:[1,2,3,4]},
  errors:roots,methods,points,
  errorPoints:roots.map(e=>({x:e.method,y:e.error??Math.abs(f(e.value))})),
  table:roots,
  interpretation:`El modelo cuadrático estima el cruce del umbral en ${valid===null?"un valor no real o no admisible":fmt(valid)+" días"}. El sistema SPD auxiliar tiene como solución de referencia [1, 2, 3, 4] y se utiliza para contrastar Jacobi, Gauss-Seidel, LU y gradiente conjugado. Es un experimento matemático de calibración, no un diagnóstico de componentes reales.`
 };
}

function runOscilaciones(p,scenario){
 let {mass,damping,stiffness,x0,duration,dt}=p;
 if(scenario==="ESTRES"){damping*=.55;x0*=1.5}
 if(scenario==="MAL_CONDICIONADO"){mass=1e6;stiffness=1e-4;damping=1e-5}
 const zeta=damping/(2*Math.sqrt(mass*stiffness));
 const w0=Math.sqrt(stiffness/mass);
 const wd=w0*Math.sqrt(Math.max(0,1-zeta*zeta));
 const derivative=(t,y)=>[y[1],-(damping*y[1]+stiffness*y[0])/mass];
 const rk2=rkIntegrate(derivative,[x0,0],0,duration,dt,2);
 const rk4=rkIntegrate(derivative,[x0,0],0,duration,dt,4);
 const analytic=t=>{
  if(zeta<1){
   const C1=x0,C2=(zeta*w0*x0)/wd;
   return Math.exp(-zeta*w0*t)*(C1*Math.cos(wd*t)+C2*Math.sin(wd*t));
  }
  return x0*Math.exp(-zeta*w0*t);
 };
 const ref=Array.from({length:rk4.length},(_,i)=>({x:rk4[i].t,y:analytic(rk4[i].t)}));
 const errors=rk4.map((r,i)=>({x:r.t,y:Math.abs(r.y[0]-ref[i].y)}));
 const energyIntegral=simpson(t=>analytic(t)**2,0,duration,Math.max(20,Math.ceil(duration/dt/2)*2));
 const maxAmp=Math.max(...rk4.map(r=>Math.abs(r.y[0])));
 const methods=[
  {name:"Runge-Kutta 2",iterations:rk2.map((r,i)=>({number:i+1,approximation:r.y,residual:null,absoluteError:null,relativeError:null})),converged:true,step:dt},
  {name:"Runge-Kutta 4",iterations:rk4.map((r,i)=>({number:i+1,approximation:r.y,residual:null,absoluteError:null,relativeError:null})),converged:true,step:dt},
  {name:"Simpson 1/3",iterations:[],converged:true,step:dt}
 ];
 return {
  summary:[
   ["Frecuencia natural",fmt(w0)+" rad/s"],
   ["Razón de amortiguamiento",fmt(zeta)],
   ["Amplitud máxima RK4",fmt(maxAmp)+" m"],
   ["Integral de x²(t)",fmt(energyIntegral)+" m²·s"],
   ["Paso temporal",fmt(dt)+" s"],
   ["Régimen",zeta<1?"Subamortiguado":zeta===1?"Crítico":"Sobreamortiguado"]
  ],
  reference:{dampingRatio:zeta,naturalFrequency:w0},
  errors:[{method:"RK2 frente a referencia",value:null,error:Math.max(...rk2.map((r,i)=>Math.abs(r.y[0]-analytic(r.t))))},
          {method:"RK4 frente a referencia",value:null,error:Math.max(...rk4.map((r,i)=>Math.abs(r.y[0]-analytic(r.t))))}],
  methods,points:rk4.map(r=>({x:r.t,y:r.y[0]})),
  secondPoints:rk2.map(r=>({x:r.t,y:r.y[0]})),
  errorPoints:errors,
  table:rk4.filter((r,i)=>i%Math.max(1,Math.floor(rk4.length/12))===0).map(r=>({tiempo:r.t,desplazamiento:r.y[0],velocidad:r.y[1],referencia:analytic(r.t)})),
  interpretation:`El sistema presenta un régimen ${zeta<1?"subamortiguado":zeta===1?"crítico":"sobreamortiguado"}. La frecuencia natural no amortiguada es ${fmt(w0)} rad/s. La integral de x²(t) permite resumir la magnitud acumulada de la oscilación. RK2 y RK4 son aproximaciones numéricas; sus diferencias dependen del paso temporal.`
 };
}

function runSensores(p,scenario){
 let {noise,nodes,end}=p;
 if(scenario==="ESTRES")noise=Math.max(noise,.12);
 if(scenario==="MAL_CONDICIONADO"){nodes=10;end=6.28;noise=.03}
 const xs=[],ys=[];
 for(let i=0;i<nodes;i++){const x=end*i/(nodes-1);xs.push(x);ys.push(Math.sin(x)+(noise?noise*Math.sin((i+1)*12.989):0))}
 const testX=end*(.5+.5/(nodes-1)),testY=Math.sin(testX);
 const trainX=xs.filter((x,i)=>i%2===0||i===0||i===nodes-1);
 const trainY=ys.filter((y,i)=>i%2===0||i===0||i===nodes-1);
 if(trainX.length<3){throw new Error("Se necesitan al menos tres nodos de entrenamiento.");}
 const lag=lagrange(trainX,trainY,testX);
 const coef=newtonCoefficients(trainX,trainY);
 const newt=newtonInterpolate(trainX,coef,testX);
 let spline;
 try{spline=splineEvaluate(trainX,trainY,splineSecondDerivatives(trainX,trainY),testX)}catch(e){spline=NaN}
 const rows=[
  {method:"Lagrange",value:lag,reference:testY,...errorMetrics(lag,testY)},
  {method:"Newton",value:newt,reference:testY,...errorMetrics(newt,testY)},
  {method:"Spline cúbico",value:spline,reference:testY,...errorMetrics(spline,testY)}
 ];
 const methods=rows.map(r=>({name:r.method,iterations:[],converged:Number.isFinite(r.value),tolerance:null,maxIterations:null}));
 const points=Array.from({length:101},(_,i)=>{
  const x=end*i/100;
  return{x,y:Math.sin(x)};
 });
 const interpPoints=points.map(pt=>({x:pt.x,y:lagrange(trainX,trainY,pt.x)}));
 const errPoints=rows.map(r=>({x:r.method,y:r.absolute}));
 return {
  summary:[
   ["Punto ocultado",fmt(testX)],
   ["Valor real sin ruido",fmt(testY)],
   ["Lagrange",fmt(lag)],
   ["Newton",fmt(newt)],
   ["Spline cúbico",fmt(spline)],
   ["Menor error absoluto",fmt(Math.min(...rows.map(r=>r.absolute)))]
  ],
  reference:{testPoint:testX,realValue:testY},
  errors:rows,methods,points,secondPoints:interpPoints,errorPoints:errPoints,
  table:rows,
  interpretation:`Se retiró el punto t = ${fmt(testX)} para evaluar la reconstrucción. El valor de referencia de la función sin ruido es ${fmt(testY)}. La comparación de errores absolutos permite observar qué interpolador reconstruyó mejor ese punto con los nodos seleccionados. Si existe ruido, la señal de referencia continúa siendo sin(t), por lo que el error también refleja el efecto de la perturbación de los datos.`
 };
}

function renderOutput(result){
 $("output").classList.remove("hidden");
 $("stats").innerHTML=result.summary.map(([k,v])=>`<div class="stat"><small>${k}</small><strong>${v}</strong></div>`).join("");
 const table=result.table||[];
 if(currentCase==="OSCILACIONES"){
  $("resultsTable").innerHTML="<thead><tr><th>Tiempo (s)</th><th>Desplazamiento (m)</th><th>Velocidad (m/s)</th><th>Referencia</th></tr></thead><tbody>"+
  table.map(r=>`<tr><td>${fmt(r.tiempo,4)}</td><td>${fmt(r.desplazamiento,7)}</td><td>${fmt(r.velocidad,7)}</td><td>${fmt(r.referencia,7)}</td></tr>`).join("")+"</tbody>";
 }else if(currentCase==="SENSORES"){
  $("resultsTable").innerHTML="<thead><tr><th>Método</th><th>Aproximación</th><th>Referencia</th><th>Error absoluto</th><th>Error relativo</th><th>Error %</th></tr></thead><tbody>"+
  table.map(r=>`<tr><td>${r.method}</td><td>${fmt(r.value)}</td><td>${fmt(r.reference)}</td><td>${fmt(r.absolute)}</td><td>${r.relative===null?"No definido":fmt(r.relative)}</td><td>${r.percentage===null?"No definido":fmt(r.percentage,4)+"%"}</td></tr>`).join("")+"</tbody>";
 }else{
  $("resultsTable").innerHTML="<thead><tr><th>Método</th><th>Resultado</th><th>Referencia</th><th>Error absoluto</th><th>Iteraciones</th></tr></thead><tbody>"+
  table.map(r=>`<tr><td>${r.method}</td><td>${fmt(r.value)}</td><td>${r.reference===null?"No disponible":fmt(r.reference)}</td><td>${r.error===null?"No disponible":fmt(r.error)}</td><td>${r.iterations??"—"}</td></tr>`).join("")+"</tbody>";
 }
 $("interpretation").textContent=result.interpretation;
 const labels=result.points.map(p=>fmt(p.x,3));
 const datasets=[{label:"Modelo / RK4 / referencia",data:result.points.map(p=>p.y),borderWidth:2,pointRadius:0,tension:.15}];
 if(result.secondPoints)datasets.push({label:currentCase==="OSCILACIONES"?"RK2":"Interpolación Lagrange",data:result.secondPoints.map(p=>p.y),borderWidth:1.5,pointRadius:0,borderDash:[5,4],tension:.1});
 if(chart1)chart1.destroy();
 chart1=new Chart($("chartMain"),{type:"line",data:{labels,datasets},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:"bottom"}},scales:{x:{title:{display:true,text:"Variable independiente"}},y:{title:{display:true,text:"Valor"}}}}});
 const err=result.errorPoints||[];
 if(chart2)chart2.destroy();
 chart2=new Chart($("chartError"),{type:"bar",data:{labels:err.map(p=>p.x),datasets:[{label:"Error absoluto",data:err.map(p=>p.y),borderWidth:1}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}});
}

function executeSimulation(){
 try{
  const p=readParameters(),scenario=$("scenario").value;
  let result;
  if(currentCase==="DETENCION")result=runDetencion(p,scenario);
  if(currentCase==="DETERIORO")result=runDeterioro(p,scenario);
  if(currentCase==="OSCILACIONES")result=runOscilaciones(p,scenario);
  if(currentCase==="SENSORES")result=runSensores(p,scenario);
  const elapsed=performance.now();
  result.methods=result.methods.map(m=>({...m,timeMs:0}));
  result.methods.forEach(m=>{m.timeMs=Number((performance.now()-elapsed).toFixed(3))});
  lastPayload={
   case:currentCase,scenario,parameters:p,
   input:{scenario,team:$("teamName").value,parameters:p},
   result
  };
  renderOutput(result);
  $("saveButton").disabled=false;
  showStatus("Simulación ejecutada. Revisa los resultados antes de guardar.");
 }catch(e){showStatus(e.message||"No se pudo ejecutar el cálculo.",true)}
}


async function api(url, options = {}) {
    let response;

    try {
        response = await fetch(url, options);
    } catch (error) {
        throw new Error("No se pudo conectar con el servidor PHP: " + error.message);
    }

    const texto = await response.text();

    if (!texto.trim()) {
        throw new Error(
            `El servidor devolvió una respuesta vacía. Código HTTP: ${response.status}. Revisa api.php y config.php.`
        );
    }

    let data;

    try {
        data = JSON.parse(texto);
    } catch (error) {
        console.error("Respuesta original del servidor:", texto);

        throw new Error(
            `El servidor no devolvió JSON válido. HTTP ${response.status}. Respuesta: ${texto.substring(0, 500)}`
        );
    }

    if (!response.ok || !data.success) {
        throw new Error(
            data.message || `Error del servidor. Código HTTP: ${response.status}`
        );
    }

    return data;
}

async function saveSimulation(){
 if(!lastPayload)return;
 try{
  const data=await api("api.php?action=save",{
   method:"POST",headers:{"Content-Type":"application/json"},
   body:JSON.stringify(lastPayload)
  });
  showStatus(`Experimento guardado correctamente. Código de registro: ${data.id}`);
  $("saveButton").disabled=true;
 }catch(e){showStatus(e.message,true)}
}
async function loadHistory(){
 $("historyList").textContent="Cargando historial...";
 try{
  const data=await api("api.php?action=history");
  if(!data.items.length){$("historyList").textContent="Todavía no hay experimentos guardados.";return}
  $("historyList").innerHTML=data.items.map(item=>`
   <div class="history-item">
    <div><strong>#${item.id} · ${item.nombre_caso}</strong><br>
    <span>${item.escenario} · ${item.fecha} · ${item.estado}</span></div>
    <button class="smallbtn" data-load="${item.id}">Recuperar</button>
   </div>`).join("");
 }catch(e){$("historyList").textContent=e.message}
}
async function recoverSimulation(id){
 try{
  const data=await api(`api.php?action=get&id=${encodeURIComponent(id)}`);
  const s=data.simulation;
  currentCase=s.caso;
  openCase(s.caso);
  $("scenario").value=s.escenario;
  const p=s.parametros||{};
  for(const [key,value] of Object.entries(p))if($(key))$(key).value=value;
  $("output").classList.remove("hidden");
  const savedResult=s.valor;
  if(savedResult){
   const summary=Array.isArray(savedResult.summary)?savedResult.summary:[["Resultado recuperado","Registro #"+id]];
   const reconstructed={
    summary,
    table:savedResult.table||[],
    points:savedResult.points||[],
    secondPoints:savedResult.secondPoints||null,
    errorPoints:savedResult.errorPoints||[],
    interpretation:s.interpretacion||"Experimento recuperado desde la base de datos.",
    methods:s.methods||[]
   };
   renderOutput(reconstructed);
   $("interpretation").textContent=(s.interpretacion||"")+
    " · Registro recuperado desde MySQL. Las entradas originales se han restaurado.";
   showStatus("Experimento histórico recuperado. Se muestran los resultados almacenados.");
   lastPayload=null;$("saveButton").disabled=true;
  }
 }catch(e){alert(e.message)}
}

document.querySelectorAll("[data-case]").forEach(b=>b.addEventListener("click",()=>openCase(b.dataset.case)));
document.querySelectorAll("[data-open-case]").forEach(b=>b.addEventListener("click",()=>openCase(b.dataset.openCase)));
document.querySelectorAll("[data-view]").forEach(b=>b.addEventListener("click",()=>{
 if(b.dataset.view==="history"){showView("history");loadHistory()}else showView("home");
}));
$("backHome").addEventListener("click",()=>showView("home"));
$("runButton").addEventListener("click",executeSimulation);
$("saveButton").addEventListener("click",saveSimulation);
$("refreshHistory").addEventListener("click",loadHistory);
$("historyList").addEventListener("click",e=>{
 const b=e.target.closest("[data-load]");
 if(b)recoverSimulation(b.dataset.load);
});
$("scenario").addEventListener("change",()=>{});
</script>
</body>
</html>
La base de datos es igual, pero por siacaso te lo mando, talvez lo olvidaste:
CREATE DATABASE IF NOT EXISTS simtele_risk
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE simtele_risk;

CREATE TABLE IF NOT EXISTS caso_estudio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(30) NOT NULL UNIQUE,
    nombre VARCHAR(120) NOT NULL,
    modelo_version VARCHAR(30) NOT NULL DEFAULT '2.0'
);

CREATE TABLE IF NOT EXISTS escenario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    caso_id INT NOT NULL,
    tipo ENUM('NORMAL', 'ESTRES', 'MAL_CONDICIONADO') NOT NULL,
    descripcion TEXT,
    parametros_json JSON NOT NULL,
    fuente_datos VARCHAR(255) NOT NULL DEFAULT 'Datos sintéticos educativos',
    UNIQUE KEY uq_caso_escenario (caso_id, tipo),
    CONSTRAINT fk_escenario_caso
        FOREIGN KEY (caso_id) REFERENCES caso_estudio(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS simulacion (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    escenario_id INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    usuario_equipo VARCHAR(100) DEFAULT 'Equipo de desarrollo',
    estado ENUM('COMPLETADA', 'ERROR') NOT NULL DEFAULT 'COMPLETADA',
    parametros_json JSON NOT NULL,
    entrada_json JSON NOT NULL,
    CONSTRAINT fk_simulacion_escenario
        FOREIGN KEY (escenario_id) REFERENCES escenario(id)
        ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS ejecucion_metodo (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    simulacion_id BIGINT NOT NULL,
    metodo VARCHAR(80) NOT NULL,
    tolerancia DOUBLE DEFAULT NULL,
    paso DOUBLE DEFAULT NULL,
    max_iter INT DEFAULT NULL,
    convergio TINYINT(1) DEFAULT NULL,
    tiempo_ms DOUBLE DEFAULT NULL,
    resultado_json JSON NOT NULL,
    CONSTRAINT fk_ejecucion_simulacion
        FOREIGN KEY (simulacion_id) REFERENCES simulacion(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS iteracion_resultado (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ejecucion_id BIGINT NOT NULL,
    numero INT NOT NULL,
    aproximacion_json JSON NOT NULL,
    residual DOUBLE DEFAULT NULL,
    error_abs DOUBLE DEFAULT NULL,
    error_rel DOUBLE DEFAULT NULL,
    CONSTRAINT fk_iteracion_ejecucion
        FOREIGN KEY (ejecucion_id) REFERENCES ejecucion_metodo(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS resultado_resumen (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    simulacion_id BIGINT NOT NULL UNIQUE,
    referencia_json JSON DEFAULT NULL,
    valor_json JSON NOT NULL,
    metrica_error_json JSON NOT NULL,
    interpretacion TEXT,
    CONSTRAINT fk_resumen_simulacion
        FOREIGN KEY (simulacion_id) REFERENCES simulacion(id)
        ON DELETE CASCADE
);

INSERT INTO caso_estudio (codigo, nombre) VALUES
('DETENCION', 'Detención de emergencia de cabinas'),
('DETERIORO', 'Deterioro mecánico y mantenimiento'),
('OSCILACIONES', 'Oscilaciones por viento'),
('SENSORES', 'Reconstrucción de señales de sensores')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO escenario (caso_id, tipo, descripcion, parametros_json)
SELECT id, 'NORMAL', 'Parámetros nominales de referencia', JSON_OBJECT()
FROM caso_estudio
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

INSERT INTO escenario (caso_id, tipo, descripcion, parametros_json)
SELECT id, 'ESTRES', 'Condiciones más exigentes y perturbaciones mayores', JSON_OBJECT()
FROM caso_estudio
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

INSERT INTO escenario (caso_id, tipo, descripcion, parametros_json) SELECT id, 'MAL_CONDICIONADO', 'Subexperimento numéricamente sensible; no representa necesariamente peligro físico', JSON_OBJECT() FROM caso_estudio ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion); No falla la base asi que esta bien, revisa el documento nuevamente para ver que pide en la semana 2. Ahora una correcciones, deberia poder borrarse lo que se guarda, no siempre conservarse, eso cambialo. Ademas de que hubo unos errores en el caso uno cuanto puse valores 0.5, no se que dio creo que algo no cuadraba, talvez podrias solucionarlo, tal vez no guardanlo sino dandole un error mas bonito y no un error 555 por ejemplo, eso y lo que debes agregar mas. Ademas al final indicame esto, me diste que debo colocar en el informe, pero acaso no era de colocar capturas o algo asi, o esta bien lo que me diste y no hay que agregar nada, eso mas indicame. Dame codigo completo para copiar y pegar de lo que se modifique. "No me salgas con, hay dos cosas que modificar antes de completar la semana 2", si se debe modificar esas dos cosas, pero no por eso vas a frenar la semana dos, soluciona todo de una, esas dos cosas que modificar modificalas y luego completa la semana dos, no quiero por partes, de una vez todo lo de la semana dos. Codigo completo