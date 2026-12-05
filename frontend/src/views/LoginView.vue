<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { authService } from '@/services/authService';
import { useAuthStore } from '@/stores/auth';
import AlertBanner from '@/components/AlertBanner.vue';

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

const nombreDeUsuario = ref('');
const password = ref('');
const loading = ref(false);
const alertType = ref('error');
const alertMessage = ref('');

onMounted(() => {
  if (route.query.registered === '1') {
    alertType.value = 'success';
    alertMessage.value = 'Cuenta creada correctamente. Ahora puedes iniciar sesión.';
  } else if (route.query.expired === '1') {
    alertType.value = 'error';
    alertMessage.value = 'Tu sesión expiró. Por favor, inicia sesión de nuevo.';
  }
});

async function handleSubmit() {
  alertMessage.value = '';

  const usuario = nombreDeUsuario.value.trim();
  const clave = password.value;

  if (!usuario || !clave) {
    alertType.value = 'error';
    alertMessage.value = 'Debes ingresar tu nombre de usuario y contraseña.';
    return;
  }

  loading.value = true;
  const res = await authService.login({
    nombre_de_usuario: usuario,
    password: clave
  });
  loading.value = false;

  if (!res || !res.success || !res.token) {
    alertType.value = 'error';
    alertMessage.value = res?.message || 'No se pudo iniciar sesión.';
    return;
  }

  authStore.setSession(res.token, res.usuario || { nombre_de_usuario: usuario, foto: '' });
  router.push({ name: 'contactos' });
}
</script>

<template>
  <section class="auth-page">
    <div class="auth-card">
      <div class="auth-card__header">
        <div class="auth-card__badge">Agenda de Contactos</div>
        <h1>Iniciar sesión</h1>
        <p>Accede a tu libreta personal de contactos.</p>
      </div>

      <AlertBanner
        :type="alertType"
        :message="alertMessage"
        @close="alertMessage = ''"
      />

      <form class="form" novalidate @submit.prevent="handleSubmit">
        <div class="form__group">
          <label for="login-usuario">Nombre de usuario *</label>
          <input
            id="login-usuario"
            v-model="nombreDeUsuario"
            type="text"
            placeholder="Ej. admin"
            autocomplete="username"
            required
          />
        </div>

        <div class="form__group">
          <label for="login-password">Contraseña *</label>
          <input
            id="login-password"
            v-model="password"
            type="password"
            placeholder="Ingresa tu contraseña"
            autocomplete="current-password"
            required
          />
        </div>

        <button type="submit" class="btn btn--primary btn--block" :disabled="loading">
          {{ loading ? 'Ingresando...' : 'Iniciar sesión' }}
        </button>
      </form>

      <p class="auth-card__footer">
        ¿No tienes cuenta?
        <router-link to="/registro">Regístrate aquí</router-link>
      </p>
    </div>
  </section>
</template>

