function mostrarMensajeExito() {
    const modal = document.createElement('div');
    modal.className = 'loginMensaje';
    modal.innerHTML = `<div class="loginMensaje__texto"><img src="img/iconos_utiles/check.png" alt="check_verde"><h2>INICIASTE SESIÓN CORRECTAMENTE</h2></div>`;
    document.body.appendChild(modal);
    setTimeout(() => modal.remove(), 1500);
}