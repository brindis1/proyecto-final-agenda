import { getApiUrl } from '@/config/api';
import { useAuthStore } from '@/stores/auth';
import router from '@/router';

export async function apiFetch(endpoint, options = {}) {
  const {
    method = 'GET',
    body = null,
    isFormData = false,
    requiresAuth = true
  } = options;

  const apiUrl = await getApiUrl();
  const cleanEndpoint = endpoint.startsWith('/') ? endpoint : `/${endpoint}`;
  const url = `${apiUrl}${cleanEndpoint}`;

  const headers = {};
  const authStore = useAuthStore();

  if (requiresAuth && authStore.token) {
    headers['Authorization'] = `Bearer ${authStore.token}`;
  }

  let requestBody = undefined;
  if (body !== null && body !== undefined) {
    if (isFormData) {
      // No fijar Content-Type manualmente para que el navegador genere el boundary
      requestBody = body;
    } else {
      headers['Content-Type'] = 'application/json';
      requestBody = JSON.stringify(body);
    }
  } else if (method === 'POST' && !isFormData) {
    headers['Content-Type'] = 'application/json';
  }

  let response;
  try {
    response = await fetch(url, {
      method,
      headers,
      body: requestBody
    });
  } catch {
    return {
      success: false,
      message: 'No se pudo conectar con el servidor. Verifica la URL del API o tu conexión.'
    };
  }

  let data = null;
  try {
    data = await response.json();
  } catch {
    return {
      success: false,
      message: `Respuesta inválida del servidor (HTTP ${response.status}).`
    };
  }

  if (requiresAuth && response.status === 401) {
    authStore.clearSession();
    if (router.currentRoute.value.meta.requiresAuth) {
      router.push({ name: 'login', query: { expired: '1' } });
    }
  }

  return data;
}

