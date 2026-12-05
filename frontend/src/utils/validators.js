const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
const ALLOWED_IMAGE_EXTENSIONS = /\.(jpe?g|png|webp)$/i;
const MAX_IMAGE_BYTES = 5 * 1024 * 1024;

export function validarImagen(file, { obligatorio = false } = {}) {
  if (!file) {
    return obligatorio ? 'Debes seleccionar una fotografía.' : '';
  }

  const tipoValido = ALLOWED_IMAGE_TYPES.includes(file.type);
  const extValida = ALLOWED_IMAGE_EXTENSIONS.test(file.name || '');

  if (!tipoValido && !extValida) {
    return 'Formato de imagen no válido. Solo se permiten JPG, PNG o WEBP.';
  }

  if (file.size > MAX_IMAGE_BYTES) {
    return 'La imagen supera el tamaño máximo permitido de 5 MB.';
  }

  return '';
}

export function validarUsuarioFormulario({
  nombre_de_usuario,
  password,
  fotoFile,
  requirePassword = true
}) {
  const usuario = String(nombre_de_usuario || '').trim();
  const clave = String(password || '');

  if (!usuario) {
    return 'El nombre de usuario es obligatorio.';
  }
  if (usuario.length < 3 || usuario.length > 50) {
    return 'El nombre de usuario debe tener entre 3 y 50 caracteres.';
  }

  if (requirePassword && !clave) {
    return 'La contraseña es obligatoria.';
  }
  if (clave && clave.length < 6) {
    return 'La contraseña debe tener al menos 6 caracteres.';
  }

  const errorFoto = validarImagen(fotoFile, { obligatorio: false });
  if (errorFoto) {
    return errorFoto;
  }

  return '';
}

export function validarContactoFormulario({
  nombre,
  apellido,
  telefono,
  email,
  direccion,
  fotoFile,
  requireFoto = false
}) {
  const nombreLimpio = String(nombre || '').trim();
  const apellidoLimpio = String(apellido || '').trim();
  const telefonoLimpio = String(telefono || '').trim();
  const emailLimpio = String(email || '').trim();
  const direccionLimpia = String(direccion || '').trim();

  if (!nombreLimpio) {
    return 'El nombre del contacto es obligatorio.';
  }
  if (nombreLimpio.length > 100) {
    return 'El nombre no puede superar los 100 caracteres.';
  }
  if (apellidoLimpio.length > 100) {
    return 'El apellido no puede superar los 100 caracteres.';
  }

  if (!telefonoLimpio) {
    return 'El teléfono del contacto es obligatorio.';
  }
  if (!/^[0-9+\-\s()]{7,20}$/.test(telefonoLimpio)) {
    return 'Ingresa un número de teléfono válido (7 a 20 caracteres).';
  }

  if (emailLimpio) {
    if (emailLimpio.length > 120 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailLimpio)) {
      return 'El correo electrónico no tiene un formato válido.';
    }
  }

  if (direccionLimpia.length > 255) {
    return 'La dirección no puede superar los 255 caracteres.';
  }

  const errorFoto = validarImagen(fotoFile, { obligatorio: requireFoto });
  if (errorFoto) {
    return errorFoto;
  }

  return '';
}

