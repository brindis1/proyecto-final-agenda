import { apiFetch } from './http';

export const authService = {
  login(credenciales) {
    return apiFetch('/auth/login.php', {
      method: 'POST',
      body: credenciales,
      requiresAuth: false
    });
  },

  registrar(formData) {
    return apiFetch('/auth/registrar.php', {
      method: 'POST',
      body: formData,
      isFormData: true,
      requiresAuth: false
    });
  },

  obtenerPerfil() {
    return apiFetch('/auth/perfil.php', {
      method: 'GET',
      requiresAuth: true
    });
  },

  editarPerfil(formData) {
    return apiFetch('/auth/editar.php', {
      method: 'POST',
      body: formData,
      isFormData: true,
      requiresAuth: true
    });
  },

  logout() {
    return apiFetch('/auth/logout.php', {
      method: 'POST',
      body: {},
      requiresAuth: true
    });
  }
};

