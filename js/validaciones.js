// Validaciones comunes para formularios

// Validar email
function validarEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Validar teléfono (10 dígitos, solo números)
function validarTelefono(telefono) {
    const re = /^\d{10}$/;
    return re.test(telefono);
}

// Validar matrícula (ejemplo: 8 dígitos, ajusta según necesidad)
function validarMatricula(matricula) {
    const re = /^\d{8}$/;
    return re.test(matricula);
}

// Validar que un campo no esté vacío
function campoNoVacio(valor) {
    return valor.trim() !== '';
}

// Mostrar mensaje de error junto al campo
function mostrarError(campo, mensaje) {
    const errorDiv = campo.parentNode.querySelector('.error-message');
    if (errorDiv) errorDiv.remove();
    const div = document.createElement('div');
    div.className = 'error-message';
    div.style.color = '#ef4444';
    div.style.fontSize = '0.8rem';
    div.style.marginTop = '0.25rem';
    div.textContent = mensaje;
    campo.parentNode.appendChild(div);
    campo.classList.add('input-error');
}

function limpiarError(campo) {
    const errorDiv = campo.parentNode.querySelector('.error-message');
    if (errorDiv) errorDiv.remove();
    campo.classList.remove('input-error');
}

// Validar formulario de login
function validarLogin(form) {
    let valido = true;
    const email = form.querySelector('[name="correo"]');
    const password = form.querySelector('[name="contraseña"]');
    if (!campoNoVacio(email.value)) {
        mostrarError(email, 'El correo es obligatorio');
        valido = false;
    } else if (!validarEmail(email.value)) {
        mostrarError(email, 'Correo inválido');
        valido = false;
    } else {
        limpiarError(email);
    }
    if (!campoNoVacio(password.value)) {
        mostrarError(password, 'La contraseña es obligatoria');
        valido = false;
    } else {
        limpiarError(password);
    }
    return valido;
}

// Validar alta de alumno
function validarAltaAlumno(form) {
    let valido = true;
    const nombre = form.querySelector('[name="nombre"]');
    const apellido = form.querySelector('[name="apellido"]');
    const email = form.querySelector('[name="email"]');
    const matricula = form.querySelector('[name="matricula"]');
    const telefono = form.querySelector('[name="telefono"]');

    if (!campoNoVacio(nombre.value)) { mostrarError(nombre, 'Nombre obligatorio'); valido = false; } else { limpiarError(nombre); }
    if (!campoNoVacio(apellido.value)) { mostrarError(apellido, 'Apellido obligatorio'); valido = false; } else { limpiarError(apellido); }
    if (!campoNoVacio(email.value)) { mostrarError(email, 'Email obligatorio'); valido = false; }
    else if (!validarEmail(email.value)) { mostrarError(email, 'Email inválido'); valido = false; }
    else { limpiarError(email); }
    if (!campoNoVacio(matricula.value)) { mostrarError(matricula, 'Matrícula obligatoria'); valido = false; }
    else if (!validarMatricula(matricula.value)) { mostrarError(matricula, 'Matrícula debe tener 8 dígitos'); valido = false; }
    else { limpiarError(matricula); }
    if (telefono && campoNoVacio(telefono.value) && !validarTelefono(telefono.value)) {
        mostrarError(telefono, 'Teléfono debe tener 10 dígitos');
        valido = false;
    } else if (telefono) { limpiarError(telefono); }
    return valido;
}

// Validar alta de maestro
function validarAltaMaestro(form) {
    let valido = true;
    const nombre = form.querySelector('[name="nombre"]');
    const apellido = form.querySelector('[name="apellido"]');
    const email = form.querySelector('[name="email"]');
    if (!campoNoVacio(nombre.value)) { mostrarError(nombre, 'Nombre obligatorio'); valido = false; } else { limpiarError(nombre); }
    if (!campoNoVacio(apellido.value)) { mostrarError(apellido, 'Apellido obligatorio'); valido = false; } else { limpiarError(apellido); }
    if (!campoNoVacio(email.value)) { mostrarError(email, 'Email obligatorio'); valido = false; }
    else if (!validarEmail(email.value)) { mostrarError(email, 'Email inválido'); valido = false; }
    else { limpiarError(email); }
    return valido;
}

// Validar formulario de perfil (alumno o maestro)
function validarPerfil(form) {
    let valido = true;
    const correo = form.querySelector('[name="correo"]');
    if (!campoNoVacio(correo.value)) { mostrarError(correo, 'Correo obligatorio'); valido = false; }
    else if (!validarEmail(correo.value)) { mostrarError(correo, 'Correo inválido'); valido = false; }
    else { limpiarError(correo); }
    return valido;
}

// Auto-aplicar validaciones a formularios con clase 'validar-cliente'
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form.validar-cliente');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let esValido = true;
            if (form.id === 'form-login') esValido = validarLogin(form);
            else if (form.id === 'form-alta-alumno') esValido = validarAltaAlumno(form);
            else if (form.id === 'form-alta-maestro') esValido = validarAltaMaestro(form);
            else if (form.classList.contains('perfil-form')) esValido = validarPerfil(form);
            if (!esValido) e.preventDefault();
        });
    });
});