<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistema de Asistencia</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial}
body{background:#f1f5f9;padding:20px}
.container{max-width:1000px;margin:0 auto;background:#fff;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);padding:30px}
h1{color:#991b1b;text-align:center;margin-bottom:10px}
.sub{color:#64748b;text-align:center;margin-bottom:30px}

.tabs{display:flex;gap:10px;margin-bottom:20px;border-bottom:2px solid #e2e8f0}
.tab-btn{padding:12px 24px;background:none;border:none;font-size:16px;cursor:pointer;color:#64748b;border-bottom:3px solid transparent}
.tab-btn.activo{color:#991b1b;border-color:#991b1b;font-weight:bold}

.tab{display:none}
.tab.activo{display:block}

.grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.campo label{display:block;margin-bottom:6px;font-weight:600;color:#334155}
.campo input,.campo select{width:100%;padding:10px;border:2px solid #cbd5e1;border-radius:6px;font-size:15px}
.btn{background:#991b1b;color:#fff;padding:12px 20px;border:none;border-radius:6px;cursor:pointer;font-weight:bold}
.btn:hover{background:#7f1d1d}
.btn-sec{background:#64748b}

table{width:100%;border-collapse:collapse;margin-top:15px}
th{background:#991b1b;color:#fff;padding:12px;text-align:left}
td{padding:12px;border-bottom:1px solid #e2e8f0}
.badge{padding:4px 10px;border-radius:20px;font-size:12px;font-weight:bold}
.presente{background:#dcfce7;color:#166534}
.tarde{background:#fef9c3;color:#854d0e}
.falta{background:#fee2e2;color:#991b1b}
.btn-mini{padding:6px 10px;font-size:12px;margin-right:5px}
</style>
</head>
<body>

<div class="container">
    <h1>📋 Sistema de Asistencia</h1>
    <p class="sub">Registro básico - Datos se guardan en tu navegador</p>

    <div class="tabs">
        <button class="tab-btn activo" onclick="cambiarTab('alumnos')">1. Alumnos</button>
        <button class="tab-btn" onclick="cambiarTab('asistencia')">2. Pasar Asistencia</button>
        <button class="tab-btn" onclick="cambiarTab('reporte')">3. Reporte</button>
    </div>

    <!-- TAB 1: REGISTRAR ALUMNOS -->
    <div id="alumnos" class="tab activo">
        <h2>Registrar Alumno</h2>
        <div class="grid">
            <div class="campo">
                <label>Código</label>
                <input type="text" id="cod" placeholder="A001">
            </div>
            <div class="campo">
                <label>Nombres y Apellidos</label>
                <input type="text" id="nom" placeholder="Juan Perez">
            </div>
        </div>
        <button class="btn" onclick="agregarAlumno()">+ Agregar Alumno</button>

        <h3 style="margin-top:30px">Lista de Alumnos</h3>
        <table id="tablaAlumnos">
            <thead><tr><th>Código</th><th>Nombre</th><th>Acción</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>

    <!-- TAB 2: PASAR ASISTENCIA -->
    <div id="asistencia" class="tab">
        <h2>Pasar Asistencia - <span id="fechaHoy"></span></h2>
        <table id="tablaAsistencia">
            <thead><tr><th>Código</th><th>Alumno</th><th>Estado</th></tr></thead>
            <tbody></tbody>
        </table>
        <button class="btn" style="margin-top:15px" onclick="guardarAsistencia()">💾 Guardar Asistencia del Día</button>
    </div>

    <!-- TAB 3: REPORTE -->
    <div id="reporte" class="tab">
        <h2>Reporte de Asistencias</h2>
        <div class="campo">
            <label>Filtrar por Alumno</label>
            <select id="filtroAlumno" onchange="cargarReporte()">
                <option value="">Todos</option>
            </select>
        </div>
        <table id="tablaReporte">
            <thead><tr><th>Fecha</th><th>Código</th><th>Alumno</th><th>Estado</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>

</div>

<script>
// DATOS EN MEMORIA
let alumnos = JSON.parse(localStorage.getItem('alumnos')) || [];
let asistencias = JSON.parse(localStorage.getItem('asistencias')) || [];

// MOSTRAR FECHA
document.getElementById('fechaHoy').innerText = new Date().toLocaleDateString('es-PE');

function cambiarTab(tab){
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('activo'));
    document.querySelectorAll('.tab').forEach(t=>t.classList.remove('activo'));
    document.getElementById(tab).classList.add('activo');
    event.target.classList.add('activo');

    if(tab == 'asistencia') cargarTablaAsistencia();
    if(tab == 'reporte') cargarReporte();
}

// GUARDAR EN LOCALSTORAGE
function guardarDatos(){
    localStorage.setItem('alumnos', JSON.stringify(alumnos));
    localStorage.setItem('asistencias', JSON.stringify(asistencias));
}

// 1. AGREGAR ALUMNO
function agregarAlumno(){
    const cod = document.getElementById('cod').value.trim();
    const nom = document.getElementById('nom').value.trim();
    if(!cod ||!nom) return alert('Completa ambos campos');
    if(alumnos.find(a=>a.cod==cod)) return alert('Código ya existe');

    alumnos.push({cod, nom});
    guardarDatos();
    document.getElementById('cod').value = '';
    document.getElementById('nom').value = '';
    cargarAlumnos();
}

function cargarAlumnos(){
    const tbody = document.querySelector('#tablaAlumnos tbody');
    tbody.innerHTML = '';
    alumnos.forEach((a,i)=>{
        tbody.innerHTML += `<tr>
            <td>${a.cod}</td>
            <td>${a.nom}</td>
            <td><button class="btn btn-sec btn-mini" onclick="eliminarAlumno(${i})">Eliminar</button></td>
        </tr>`;
    });

    // Cargar select de filtro
    const select = document.getElementById('filtroAlumno');
    select.innerHTML = '<option value="">Todos</option>';
    alumnos.forEach(a=> select.innerHTML += `<option value="${a.cod}">${a.nom}</option>`);
}

function eliminarAlumno(i){
    if(confirm('¿Eliminar alumno?')){
        alumnos.splice(i,1);
        guardarDatos();
        cargarAlumnos();
    }
}

// 2. PASAR ASISTENCIA
function cargarTablaAsistencia(){
    const tbody = document.querySelector('#tablaAsistencia tbody');
    tbody.innerHTML = '';
    alumnos.forEach(a=>{
        tbody.innerHTML += `<tr>
            <td>${a.cod}</td>
            <td>${a.nom}</td>
            <td>
                <select id="est_${a.cod}">
                    <option value="Presente">Presente</option>
                    <option value="Tarde">Tarde</option>
                    <option value="Falta">Falta</option>
                </select>
            </td>
        </tr>`;
    });
}

function guardarAsistencia(){
    const fecha = new Date().toISOString().split('T')[0];
    // Borrar asistencia del dia si ya existia
    asistencias = asistencias.filter(a=>a.fecha!= fecha);

    alumnos.forEach(a=>{
        const estado = document.getElementById(`est_${a.cod}`).value;
        asistencias.push({fecha, cod:a.cod, nom:a.nom, estado});
    });
    guardarDatos();
    alert('✓ Asistencia guardada');
}

// 3. REPORTE
function cargarReporte(){
    const filtro = document.getElementById('filtroAlumno').value;
    const tbody = document.querySelector('#tablaReporte tbody');
    tbody.innerHTML = '';

    let datos = filtro? asistencias.filter(a=>a.cod==filtro) : asistencias;
    datos.sort((a,b)=> b.fecha.localeCompare(a.fecha));

    datos.forEach(a=>{
        const clase = a.estado.toLowerCase();
        tbody.innerHTML += `<tr>
            <td>${a.fecha}</td>
            <td>${a.cod}</td>
            <td>${a.nom}</td>
            <td><span class="badge ${clase}">${a.estado}</span></td>
        </tr>`;
    });
}

// CARGAR AL INICIO
cargarAlumnos();
</script>

</body>
</html>