// Sistema de notificaciones personalizadas (centradas, con modo oscuro)
function mostrarNotificacion(mensaje, tipo, onClose) {
    // Eliminar notificación previa si existe
    const existing = document.querySelector('.custom-notificacion');
    if (existing) existing.remove();

    const notif = document.createElement('div');
    notif.className = `custom-notificacion ${tipo === 'success' ? 'exito' : 'error'}`;
    notif.innerHTML = `
        <div class="notificacion-contenido">
            <p>${mensaje}</p>
            <button class="notificacion-cerrar">Aceptar</button>
        </div>
    `;
    document.body.appendChild(notif);

    // Estilos básicos (se complementan con CSS global, pero los ponemos inline para asegurar)
    notif.style.position = 'fixed';
    notif.style.top = '0';
    notif.style.left = '0';
    notif.style.width = '100%';
    notif.style.height = '100%';
    notif.style.display = 'flex';
    notif.style.alignItems = 'center';
    notif.style.justifyContent = 'center';
    notif.style.zIndex = '10001';
    notif.style.backgroundColor = 'rgba(0,0,0,0.5)';
    notif.style.backdropFilter = 'blur(3px)';

    const cerrarBtn = notif.querySelector('.notificacion-cerrar');
    cerrarBtn.addEventListener('click', () => {
        notif.remove();
        if (onClose && typeof onClose === 'function') onClose();
    });

    // Cerrar automáticamente después de 3 segundos
    setTimeout(() => {
        if (document.body.contains(notif)) notif.remove();
    }, 3000);
}