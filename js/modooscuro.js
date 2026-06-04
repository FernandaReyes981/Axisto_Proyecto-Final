document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggleModo');
    const icono = document.getElementById('iconoModo');
    const lunaIcon = 'https://cdn-icons-png.flaticon.com/512/6714/6714978.png';
    const solIcon = 'https://cdn-icons-png.flaticon.com/512/869/869869.png';

    function actualizarIcono() {
        if (icono) {
            icono.src = document.body.classList.contains('modo-oscuro') ? lunaIcon : solIcon;
        }
    }

    // Aplicar modo guardado al cargar
    if (localStorage.getItem('modo') === 'oscuro') {
        document.body.classList.add('modo-oscuro');
    } else {
        // Asegurar que la clase no esté presente si el modo es claro
        document.body.classList.remove('modo-oscuro');
    }
    actualizarIcono();

    // Alternar modo al hacer clic
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            document.body.classList.toggle('modo-oscuro');
            const isDark = document.body.classList.contains('modo-oscuro');
            localStorage.setItem('modo', isDark ? 'oscuro' : 'claro');
            actualizarIcono();
        });
    }
});