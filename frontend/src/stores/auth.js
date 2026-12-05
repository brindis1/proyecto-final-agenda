import { defineStore } from 'pinia';
import { authService } from '@/services/authService';

const TOKEN_KEY = 'agenda_token';
const USER_KEY = 'agenda_usuario';

function readStoredUser() {
  try {
    const raw = localStorage.getItem(USER_KEY);
    return raw ? JSON.parse(raw) : null;
  } catch {
    return null;
  }
}

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: localStorage.getItem(TOKEN_KEY) || '',
    usuario: readStoredUser()
  }),

  getters: {
    isAuthenticated: (state) => Boolean(state.token)
  },

  actions: {
    setSession(token, usuario) {
      this.token = token || '';
      this.usuario = usuario || null;
      if (this.token) {
        localStorage.setItem(TOKEN_KEY, this.token);
      } else {
        localStorage.removeItem(TOKEN_KEY);
      }
      if (this.usuario) {
        localStorage.setItem(USER_KEY, JSON.stringify(this.usuario));
      } else {
        localStorage.removeItem(USER_KEY);
      }
    },

    updateUsuario(usuario) {
      this.usuario = { ...(this.usuario || {}), ...(usuario || {}) };
      localStorage.setItem(USER_KEY, JSON.stringify(this.usuario));
    },

    clearSession() {
      this.token = '';
      this.usuario = null;
      localStorage.removeItem(TOKEN_KEY);
      localStorage.removeItem(USER_KEY);
    },

    async fetchPerfil() {
      if (!this.token) {
        return null;
      }
      const res = await authService.obtenerPerfil();
      if (res && res.success) {
        const perfil = res.data || res.usuario || null;
        if (perfil) {
          this.updateUsuario(perfil);
        }
        return res;
      }
      return res;
    },

    async logout() {
      try {
        if (this.token) {
          await authService.logout();
        }
      } finally {
        this.clearSession();
      }
    }
  }
});

