document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btnEscanearQR');
    if (!btn) return;

    btn.addEventListener('click', function(e) {
        e.preventDefault();

        if (typeof Html5Qrcode === 'undefined') {
            alert('Librería QR no cargada. Recarga la página.');
            return;
        }

        // Crear modal con tus clases CSS
        const modal = document.createElement('div');
        modal.className = 'modal-escaner';
        const content = document.createElement('div');
        content.className = 'modal-escaner-content';
        content.innerHTML = `
            <h3>Escanear QR</h3>
            <div id="qr-reader" style="width:100%;"></div>
            <button class="btn-cerrar">Cerrar</button>
            <p class="mensaje"></p>
        `;
        modal.appendChild(content);
        document.body.appendChild(modal);

        const mensajeElem = content.querySelector('.mensaje');
        const cerrarBtn = content.querySelector('.btn-cerrar');
        let scanner = null;
        let scanning = false;

        const limpiar = () => {
            if (scanner && scanning) {
                scanner.stop().catch(() => {});
            }
            if (modal.parentNode) modal.remove();
        };
        cerrarBtn.onclick = limpiar;

        function iniciarEscaner() {
            scanner = new Html5Qrcode("qr-reader");
            // Configuración mejorada para móvil: qrbox más grande y adaptativo
            const config = {
                fps: 10,
                qrbox: function(viewfinderWidth, viewfinderHeight) {
                    let size = Math.min(viewfinderWidth, viewfinderHeight) * 0.7;
                    return { width: size, height: size };
                }
            };
            scanner.start({ facingMode: "environment" }, config,
                (decodedText) => {
                    if (scanning) {
                        scanning = false;
                        mensajeElem.textContent = 'Registrando asistencia...';
                        scanner.stop().catch(() => {});
                        fetch('../propiedades/registrar_asistencia.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ qr_data: decodedText })
                        })
                        .then(r => r.json())
                        .then(data => {
                            mensajeElem.textContent = data.message;
                            mensajeElem.style.color = data.status === 'success' ? 'green' : 'red';
                            setTimeout(limpiar, 2000);
                        })
                        .catch(() => {
                            mensajeElem.textContent = 'Error de conexión';
                            mensajeElem.style.color = 'red';
                            setTimeout(limpiar, 2000);
                        });
                    }
                },
                (err) => console.debug(err)
            ).then(() => {
                scanning = true;
                mensajeElem.textContent = 'Cámara activa. Apunta al QR.';
                mensajeElem.style.color = 'green';
            }).catch(err => {
                mensajeElem.textContent = 'Error al iniciar escáner: ' + err.message;
                setTimeout(limpiar, 3000);
            });
        }

        // Pedir permiso explícito antes (especialmente importante en móvil)
        mensajeElem.textContent = 'Solicitando permiso de cámara...';
        mensajeElem.style.color = 'blue';
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                stream.getTracks().forEach(track => track.stop());
                iniciarEscaner();
            })
            .catch(err => {
                let errorMsg = 'No se pudo acceder a la cámara. ';
                if (err.name === 'NotAllowedError') errorMsg += 'Permiso denegado.';
                else errorMsg += err.message;
                mensajeElem.textContent = errorMsg;
                mensajeElem.style.color = 'red';
                setTimeout(limpiar, 3000);
            });
    });
});