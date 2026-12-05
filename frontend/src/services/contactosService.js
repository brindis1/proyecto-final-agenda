import { apiFetch } from './http';

export const contactosService = {
  listar() {
    return apiFetch('/contactos/listar.php', {
      method: 'GET',
      requiresAuth: true
    });
  },

  detalle(id) {
    return apiFetch(`/contactos/detalle.php?id=${encodeURIComponent(id)}`, {
      method: 'GET',
      requiresAuth: true
    });
  },

  crear(formData) {
    return apiFetch('/contactos/crear.php', {
      method: 'POST',
      body: formData,
      isFormData: true,
      requiresAuth: true
    });
  },

  actualizar(formData) {
    return apiFetch('/contactos/actualizar.php', {
      method: 'POST',
      body: formData,
      isFormData: true,
      requiresAuth: true
    });
  },

  eliminar(id) {
    return apiFetch('/contactos/eliminar.php', {
      method: 'POST',
      body: { id: Number(id) },
      requiresAuth: true
    });
  }
};

