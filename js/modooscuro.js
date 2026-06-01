document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggleModo');
    const icono = document.getElementById('iconoModo');
    const lunaIcon = 'https://cdn-icons-png.flaticon.com/512/6714/6714978.png';
    const solIcon = 'https://cdn-icons-png.flaticon.com/512/869/869869.png';
    function actualizarIcono() {
        icono.src = document.body.classList.contains('modo-oscuro') ? lunaIcon : solIcon;
    }
    toggleBtn.addEventListener('click', () => {
        document.body.classList.toggle('modo-oscuro');
        localStorage.setItem('modo', document.body.classList.contains('modo-oscuro') ? 'oscuro' : 'claro');
        actualizarIcono();
    });
    actualizarIcono();
});