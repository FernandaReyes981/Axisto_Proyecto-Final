document.addEventListener('DOMContentLoaded', function() {
    fetch('../propiedades/total_maestros.php').then(r=>r.json()).then(d=>{if(d.status==='success') document.getElementById('total-maestros').textContent=d.total_maestros;});
    fetch('../propiedades/total_carreras.php').then(r=>r.json()).then(d=>{if(d.status==='success') document.getElementById('total-carreras').textContent=d.total_carreras;});
    fetch('../propiedades/total_materias.php').then(r=>r.json()).then(d=>{if(d.status==='success') document.getElementById('total-materias').textContent=d.total_materias;});
    fetch('../propiedades/total_grupos.php').then(r=>r.json()).then(d=>{if(d.status==='success') document.getElementById('total-grupos').textContent=d.total_grupos;});
});