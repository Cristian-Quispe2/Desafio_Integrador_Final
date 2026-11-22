
<?php
// SIMTELE-RISK - Semana 2 - Métodos Numéricos
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIMTELE-RISK | Métodos Numéricos</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root{
 --bg:#f4f6fa;--panel:#fff;--ink:#172234;--muted:#687586;
 --line:#e3e8ef;--accent:#315bd6;--soft:#edf2ff;
 --green:#16845b;--red:#c33d4b;--amber:#a96b12;
}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:Inter,Segoe UI,Arial,sans-serif}
button,input,select{font:inherit}
button{cursor:pointer}
.topbar{background:#fff;border-bottom:1px solid var(--line);padding:17px 5%;display:flex;justify-content:space-between;align-items:center;gap:15px}
.brand{font-size:20px;font-weight:850;letter-spacing:.5px}
.brand span{color:var(--accent)}
.topnote{font-size:12px;color:var(--muted)}
.layout{max-width:1500px;margin:28px auto;padding:0 24px;display:grid;grid-template-columns:245px minmax(0,1fr);gap:22px}
.sidebar,.panel,.module-card{background:var(--panel);border:1px solid var(--line);border-radius:14px}
.sidebar{padding:17px;height:max-content;position:sticky;top:15px}
.side-title{font-size:10px;color:var(--muted);font-weight:800;letter-spacing:1px;margin:7px 8px 12px}
.navbtn{display:block;width:100%;text-align:left;padding:11px;border:0;background:transparent;border-radius:8px;color:#465365;margin:3px 0;font-size:13px}
.navbtn:hover,.navbtn.active{background:var(--soft);color:var(--accent);font-weight:750}
.content{min-width:0}
.page-head{margin:2px 0 19px}
.page-head h1{font-size:26px;margin:0 0 7px}
.page-head p{color:var(--muted);font-size:13px;line-height:1.6;margin:0}
.notice{background:#fff8e9;border:1px solid #f1dfb9;color:#75511c;border-radius:10px;padding:12px 15px;font-size:12px;line-height:1.6;margin-bottom:17px}
.grid-cases{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px;margin-bottom:17px}
.module-card{padding:18px;text-align:left;color:var(--ink);transition:.15s}
.module-card:hover{border-color:#a9bdf5;transform:translateY(-2px)}
.module-card .num{font-size:10px;color:var(--accent);font-weight:800;letter-spacing:1px}
.module-card h3{margin:9px 0 6px;font-size:16px}
.module-card p{font-size:12px;color:var(--muted);line-height:1.5;margin:0}
.panel{padding:19px;margin-bottom:15px}
.panel h2{font-size:15px;margin:0 0 14px}
.panel h3{font-size:13px;margin:0 0 10px}
.row{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
.field{display:flex;flex-direction:column;gap:6px;min-width:145px;flex:1}
.field label{font-size:10px;color:var(--muted);font-weight:750}
.field input,.field select{width:100%;border:1px solid var(--line);border-radius:8px;padding:10px;background:#fff;color:var(--ink);outline:none}
.field input:focus,.field select:focus{border-color:var(--accent)}
.primary,.secondary,.danger{border:0;border-radius:8px;padding:10px 14px;font-weight:750;font-size:12px}
.primary{background:var(--accent);color:white}
.secondary{background:#eef1f5;color:#354255}
.danger{background:#fff0f1;color:var(--red)}
.actions{display:flex;gap:9px;flex-wrap:wrap;margin-top:15px}
.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
.stat{border:1px solid var(--line);border-radius:10px;padding:12px;min-width:0}
.stat small{display:block;color:var(--muted);font-size:10px;margin-bottom:7px}
.stat strong{font-size:16px;overflow-wrap:anywhere}
.charts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
.chartbox{height:260px;position:relative}
table{width:100%;border-collapse:collapse;font-size:11px}
th,td{padding:9px 8px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
th{color:var(--muted);font-size:9px;text-transform:uppercase;letter-spacing:.4px}
.tablewrap{overflow-x:auto}
.result-text{font-size:12px;line-height:1.7;color:#475467}
.status{padding:10px 12px;border-radius:8px;background:#eef7f2;color:var(--green);font-size:12px;margin-top:12px;display:none}
.status.error{background:#fff0f1;color:var(--red)}
.history-item{border-bottom:1px solid var(--line);padding:12px 0;display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:12px}
.history-item:last-child{border-bottom:0}
.history-actions{display:flex;gap:6px;flex-wrap:wrap}
.smallbtn{border:1px solid var(--line);background:#fff;border-radius:7px;padding:7px 9px;font-size:10px}
.hidden{display:none!important}
.footer{text-align:center;color:var(--muted);font-size:10px;padding:20px}
.conclusion{border-left:3px solid var(--accent);padding:9px 13px;margin:10px 0;background:#f8faff}
.subhead{font-size:11px;font-weight:800;color:var(--muted);letter-spacing:.5px;margin:15px 0 8px}
@media(max-width:850px){
 .layout{grid-template-columns:1fr}
 .sidebar{position:static}
 .grid-cases,.charts{grid-template-columns:1fr}
 .stats{grid-template-columns:repeat(2,1fr)}
 .topbar{padding:15px 20px;align-items:flex-start;flex-direction:column}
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
 <div class="side-title" style="margin-top:22px">CASOS DE ESTUDIO</div>
 <button class="navbtn" data-case="DETENCION">01 · Detención</button>
 <button class="navbtn" data-case="DETERIORO">02 · Deterioro mecánico</button>
 <button class="navbtn" data-case="OSCILACIONES">03 · Oscilaciones</button>
 <button class="navbtn" data-case="SENSORES">04 · Sensores</button>
 <div class="side-title" style="margin-top:22px">REGISTROS</div>
 <button class="navbtn" data-view="history">▤ Historial de experimentos</button>
</aside>

<main class="content">

<section id="homeView">
 <div class="page-head">
  <h1>Panel de simulación</h1>
  <p>Plataforma educativa para analizar modelos matemáticos relacionados con un sistema hipotético de transporte por cable.</p>
 </div>
 <div class="notice">
  <strong>Alcance educativo:</strong> los parámetros y escenarios son sintéticos. Esta aplicación no se conecta a equipos reales ni representa fallas verificadas de Mi Teleférico.
 </div>

 <div class="grid-cases">
  <button class="module-card" data-open-case="DETENCION">
   <div class="num">MÓDULO 01</div><h3>Detención de emergencia</h3>
   <p>Tiempo, distancia de reacción y frenado. Raíces, integración y ecuaciones diferenciales.</p>
  </button>
  <button class="module-card" data-open-case="DETERIORO">
   <div class="num">MÓDULO 02</div><h3>Deterioro mecánico</h3>
   <p>Estimación del tiempo hasta un umbral. Métodos de raíces y sistemas lineales.</p>
  </button>
  <button class="module-card" data-open-case="OSCILACIONES">
   <div class="num">MÓDULO 03</div><h3>Oscilaciones por viento</h3>
   <p>Modelo masa-resorte-amortiguador. RK2, RK4 e integración numérica.</p>
  </button>
  <button class="module-card" data-open-case="SENSORES">
   <div class="num">MÓDULO 04</div><h3>Reconstrucción de sensores</h3>
   <p>Interpolación de Lagrange, Newton y splines cúbicos.</p>
  </button>
 </div>

 <div class="panel">
  <h2>Alcance matemático integrado</h2>
  <p class="result-text">
   Errores absoluto, relativo, porcentual y residual; sistemas lineales mediante Jacobi, Gauss-Seidel, LU y gradiente conjugado; interpolación mediante Lagrange, Newton y splines cúbicos; raíces mediante bisección, Newton-Raphson y secante; integración mediante trapecio compuesto, Simpson 1/3 y Romberg; ecuaciones diferenciales mediante Runge-Kutta de segundo y cuarto orden.
  </p>
 </div>
</section>

<section id="caseView" class="hidden">
 <div class="page-head">
  <button class="secondary" id="backHome">← Volver al panel</button>
  <h1 id="caseTitle" style="margin-top:14px">Módulo</h1>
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
    <label>ETIQUETA DEL EQUIPO</label>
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
    <div>
     <h3>Gráfico 1 · Modelo y escenario</h3>
     <div class="chartbox"><canvas id="chartMain"></canvas></div>
    </div>
    <div>
     <h3>Gráfico 2 · Error y comparación</h3>
     <div class="chartbox"><canvas id="chartError"></canvas></div>
    </div>
   </div>
  </div>

  <div class="panel">
   <h2>Tabla de resultados</h2>
   <div class="tablewrap"><table id="resultsTable"></table></div>
  </div>

  <div class="panel">
   <h2>Iteraciones y refinamiento numérico</h2>
   <p class="result-text">Se muestran filas representativas para facilitar la lectura. El registro completo de iteraciones se conserva al guardar el experimento.</p>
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

<section id="historyView" class="hidden">
 <div class="page-head">
  <h1>Historial de experimentos</h1>
  <p>Registros almacenados en MySQL. Puedes recuperar una simulación o eliminar registros que ya no necesites.</p>
 </div>
 <div class="panel">
  <div class="row" style="justify-content:space-between">
   <h2>Simulaciones guardadas</h2>
   <div class="actions" style="margin:0">
    <button class="secondary" id="refreshHistory">Actualizar</button>
    <button class="danger" id="deleteAllButton">Eliminar todo</button>
   </div>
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
 DETENCION:{
  title:"Detención de emergencia de cabinas",
  description:"Estudia el tiempo y la distancia de detención a partir de la velocidad inicial, el tiempo de reacción y la desaceleración.",
  note:"Modelo: dx/dt = v y dv/dt = -a. La desaceleración es constante durante el frenado. Se compara la solución analítica con RK2, RK4, integración y métodos de raíces.",
  fields:[
   {id:"v0",label:"Velocidad inicial (m/s)",value:12,min:.1,max:40,step:.1},
   {id:"reaction",label:"Tiempo de reacción (s)",value:1.5,min:0,max:10,step:.1},
   {id:"a",label:"Desaceleración (m/s²)",value:2,min:.0001,max:10,step:.0001},
   {id:"available",label:"Distancia disponible (m)",value:70,min:.1,max:1000,step:.1},
   {id:"dt",label:"Paso temporal (s)",value:.1,min:.001,max:.5,step:.001}
  ]
 },
 DETERIORO:{
  title:"Deterioro mecánico y mantenimiento",
  description:"Estima cuándo un indicador hipotético de deterioro alcanza el umbral de inspección y compara métodos de raíces y sistemas lineales.",
  note:"Modelo supuesto: D(t) = D₀ + αt + βt². Se compara la raíz numérica con la solución cuadrática y se resuelve un sistema SPD auxiliar.",
  fields:[
   {id:"D0",label:"Deterioro inicial",value:20,min:0,max:100,step:.1},
   {id:"alpha",label:"Coeficiente α (1/día)",value:.8,min:.000001,max:10,step:.01},
   {id:"beta",label:"Coeficiente β (1/día²)",value:.02,min:.000001,max:1,step:.001},
   {id:"threshold",label:"Umbral de inspección",value:60,min:.1,max:200,step:.1},
   {id:"days",label:"Horizonte (días)",value:50,min:1,max:500,step:1}
  ]
 },
 OSCILACIONES:{
  title:"Oscilaciones por viento",
  description:"Simula la respuesta de un modelo masa-resorte-amortiguador y compara RK2 y RK4 con una referencia numérica más fina.",
  note:"Modelo: m·x'' + c·x' + k·x = 0. Se considera vibración libre para disponer de una referencia analítica subamortiguada.",
  fields:[
   {id:"mass",label:"Masa m (kg)",value:1000,min:10,max:100000,step:10},
   {id:"damping",label:"Amortiguamiento c (Ns/m)",value:200,min:0,max:10000,step:10},
   {id:"stiffness",label:"Rigidez k (N/m)",value:10000,min:10,max:1000000,step:10},
   {id:"x0",label:"Desplazamiento inicial (m)",value:.1,min:.001,max:5,step:.01},
   {id:"duration",label:"Tiempo de simulación (s)",value:10,min:1,max:60,step:1},
   {id:"dt",label:"Paso temporal (s)",value:.05,min:.005,max:.5,step:.005}
  ]
 },
 SENSORES:{
  title:"Reconstrucción de señales de sensores",
  description:"Retira un dato de una señal sintética conocida y compara su reconstrucción mediante Lagrange, Newton y splines cúbicos.",
  note:"Señal de referencia: y(t) = sin(t). Un punto de prueba se excluye del entrenamiento y se utiliza para calcular el error real.",
  fields:[
   {id:"noise",label:"Ruido agregado",value:0,min:0,max:.5,step:.01},
   {id:"nodes",label:"Cantidad de nodos",value:6,min:4,max:12,step:1},
   {id:"end",label:"Extremo del intervalo",value:6.28,min:3.2,max:12,step:.1}
  ]
 }
};

let currentCase="DETENCION";
let lastPayload=null;
let chart1=null,chart2=null;
const $=id=>document.getElementById(id);
const fmt=(v,d=6)=>Number.isFinite(Number(v))?Number(v).toFixed(d):"No definido";
const esc=s=>String(s??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));

function showStatus(message,error=false){
 const el=$("status");
 el.textContent=message;
 el.style.display="block";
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
 lastPayload=null;
 showView("case");
}
function readParameters(){
 const p={};
 for(const f of CASES[currentCase].fields){
  const el=$(f.id),v=Number(el.value);
  if(el.value.trim()===""||!Number.isFinite(v)||v<f.min||v>f.max)
   throw new Error(`El parámetro "${f.label}" debe estar entre ${f.min} y ${f.max}.`);
  p[f.id]=v;
 }
 return p;
}
function metrics(a,b){
 const absolute=Math.abs(a-b);
 const relative=Math.abs(b)>1e-14?absolute/Math.abs(b):null;
 return {absolute,relative,percentage:relative===null?null:relative*100};
}
function dot(a,b){return a.reduce((s,v,i)=>s+v*b[i],0)}
function norm(a){return Math.sqrt(dot(a,a))}
function residual(A,x,b){return norm(A.map((r,i)=>dot(r,x)-b[i]))}

function integrateTrap(f,a,b,n){
 const h=(b-a)/n;
 let s=(f(a)+f(b))/2;
 for(let i=1;i<n;i++)s+=f(a+i*h);
 return s*h;
}
function integrateSimpson(f,a,b,n){
 if(n%2)n++;
 const h=(b-a)/n;
 let s=f(a)+f(b);
 for(let i=1;i<n;i++)s+=(i%2?4:2)*f(a+i*h);
 return s*h/3;
}
function integrateRomberg(f,a,b,levels=5){
 const R=Array.from({length:levels},()=>Array(levels).fill(0));
 for(let k=0;k<levels;k++){
  R[k][0]=integrateTrap(f,a,b,2**k);
  for(let j=1;j<=k;j++)
   R[k][j]=R[k][j-1]+(R[k][j-1]-R[k-1][j-1])/(4**j-1);
 }
 return {value:R[levels-1][levels-1],table:R};
}

function rootBisection(f,a,b,tol=1e-9,max=200){
 let fa=f(a),fb=f(b),rows=[];
 if(!Number.isFinite(fa)||!Number.isFinite(fb)||fa*fb>0)
  return {value:null,iterations:rows,converged:false,message:"El intervalo no contiene un cambio de signo."};
 let mid=a;
 for(let i=1;i<=max;i++){
  mid=(a+b)/2;
  const fm=f(mid);
  rows.push({number:i,approximation:mid,residual:Math.abs(fm),absoluteError:Math.abs(b-a)/2,relativeError:null});
  if(Math.abs(fm)<tol||Math.abs(b-a)/2<tol)
   return {value:mid,iterations:rows,converged:true};
  if(fa*fm<0){b=mid;fb=fm}else{a=mid;fa=fm}
 }
 return {value:mid,iterations:rows,converged:false,message:"Se alcanzó el máximo de iteraciones."};
}
function rootNewton(f,df,x,tol=1e-9,max=200){
 const rows=[];
 for(let i=1;i<=max;i++){
  const fx=f(x),d=df(x);
  if(!Number.isFinite(d)||Math.abs(d)<1e-14)
   return {value:x,iterations:rows,converged:false,message:"Derivada demasiado pequeña; el método se detuvo de forma segura."};
  const next=x-fx/d;
  if(!Number.isFinite(next))
   return {value:x,iterations:rows,converged:false,message:"La aproximación dejó de ser finita."};
  rows.push({number:i,approximation:next,residual:Math.abs(f(next)),absoluteError:Math.abs(next-x),relativeError:Math.abs(next)>1e-14?Math.abs(next-x)/Math.abs(next):null});
  if(Math.abs(next-x)<tol)
   return {value:next,iterations:rows,converged:true};
  x=next;
 }
 return {value:x,iterations:rows,converged:false,message:"Se alcanzó el máximo de iteraciones."};
}
function rootSecant(f,x0,x1,tol=1e-9,max=200){
 const rows=[];
 for(let i=1;i<=max;i++){
  const f0=f(x0),f1=f(x1),den=f1-f0;
  if(!Number.isFinite(den)||Math.abs(den)<1e-14)
   return {value:x1,iterations:rows,converged:false,message:"Denominador demasiado pequeño."};
  const x2=x1-f1*(x1-x0)/den;
  if(!Number.isFinite(x2))
   return {value:x1,iterations:rows,converged:false,message:"La aproximación dejó de ser finita."};
  rows.push({number:i,approximation:x2,residual:Math.abs(f(x2)),absoluteError:Math.abs(x2-x1),relativeError:Math.abs(x2)>1e-14?Math.abs(x2-x1)/Math.abs(x2):null});
  if(Math.abs(x2-x1)<tol)
   return {value:x2,iterations:rows,converged:true};
  x0=x1;x1=x2;
 }
 return {value:x1,iterations:rows,converged:false,message:"Se alcanzó el máximo de iteraciones."};
}

function solveLinear(A,b){
 const n=b.length,M=A.map((r,i)=>r.slice().concat(b[i]));
 for(let k=0;k<n;k++){
  let p=k;
  for(let i=k+1;i<n;i++)if(Math.abs(M[i][k])>Math.abs(M[p][k]))p=i;
  if(Math.abs(M[p][k])<1e-14)throw new Error("El sistema es singular o numéricamente inestable.");
  [M[k],M[p]]=[M[p],M[k]];
  for(let i=k+1;i<n;i++){
   const q=M[i][k]/M[k][k];
   for(let j=k;j<=n;j++)M[i][j]-=q*M[k][j];
  }
 }
 const x=Array(n).fill(0);
 for(let i=n-1;i>=0;i--){
  let s=M[i][n];
  for(let j=i+1;j<n;j++)s-=M[i][j]*x[j];
  x[i]=s/M[i][i];
 }
 return {x,residual:residual(A,x,b)};
}
function jacobi(A,b,tol=1e-9,max=5000){
 const n=b.length;let x=Array(n).fill(0),rows=[];
 for(let k=1;k<=max;k++){
  const nx=Array(n).fill(0);
  for(let i=0;i<n;i++){
   let s=b[i];
   for(let j=0;j<n;j++)if(i!==j)s-=A[i][j]*x[j];
   if(Math.abs(A[i][i])<1e-14)throw new Error("Diagonal nula en Jacobi.");
   nx[i]=s/A[i][i];
  }
  const err=norm(nx.map((v,i)=>v-x[i]));
  rows.push({number:k,approximation:nx.slice(),residual:residual(A,nx,b),absoluteError:err,relativeError:null});
  x=nx;
  if(err<tol)return {x,iterations:rows,converged:true};
 }
 return {x,iterations:rows,converged:false};
}
function gaussSeidel(A,b,tol=1e-9,max=5000){
 const n=b.length;let x=Array(n).fill(0),rows=[];
 for(let k=1;k<=max;k++){
  const old=x.slice();
  for(let i=0;i<n;i++){
   let s=b[i];
   for(let j=0;j<n;j++)if(i!==j)s-=A[i][j]*x[j];
   if(Math.abs(A[i][i])<1e-14)throw new Error("Diagonal nula en Gauss-Seidel.");
   x[i]=s/A[i][i];
  }
  const err=norm(x.map((v,i)=>v-old[i]));
  rows.push({number:k,approximation:x.slice(),residual:residual(A,x,b),absoluteError:err,relativeError:null});
  if(err<tol)return {x,iterations:rows,converged:true};
 }
 return {x,iterations:rows,converged:false};
}
function conjugateGradient(A,b,tol=1e-9,max=5000){
 const n=b.length,mv=v=>A.map(r=>dot(r,v));
 let x=Array(n).fill(0),r=b.slice(),p=r.slice(),rr=dot(r,r),rows=[];
 for(let k=1;k<=max;k++){
  const Ap=mv(p),den=dot(p,Ap);
  if(den<=0)throw new Error("Gradiente conjugado requiere una matriz SPD.");
  const alpha=rr/den;
  x=x.map((v,i)=>v+alpha*p[i]);
  const rn=r.map((v,i)=>v-alpha*Ap[i]),rrn=dot(rn,rn);
  rows.push({number:k,approximation:x.slice(),residual:Math.sqrt(rrn),absoluteError:Math.sqrt(rrn),relativeError:null});
  if(Math.sqrt(rrn)<tol)return {x,iterations:rows,converged:true};
  const beta=rrn/rr;
  p=rn.map((v,i)=>v+beta*p[i]);
  r=rn;rr=rrn;
 }
 return {x,iterations:rows,converged:false};
}
function luSolve(A,b){
 const n=b.length,L=Array.from({length:n},(_,i)=>Array.from({length:n},(_,j)=>i===j?1:0)),U=A.map(r=>r.slice());
 for(let k=0;k<n;k++){
  if(Math.abs(U[k][k])<1e-14)throw new Error("Pivote nulo en LU.");
  for(let i=k+1;i<n;i++){
   const q=U[i][k]/U[k][k];L[i][k]=q;
   for(let j=k;j<n;j++)U[i][j]-=q*U[k][j];
  }
 }
 const y=Array(n).fill(0),x=Array(n).fill(0);
 for(let i=0;i<n;i++){let s=b[i];for(let j=0;j<i;j++)s-=L[i][j]*y[j];y[i]=s}
 for(let i=n-1;i>=0;i--){let s=y[i];for(let j=i+1;j<n;j++)s-=U[i][j]*x[j];x[i]=s/U[i][i]}
 return {x,L,U,residual:residual(A,x,b)};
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
function newtonEvaluate(xs,coef,x){
 let v=coef[coef.length-1];
 for(let i=coef.length-2;i>=0;i--)v=coef[i]+(x-xs[i])*v;
 return v;
}
function splineSecond(xs,ys){
 const n=xs.length,A=Array.from({length:n},()=>Array(n).fill(0)),b=Array(n).fill(0);
 A[0][0]=1;A[n-1][n-1]=1;
 for(let i=1;i<n-1;i++){
  const h0=xs[i]-xs[i-1],h1=xs[i+1]-xs[i];
  A[i][i-1]=h0;A[i][i]=2*(h0+h1);A[i][i+1]=h1;
  b[i]=6*((ys[i+1]-ys[i])/h1-(ys[i]-ys[i-1])/h0);
 }
 return solveLinear(A,b).x;
}
function splineEvaluate(xs,ys,M,x){
 let i=xs.length-2;
 for(let j=0;j<xs.length-1;j++)if(x>=xs[j]&&x<=xs[j+1]){i=j;break}
 const h=xs[i+1]-xs[i],a=(xs[i+1]-x)/h,b=(x-xs[i])/h;
 return a*ys[i]+b*ys[i+1]+((a**3-a)*M[i]+(b**3-b)*M[i+1])*h*h/6;
}

function rk(derivative,y0,tEnd,h,order){
 const rows=[{t:0,y:y0.slice()}];
 let t=0,y=y0.slice();
 const steps=Math.ceil(tEnd/h);
 if(steps>3000)throw new Error("El paso temporal produciría demasiados cálculos. Aumenta el paso.");
 for(let z=0;z<steps;z++){
  const step=Math.min(h,tEnd-t);
  const k1=derivative(t,y);
  let yn;
  if(order===2){
   const mid=y.map((v,i)=>v+step*k1[i]/2);
   const k2=derivative(t+step/2,mid);
   yn=y.map((v,i)=>v+step*k2[i]);
  }else{
   const y2=y.map((v,i)=>v+step*k1[i]/2),k2=derivative(t+step/2,y2);
   const y3=y.map((v,i)=>v+step*k2[i]/2),k3=derivative(t+step/2,y3);
   const y4=y.map((v,i)=>v+step*k3[i]),k4=derivative(t+step,y4);
   yn=y.map((v,i)=>v+step*(k1[i]+2*k2[i]+2*k3[i]+k4[i])/6);
  }
  t+=step;y=yn;
  if(!y.every(Number.isFinite))throw new Error("La integración produjo valores no finitos. Revisa los parámetros o el paso.");
  rows.push({t,y:y.slice()});
 }
 return rows;
}
function method(name,rows,extra={}){
 return {
  name,
  tolerance:1e-9,
  maxIterations:rows.length,
  converged:true,
  timeMs:0,
  iterations:rows.map(r=>({
   number:r.number,
   approximation:r.approximation,
   residual:r.residual,
   absoluteError:r.absoluteError,
   relativeError:r.relativeError
  })),
  ...extra
 };
}
function sampled(rows,max=24){
 if(rows.length<=max)return rows;
 const out=[],step=Math.ceil(rows.length/max);
 for(let i=0;i<rows.length;i+=step)out.push(rows[i]);
 if(out[out.length-1]!==rows[rows.length-1])out.push(rows[rows.length-1]);
 return out;
}

function runDetencion(p,scenario){
 let {v0,reaction,a,available,dt}=p;
 if(scenario==="ESTRES"){v0*=1.5;reaction*=1.3;a*=.75}
 let sensitive=false;
 if(scenario==="MAL_CONDICIONADO"){
  a=Math.max(a,0.0001);
  sensitive=true;
 }
 const tStop=v0/a;
 const reactionDistance=v0*reaction;
 const brakingExact=v0*v0/(2*a);
 const totalDistance=reactionDistance+brakingExact;

 // Ajuste automático: limita el cálculo a 1200 pasos como máximo.
 const effectiveStep=Math.max(dt,tStop/1200);
 const derivative=(t,y)=>[y[1],-a];
 const rk2=rk(derivative,[0,v0],tStop,effectiveStep,2);
 const rk4=rk(derivative,[0,v0],tStop,effectiveStep,4);
 const f=t=>v0-a*t;
 const b=rootBisection(f,0,tStop*1.5);
 const n=rootNewton(f,()=>-a,Math.max(.01,tStop*.7));
 const s=rootSecant(f,0,tStop*1.5);
 const steps=Math.max(10,Math.ceil(tStop/effectiveStep));
 const trap=integrateTrap(t=>Math.max(0,f(t)),0,tStop,steps);
 const simp=integrateSimpson(t=>Math.max(0,f(t)),0,tStop,steps);
 const rom=integrateRomberg(t=>Math.max(0,f(t)),0,tStop,5);
 const rkDistance=rk4[rk4.length-1].y[0];
 const errors=[
  {method:"Bisección",value:b.value,reference:tStop,error:b.value===null?null:Math.abs(b.value-tStop),iterations:b.iterations.length},
  {method:"Newton-Raphson",value:n.value,reference:tStop,error:n.value===null?null:Math.abs(n.value-tStop),iterations:n.iterations.length},
  {method:"Secante",value:s.value,reference:tStop,error:s.value===null?null:Math.abs(s.value-tStop),iterations:s.iterations.length},
  {method:"Trapecio compuesto",value:trap,reference:brakingExact,error:Math.abs(trap-brakingExact),iterations:steps},
  {method:"Simpson 1/3",value:simp,reference:brakingExact,error:Math.abs(simp-brakingExact),iterations:steps},
  {method:"Romberg",value:rom.value,reference:brakingExact,error:Math.abs(rom.value-brakingExact),iterations:5}
 ];
 const methods=[
  method("Bisección",b.iterations,{converged:b.converged}),
  method("Newton-Raphson",n.iterations,{converged:n.converged}),
  method("Secante",s.iterations,{converged:s.converged}),
  method("RK2",rk2.map((r,i)=>({number:i,approximation:r.y,residual:null,absoluteError:null,relativeError:null})),{step:effectiveStep}),
  method("RK4",rk4.map((r,i)=>({number:i,approximation:r.y,residual:null,absoluteError:null,relativeError:null})),{step:effectiveStep}),
  method("Trapecio compuesto",[],{step:(tStop/steps),maxIterations:steps}),
  method("Simpson 1/3",[],{step:(tStop/steps),maxIterations:steps}),
  method("Romberg",[],{maxIterations:5})
 ];
 const points=rk4.map(r=>({x:r.t,y:r.y[1]}));
 const errorPoints=errors.map(e=>({x:e.method,y:e.error??0}));
 const table=errors;
 const numeric=`Los métodos de raíces estiman el instante de velocidad cero y se comparan con t = v₀/a. Las integraciones se contrastan con la distancia analítica v₀²/(2a). RK2 y RK4 aproximan la posición y velocidad. El paso solicitado fue ${fmt(dt)} s y el paso utilizado fue ${fmt(effectiveStep)} s.`;
 const problem=`La distancia total estimada, incluyendo reacción, es ${fmt(totalDistance)} m. La distancia disponible es ${fmt(available)} m; ${totalDistance<=available?"el resultado queda dentro del límite hipotético":"el resultado supera el límite hipotético"}. El escenario ${scenario} es sintético y no permite inferir el comportamiento de una instalación real.${sensitive?" La desaceleración pequeña se usa como prueba de sensibilidad numérica, no como diagnóstico de una falla real.":""}`;
 return {
  summary:[
   ["Tiempo de frenado",fmt(tStop)+" s"],
   ["Distancia de frenado",fmt(brakingExact)+" m"],
   ["Distancia de reacción",fmt(reactionDistance)+" m"],
   ["Distancia total",fmt(totalDistance)+" m"],
   ["Distancia disponible",fmt(available)+" m"],
   ["¿Cabe en la distancia?",totalDistance<=available?"Sí":"No"]
  ],
  reference:{stoppingTime:tStop,brakingDistance:brakingExact,totalDistance},
  errors,methods,points,errorPoints,table,
  numericConclusion:numeric,problemConclusion:problem,
  interpretation:numeric+" "+problem
 };
}

function runDeterioro(p,scenario){
 let {D0,alpha,beta,threshold,days}=p;
 if(scenario==="ESTRES"){alpha*=1.5;beta*=1.8}
 if(scenario==="MAL_CONDICIONADO"){alpha=0.00001;beta=0.0000001;D0=threshold-0.0001}
 const f=t=>D0+alpha*t+beta*t*t-threshold;
 const df=t=>alpha+2*beta*t;
 const disc=alpha*alpha-4*beta*(D0-threshold);
 let exact=null;
 if(disc>=0&&beta!==0){
  const r1=(-alpha+Math.sqrt(disc))/(2*beta);
  const r2=(-alpha-Math.sqrt(disc))/(2*beta);
  exact=[r1,r2].filter(x=>x>=0&&Number.isFinite(x)).sort((a,b)=>a-b)[0]??null;
 }else if(beta===0&&alpha!==0)exact=(threshold-D0)/alpha;
 if(exact!==null&&exact<0)exact=null;
 const end=Math.max(days,exact!==null?exact*1.2:days);
 const b=rootBisection(f,0,end);
 const n=rootNewton(f,df,Math.max(.01,end*.5));
 const s=rootSecant(f,0,end);
 const A=scenario==="MAL_CONDICIONADO"
  ?[[1,.9999,0,0],[.9999,1,0,0],[0,0,.0001,0],[0,0,0,1]]
  :[[10,2,1,0],[2,9,1,1],[1,1,8,2],[0,1,2,7]];
 const target=[1,2,3,4],rhs=A.map(r=>dot(r,target));
 const j=jacobi(A,rhs),gs=gaussSeidel(A,rhs),lu=luSolve(A,rhs),cg=conjugateGradient(A,rhs);
 const rows=[
  {method:"Bisección",value:b.value,reference:exact,error:exact===null||b.value===null?null:Math.abs(b.value-exact),iterations:b.iterations.length},
  {method:"Newton-Raphson",value:n.value,reference:exact,error:exact===null||n.value===null?null:Math.abs(n.value-exact),iterations:n.iterations.length},
  {method:"Secante",value:s.value,reference:exact,error:exact===null||s.value===null?null:Math.abs(s.value-exact),iterations:s.iterations.length}
 ];
 const methods=[
  method("Bisección",b.iterations,{converged:b.converged}),
  method("Newton-Raphson",n.iterations,{converged:n.converged}),
  method("Secante",s.iterations,{converged:s.converged}),
  method("Jacobi",j.iterations,{converged:j.converged}),
  method("Gauss-Seidel",gs.iterations,{converged:gs.converged}),
  method("LU",[],{converged:true}),
  method("Gradiente conjugado",cg.iterations,{converged:cg.converged})
 ];
 const points=Array.from({length:61},(_,i)=>{const t=end*i/60;return{x:t,y:D0+alpha*t+beta*t*t}});
 const errors=rows.map(r=>({x:r.method,y:r.error??(r.value===null?0:Math.abs(f(r.value)))}));
 const cond=scenario==="MAL_CONDICIONADO"?"aproximadamente 19999 para la matriz SPD de prueba":"matriz SPD de referencia";
 const numeric=`Bisección, Newton-Raphson y secante se comparan con la raíz cuadrática admisible. Jacobi, Gauss-Seidel, LU y gradiente conjugado resuelven un sistema SPD con solución conocida [1, 2, 3, 4]. Se utiliza ${cond}.`;
 const problem=`El modelo estima el cruce del umbral en ${exact===null?"un valor no real o no admisible":fmt(exact)+" días"}. El resultado depende de los coeficientes supuestos y no representa un diagnóstico de deterioro real.`;
 return {
  summary:[
   ["Tiempo al umbral",exact===null?"No definido":fmt(exact)+" días"],
   ["Indicador inicial",fmt(D0)],
   ["Umbral",fmt(threshold)],
   ["Coeficiente α",fmt(alpha)],
   ["Coeficiente β",fmt(beta)],
   ["Residuo LU",fmt(lu.residual)]
  ],
  reference:{thresholdTime:exact,linearSystemSolution:target,linearSystemResidual:lu.residual},
  errors:rows,methods,points,errorPoints:errors,table:rows,
  numericConclusion:numeric,problemConclusion:problem,interpretation:numeric+" "+problem
 };
}

function runOscilaciones(p,scenario){
 let {mass,damping,stiffness,x0,duration,dt}=p;
 if(scenario==="ESTRES"){damping*=.55;x0*=1.5}
 if(scenario==="MAL_CONDICIONADO"){mass*=100;stiffness=Math.max(stiffness*.0001,.001);damping=Math.max(damping*.0001,.000001)}
 const zeta=damping/(2*Math.sqrt(mass*stiffness));
 const w0=Math.sqrt(stiffness/mass);
 if(zeta>=1)throw new Error("Este módulo utiliza una referencia analítica subamortiguada. Ajusta masa, amortiguamiento o rigidez para que ζ sea menor que 1.");
 const wd=w0*Math.sqrt(1-zeta*zeta);
 const analytic=t=>Math.exp(-zeta*w0*t)*(x0*Math.cos(wd*t)+(zeta*w0*x0/wd)*Math.sin(wd*t));
 const derivative=(t,y)=>[y[1],-(damping*y[1]+stiffness*y[0])/mass];
 const rk2=rk(derivative,[x0,0],duration,dt,2);
 const rk4=rk(derivative,[x0,0],duration,dt,4);
 const ref=rk(derivative,[x0,0],duration,dt/4,4);
 const refAt=t=>analytic(t);
 const err2=Math.max(...rk2.map(r=>Math.abs(r.y[0]-refAt(r.t))));
 const err4=Math.max(...rk4.map(r=>Math.abs(r.y[0]-refAt(r.t))));
 const integralFn=t=>analytic(t)**2;
 const n=Math.max(20,Math.ceil(duration/dt));
 const even=n%2?n+1:n;
 const trap=integrateTrap(integralFn,0,duration,n);
 const simp=integrateSimpson(integralFn,0,duration,even);
 const rom=integrateRomberg(integralFn,0,duration,5);
 const maxAmp=Math.max(...rk4.map(r=>Math.abs(r.y[0])));
 const methods=[
  method("RK2",rk2.map((r,i)=>({number:i,approximation:r.y,residual:null,absoluteError:null,relativeError:null})),{step:dt}),
  method("RK4",rk4.map((r,i)=>({number:i,approximation:r.y,residual:null,absoluteError:null,relativeError:null})),{step:dt}),
  method("Trapecio compuesto",[],{step:duration/n,maxIterations:n}),
  method("Simpson 1/3",[],{step:duration/even,maxIterations:even}),
  method("Romberg",[],{maxIterations:5})
 ];
 const points=rk4.map(r=>({x:r.t,y:r.y[0]}));
 const secondPoints=rk2.map(r=>({x:r.t,y:r.y[0]}));
 const errorPoints=[{x:"RK2",y:err2},{x:"RK4",y:err4},{x:"Trapecio",y:Math.abs(trap-simp)},{x:"Simpson",y:Math.abs(simp-rom.value)},{x:"Romberg",y:Math.abs(rom.value-simp)}];
 const table=sampled(rk4.map((r,i)=>({tiempo:r.t,desplazamiento:r.y[0],velocidad:r.y[1],referencia:refAt(r.t),error:Math.abs(r.y[0]-refAt(r.t))})),20);
 const numeric=`RK2 y RK4 se comparan con la solución analítica subamortiguada. El error máximo observado es ${fmt(err2)} para RK2 y ${fmt(err4)} para RK4. La integral de x²(t) se aproxima mediante trapecio, Simpson y Romberg.`;
 const problem=`La razón de amortiguamiento es ζ = ${fmt(zeta)} y la frecuencia natural es ${fmt(w0)} rad/s. La amplitud máxima aproximada es ${fmt(maxAmp)} m. El modelo representa vibración libre idealizada, sin fuerza externa variable ni condiciones reales de operación.`;
 return {
  summary:[
   ["Frecuencia natural",fmt(w0)+" rad/s"],
   ["Razón de amortiguamiento",fmt(zeta)],
   ["Amplitud máxima",fmt(maxAmp)+" m"],
   ["Integral de x²(t)",fmt(rom.value)+" m²·s"],
   ["Paso temporal",fmt(dt)+" s"],
   ["Régimen","Subamortiguado"]
  ],
  reference:{dampingRatio:zeta,naturalFrequency:w0,integral:rom.value},
  errors:errorPoints,methods,points,secondPoints,errorPoints,table,
  numericConclusion:numeric,problemConclusion:problem,interpretation:numeric+" "+problem
 };
}

function runSensores(p,scenario){
 let {noise,nodes,end}=p;
 if(scenario==="ESTRES")noise=Math.max(noise,.12);
 if(scenario==="MAL_CONDICIONADO"){nodes=12;noise=Math.max(noise,.04)}
 const xs=[],ys=[];
 for(let i=0;i<nodes;i++){
  const x=end*i/(nodes-1);
  xs.push(x);
  ys.push(Math.sin(x)+noise*Math.sin((i+1)*12.989));
 }
 // El punto central se retira completamente del entrenamiento.
 const hidden=Math.floor((nodes-1)/2);
 const testX=xs[hidden],testY=Math.sin(testX);
 const trainX=xs.filter((x,i)=>i!==hidden);
 const trainY=ys.filter((y,i)=>i!==hidden);
 const lag=lagrange(trainX,trainY,testX);
 const coef=newtonCoefficients(trainX,trainY);
 const newt=newtonEvaluate(trainX,coef,testX);
 const M=splineSecond(trainX,trainY);
 const spline=splineEvaluate(trainX,trainY,M,testX);
 const rows=[
  {method:"Lagrange",value:lag,reference:testY,...metrics(lag,testY)},
  {method:"Newton",value:newt,reference:testY,...metrics(newt,testY)},
  {method:"Spline cúbico",value:spline,reference:testY,...metrics(spline,testY)}
 ];
 const methods=rows.map(r=>method(r.method,[],{converged:Number.isFinite(r.value)}));
 const points=Array.from({length:101},(_,i)=>{const x=end*i/100;return{x,y:Math.sin(x)}});
 const interpPoints=points.map(pt=>({x:pt.x,y:lagrange(trainX,trainY,pt.x)}));
 const errors=rows.map(r=>({x:r.method,y:r.absolute}));
 const numeric=`Se ocultó el punto t = ${fmt(testX)} y se reconstruyó con Lagrange, Newton por diferencias divididas y spline cúbico natural. Los errores absolutos se calculan contra sin(t), valor conocido de referencia.`;
 const problem=`El interpolador con menor error absoluto en este punto fue ${rows.slice().sort((a,b)=>a.absolute-b.absolute)[0].method}. El ruido y el espaciamiento de nodos pueden modificar la calidad de reconstrucción. Los datos son sintéticos y no representan mediciones reales.`;
 return {
  summary:[
   ["Punto ocultado",fmt(testX)],
   ["Valor real",fmt(testY)],
   ["Lagrange",fmt(lag)],
   ["Newton",fmt(newt)],
   ["Spline cúbico",fmt(spline)],
   ["Menor error",fmt(Math.min(...rows.map(r=>r.absolute)))]
  ],
  reference:{testPoint:testX,realValue:testY},
  errors:rows,methods,points,secondPoints:interpPoints,errorPoints:errors,table:rows,
  numericConclusion:numeric,problemConclusion:problem,interpretation:numeric+" "+problem
 };
}

function renderTable(el,rows){
 if(!rows||!rows.length){el.innerHTML="<tbody><tr><td>No hay datos para mostrar.</td></tr></tbody>";return}
 const keys=Object.keys(rows[0]);
 el.innerHTML="<thead><tr>"+keys.map(k=>`<th>${esc(k)}</th>`).join("")+"</tr></thead><tbody>"+
 rows.map(r=>"<tr>"+keys.map(k=>`<td>${esc(typeof r[k]==="number"?fmt(r[k],7):r[k]??"—")}</td>`).join("")+"</tr>").join("")+"</tbody>";
}
function renderOutput(result){
 $("output").classList.remove("hidden");
 $("stats").innerHTML=result.summary.map(([k,v])=>`
  <div class="stat"><small>${esc(k)}</small><strong>${esc(v)}</strong></div>`).join("");
 renderTable($("resultsTable"),result.table||[]);
 const iterationRows=[];
 (result.methods||[]).forEach(m=>{
  const it=sampled(m.iterations||[],8);
  it.forEach(r=>iterationRows.push({
   metodo:m.name,iteracion:r.number,
   aproximacion:Array.isArray(r.approximation)?JSON.stringify(r.approximation.map(v=>Number(v).toFixed(5))):r.approximation,
   residual:r.residual,error_absoluto:r.absoluteError
  }));
 });
 renderTable($("iterationsTable"),iterationRows);
 $("numericConclusion").textContent=result.numericConclusion||"No disponible.";
 $("problemConclusion").textContent=result.problemConclusion||"No disponible.";

 const labels=result.points.map(p=>fmt(p.x,3));
 const datasets=[{label:"Modelo / RK4",data:result.points.map(p=>p.y),borderWidth:2,pointRadius:0,tension:.15}];
 if(result.secondPoints)datasets.push({
  label:currentCase==="OSCILACIONES"?"RK2":"Interpolación Lagrange",
  data:result.secondPoints.map(p=>p.y),borderWidth:1.5,pointRadius:0,borderDash:[5,4]
 });
 if(chart1)chart1.destroy();
 chart1=new Chart($("chartMain"),{
  type:"line",data:{labels,datasets},
  options:{responsive:true,maintainAspectRatio:false,
   plugins:{legend:{position:"bottom"}},
   scales:{x:{title:{display:true,text:"Variable independiente"}},y:{title:{display:true,text:"Valor"}}}}
 });
 const err=result.errorPoints||[];
 if(chart2)chart2.destroy();
 chart2=new Chart($("chartError"),{
  type:"bar",
  data:{labels:err.map(p=>p.x),datasets:[{label:"Error absoluto",data:err.map(p=>p.y),borderWidth:1}]},
  options:{responsive:true,maintainAspectRatio:false,
   plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
 });
}

function executeSimulation(){
 try{
  const p=readParameters(),scenario=$("scenario").value;
  let result;
  if(currentCase==="DETENCION")result=runDetencion(p,scenario);
  else if(currentCase==="DETERIORO")result=runDeterioro(p,scenario);
  else if(currentCase==="OSCILACIONES")result=runOscilaciones(p,scenario);
  else if(currentCase==="SENSORES")result=runSensores(p,scenario);
  const team=$("teamName").value.trim().slice(0,100)||"Equipo de desarrollo";
  result.methods=result.methods.map(m=>({...m,timeMs:0}));
  lastPayload={
   case:currentCase,
   scenario,
   parameters:p,
   input:{scenario,team,parameters:p},
   result
  };
  renderOutput(result);
  $("saveButton").disabled=false;
  showStatus("Simulación completada. Revisa los resultados y guarda el experimento si deseas conservarlo.");
 }catch(e){
  $("output").classList.add("hidden");
  $("saveButton").disabled=true;
  lastPayload=null;
  showStatus(e.message||"No se pudo completar el cálculo. Revisa los parámetros.",true);
 }
}

async function api(url,options={}){
 let response;
 try{response=await fetch(url,options)}
 catch(e){throw new Error("No se pudo conectar con el servidor. Comprueba tu conexión e inténtalo otra vez.")}
 const raw=await response.text();
 if(!raw.trim())throw new Error(`El servidor no devolvió información (HTTP ${response.status}). Revisa el registro de errores del hosting.`);
 let data;
 try{data=JSON.parse(raw)}
 catch(e){console.error("Respuesta PHP:",raw);throw new Error("El servidor respondió con un formato inesperado. No se pudo interpretar la respuesta.")}
 if(!response.ok||!data.success)throw new Error(data.message||`La operación no pudo completarse (HTTP ${response.status}).`);
 return data;
}

async function saveSimulation(){
 if(!lastPayload)return;
 $("saveButton").disabled=true;
 try{
  const data=await api("api.php?action=save",{
   method:"POST",headers:{"Content-Type":"application/json"},
   body:JSON.stringify(lastPayload)
  });
  showStatus(`Experimento guardado. Número de registro: ${data.id}`);
 }catch(e){
  showStatus(e.message,true);
  $("saveButton").disabled=false;
 }
}

async function loadHistory(){
 $("historyList").textContent="Cargando historial...";
 try{
  const data=await api("api.php?action=history");
  if(!data.items.length){
   $("historyList").textContent="No hay experimentos guardados.";
   return;
  }
  $("historyList").innerHTML=data.items.map(item=>`
   <div class="history-item">
    <div>
     <strong>#${esc(item.id)} · ${esc(item.nombre_caso)}</strong><br>
     <span>${esc(item.escenario)} · ${esc(item.fecha)} · ${esc(item.estado)} · ${esc(item.usuario_equipo)}</span>
    </div>
    <div class="history-actions">
     <button class="smallbtn" data-load="${Number(item.id)}">Recuperar</button>
     <button class="smallbtn" data-delete="${Number(item.id)}">Eliminar</button>
    </div>
   </div>`).join("");
 }catch(e){$("historyList").textContent=e.message}
}

async function recoverSimulation(id){
 try{
  const data=await api(`api.php?action=get&id=${encodeURIComponent(id)}`);
  const s=data.simulation;
  openCase(s.caso);
  $("scenario").value=s.escenario;
  $("teamName").value=s.usuario_equipo||"Equipo de desarrollo";
  const p=s.parametros||{};
  for(const [key,value] of Object.entries(p))if($(key))$(key).value=value;
  const saved=s.valor;
  if(!saved)throw new Error("El registro no contiene un resumen de resultados recuperable.");
  renderOutput(saved);
  showStatus(`Experimento #${id} recuperado desde MySQL. Se muestran los resultados guardados.`);
  lastPayload=null;
  $("saveButton").disabled=true;
 }catch(e){alert(e.message)}
}

async function deleteSimulation(id){
 if(!confirm(`¿Eliminar definitivamente el experimento #${id}?`))return;
 try{
  await api("api.php?action=delete",{
   method:"POST",headers:{"Content-Type":"application/json"},
   body:JSON.stringify({id})
  });
  await loadHistory();
 }catch(e){alert(e.message)}
}
async function deleteAll(){
 if(!confirm("¿Eliminar TODOS los experimentos guardados? Esta acción no se puede deshacer."))return;
 try{
  await api("api.php?action=deleteAll",{
   method:"POST",headers:{"Content-Type":"application/json"},
   body:JSON.stringify({confirm:true})
  });
  await loadHistory();
 }catch(e){alert(e.message)}
}

document.querySelectorAll("[data-case]").forEach(b=>b.addEventListener("click",()=>openCase(b.dataset.case)));
document.querySelectorAll("[data-open-case]").forEach(b=>b.addEventListener("click",()=>openCase(b.dataset.openCase)));
document.querySelectorAll("[data-view]").forEach(b=>b.addEventListener("click",()=>{
 if(b.dataset.view==="history"){showView("history");loadHistory()}
 else showView("home");
}));
$("backHome").addEventListener("click",()=>showView("home"));
$("runButton").addEventListener("click",executeSimulation);
$("saveButton").addEventListener("click",saveSimulation);
$("refreshHistory").addEventListener("click",loadHistory);
$("deleteAllButton").addEventListener("click",deleteAll);
$("historyList").addEventListener("click",e=>{
 const load=e.target.closest("[data-load]");
 const del=e.target.closest("[data-delete]");
 if(load)recoverSimulation(load.dataset.load);
 if(del)deleteSimulation(del.dataset.delete);
});
</script>
</body>
</html>
