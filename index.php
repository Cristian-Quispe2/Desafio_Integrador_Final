
<?php
// SIMTELE-RISK - Aplicación final de Métodos Numéricos
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIMTELE-RISK | Plataforma de análisis numérico</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root{
 --bg:#f5f7fb;--surface:#fff;--ink:#172338;--muted:#69778b;
 --line:#e5eaf1;--accent:#365edc;--accent-soft:#edf2ff;
 --green:#16845b;--green-soft:#eaf7f0;--red:#c33d4b;
 --red-soft:#fff0f1;--amber:#a96b12;--amber-soft:#fff7e8;
 --shadow:0 8px 28px rgba(26,42,72,.045);
}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:Inter,Segoe UI,Arial,sans-serif}
button,input,select{font:inherit}
button{cursor:pointer}
.topbar{
 background:var(--surface);border-bottom:1px solid var(--line);
 min-height:68px;padding:14px 4.5%;display:flex;
 justify-content:space-between;align-items:center;gap:16px
}
.brand{font-size:21px;font-weight:850;letter-spacing:.4px}
.brand span{color:var(--accent)}
.topnote{font-size:12px;color:var(--muted);text-align:right}
.layout{
 max-width:1580px;margin:26px auto;padding:0 22px;
 display:grid;grid-template-columns:235px minmax(0,1fr);gap:20px
}
.sidebar,.panel,.module-card{
 background:var(--surface);border:1px solid var(--line);
 border-radius:13px;box-shadow:var(--shadow)
}
.sidebar{padding:15px;height:max-content;position:sticky;top:14px}
.side-title{
 font-size:9px;color:var(--muted);font-weight:850;
 letter-spacing:1.1px;margin:9px 9px 10px
}
.navbtn{
 display:block;width:100%;text-align:left;padding:10px 11px;
 border:0;background:transparent;border-radius:8px;
 color:#46546a;margin:3px 0;font-size:12px
}
.navbtn:hover,.navbtn.active{background:var(--accent-soft);color:var(--accent);font-weight:750}
.content{min-width:0}
.page-head{margin:2px 0 18px}
.page-head h1{font-size:25px;margin:0 0 7px;letter-spacing:-.4px}
.page-head p{color:var(--muted);font-size:12px;line-height:1.7;margin:0;max-width:850px}
.notice{
 border:1px solid #dfe7fa;background:#f3f6ff;color:#40547d;
 border-radius:10px;padding:12px 14px;font-size:11px;
 line-height:1.7;margin-bottom:16px
}
.notice.warning{border-color:#f1dfb9;background:var(--amber-soft);color:#75511c}
.grid-cases{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px;margin-bottom:16px}
.module-card{
 padding:18px;text-align:left;color:var(--ink);transition:.15s;
 border-radius:12px
}
.module-card:hover{border-color:#aabcf1;transform:translateY(-2px)}
.module-card .num{font-size:9px;color:var(--accent);font-weight:850;letter-spacing:1px}
.module-card h3{margin:9px 0 6px;font-size:15px}
.module-card p{font-size:11px;color:var(--muted);line-height:1.6;margin:0}
.panel{padding:18px;margin-bottom:14px;min-width:0}
.panel h2{font-size:14px;margin:0 0 13px}
.panel h3{font-size:12px;margin:0 0 9px}
.panel-subtitle{font-size:11px;color:var(--muted);line-height:1.6;margin:-5px 0 12px}
.row{display:flex;gap:11px;align-items:end;flex-wrap:wrap}
.field{display:flex;flex-direction:column;gap:6px;min-width:145px;flex:1}
.field label{font-size:9px;color:var(--muted);font-weight:800;letter-spacing:.25px}
.field input,.field select{
 width:100%;border:1px solid var(--line);border-radius:8px;
 padding:10px;background:#fff;color:var(--ink);outline:none;font-size:12px
}
.field input:focus,.field select:focus{border-color:var(--accent);box-shadow:0 0 0 3px #365edc13}
.primary,.secondary,.danger{
 border:0;border-radius:8px;padding:10px 14px;
 font-weight:750;font-size:11px;transition:.12s
}
.primary{background:var(--accent);color:#fff}
.primary:hover{background:#294fc7}
.secondary{background:#edf0f5;color:#354255}
.secondary:hover{background:#e2e7ef}
.danger{background:var(--red-soft);color:var(--red)}
.actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px}
.stat{border:1px solid var(--line);border-radius:10px;padding:11px;min-width:0}
.stat small{display:block;color:var(--muted);font-size:9px;margin-bottom:7px}
.stat strong{font-size:15px;overflow-wrap:anywhere}
.stat .unit{font-size:10px;color:var(--muted);font-weight:500}
.charts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.chartbox{height:270px;position:relative}
table{width:100%;border-collapse:collapse;font-size:10px}
th,td{padding:9px 8px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
th{color:var(--muted);font-size:9px;text-transform:uppercase;letter-spacing:.35px;background:#fafbfe}
td{color:#3e4b5f}
.tablewrap{overflow-x:auto;border:1px solid var(--line);border-radius:8px}
.result-text{font-size:11px;line-height:1.75;color:#475467}
.status{padding:10px 12px;border-radius:8px;background:var(--green-soft);color:var(--green);font-size:11px;margin-top:12px;display:none;line-height:1.6}
.status.error{background:var(--red-soft);color:var(--red)}
.history-item{border-bottom:1px solid var(--line);padding:12px 0;display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:11px}
.history-item:last-child{border-bottom:0}
.history-actions{display:flex;gap:6px;flex-wrap:wrap}
.smallbtn{border:1px solid var(--line);background:#fff;border-radius:7px;padding:7px 9px;font-size:10px;color:#344258}
.smallbtn:hover{border-color:var(--accent);color:var(--accent)}
.hidden{display:none!important}
.footer{text-align:center;color:var(--muted);font-size:10px;padding:22px}
.conclusion{border-left:3px solid var(--accent);padding:10px 13px;margin:9px 0;background:#f8faff}
.subhead{font-size:10px;font-weight:850;color:var(--muted);letter-spacing:.65px;margin:14px 0 7px}
.tag{display:inline-block;border-radius:20px;padding:4px 8px;font-size:9px;font-weight:800}
.tag.ok{background:var(--green-soft);color:var(--green)}
.tag.bad{background:var(--red-soft);color:var(--red)}
.tag.warn{background:var(--amber-soft);color:var(--amber)}
.muted{color:var(--muted)}
.help{font-size:10px;color:var(--muted);line-height:1.6;margin-top:8px}
.toolbar{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.toolbar input{max-width:280px;border:1px solid var(--line);border-radius:8px;padding:9px;font-size:11px}
.metric-note{font-size:10px;color:var(--muted);line-height:1.6;margin-top:8px}
@media(max-width:900px){
 .layout{grid-template-columns:1fr}
 .sidebar{position:static}
 .grid-cases,.charts{grid-template-columns:1fr}
 .stats{grid-template-columns:repeat(2,minmax(0,1fr))}
 .topbar{padding:14px 18px;align-items:flex-start;flex-direction:column}
 .topnote{text-align:left}
}
@media(max-width:520px){
 .layout{padding:0 12px;margin:15px auto}
 .stats{grid-template-columns:1fr 1fr}
 .panel{padding:13px}
 .page-head h1{font-size:21px}
}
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
 <button class="navbtn active" data-view="home">⌂ Panel principal</button>
 <button class="navbtn" data-view="comparison">▦ Comparación global</button>

 <div class="side-title" style="margin-top:20px">CASOS DE ESTUDIO</div>
 <button class="navbtn" data-case="DETENCION">01 · Detención</button>
 <button class="navbtn" data-case="DETERIORO">02 · Deterioro mecánico</button>
 <button class="navbtn" data-case="OSCILACIONES">03 · Oscilaciones</button>
 <button class="navbtn" data-case="SENSORES">04 · Sensores</button>

 <div class="side-title" style="margin-top:20px">REGISTROS</div>
 <button class="navbtn" data-view="history">▤ Historial de experimentos</button>
</aside>

<main class="content">

<section id="homeView">
 <div class="page-head">
  <h1>Panel de simulación</h1>
  <p>Plataforma para formular, ejecutar, comparar y verificar modelos matemáticos relacionados con un sistema hipotético de transporte por cable.</p>
 </div>

 <div class="notice">
  <strong>Alcance educativo:</strong> todos los parámetros y datos son sintéticos. SIMTELE-RISK no se conecta a equipos de control reales y no representa fallas verificadas de Mi Teleférico.
 </div>

 <div class="grid-cases">
  <button class="module-card" data-open-case="DETENCION">
   <div class="num">MÓDULO 01</div>
   <h3>Detención de emergencia</h3>
   <p>Tiempo, distancia de reacción y frenado. Métodos de raíces, integración y ecuaciones diferenciales.</p>
  </button>
  <button class="module-card" data-open-case="DETERIORO">
   <div class="num">MÓDULO 02</div>
   <h3>Deterioro mecánico y mantenimiento</h3>
   <p>Estimación del tiempo hasta un umbral, sistemas lineales y sensibilidad de parámetros.</p>
  </button>
  <button class="module-card" data-open-case="OSCILACIONES">
   <div class="num">MÓDULO 03</div>
   <h3>Oscilaciones por viento</h3>
   <p>Modelo masa-resorte-amortiguador. Runge-Kutta e integración de magnitudes acumuladas.</p>
  </button>
  <button class="module-card" data-open-case="SENSORES">
   <div class="num">MÓDULO 04</div>
   <h3>Reconstrucción de sensores</h3>
   <p>Reconstrucción de datos ocultos con Lagrange, Newton y splines cúbicos.</p>
  </button>
 </div>

 <div class="panel">
  <h2>Cobertura matemática del sistema</h2>
  <p class="result-text">
   <strong>Sistemas lineales:</strong> Jacobi, Gauss-Seidel, LU y gradiente conjugado.
   <br><strong>Interpolación:</strong> Lagrange, Newton por diferencias divididas y splines cúbicos.
   <br><strong>Raíces:</strong> bisección, Newton-Raphson y secante.
   <br><strong>Integración:</strong> trapecio compuesto, Simpson 1/3 compuesto y Romberg.
   <br><strong>EDO:</strong> Runge-Kutta de segundo orden, variante del punto medio, y Runge-Kutta clásico de cuarto orden.
   <br><strong>Teoría de errores:</strong> error absoluto, relativo, porcentual, residuo, convergencia y sensibilidad.
  </p>
 </div>

 <div class="panel">
  <h2>Escenarios experimentales</h2>
  <div class="stats">
   <div class="stat"><small>NORMAL</small><strong>Referencia</strong><div class="metric-note">Parámetros nominales sintéticos.</div></div>
   <div class="stat"><small>ESTRÉS</small><strong>Exigencia</strong><div class="metric-note">Perturbaciones y cambios de parámetros.</div></div>
   <div class="stat"><small>MAL CONDICIONADO</small><strong>Sensibilidad</strong><div class="metric-note">Prueba matemática sensible, no necesariamente un riesgo físico.</div></div>
  </div>
 </div>

 <div class="panel">
  <h2>Estado de la validación</h2>
  <p class="result-text">La validación final requiere ejecutar y guardar los tres escenarios de cada uno de los cuatro módulos. Utiliza el historial y el comparador global para comprobar las ejecuciones registradas.</p>
  <div class="actions">
   <button class="secondary" id="homeHistoryButton">Consultar historial</button>
   <button class="secondary" id="homeComparisonButton">Abrir comparación global</button>
  </div>
 </div>
</section>

<section id="caseView" class="hidden">
 <div class="page-head">
  <button class="secondary" id="backHome">← Volver al panel</button>
  <h1 id="caseTitle" style="margin-top:13px">Módulo</h1>
  <p id="caseDescription"></p>
 </div>
 <div class="notice" id="caseNotice"></div>

 <div class="panel">
  <h2>Configuración del experimento</h2>
  <div class="row">
   <div class="field">
    <label for="scenario">ESCENARIO</label>
    <select id="scenario">
     <option value="NORMAL">NORMAL</option>
     <option value="ESTRES">ESTRÉS</option>
     <option value="MAL_CONDICIONADO">MAL CONDICIONADO</option>
    </select>
   </div>
   <div class="field">
    <label for="teamName">ETIQUETA DEL EQUIPO</label>
    <input id="teamName" value="Equipo de desarrollo" maxlength="100">
   </div>
  </div>
  <div id="parameters" class="row" style="margin-top:15px"></div>
  <div class="actions">
   <button class="primary" id="runButton">Ejecutar simulación</button>
   <button class="secondary" id="saveButton" disabled>Guardar experimento</button>
   <button class="secondary hidden" id="relaunchButton">Recalcular con estos parámetros</button>
  </div>
  <div id="status" class="status"></div>
  <div class="help">Los cambios de escenario se aplican al ejecutar. La tabla de parámetros efectivos permite comprobar qué valores fueron utilizados realmente.</div>
 </div>

 <div id="output" class="hidden">
  <div class="panel">
   <h2>Indicadores principales</h2>
   <div class="stats" id="stats"></div>
  </div>

  <div class="panel">
   <h2>Parámetros efectivos del escenario</h2>
   <div class="tablewrap"><table id="effectiveTable"></table></div>
  </div>

  <div class="panel">
   <h2>Visualización de resultados</h2>
   <div class="charts">
    <div>
     <h3>Gráfico 1 · Modelo y referencia</h3>
     <div class="chartbox"><canvas id="chartMain"></canvas></div>
    </div>
    <div>
     <h3>Gráfico 2 · Error y comparación</h3>
     <div class="chartbox"><canvas id="chartError"></canvas></div>
    </div>
   </div>
  </div>

  <div class="panel">
   <h2>Comparación de métodos y errores</h2>
   <div class="tablewrap"><table id="resultsTable"></table></div>
   <div class="metric-note">El error relativo y porcentual se muestran como “No definido” cuando la referencia es cero o demasiado cercana a cero. El residuo se calcula de acuerdo con la familia del método.</div>
  </div>

  <div class="panel">
   <h2>Tabla de refinamiento numérico</h2>
   <p class="panel-subtitle">Incluye el cambio del paso, subintervalos o niveles de refinamiento, según el método aplicado.</p>
   <div class="tablewrap"><table id="refinementTable"></table></div>
  </div>

  <div class="panel">
   <h2>Iteraciones de los métodos</h2>
   <p class="panel-subtitle">La tabla presenta una muestra representativa. El registro completo se conserva en el experimento guardado.</p>
   <div class="tablewrap"><table id="iterationsTable"></table></div>
  </div>

  <div class="panel">
   <h2>Interpretación del experimento</h2>
   <div class="subhead">CONCLUSIÓN NUMÉRICA</div>
   <div id="numericConclusion" class="conclusion result-text"></div>
   <div class="subhead">CONCLUSIÓN DEL PROBLEMA</div>
   <div id="problemConclusion" class="conclusion result-text"></div>
  </div>
 </div>
</section>

<section id="comparisonView" class="hidden">
 <div class="page-head">
  <h1>Comparación global</h1>
  <p>Reúne las ejecuciones guardadas más recientes para comparar los cuatro casos y sus tres escenarios.</p>
 </div>
 <div class="panel">
  <div class="row" style="justify-content:space-between">
   <div>
    <h2>Resumen de experimentos registrados</h2>
    <p class="panel-subtitle">Se consulta la base de datos. Cada fila permite abrir el experimento almacenado.</p>
   </div>
   <button class="secondary" id="refreshComparison">Actualizar comparación</button>
  </div>
  <div id="comparisonStatus" class="result-text">Presiona “Actualizar comparación” para consultar los registros.</div>
  <div class="tablewrap"><table id="globalTable"></table></div>
 </div>
</section>

<section id="historyView" class="hidden">
 <div class="page-head">
  <h1>Historial de experimentos</h1>
  <p>Busca, abre, visualiza, recalcula y elimina simulaciones almacenadas en MySQL.</p>
 </div>
 <div class="panel">
  <div class="row" style="justify-content:space-between">
   <h2>Simulaciones guardadas</h2>
   <div class="toolbar">
    <input id="historySearch" type="search" placeholder="Buscar caso, escenario o equipo...">
    <button class="secondary" id="refreshHistory">Actualizar</button>
    <button class="danger" id="deleteAllButton">Eliminar todo</button>
   </div>
  </div>
  <div id="historyList" class="result-text">Presiona actualizar para consultar los registros.</div>
 </div>
</section>

</main>
</div>
<div class="footer">SIMTELE-RISK · Aplicación educativa · Mención Desarrollo de Software</div>

<script>
"use strict";

/* =========================================================
   CONFIGURACIÓN DE LOS CUATRO MÓDULOS
========================================================= */

const CASES={
 DETENCION:{
  title:"Detención de emergencia de cabinas",
  description:"Analiza cómo cambian el tiempo y la distancia de detención al modificar la velocidad inicial, el tiempo de reacción y la desaceleración.",
  note:"Modelo: dx/dt = v; dv/dt = −a. Durante el frenado se supone desaceleración constante. Se compara la solución analítica con RK2, RK4, métodos de raíces e integración numérica. Parámetros sintéticos con unidades del SI.",
  fields:[
   {id:"v0",label:"Velocidad inicial (m/s)",value:12,min:.1,max:40,step:.1},
   {id:"reaction",label:"Tiempo de reacción (s)",value:1.5,min:0,max:10,step:.1},
   {id:"a",label:"Desaceleración (m/s²)",value:2,min:.0001,max:10,step:.0001},
   {id:"available",label:"Distancia disponible (m)",value:70,min:.1,max:1000,step:.1},
   {id:"dt",label:"Paso temporal solicitado (s)",value:.1,min:.001,max:.5,step:.001}
  ]
 },
 DETERIORO:{
  title:"Deterioro mecánico y mantenimiento",
  description:"Estima el tiempo en el que un indicador hipotético de deterioro alcanza un umbral de inspección. También compara métodos para resolver un sistema lineal SPD.",
  note:"Modelo supuesto: D(t) = D₀ + αt + βt². Se selecciona la raíz no negativa físicamente admisible. El sistema lineal auxiliar es de tamaño 4 × 4, simétrico y definido positivo. Los datos son sintéticos.",
  fields:[
   {id:"D0",label:"Deterioro inicial",value:20,min:0,max:100,step:.1},
   {id:"alpha",label:"Coeficiente α (1/día)",value:.8,min:.000001,max:10,step:.01},
   {id:"beta",label:"Coeficiente β (1/día²)",value:.02,min:.000001,max:1,step:.001},
   {id:"threshold",label:"Umbral de inspección",value:60,min:.1,max:200,step:.1},
   {id:"days",label:"Horizonte de análisis (días)",value:50,min:1,max:500,step:1}
  ]
 },
 OSCILACIONES:{
  title:"Oscilaciones por viento",
  description:"Estudia la respuesta de un modelo masa-resorte-amortiguador y compara RK2 y RK4 con una solución analítica subamortiguada.",
  note:"Modelo de vibración libre: m·x'' + c·x' + k·x = 0, equivalente a F(t) = 0. Se integra además x²(t), una magnitud acumulada. La variante RK2 utilizada es el método del punto medio explícito.",
  fields:[
   {id:"mass",label:"Masa m (kg)",value:1000,min:10,max:100000,step:10},
   {id:"damping",label:"Amortiguamiento c (N·s/m)",value:200,min:0,max:10000,step:10},
   {id:"stiffness",label:"Rigidez k (N/m)",value:10000,min:10,max:1000000,step:10},
   {id:"x0",label:"Desplazamiento inicial (m)",value:.1,min:.001,max:5,step:.01},
   {id:"duration",label:"Tiempo de simulación (s)",value:10,min:1,max:60,step:1},
   {id:"dt",label:"Paso temporal (s)",value:.05,min:.005,max:.5,step:.005}
  ]
 },
 SENSORES:{
  title:"Reconstrucción de señales de sensores",
  description:"Oculta un registro de una señal sintética conocida y compara su reconstrucción mediante Lagrange, Newton por diferencias divididas y splines cúbicos naturales.",
  note:"Las señales de referencia disponibles son y(t) = sin(t) e y(t) = e^(−t). Un dato de prueba se excluye del conjunto de interpolación para calcular el error real de reconstrucción.",
  fields:[
   {id:"signal",label:"Función de prueba",type:"select",value:"sin",options:[
    {value:"sin",label:"y(t) = sin(t)"},
    {value:"exp",label:"y(t) = e^(−t)"}
   ]},
   {id:"noise",label:"Amplitud del ruido",value:0,min:0,max:.5,step:.01},
   {id:"nodes",label:"Cantidad de nodos",value:6,min:4,max:12,step:1},
   {id:"end",label:"Extremo del intervalo",value:6.28,min:3.2,max:12,step:.1}
  ]
 }
};

let currentCase="DETENCION";
let lastPayload=null;
let recoveredParameters=null;
let chartMain=null,chartError=null;
let historyCache=[];
const $=id=>document.getElementById(id);

const fmt=(value,digits=7)=>{
 const n=Number(value);
 return Number.isFinite(n)?n.toFixed(digits):"No definido";
};
const esc=value=>String(value??"").replace(/[&<>"']/g,c=>({
 "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"
}[c]));
const finite=value=>Number.isFinite(Number(value));
const norm=a=>Math.sqrt(a.reduce((s,v)=>s+v*v,0));
const dot=(a,b)=>a.reduce((s,v,i)=>s+v*b[i],0);
const clone=value=>JSON.parse(JSON.stringify(value));

function showStatus(message,error=false){
 const el=$("status");
 el.textContent=message;
 el.style.display="block";
 el.className=error?"status error":"status";
}
function showView(name){
 ["home","case","comparison","history"].forEach(v=>{
  $(v+"View").classList.toggle("hidden",v!==name);
 });
 document.querySelectorAll(".navbtn").forEach(b=>b.classList.remove("active"));
 const nav=document.querySelector(`[data-view="${name}"]`);
 if(nav)nav.classList.add("active");
 if(name==="history")loadHistory();
 if(name==="comparison")loadGlobalComparison();
}
function openCase(code,parameters=null){
 currentCase=code;
 const c=CASES[code];
 if(!c)throw new Error("El módulo solicitado no existe.");
 $("caseTitle").textContent=c.title;
 $("caseDescription").textContent=c.description;
 $("caseNotice").textContent=c.note;
 $("parameters").innerHTML=c.fields.map(f=>{
  let control="";
  if(f.type==="select"){
   control=`<select id="${f.id}">${f.options.map(o=>
    `<option value="${esc(o.value)}">${esc(o.label)}</option>`).join("")}</select>`;
  }else{
   control=`<input id="${f.id}" type="number" value="${f.value}" min="${f.min}" max="${f.max}" step="${f.step}" required>`;
  }
  return `<div class="field"><label for="${f.id}">${esc(f.label)}</label>${control}</div>`;
 }).join("");
 if(parameters){
  for(const [key,value] of Object.entries(parameters)){
   const el=$(key);
   if(el)el.value=value;
  }
 }
 $("output").classList.add("hidden");
 $("saveButton").disabled=true;
 $("relaunchButton").classList.add("hidden");
 $("status").style.display="none";
 lastPayload=null;
 recoveredParameters=parameters?clone(parameters):null;
 showView("case");
}
function readParameters(){
 const p={};
 for(const f of CASES[currentCase].fields){
  const el=$(f.id);
  if(f.type==="select"){
   p[f.id]=el.value;
   continue;
  }
  if(el.value.trim()==="")throw new Error(`Completa el parámetro: ${f.label}.`);
  const v=Number(el.value);
  if(!Number.isFinite(v)||v<f.min||v>f.max)
   throw new Error(`${f.label}: introduce un valor entre ${f.min} y ${f.max}.`);
  p[f.id]=v;
 }
 return p;
}
function errorMetrics(approximation,reference){
 const absolute=Math.abs(approximation-reference);
 if(Math.abs(reference)<=1e-14){
  return {absolute,relative:null,percentage:null};
 }
 const relative=absolute/Math.abs(reference);
 return {absolute,relative,percentage:relative*100};
}
function vectorMetrics(approximation,reference){
 const difference=approximation.map((v,i)=>v-reference[i]);
 const absolute=norm(difference);
 const referenceNorm=norm(reference);
 const relative=referenceNorm<=1e-14?null:absolute/referenceNorm;
 return {absolute,relative,percentage:relative===null?null:relative*100};
}
function residualVector(A,x,b){
 return norm(A.map((row,i)=>dot(row,x)-b[i]));
}
function timed(fn){
 const start=performance.now();
 const value=fn();
 return {value,timeMs:performance.now()-start};
}
function methodRecord(name,iterations,options={}){
 return {
  name,
  tolerance:options.tolerance??1e-9,
  step:options.step??null,
  maxIterations:options.maxIterations??iterations.length,
  converged:options.converged??false,
  timeMs:options.timeMs??0,
  iterations
 };
}
function iterationRow(number,approximation,residual=null,absoluteError=null,relativeError=null,extra={}){
 return {number,approximation,residual,absoluteError,relativeError,...extra};
}
function sampled(rows,max=12){
 if(!rows||rows.length<=max)return rows||[];
 const output=[];
 const step=Math.ceil(rows.length/max);
 for(let i=0;i<rows.length;i+=step)output.push(rows[i]);
 if(output[output.length-1]!==rows[rows.length-1])output.push(rows[rows.length-1]);
 return output;
}

/* =========================================================
   MÉTODOS DE INTEGRACIÓN
========================================================= */

function integrateTrap(f,a,b,n){
 n=Math.max(1,Math.floor(n));
 const h=(b-a)/n;
 let sum=(f(a)+f(b))/2;
 for(let i=1;i<n;i++)sum+=f(a+i*h);
 return sum*h;
}
function integrateSimpson(f,a,b,n){
 n=Math.max(2,Math.floor(n));
 if(n%2!==0)n++;
 const h=(b-a)/n;
 let sum=f(a)+f(b);
 for(let i=1;i<n;i++)sum+=(i%2===0?2:4)*f(a+i*h);
 return sum*h/3;
}
function integrateRomberg(f,a,b,levels=7){
 const R=Array.from({length:levels},()=>Array(levels).fill(null));
 for(let k=0;k<levels;k++){
  R[k][0]=integrateTrap(f,a,b,2**k);
  for(let j=1;j<=k;j++){
   R[k][j]=R[k][j-1]+(R[k][j-1]-R[k-1][j-1])/(4**j-1);
  }
 }
 return {value:R[levels-1][levels-1],table:R};
}
function integrationRefinement(f,a,b,reference){
 const rows=[];
 const counts=[8,16,32,64,128];
 for(const n of counts){
  const trap=integrateTrap(f,a,b,n);
  const simpson=integrateSimpson(f,a,b,n);
  rows.push({
   subintervalos:n,paso:fmt((b-a)/n,8),
   metodo:"Trapecio compuesto",aproximacion:trap,
   error_absoluto:Math.abs(trap-reference)
  });
  rows.push({
   subintervalos:n,paso:fmt((b-a)/n,8),
   metodo:"Simpson 1/3 compuesto",aproximacion:simpson,
   error_absoluto:Math.abs(simpson-reference)
  });
 }
 const rom=integrateRomberg(f,a,b,7);
 rom.table.forEach((row,i)=>{
  if(row[i]!==null){
   rows.push({
    subintervalos:2**i,paso:fmt((b-a)/(2**i),8),
    metodo:"Romberg nivel "+(i+1),
    aproximacion:row[i],
    error_absoluto:Math.abs(row[i]-reference)
   });
  }
 });
 return rows;
}
function integrationMethods(f,a,b,reference){
 const rows=[];
 const methods=[];
 const counts=[8,16,32,64,128];

 for(const [name,fn] of [
  ["Trapecio compuesto",integrateTrap],
  ["Simpson 1/3 compuesto",integrateSimpson]
 ]){
  const measured=timed(()=>counts.map(n=>({
   n,value:fn(f,a,b,n),step:(b-a)/(name.startsWith("Simpson")&&n%2?n+1:n)
  })));
  const last=measured.value[measured.value.length-1];
  const err=errorMetrics(last.value,reference);
  const iterations=measured.value.map((r,i)=>iterationRow(
   i+1,r.value,Math.abs(r.value-reference),
   Math.abs(r.value-reference),
   err.relative,
   {subintervals:r.n,step:r.step}
  ));
  methods.push(methodRecord(name,iterations,{
   converged:true,timeMs:measured.timeMs,
   step:last.step,maxIterations:last.n
  }));
  rows.push({
   method:name,approximation:last.value,reference,
   absoluteError:Math.abs(last.value-reference),
   relativeError:errorMetrics(last.value,reference).relative,
   percentageError:errorMetrics(last.value,reference).percentage,
   residual:null,iterations:last.n,converged:true
  });
 }

 const romMeasured=timed(()=>integrateRomberg(f,a,b,7));
 const rom=romMeasured.value;
 const romIterations=[];
 for(let i=0;i<rom.table.length;i++){
  if(rom.table[i][i]!==null){
   romIterations.push(iterationRow(
    i+1,rom.table[i][i],Math.abs(rom.table[i][i]-reference),
    Math.abs(rom.table[i][i]-reference),
    errorMetrics(rom.table[i][i],reference).relative,
    {subintervals:2**i,step:(b-a)/(2**i)}
   ));
  }
 }
 methods.push(methodRecord("Romberg",romIterations,{
  converged:true,timeMs:romMeasured.timeMs,
  maxIterations:7
 }));
 const er=errorMetrics(rom.value,reference);
 rows.push({
  method:"Romberg",approximation:rom.value,reference,
  absoluteError:er.absolute,relativeError:er.relative,
  percentageError:er.percentage,residual:null,
  iterations:7,converged:true
 });
 return {methods,rows,rombergTable:rom.table};
}

/* =========================================================
   MÉTODOS DE RAÍCES
========================================================= */

function bisection(f,left,right,tol=1e-9,max=200){
 let a=left,b=right,fa=f(a),fb=f(b);
 const rows=[];
 if(!Number.isFinite(fa)||!Number.isFinite(fb))
  return {value:null,iterations:rows,converged:false,message:"La función no es finita en los extremos."};
 if(Math.abs(fa)<=tol)return {value:a,iterations:rows,converged:true};
 if(Math.abs(fb)<=tol)return {value:b,iterations:rows,converged:true};
 if(fa*fb>0)
  return {value:null,iterations:rows,converged:false,message:"El intervalo no presenta cambio de signo; bisección no puede garantizar una raíz."};

 let mid=(a+b)/2;
 for(let i=1;i<=max;i++){
  mid=(a+b)/2;
  const fm=f(mid);
  const halfWidth=(b-a)/2;
  rows.push(iterationRow(i,mid,Math.abs(fm),halfWidth,null,{interval:[a,b]}));
  if(Math.abs(fm)<=tol||halfWidth<=tol)
   return {value:mid,iterations:rows,converged:true};
  if(fa*fm<0){b=mid;fb=fm}else{a=mid;fa=fm}
 }
 return {value:mid,iterations:rows,converged:false,message:"Se alcanzó el máximo de iteraciones."};
}
function newton(f,df,x,tol=1e-9,max=200){
 const rows=[];
 for(let i=1;i<=max;i++){
  const fx=f(x),derivative=df(x);
  if(!Number.isFinite(derivative)||Math.abs(derivative)<1e-14)
   return {value:x,iterations:rows,converged:false,message:"Derivada demasiado pequeña; se detuvo para evitar una división inestable."};
  const next=x-fx/derivative;
  if(!Number.isFinite(next))
   return {value:x,iterations:rows,converged:false,message:"La aproximación dejó de ser finita."};
  const residual=Math.abs(f(next));
  const step=Math.abs(next-x);
  rows.push(iterationRow(i,next,residual,step,
   Math.abs(next)>1e-14?step/Math.abs(next):null));
  x=next;
  if(residual<=tol)return {value:x,iterations:rows,converged:true};
 }
 return {value:x,iterations:rows,converged:false,message:"Se alcanzó el máximo de iteraciones sin satisfacer la tolerancia residual."};
}
function secant(f,x0,x1,tol=1e-9,max=200){
 const rows=[];
 for(let i=1;i<=max;i++){
  const f0=f(x0),f1=f(x1),den=f1-f0;
  if(!Number.isFinite(den)||Math.abs(den)<1e-14)
   return {value:x1,iterations:rows,converged:false,message:"Denominador demasiado pequeño en la secante."};
  const x2=x1-f1*(x1-x0)/den;
  if(!Number.isFinite(x2))
   return {value:x1,iterations:rows,converged:false,message:"La aproximación dejó de ser finita."};
  const residual=Math.abs(f(x2));
  const step=Math.abs(x2-x1);
  rows.push(iterationRow(i,x2,residual,step,
   Math.abs(x2)>1e-14?step/Math.abs(x2):null));
  if(residual<=tol)return {value:x2,iterations:rows,converged:true};
  x0=x1;x1=x2;
 }
 return {value:x1,iterations:rows,converged:false,message:"Se alcanzó el máximo de iteraciones."};
}
function rootMethods(f,df,a,b,initial){
 const bisectionTime=timed(()=>bisection(f,a,b));
 const newtonTime=timed(()=>newton(f,df,initial));
 const secantTime=timed(()=>secant(f,a,b));
 const data=[
  ["Bisección",bisectionTime],
  ["Newton-Raphson",newtonTime],
  ["Secante",secantTime]
 ];
 const methods=data.map(([name,r])=>methodRecord(name,r.value.iterations,{
  converged:r.value.converged,timeMs:r.timeMs,
  tolerance:1e-9,maxIterations:200
 }));
 return {data,methods};
}

/* =========================================================
   SISTEMAS LINEALES
========================================================= */

function solveLU(A,b){
 const n=b.length;
 const M=A.map((row,i)=>row.slice().concat(b[i]));
 for(let k=0;k<n;k++){
  let pivot=k;
  for(let i=k+1;i<n;i++){
   if(Math.abs(M[i][k])>Math.abs(M[pivot][k]))pivot=i;
  }
  if(Math.abs(M[pivot][k])<1e-14)
   throw new Error("El sistema es singular o tiene un pivote numéricamente nulo.");
  [M[k],M[pivot]]=[M[pivot],M[k]];
  for(let i=k+1;i<n;i++){
   const factor=M[i][k]/M[k][k];
   for(let j=k;j<=n;j++)M[i][j]-=factor*M[k][j];
  }
 }
 const x=Array(n).fill(0);
 for(let i=n-1;i>=0;i--){
  let sum=M[i][n];
  for(let j=i+1;j<n;j++)sum-=M[i][j]*x[j];
  x[i]=sum/M[i][i];
 }
 return {x,residual:residualVector(A,x,b)};
}
function jacobi(A,b,tol=1e-9,max=5000){
 const n=b.length;
 let x=Array(n).fill(0);
 const rows=[];
 for(let k=1;k<=max;k++){
  const next=Array(n).fill(0);
  for(let i=0;i<n;i++){
   if(Math.abs(A[i][i])<1e-14)throw new Error("Diagonal nula en Jacobi.");
   let sum=b[i];
   for(let j=0;j<n;j++)if(i!==j)sum-=A[i][j]*x[j];
   next[i]=sum/A[i][i];
  }
  const difference=norm(next.map((v,i)=>v-x[i]));
  const res=residualVector(A,next,b);
  rows.push(iterationRow(k,next.slice(),res,difference,null));
  x=next;
  if(res<=tol)return {x,iterations:rows,converged:true,residual:res};
 }
 return {x,iterations:rows,converged:false,residual:residualVector(A,x,b)};
}
function gaussSeidel(A,b,tol=1e-9,max=5000){
 const n=b.length;
 let x=Array(n).fill(0);
 const rows=[];
 for(let k=1;k<=max;k++){
  const old=x.slice();
  for(let i=0;i<n;i++){
   if(Math.abs(A[i][i])<1e-14)throw new Error("Diagonal nula en Gauss-Seidel.");
   let sum=b[i];
   for(let j=0;j<n;j++)if(i!==j)sum-=A[i][j]*x[j];
   x[i]=sum/A[i][i];
  }
  const difference=norm(x.map((v,i)=>v-old[i]));
  const res=residualVector(A,x,b);
  rows.push(iterationRow(k,x.slice(),res,difference,null));
  if(res<=tol)return {x,iterations:rows,converged:true,residual:res};
 }
 return {x,iterations:rows,converged:false,residual:residualVector(A,x,b)};
}
function conjugateGradient(A,b,tol=1e-9,max=5000){
 const n=b.length;
 const multiply=v=>A.map(row=>dot(row,v));
 let x=Array(n).fill(0);
 let r=b.slice(),p=r.slice();
 let rr=dot(r,r);
 const rows=[];
 for(let k=1;k<=max;k++){
  const Ap=multiply(p);
  const denominator=dot(p,Ap);
  if(denominator<=0||!Number.isFinite(denominator))
   throw new Error("Gradiente conjugado estándar requiere una matriz simétrica definida positiva.");
  const alpha=rr/denominator;
  x=x.map((v,i)=>v+alpha*p[i]);
  const nextR=r.map((v,i)=>v-alpha*Ap[i]);
  const nextRR=dot(nextR,nextR);
  const res=residualVector(A,x,b);
  rows.push(iterationRow(k,x.slice(),res,Math.sqrt(nextRR),null));
  if(res<=tol)return {x,iterations:rows,converged:true,residual:res};
  const beta=nextRR/rr;
  p=nextR.map((v,i)=>v+beta*p[i]);
  r=nextR;rr=nextRR;
 }
 return {x,iterations:rows,converged:false,residual:residualVector(A,x,b)};
}
function conditionNumberSymmetric(A){
 const M=A.map(r=>r.slice());
 const n=M.length;
 for(let iter=0;iter<100*n*n;iter++){
  let p=0,q=1,max=0;
  for(let i=0;i<n;i++)for(let j=i+1;j<n;j++){
   if(Math.abs(M[i][j])>max){max=Math.abs(M[i][j]);p=i;q=j}
  }
  if(max<1e-13)break;
  const angle=.5*Math.atan2(2*M[p][q],M[q][q]-M[p][p]);
  const c=Math.cos(angle),s=Math.sin(angle);
  const app=c*c*M[p][p]-2*s*c*M[p][q]+s*s*M[q][q];
  const aqq=s*s*M[p][p]+2*s*c*M[p][q]+c*c*M[q][q];
  for(let k=0;k<n;k++){
   if(k!==p&&k!==q){
    const mkp=M[k][p],mkq=M[k][q];
    M[k][p]=M[p][k]=c*mkp-s*mkq;
    M[k][q]=M[q][k]=s*mkp+c*mkq;
   }
  }
  M[p][p]=app;M[q][q]=aqq;M[p][q]=M[q][p]=0;
 }
 const eigenvalues=M.map((r,i)=>r[i]);
 const abs=eigenvalues.map(Math.abs);
 const min=Math.min(...abs),max=Math.max(...abs);
 return {eigenvalues,condition:min>0?max/min:Infinity,minEigenvalue:min,maxEigenvalue:max};
}
function runLinearSystem(scenario){
 const A=scenario==="MAL_CONDICIONADO"
  ?[
   [1,.9999,0,0],
   [.9999,1,0,0],
   [0,0,.0001,0],
   [0,0,0,1]
  ]
  :[
   [10,2,1,0],
   [2,9,1,1],
   [1,1,8,2],
   [0,1,2,7]
  ];
 const exact=[1,2,3,4];
 const b=A.map(row=>dot(row,exact));
 const condition=conditionNumberSymmetric(A);
 const runs=[];
 const methodDefinitions=[
  ["Jacobi",()=>jacobi(A,b)],
  ["Gauss-Seidel",()=>gaussSeidel(A,b)],
  ["LU con pivoteo parcial",()=>solveLU(A,b)],
  ["Gradiente conjugado",()=>conjugateGradient(A,b)]
 ];
 const methods=[];
 for(const [name,fn] of methodDefinitions){
  const measured=timed(fn);
  const r=measured.value;
  const vector=r.x;
  const err=vectorMetrics(vector,exact);
  const res=residualVector(A,vector,b);
  const iterations=r.iterations||[];
  const converged=r.converged??true;
  methods.push(methodRecord(name,iterations,{
   converged,timeMs:measured.timeMs,
   maxIterations:iterations.length||1,
   tolerance:1e-9
  }));
  runs.push({
   method:name,
   solution:vector.map(v=>fmt(v,9)).join(", "),
   absoluteError:err.absolute,
   relativeError:err.relative,
   percentageError:err.percentage,
   residual:res,
   iterations:iterations.length||1,
   converged
  });
 }
 return {A,b,exact,condition,methods,runs};
}

/* =========================================================
   RUNGE-KUTTA 2 Y 4
========================================================= */

function rungeKutta(derivative,y0,tEnd,h,order,maxSteps=12000){
 const steps=Math.ceil(tEnd/h);
 if(steps>maxSteps)
  throw new Error(`El paso elegido requiere ${steps} pasos. Aumenta el paso temporal para no superar ${maxSteps} pasos.`);
 const rows=[{t:0,y:y0.slice()}];
 let t=0,y=y0.slice();
 for(let z=0;z<steps;z++){
  const step=Math.min(h,tEnd-t);
  const k1=derivative(t,y);
  let next;
  if(order===2){
   // Runge-Kutta explícito de segundo orden: punto medio.
   const mid=y.map((v,i)=>v+step*k1[i]/2);
   const k2=derivative(t+step/2,mid);
   next=y.map((v,i)=>v+step*k2[i]);
  }else{
   // Runge-Kutta clásico de cuarto orden.
   const y2=y.map((v,i)=>v+step*k1[i]/2);
   const k2=derivative(t+step/2,y2);
   const y3=y.map((v,i)=>v+step*k2[i]/2);
   const k3=derivative(t+step/2,y3);
   const y4=y.map((v,i)=>v+step*k3[i]);
   const k4=derivative(t+step,y4);
   next=y.map((v,i)=>v+step*(k1[i]+2*k2[i]+2*k3[i]+k4[i])/6);
  }
  t+=step;y=next;
  if(!y.every(Number.isFinite))
   throw new Error("La integración produjo valores no finitos. Revisa los parámetros o el paso.");
  rows.push({t,y:y.slice()});
 }
 return rows;
}
function interpolateRows(rows,t){
 if(t<=rows[0].t)return rows[0].y;
 if(t>=rows[rows.length-1].t)return rows[rows.length-1].y;
 let i=1;
 while(i<rows.length&&rows[i].t<t)i++;
 const a=rows[i-1],b=rows[i];
 const q=(t-a.t)/(b.t-a.t);
 return a.y.map((v,j)=>v+q*(b.y[j]-v));
}

/* =========================================================
   MÓDULO 1: DETENCIÓN
========================================================= */


function runDetencion(p,scenario){
 let {v0,reaction,a,available,dt}=p;
 const original={v0,reaction,a,available,dt};
 let sensitivityDescription="";

 if(scenario==="ESTRES"){
  v0*=1.5;
  reaction*=1.3;
  a*=.75;
  sensitivityDescription="Escenario de estrés: la velocidad aumenta 50 %, el tiempo de reacción 30 % y la desaceleración disminuye 25 %.";
 }

 if(scenario==="MAL_CONDICIONADO"){
  // Se reduce la desaceleración a la mitad.
  // Esto permite observar un aumento controlado de la distancia de frenado.
  a=Math.max(.0001,a*.5);
  sensitivityDescription="Escenario de sensibilidad: la desaceleración se reduce 50 %. Esto aumenta el tiempo y la distancia de frenado. Es una perturbación del modelo físico, no una demostración formal de mal condicionamiento.";
 }

 const stoppingTime=v0/a;
 const reactionDistance=v0*reaction;
 const brakingExact=v0*v0/(2*a);
 const totalDistance=reactionDistance+brakingExact;

 const effectiveStep=Math.max(dt,stoppingTime/1200);
 const derivative=(t,y)=>[y[1],-a];

 const rk2Measured=timed(()=>rungeKutta(
  derivative,[0,v0],stoppingTime,effectiveStep,2,1500
 ));
 const rk4Measured=timed(()=>rungeKutta(
  derivative,[0,v0],stoppingTime,effectiveStep,4,1500
 ));

 const rk2=rk2Measured.value;
 const rk4=rk4Measured.value;

 const f=t=>v0-a*t;
 const df=()=>-a;
 const roots=rootMethods(
  f,df,0,stoppingTime*1.5,stoppingTime*.7
 );

 const rootRows=roots.data.map(([name,r])=>{
  const value=r.value.value;
  const er=value===null?null:errorMetrics(value,stoppingTime);

  return {
   method:name,
   approximation:value,
   reference:stoppingTime,
   absoluteError:er?.absolute??null,
   relativeError:er?.relative??null,
   percentageError:er?.percentage??null,
   residual:value===null?null:Math.abs(f(value)),
   iterations:r.value.iterations.length,
   converged:r.value.converged
  };
 });

 const trapMeasured=timed(()=>integrateTrap(
  t=>Math.max(0,f(t)),0,stoppingTime,128
 ));
 const simpsonMeasured=timed(()=>integrateSimpson(
  t=>Math.max(0,f(t)),0,stoppingTime,128
 ));
 const romMeasured=timed(()=>integrateRomberg(
  t=>Math.max(0,f(t)),0,stoppingTime,7
 ));

 const integration=[
  ["Trapecio compuesto",trapMeasured],
  ["Simpson 1/3 compuesto",simpsonMeasured],
  ["Romberg",romMeasured]
 ];

 const integrationRows=integration.map(([name,r])=>{
  const value=name==="Romberg"?r.value.value:r.value;
  const er=errorMetrics(value,brakingExact);

  return {
   method:name,
   approximation:value,
   reference:brakingExact,
   absoluteError:er.absolute,
   relativeError:er.relative,
   percentageError:er.percentage,
   residual:null,
   iterations:name==="Romberg"?7:128,
   converged:true
  };
 });

 const rk2Errors=[],rk4Errors=[];
 let maxError2=0,maxError4=0;

 rk2.forEach(row=>{
  const exact=[
   v0*row.t-.5*a*row.t*row.t,
   v0-a*row.t
  ];
  const m=vectorMetrics(row.y,exact);
  maxError2=Math.max(maxError2,m.absolute);
  rk2Errors.push({x:row.t,y:m.absolute});
 });

 rk4.forEach(row=>{
  const exact=[
   v0*row.t-.5*a*row.t*row.t,
   v0-a*row.t
  ];
  const m=vectorMetrics(row.y,exact);
  maxError4=Math.max(maxError4,m.absolute);
  rk4Errors.push({x:row.t,y:m.absolute});
 });

 const rk2Method=methodRecord(
  "RK2 · punto medio",
  rk2.map((r,i)=>{
   const exact=[
    v0*r.t-.5*a*r.t*r.t,
    v0-a*r.t
   ];
   const er=vectorMetrics(r.y,exact);
   return iterationRow(i,r.y,null,er.absolute,er.relative,{time:r.t});
  }),
  {
   converged:true,
   timeMs:rk2Measured.timeMs,
   step:effectiveStep,
   maxIterations:rk2.length-1
  }
 );

 const rk4Method=methodRecord(
  "RK4 clásico",
  rk4.map((r,i)=>{
   const exact=[
    v0*r.t-.5*a*r.t*r.t,
    v0-a*r.t
   ];
   const er=vectorMetrics(r.y,exact);
   return iterationRow(i,r.y,null,er.absolute,er.relative,{time:r.t});
  }),
  {
   converged:true,
   timeMs:rk4Measured.timeMs,
   step:effectiveStep,
   maxIterations:rk4.length-1
  }
 );

 const intMethods=integration.map(([name,r])=>{
  const refinements=[];

  if(name==="Romberg"){
   r.value.table.forEach((row,i)=>{
    if(row[i]!==null){
     refinements.push(iterationRow(
      i+1,
      row[i],
      Math.abs(row[i]-brakingExact),
      Math.abs(row[i]-brakingExact),
      errorMetrics(row[i],brakingExact).relative,
      {subintervals:2**i}
     ));
    }
   });
  }else{
   [8,16,32,64,128].forEach((count,i)=>{
    const fn=name.startsWith("Trapecio")
     ?integrateTrap
     :integrateSimpson;

    const value=fn(
     t=>Math.max(0,f(t)),
     0,
     stoppingTime,
     count
    );

    refinements.push(iterationRow(
     i+1,
     value,
     Math.abs(value-brakingExact),
     Math.abs(value-brakingExact),
     errorMetrics(value,brakingExact).relative,
     {
      subintervals:count,
      step:stoppingTime/count
     }
    ));
   });
  }

  const value=name==="Romberg"?r.value.value:r.value;
  const n=name==="Romberg"?7:128;

  return methodRecord(name,refinements,{
   converged:true,
   timeMs:r.timeMs,
   step:name==="Romberg"?null:stoppingTime/n,
   maxIterations:n
  });
 });

 const errorRows=[...rootRows,...integrationRows];
 const methods=[
  ...roots.methods,
  rk2Method,
  rk4Method,
  ...intMethods
 ];

 const effective={
  v0,
  reaction,
  a,
  available,
  dtSolicitado:dt,
  dtUtilizado:effectiveStep,
  tiempoDetencion:stoppingTime,
  distanciaReaccion:reactionDistance,
  distanciaFrenado:brakingExact,
  distanciaTotal:totalDistance
 };

 const points=rk4.map(r=>({x:r.t,y:r.y[0]}));
 const exactPoints=points.map(pt=>({
  x:pt.x,
  y:v0*pt.x-.5*a*pt.x*pt.x
 }));
 const rk2Points=rk2.map(r=>({x:r.t,y:r.y[0]}));

 const chartError=[
  {label:"Error RK2",points:rk2Errors},
  {label:"Error RK4",points:rk4Errors}
 ];

 const integrationRef=integrationRefinement(
  t=>Math.max(0,f(t)),
  0,
  stoppingTime,
  brakingExact
 );

 const refinement=[
  ...integrationRef,
  {
   metodo:"RK2",
   subintervalos:rk2.length-1,
   paso:effectiveStep,
   aproximacion:rk2.at(-1).y[0],
   error_absoluto:maxError2
  },
  {
   metodo:"RK4",
   subintervalos:rk4.length-1,
   paso:effectiveStep,
   aproximacion:rk4.at(-1).y[0],
   error_absoluto:maxError4
  }
 ];

 const numeric=
  `El tiempo analítico de detención es v₀/a = ${fmt(stoppingTime)} s y la distancia de frenado es v₀²/(2a) = ${fmt(brakingExact)} m. El error máximo de estado fue ${fmt(maxError2)} para RK2 y ${fmt(maxError4)} para RK4. Los métodos de raíces se contrastan con el tiempo analítico y las integraciones con la distancia analítica.`;

 const problem=
  `La distancia total, incluida la reacción, es ${fmt(totalDistance)} m frente a ${fmt(available)} m disponibles. ${totalDistance<=available?"En el escenario hipotético, la distancia calculada no supera la distancia disponible.":"En el escenario hipotético, la distancia calculada supera la distancia disponible."} Estos valores no describen una instalación real. ${sensitivityDescription}`;

 return {
  summary:[
   ["Tiempo de frenado",fmt(stoppingTime)+" s"],
   ["Distancia de frenado",fmt(brakingExact)+" m"],
   ["Distancia de reacción",fmt(reactionDistance)+" m"],
   ["Distancia total",fmt(totalDistance)+" m"],
   ["Distancia disponible",fmt(available)+" m"],
   ["¿Cabe en la distancia?",totalDistance<=available?"Sí":"No"]
  ],
  originalParameters:original,
  effectiveParameters:effective,
  scenarioExplanation:sensitivityDescription,
  reference:{
   stoppingTime,
   brakingDistance:brakingExact,
   totalDistance
  },
  errors:errorRows,
  methods,
  table:errorRows,
  refinement,
  chart1Series:[
   {label:"Solución analítica x(t)",points:exactPoints},
   {label:"RK4",points},
   {label:"RK2",points:rk2Points}
  ],
  chart2Series:chartError,
  numericConclusion:numeric,
  problemConclusion:problem,
  interpretation:numeric+" "+problem
 };
}


/* =========================================================
   MÓDULO 2: DETERIORO Y SISTEMA SPD
========================================================= */

function stableQuadraticRoot(alpha,beta,constant){
 if(Math.abs(beta)<1e-18){
  if(Math.abs(alpha)<1e-18)return null;
  const r=-constant/alpha;
  return r>=0?r:null;
 }
 const discriminant=alpha*alpha-4*beta*constant;
 if(discriminant<0)return null;
 const root=Math.sqrt(discriminant);
 const q=-.5*(alpha+(alpha>=0?root:-root));
 const candidates=[];
 if(Math.abs(q)>1e-30)candidates.push(q/beta,constant/q);
 else candidates.push((-alpha+root)/(2*beta),(-alpha-root)/(2*beta));
 return candidates.filter(v=>Number.isFinite(v)&&v>=0).sort((a,b)=>a-b)[0]??null;
}

function runDeterioro(p,scenario){
 let {D0,alpha,beta,threshold,days}=p;
 const original={D0,alpha,beta,threshold,days};
 let sensitivityDescription="";

 if(scenario==="ESTRES"){
  alpha*=1.5;
  beta*=1.8;
  sensitivityDescription="Los coeficientes de deterioro aumentan: α un 50 % y β un 80 %.";
 }

 if(scenario==="MAL_CONDICIONADO"){
  D0=threshold-.0001;
  alpha=.00001;
  beta=.0000001;
  sensitivityDescription="El indicador inicial se aproxima al umbral y los coeficientes de crecimiento son muy pequeños. Además, el sistema lineal auxiliar utiliza una matriz simétrica definida positiva con número de condición elevado.";
 }

 const constant=D0-threshold;
 const exact=stableQuadraticRoot(alpha,beta,constant);
 const end=Math.max(days,exact!==null?exact*1.25:days);

 const f=t=>D0+alpha*t+beta*t*t-threshold;
 const df=t=>alpha+2*beta*t;

 const roots=rootMethods(
  f,df,0,end,Math.max(.001,end*.5)
 );

 const rootRows=roots.data.map(([name,r])=>{
  const value=r.value.value;
  const er=value===null||exact===null
   ?null
   :errorMetrics(value,exact);

  return {
   method:name,
   approximation:value,
   reference:exact,
   absoluteError:er?.absolute??null,
   relativeError:er?.relative??null,
   percentageError:er?.percentage??null,
   residual:value===null?null:Math.abs(f(value)),
   iterations:r.value.iterations.length,
   converged:r.value.converged
  };
 });

 const linear=runLinearSystem(scenario);

 const linearRows=linear.runs.map(r=>({
  method:r.method,
  approximation:r.solution,
  reference:"[1, 2, 3, 4]",
  absoluteError:r.absoluteError,
  relativeError:r.relativeError,
  percentageError:r.percentageError,
  residual:r.residual,
  iterations:r.iterations,
  converged:r.converged
 }));

 const points=Array.from({length:101},(_,i)=>{
  const t=end*i/100;
  return {x:t,y:D0+alpha*t+beta*t*t};
 });

 const thresholdPoints=points.map(pt=>({
  x:pt.x,
  y:threshold
 }));

 const methods=[
  ...roots.methods,
  ...linear.methods
 ];

 const errorRows=[
  ...rootRows,
  ...linearRows
 ];

 const refinement=[];

 [8,16,32,64,128,256].forEach(n=>{
  const h=end/n;

  const approximation=integrateTrap(
   t=>D0+alpha*t+beta*t*t,
   0,end,n
  );

  const reference=
   D0*end+
   alpha*end*end/2+
   beta*end*end*end/3;

  refinement.push({
   metodo:"Trapecio compuesto · área acumulada",
   subintervalos:n,
   paso:h,
   aproximacion:approximation,
   error_absoluto:Math.abs(approximation-reference)
  });
 });

 const effective={
  D0,
  alpha,
  beta,
  threshold,
  days,
  end,
  rootAnalytic:exact
 };

 const conditionLabel=linear.condition.condition;

 const numeric=
  `La raíz analítica estable se obtiene resolviendo βt² + αt + (D₀ − D_umbral) = 0 y seleccionando la raíz no negativa. La comparación de métodos de raíces utiliza esa referencia. El sistema auxiliar es simétrico definido positivo, de tamaño 4 × 4, con solución exacta [1, 2, 3, 4]. Su número de condición estimado en norma 2 es ${fmt(conditionLabel,3)}.`;

 const problem=
  `El modelo hipotético alcanza el umbral ${exact===null?"en un tiempo no real o no admisible":`a los ${fmt(exact)} días`}. El tiempo depende de D₀, α y β. No es un diagnóstico real de desgaste ni permite extrapolar condiciones de una instalación. ${sensitivityDescription}`;

 return {
  summary:[
   ["Tiempo al umbral",exact===null?"No definido":fmt(exact)+" días"],
   ["Indicador inicial",fmt(D0)],
   ["Umbral",fmt(threshold)],
   ["Coeficiente α",fmt(alpha)],
   ["Coeficiente β",fmt(beta)],
   ["Condición κ₂(A)",fmt(conditionLabel,3)]
  ],
  originalParameters:original,
  effectiveParameters:effective,
  scenarioExplanation:sensitivityDescription,
  reference:{
   thresholdTime:exact,
   linearSystemSolution:linear.exact,
   conditionNumber:conditionLabel,
   matrix:linear.A,
   vector:linear.b
  },
  errors:errorRows,
  methods,
  table:errorRows,
  refinement,
  chart1Series:[
   {label:"Deterioro D(t)",points},
   {label:"Umbral de inspección",points:thresholdPoints}
  ],
  chart2Series:[{
   label:"Error absoluto",
   points:errorRows.map((r,i)=>({
    x:i+1,
    y:r.absoluteError??r.residual??0
   }))
  }],
  numericConclusion:numeric,
  problemConclusion:problem,
  interpretation:numeric+" "+problem
 };
}


/* =========================================================
   MÓDULO 3: OSCILACIONES
========================================================= */

function runOscilaciones(p,scenario){
  const original={mass,damping,stiffness,x0,duration,dt};
  let sensitivityDescription="";
 let {mass,damping,stiffness,x0,duration,dt}=p;
if(scenario==="ESTRES"){
 damping*=.55;
 x0*=1.5;
 sensitivityDescription="El amortiguamiento disminuye 45 % y el desplazamiento inicial aumenta 50 %.";
}

if(scenario==="MAL_CONDICIONADO"){
 const criticalDamping=2*Math.sqrt(mass*stiffness);
 damping=criticalDamping*.999;
 sensitivityDescription="El amortiguamiento se establece al 99.9 % del valor crítico. El sistema queda muy cerca de la frontera entre el régimen subamortiguado y el críticamente amortiguado.";
}
 const omega0=Math.sqrt(stiffness/mass);
 const zeta=damping/(2*Math.sqrt(mass*stiffness));
 if(!(zeta>=0&&zeta<1))
  throw new Error("La solución analítica seleccionada requiere régimen subamortiguado: 0 ≤ ζ < 1. Ajusta masa, amortiguamiento o rigidez.");
 const omegaD=omega0*Math.sqrt(1-zeta*zeta);
 const C2=(zeta*omega0*x0)/omegaD;
 const analyticX=t=>Math.exp(-zeta*omega0*t)*(x0*Math.cos(omegaD*t)+C2*Math.sin(omegaD*t));
 const analyticV=t=>{
  const e=Math.exp(-zeta*omega0*t);
  const A=x0*Math.cos(omegaD*t)+C2*Math.sin(omegaD*t);
  const B=-x0*omegaD*Math.sin(omegaD*t)+C2*omegaD*Math.cos(omegaD*t);
  return e*(B-zeta*omega0*A);
 };
 const derivative=(t,y)=>[
  y[1],
  -(damping*y[1]+stiffness*y[0])/mass
 ];
 const rk2Measured=timed(()=>rungeKutta(derivative,[x0,0],duration,dt,2));
 const rk4Measured=timed(()=>rungeKutta(derivative,[x0,0],duration,dt,4));
 const rk2=rk2Measured.value,rk4=rk4Measured.value;
 const refStep=Math.max(dt/4,duration/10000);
 const referenceRows=rungeKutta(derivative,[x0,0],duration,refStep,4,12000);
 let maxError2=0,maxError4=0;
 const rk2ErrorPoints=[],rk4ErrorPoints=[];
 rk2.forEach(r=>{
  const er=vectorMetrics(r.y,[analyticX(r.t),analyticV(r.t)]);
  maxError2=Math.max(maxError2,er.absolute);
  rk2ErrorPoints.push({x:r.t,y:er.absolute});
 });
 rk4.forEach(r=>{
  const er=vectorMetrics(r.y,[analyticX(r.t),analyticV(r.t)]);
  maxError4=Math.max(maxError4,er.absolute);
  rk4ErrorPoints.push({x:r.t,y:er.absolute});
 });
 const integralFunction=t=>analyticX(t)**2;
 const referenceIntegral=integrateRomberg(integralFunction,0,duration,10).value;
 const integration=integrationMethods(integralFunction,0,duration,referenceIntegral);
 const methods=[
  methodRecord("RK2 · punto medio",rk2.map((r,i)=>{
   const er=vectorMetrics(r.y,[analyticX(r.t),analyticV(r.t)]);
   return iterationRow(i,r.y,null,er.absolute,er.relative,{time:r.t});
  }),{converged:true,timeMs:rk2Measured.timeMs,step:dt,maxIterations:rk2.length-1}),
  methodRecord("RK4 clásico",rk4.map((r,i)=>{
   const er=vectorMetrics(r.y,[analyticX(r.t),analyticV(r.t)]);
   return iterationRow(i,r.y,null,er.absolute,er.relative,{time:r.t});
  }),{converged:true,timeMs:rk4Measured.timeMs,step:dt,maxIterations:rk4.length-1}),
  ...integration.methods
 ];
 const refinement=[];
 const stepList=[dt,dt/2,dt/4];
 stepList.forEach(h=>{
  const rows=rungeKutta(derivative,[x0,0],duration,h,4,15000);
  const final=rows[rows.length-1];
  const ref=[analyticX(duration),analyticV(duration)];
  const er=vectorMetrics(final.y,ref);
  refinement.push({
   metodo:"RK4 · refinamiento",
   paso:h,subintervalos:rows.length-1,
   aproximacion:fmt(final.y[0],9),
   error_absoluto:er.absolute
  });
 });
 integration.rows.forEach(r=>refinement.push({
  metodo:r.method,paso:"Según subintervalos",
  subintervalos:r.iterations,
  aproximacion:r.approximation,
  error_absoluto:r.absoluteError
 }));
 const maxAmplitude=Math.max(...rk4.map(r=>Math.abs(r.y[0])));
 const points=rk4.map(r=>({x:r.t,y:r.y[0]}));
 const exactPoints=points.map(pt=>({x:pt.x,y:analyticX(pt.x)}));
 const rk2Points=rk2.map(r=>({x:r.t,y:r.y[0]}));
 const errorRows=[
  {method:"RK2 · error máximo de estado",approximation:maxError2,reference:0,absoluteError:maxError2,relativeError:null,percentageError:null,residual:null,iterations:rk2.length-1,converged:true},
  {method:"RK4 · error máximo de estado",approximation:maxError4,reference:0,absoluteError:maxError4,relativeError:null,percentageError:null,residual:null,iterations:rk4.length-1,converged:true},
  ...integration.rows
 ];
 const effective={mass,damping,stiffness,x0,duration,dt,omega0,zeta,omegaD,refStep};
 const numeric=`RK2 (punto medio) y RK4 clásico se contrastan con la solución analítica subamortiguada. El error máximo de estado fue ${fmt(maxError2)} para RK2 y ${fmt(maxError4)} para RK4. El paso se refinó de ${fmt(dt)} a ${fmt(dt/2)} y ${fmt(dt/4)} s. La integral de x²(t) se verificó con una referencia Romberg de mayor refinamiento.`;
 const problem=`La frecuencia natural es ${fmt(omega0)} rad/s, la razón de amortiguamiento es ζ = ${fmt(zeta)} y la amplitud máxima aproximada es ${fmt(maxAmplitude)} m. El modelo representa vibración libre idealizada, sin una fuerza externa variable. Los parámetros son supuestos y no describen una cabina real.`;
 return {
  originalParameters:original,
  scenarioExplanation:sensitivityDescription,
  summary:[
   ["Frecuencia natural",fmt(omega0)+" rad/s"],
   ["Razón de amortiguamiento",fmt(zeta)],
   ["Frecuencia amortiguada",fmt(omegaD)+" rad/s"],
   ["Amplitud máxima",fmt(maxAmplitude)+" m"],
   ["Integral de x²(t)",fmt(referenceIntegral)+" m²·s"],
   ["Paso temporal",fmt(dt)+" s"]
  ],
  effectiveParameters:effective,
  reference:{naturalFrequency:omega0,dampingRatio:zeta,dampedFrequency:omegaD,integralX2:referenceIntegral},
  errors:errorRows,methods,table:errorRows,refinement,
  chart1Series:[
   {label:"Solución analítica",points:exactPoints},
   {label:"RK4",points},
   {label:"RK2",points:rk2Points}
  ],
  chart2Series:[
   {label:"Error RK2",points:rk2ErrorPoints},
   {label:"Error RK4",points:rk4ErrorPoints}
  ],
  numericConclusion:numeric,problemConclusion:problem,
  interpretation:numeric+" "+problem
 };
}

/* =========================================================
   MÓDULO 4: INTERPOLACIÓN Y SENSORES
========================================================= */

function lagrange(xs,ys,x){
 let sum=0;
 for(let i=0;i<xs.length;i++){
  let term=ys[i];
  for(let j=0;j<xs.length;j++){
   if(i!==j){
    const denominator=xs[i]-xs[j];
    if(Math.abs(denominator)<1e-14)throw new Error("Hay nodos repetidos; no se puede interpolar.");
    term*=(x-xs[j])/denominator;
   }
  }
  sum+=term;
 }
 return sum;
}
function newtonCoefficients(xs,ys){
 const n=xs.length;
 const dd=ys.slice();
 const coefficients=[dd[0]];
 for(let j=1;j<n;j++){
  for(let i=n-1;i>=j;i--){
   const denominator=xs[i]-xs[i-j];
   if(Math.abs(denominator)<1e-14)throw new Error("Hay nodos repetidos en Newton.");
   dd[i]=(dd[i]-dd[i-1])/denominator;
  }
  coefficients.push(dd[j]);
 }
 return coefficients;
}
function newtonEvaluate(xs,coefficients,x){
 let value=coefficients[coefficients.length-1];
 for(let i=coefficients.length-2;i>=0;i--)
  value=coefficients[i]+(x-xs[i])*value;
 return value;
}
function solveDense(A,b){
 const n=b.length;
 const M=A.map((row,i)=>row.slice().concat(b[i]));
 for(let k=0;k<n;k++){
  let pivot=k;
  for(let i=k+1;i<n;i++)if(Math.abs(M[i][k])>Math.abs(M[pivot][k]))pivot=i;
  if(Math.abs(M[pivot][k])<1e-14)throw new Error("Sistema auxiliar de spline singular o inestable.");
  [M[k],M[pivot]]=[M[pivot],M[k]];
  for(let i=k+1;i<n;i++){
   const factor=M[i][k]/M[k][k];
   for(let j=k;j<=n;j++)M[i][j]-=factor*M[k][j];
  }
 }
 const x=Array(n).fill(0);
 for(let i=n-1;i>=0;i--){
  let sum=M[i][n];
  for(let j=i+1;j<n;j++)sum-=M[i][j]*x[j];
  x[i]=sum/M[i][i];
 }
 return x;
}
function splineSecond(xs,ys){
 const n=xs.length;
 const A=Array.from({length:n},()=>Array(n).fill(0));
 const b=Array(n).fill(0);
 A[0][0]=1;A[n-1][n-1]=1;
 for(let i=1;i<n-1;i++){
  const h0=xs[i]-xs[i-1],h1=xs[i+1]-xs[i];
  if(h0<=0||h1<=0)throw new Error("Los nodos del spline deben ser estrictamente crecientes.");
  A[i][i-1]=h0;
  A[i][i]=2*(h0+h1);
  A[i][i+1]=h1;
  b[i]=6*((ys[i+1]-ys[i])/h1-(ys[i]-ys[i-1])/h0);
 }
 return solveDense(A,b);
}
function splineEvaluate(xs,ys,M,x){
 let i=xs.length-2;
 for(let j=0;j<xs.length-1;j++){
  if(x>=xs[j]&&x<=xs[j+1]){i=j;break}
 }
 const h=xs[i+1]-xs[i];
 const a=(xs[i+1]-x)/h,b=(x-xs[i])/h;
 return a*ys[i]+b*ys[i+1]+((a**3-a)*M[i]+(b**3-b)*M[i+1])*h*h/6;
}
//function leb esgueConstant(xs,domainEnd,testX){
function lebesgueConstant(xs,domainEnd,testX){
 // Aproximación de la función de Lebesgue mediante muestreo.
 let maximum=0;
 const points=100;
 for(let k=0;k<=points;k++){
  const x=domainEnd*k/points;
  let sum=0;
  for(let i=0;i<xs.length;i++){
   let basis=1;
   for(let j=0;j<xs.length;j++)if(i!==j)basis*=(x-xs[j])/(xs[i]-xs[j]);
   sum+=Math.abs(basis);
  }
  maximum=Math.max(maximum,sum);
 }
 let testSum=0;
 for(let i=0;i<xs.length;i++){
  let basis=1;
  for(let j=0;j<xs.length;j++)if(i!==j)basis*=(testX-xs[j])/(xs[i]-xs[j]);
  testSum+=Math.abs(basis);
 }
 return {maximum,testValue:testSum};
}
function runSensores(p,scenario){
  const original={signal,noise,nodes,end};
let sensitivityDescription="";
 let {signal,noise,nodes,end}=p;
 if(scenario==="ESTRES"){
 noise=Math.max(noise,.12);
 sensitivityDescription="Se incrementa el ruido de la señal para evaluar la precisión de la reconstrucción.";
}
 let xs=[],ys=[];
 const exactFunction=signal==="exp"?t=>Math.exp(-t):t=>Math.sin(t);
 let testX=null;
 if(scenario==="MAL_CONDICIONADO"){
 noise=Math.max(noise,.04);

 // Nodos agrupados en una región reducida del intervalo.
 xs=Array.from({length:nodes},(_,i)=>
  end*(.15+.30*i/(nodes-1))
 );

 // El punto de prueba queda fuera del intervalo de entrenamiento.
 testX=end*.8;

 ys=xs.map((x,i)=>
  exactFunction(x)+noise*Math.sin((i+1)*12.989)
 );
}else{
 xs=Array.from({length:nodes},(_,i)=>
  end*i/(nodes-1)
 );

 ys=xs.map((x,i)=>
  exactFunction(x)+noise*Math.sin((i+1)*12.989)
 );

 const hidden=Math.floor((nodes-1)/2);
 testX=xs[hidden];

 xs.splice(hidden,1);
 ys.splice(hidden,1);
}
 if(xs.length<3)throw new Error("Se requieren al menos tres nodos de entrenamiento.");
 for(let i=1;i<xs.length;i++){
  if(xs[i]<=xs[i-1])throw new Error("Los nodos deben ser distintos y estar ordenados.");
 }
 const realValue=exactFunction(testX);
 const lagMeasured=timed(()=>lagrange(xs,ys,testX));
 const coefficients=newtonCoefficients(xs,ys);
 const newtonMeasured=timed(()=>newtonEvaluate(xs,coefficients,testX));
 const splineM=splineSecond(xs,ys);
 const splineMeasured=timed(()=>splineEvaluate(xs,ys,splineM,testX));
 const results=[
  {method:"Lagrange",value:lagMeasured.value,timeMs:lagMeasured.timeMs},
  {method:"Newton por diferencias divididas",value:newtonMeasured.value,timeMs:newtonMeasured.timeMs},
  {method:"Spline cúbico natural",value:splineMeasured.value,timeMs:splineMeasured.timeMs}
 ];
 const rows=results.map(r=>{
  const er=errorMetrics(r.value,realValue);
  return {
   method:r.method,approximation:r.value,reference:realValue,
   absoluteError:er.absolute,relativeError:er.relative,
   percentageError:er.percentage,residual:null,
   iterations:xs.length,converged:Number.isFinite(r.value)
  };
 });
 const methods=results.map(r=>methodRecord(r.method,[],{
  converged:Number.isFinite(r.value),timeMs:r.timeMs,
  maxIterations:xs.length
 }));
 const splinePoints=[],lagPoints=[],newtonPoints=[],truePoints=[];
 const M=splineM;
 for(let i=0;i<=120;i++){
  const x=end*i/120;
  truePoints.push({x,y:exactFunction(x)});
  lagPoints.push({x,y:lagrange(xs,ys,x)});
  newtonPoints.push({x,y:newtonEvaluate(xs,coefficients,x)});
  splinePoints.push({x,y:splineEvaluate(xs,ys,M,x)});
 }
// const condition=leb esgueConstant(xs,end,testX);
const condition=lebesgueConstant(xs,end,testX); 
const pointRows=[
  {nodo:"Punto de prueba",x:testX,y:realValue,uso:"Oculto; referencia conocida"},
  ...xs.map((x,i)=>({nodo:"Nodo "+(i+1),x,y:ys[i],uso:"Entrenamiento"}))
 ];
 const effective={
  signal,noise,nodes,end,testX,
  trainingNodes:xs,
  trainingValues:ys,
  distribution:scenario==="MAL_CONDICIONADO"?"Agrupados en intervalo reducido":"Uniformes",
  lebesgueApprox:condition.maximum,
  lebesgueAtTest:condition.testValue
 };
 const best=rows.slice().sort((a,b)=>a.absoluteError-b.absoluteError)[0];
 const numeric=`Se ocultó el valor en t = ${fmt(testX)} y se comparó la reconstrucción con la referencia ${signal==="exp"?"e^(−t)":"sin(t)"}. Lagrange y Newton representan el mismo polinomio interpolante en los mismos nodos, por lo que sus resultados deben coincidir salvo redondeo. La constante de Lebesgue aproximada fue ${fmt(condition.maximum)} y en el punto de prueba fue ${fmt(condition.testValue)}.`;
 const problem=`El menor error absoluto en el punto evaluado correspondió a ${best.method}, con ${fmt(best.absoluteError)}. En el escenario de nodos agrupados el punto se encuentra fuera del intervalo cubierto por los datos; por ello se trata de extrapolación y la reconstrucción puede ser poco confiable. El ruido y la distribución de nodos afectan la calidad de la señal reconstruida.`;
 return {
  originalParameters:original,
scenarioExplanation:sensitivityDescription,
  summary:[
   ["Función de referencia",signal==="exp"?"e^(−t)":"sin(t)"],
   ["Punto ocultado",fmt(testX)],
   ["Valor real",fmt(realValue)],
   ["Error menor",fmt(Math.min(...rows.map(r=>r.absoluteError)))],
   ["Constante de Lebesgue",fmt(condition.maximum)],
   ["Nodos de entrenamiento",String(xs.length)]
  ],
  effectiveParameters:effective,
  reference:{testPoint:testX,realValue,signal},
  errors:rows,methods,table:rows,refinement:pointRows,
  chart1Series:[
   {label:"Función real",points:truePoints},
   {label:"Lagrange",points:lagPoints},
   {label:"Newton",points:newtonPoints},
   {label:"Spline cúbico",points:splinePoints}
  ],
  chart2Series:[{
   label:"Error absoluto",
   points:rows.map((r,i)=>({x:i+1,y:r.absoluteError}))
  }],
  numericConclusion:numeric,problemConclusion:problem,
  interpretation:numeric+" "+problem
 };
}

/* =========================================================
   PRESENTACIÓN DE RESULTADOS
========================================================= */

function renderTable(element,rows,columns=null){
 if(!rows||!rows.length){
  element.innerHTML="<tbody><tr><td>No hay datos para mostrar.</td></tr></tbody>";
  return;
 }
 const keys=columns||Object.keys(rows[0]);
 element.innerHTML="<thead><tr>"+keys.map(k=>`<th>${esc(k)}</th>`).join("")+"</tr></thead><tbody>"+
 rows.map(row=>"<tr>"+keys.map(k=>{
  let value=row[k];
  if(value===null||value===undefined)value="No definido";
  if(Array.isArray(value))value=value.map(v=>typeof v==="number"?fmt(v,6):v).join(", ");
  if(typeof value==="number")value=fmt(value,8);
  if(typeof value==="boolean")value=value?"Sí":"No";
  return `<td>${esc(value)}</td>`;
 }).join("")+"</tr>").join("")+"</tbody>";
}
function chartDatasets(series){
 return (series||[]).map(s=>({
  label:s.label,
  data:s.points.map(p=>({x:p.x,y:p.y})),
  borderWidth:2,pointRadius:0,tension:.12,fill:false
 }));
}
function renderCharts(result){
 if(chartMain)chartMain.destroy();
 if(chartError)chartError.destroy();

 const mainSeries=result.chart1Series||[];
 chartMain=new Chart($("chartMain"),{
  type:"line",
  data:{datasets:chartDatasets(mainSeries)},
  options:{
   responsive:true,maintainAspectRatio:false,
   interaction:{mode:"index",intersect:false},
   plugins:{legend:{position:"bottom",labels:{boxWidth:12,font:{size:10}}}},
   scales:{
    x:{type:"linear",title:{display:true,text:"Variable independiente"}},
    y:{title:{display:true,text:"Valor calculado"}}
   }
  }
 });

 const errorSeries=result.chart2Series||[];
 const datasets=chartDatasets(errorSeries);
 chartError=new Chart($("chartError"),{
  type:"line",
  data:{datasets},
  options:{
   responsive:true,maintainAspectRatio:false,
   interaction:{mode:"index",intersect:false},
   plugins:{legend:{position:"bottom",labels:{boxWidth:12,font:{size:10}}}},
   scales:{
    x:{type:"linear",title:{display:true,text:"Variable independiente / índice"}},
    y:{beginAtZero:true,title:{display:true,text:"Error absoluto"}}
   }
  }
 });
}
function renderOutput(result){
 $("output").classList.remove("hidden");
 $("stats").innerHTML=(result.summary||[]).map(([label,value])=>
  `<div class="stat"><small>${esc(label)}</small><strong>${esc(value)}</strong></div>`
 ).join("");


const original=result.originalParameters||{};
const effective=result.effectiveParameters||{};

const parameterKeys=[
 ...new Set([
  ...Object.keys(original),
  ...Object.keys(effective)
 ])
];

const effectiveRows=parameterKeys.map(key=>{
 const before=original[key];
 const after=effective[key];

 const show=value=>{
  if(value===undefined||value===null)return "—";
  if(Array.isArray(value)){
   return value.map(v=>
    typeof v==="number"?fmt(v,6):String(v)
   ).join(", ");
  }
  if(typeof value==="number")return fmt(value,9);
  return String(value);
 };

 return {
  parámetro:key,
  valor_original:show(before),
  valor_efectivo:show(after),
  modificación:
   before===undefined||after===undefined
    ?"—"
    :String(before)===String(after)
     ?"Sin cambio"
     :"Modificado"
  };
});

renderTable($("effectiveTable"),effectiveRows);


 const rows=(result.table||[]).map(r=>({
  método:r.method,
  aproximación:r.approximation,
  referencia:r.reference,
  error_absoluto:r.absoluteError,
  error_relativo:r.relativeError,
  error_porcentual:r.percentageError,
  residuo:r.residual,
  iteraciones:r.iterations,
  convergió:r.converged
 }));
 renderTable($("resultsTable"),rows);

 renderTable($("refinementTable"),result.refinement||[]);

 const iterationRows=[];
 (result.methods||[]).forEach(m=>{
  sampled(m.iterations||[],10).forEach(r=>{
   iterationRows.push({
    método:m.name,
    iteración:r.number,
    tiempo:r.time??"—",
    aproximación:Array.isArray(r.approximation)
     ?r.approximation.map(v=>fmt(v,6)).join(", ")
     :r.approximation,
    residuo:r.residual,
    error_absoluto:r.absoluteError,
    error_relativo:r.relativeError,
    paso:r.step??"—"
   });
  });
 });
 renderTable($("iterationsTable"),iterationRows);

 $("numericConclusion").textContent=result.numericConclusion||"No disponible.";
 $("problemConclusion").textContent=result.problemConclusion||"No disponible.";
 renderCharts(result);
}

/* =========================================================
   EJECUCIÓN Y GUARDADO
========================================================= */

function executeSimulation(){
 try{
  const parameters=readParameters();
  const scenario=$("scenario").value;
  const team=$("teamName").value.trim().slice(0,100)||"Equipo de desarrollo";
  const started=performance.now();
  let result;

  if(currentCase==="DETENCION")result=runDetencion(parameters,scenario);
  else if(currentCase==="DETERIORO")result=runDeterioro(parameters,scenario);
  else if(currentCase==="OSCILACIONES")result=runOscilaciones(parameters,scenario);
  else if(currentCase==="SENSORES")result=runSensores(parameters,scenario);
  else throw new Error("Módulo no reconocido.");

  result.totalTimeMs=performance.now()-started;
  result.methods=(result.methods||[]).map(m=>({
   ...m,
   timeMs:Number.isFinite(m.timeMs)?m.timeMs:0
  }));

  lastPayload={
   case:currentCase,
   scenario,
   parameters,
   input:{
    scenario,team,
    parameters:clone(parameters),
    effectiveParameters:clone(result.effectiveParameters||{})
   },
   result
  };
  renderOutput(result);
  $("saveButton").disabled=false;
  $("relaunchButton").classList.add("hidden");
  showStatus("Simulación completada. Revisa las referencias, errores, refinamientos y conclusiones antes de guardar.");
 }catch(error){
  $("output").classList.add("hidden");
  $("saveButton").disabled=true;
  lastPayload=null;
  showStatus(error.message||"No se pudo completar el cálculo. Revisa los parámetros.",true);
 }
}

async function api(url,options={}){
 let response;
 try{
  response=await fetch(url,options);
 }catch(error){
  throw new Error("No se pudo conectar con el servidor. Comprueba tu conexión.");
 }
 const raw=await response.text();
 if(!raw.trim())
  throw new Error(`El servidor no devolvió información (HTTP ${response.status}). Revisa el registro del hosting.`);
 let data;
 try{data=JSON.parse(raw)}
 catch(error){
  console.error("Respuesta del servidor:",raw);
  throw new Error("El servidor devolvió una respuesta que no es JSON válido.");
 }
 if(!response.ok||!data.success)
  throw new Error(data.message||`La operación no pudo completarse (HTTP ${response.status}).`);
 return data;
}
async function saveSimulation(){
 if(!lastPayload)return;
 $("saveButton").disabled=true;
 try{
  const data=await api("api.php?action=save",{
   method:"POST",
   headers:{"Content-Type":"application/json"},
   body:JSON.stringify(lastPayload)
  });
  showStatus(`Experimento guardado correctamente. Identificador del registro: ${data.id}.`);
 }catch(error){
  showStatus(error.message,true);
  $("saveButton").disabled=false;
 }
}

/* =========================================================
   HISTORIAL: BUSCAR, ABRIR, RECUPERAR Y RELANZAR
========================================================= */

async function loadHistory(){
 $("historyList").textContent="Consultando la base de datos...";
 try{
  const data=await api("api.php?action=history");
  historyCache=data.items||[];
  renderHistory();
 }catch(error){
  $("historyList").textContent=error.message;
 }
}
function renderHistory(){
 const query=($("historySearch").value||"").trim().toLowerCase();
 const filtered=historyCache.filter(item=>
  [
   item.id,item.nombre_caso,item.caso,item.escenario,
   item.fecha,item.estado,item.usuario_equipo
  ].join(" ").toLowerCase().includes(query)
 );
 if(!filtered.length){
  $("historyList").textContent="No se encontraron experimentos con ese criterio.";
  return;
 }
 $("historyList").innerHTML=filtered.map(item=>`
  <div class="history-item">
   <div>
    <strong>#${esc(item.id)} · ${esc(item.nombre_caso)}</strong><br>
    <span class="muted">${esc(item.escenario)} · ${esc(item.fecha)} · ${esc(item.estado)} · ${esc(item.usuario_equipo)}</span>
   </div>
   <div class="history-actions">
    <button class="smallbtn" data-load="${Number(item.id)}">Abrir</button>
    <button class="smallbtn" data-delete="${Number(item.id)}">Eliminar</button>
   </div>
  </div>
 `).join("");
}
async function recoverSimulation(id){
 try{
  const data=await api(`api.php?action=get&id=${encodeURIComponent(id)}`);
  const s=data.simulation;
  const parameters=s.parametros||{};
  if(!CASES[s.caso])throw new Error("El registro corresponde a un módulo desconocido.");
  openCase(s.caso,parameters);
  $("scenario").value=s.escenario;
  $("teamName").value=s.usuario_equipo||"Equipo de desarrollo";
  if(!s.valor)throw new Error("El registro no contiene resultados recuperables.");
  renderOutput(s.valor);
  lastPayload=null;
  $("saveButton").disabled=true;
  $("relaunchButton").classList.remove("hidden");
  showStatus(`Experimento #${id} recuperado desde MySQL. Puedes visualizarlo o volver a ejecutar el cálculo con sus parámetros.`);
 }catch(error){
  alert(error.message);
 }
}
async function deleteSimulation(id){
 if(!confirm(`¿Eliminar definitivamente el experimento #${id}?`))return;
 try{
  await api("api.php?action=delete",{
   method:"POST",headers:{"Content-Type":"application/json"},
   body:JSON.stringify({id:Number(id)})
  });
  await loadHistory();
 }catch(error){alert(error.message)}
}
async function deleteAll(){
 if(!confirm("¿Eliminar TODOS los experimentos guardados? Esta acción no se puede deshacer."))return;
 try{
  await api("api.php?action=deleteAll",{
   method:"POST",headers:{"Content-Type":"application/json"},
   body:JSON.stringify({confirm:true})
  });
  await loadHistory();
 }catch(error){alert(error.message)}
}

/* =========================================================
   COMPARACIÓN GLOBAL DESDE LOS REGISTROS MYSQL
========================================================= */

async function loadGlobalComparison(){
 $("comparisonStatus").textContent="Consultando historial y recuperando los resultados más recientes...";
 $("globalTable").innerHTML="";
 try{
  const history=await api("api.php?action=history");
  const latest=new Map();
  for(const item of history.items||[]){
   const key=item.caso+"_"+item.escenario;
   if(!latest.has(key))latest.set(key,item);
  }
  const items=[...latest.values()].slice(0,12);
  if(!items.length){
   $("comparisonStatus").textContent="Todavía no existen experimentos guardados. Ejecuta y guarda los escenarios de los módulos.";
   return;
  }
  const details=await Promise.all(items.map(async item=>{
   try{
    const data=await api(`api.php?action=get&id=${encodeURIComponent(item.id)}`);
    return {item,simulation:data.simulation};
   }catch(error){return {item,error:error.message}}
  }));
  const rows=details.map(({item,simulation,error})=>{
   if(error)return {
    caso:item.nombre_caso,escenario:item.escenario,
    fecha:item.fecha,resultado:error,registro:item.id
   };
   const result=simulation?.valor||{};
   const summary=result.summary||[];
   return {
    caso:item.nombre_caso,
    escenario:item.escenario,
    fecha:item.fecha,
    indicador_1:summary[0]?.[0]||"—",
    valor_1:summary[0]?.[1]||"—",
    indicador_2:summary[1]?.[0]||"—",
    valor_2:summary[1]?.[1]||"—",
    registro:item.id,
    abrir:`<button class="smallbtn" data-load="${Number(item.id)}">Abrir</button>`
   };
  });
  const columns=["caso","escenario","fecha","indicador_1","valor_1","indicador_2","valor_2","registro","abrir"];
  $("globalTable").innerHTML="<thead><tr>"+columns.map(c=>`<th>${esc(c)}</th>`).join("")+"</tr></thead><tbody>"+
   rows.map(r=>"<tr>"+columns.map(c=>`<td>${c==="abrir"?(r[c]||"—"):esc(r[c]??"—")}</td>`).join("")+"</tr>").join("")+"</tbody>";
  $("comparisonStatus").textContent=`Se recuperaron ${details.length} ejecuciones recientes, una por combinación de caso y escenario cuando existe registro.`;
 }catch(error){
  $("comparisonStatus").textContent=error.message;
 }
}

/* =========================================================
   EVENTOS DE LA INTERFAZ
========================================================= */

document.querySelectorAll("[data-case]").forEach(button=>{
 button.addEventListener("click",()=>openCase(button.dataset.case));
});
document.querySelectorAll("[data-open-case]").forEach(button=>{
 button.addEventListener("click",()=>openCase(button.dataset.openCase));
});
document.querySelectorAll("[data-view]").forEach(button=>{
 button.addEventListener("click",()=>showView(button.dataset.view));
});

$("backHome").addEventListener("click",()=>showView("home"));
$("runButton").addEventListener("click",executeSimulation);
$("saveButton").addEventListener("click",saveSimulation);
$("relaunchButton").addEventListener("click",()=>{
 if(!recoveredParameters){
  showStatus("No se recuperaron parámetros para repetir este experimento.",true);
  return;
 }
 executeSimulation();
});
$("refreshHistory").addEventListener("click",loadHistory);
$("deleteAllButton").addEventListener("click",deleteAll);
$("historySearch").addEventListener("input",renderHistory);
$("refreshComparison").addEventListener("click",loadGlobalComparison);
$("homeHistoryButton").addEventListener("click",()=>showView("history"));
$("homeComparisonButton").addEventListener("click",()=>showView("comparison"));

$("historyList").addEventListener("click",event=>{
 const load=event.target.closest("[data-load]");
 const del=event.target.closest("[data-delete]");
 if(load)recoverSimulation(load.dataset.load);
 if(del)deleteSimulation(del.dataset.delete);
});
$("globalTable").addEventListener("click",event=>{
 const load=event.target.closest("[data-load]");
 if(load)recoverSimulation(load.dataset.load);
});

</script>
</body>
</html>
