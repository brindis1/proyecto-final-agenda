<script setup>
import { onBeforeUnmount, ref } from 'vue';
import { useRouter } from 'vue-router';
import { authService } from '@/services/authService';
import { validarImagen, validarUsuarioFormulario } from '@/utils/validators';
import AlertBanner from '@/components/AlertBanner.vue';
import AvatarImg from '@/components/AvatarImg.vue';

const router = useRouter();

const nombreDeUsuario = ref('');
const password = ref('');
const fotoFile = ref(null);
const previewUrl = ref('');
const loading = ref(false);
const alertType = ref('error');
const alertMessage = ref('');

function revokePreview() {
  if (previewUrl.value) {
    URL.revokeObjectURL(previewUrl.value);
    previewUrl.value = '';
  }
}

function onFileChange(event) {
  const file = event.target.files?.[0] || null;
  revokePreview();

  if (!file) {
    fotoFile.value = null;
    return;
  }

  const errorFoto = validarImagen(file, { obligatorio: false });
  if (errorFoto) {
    fotoFile.value = null;
    event.target.value = '';
    alertType.value = 'error';
    alertMessage.value = errorFoto;
    return;
  }

  alertMessage.value = '';
  fotoFile.value = file;
  previewUrl.value = URL.createObjectURL(file);
}

async function handleSubmit() {
  alertMessage.value = '';

  const error = validarUsuarioFormulario({
    nombre_de_usuario: nombreDeUsuario.value,
    password: password.value,
    fotoFile: fotoFile.value,
    requirePassword: true
  });

  if (error) {
    alertType.value = 'error';
    alertMessage.value = error;
    return;
  }

  const formData = new FormData();
  formData.append('nombre_de_usuario', nombreDeUsuario.value.trim());
  formData.append('password', password.value);
  if (fotoFile.value) {
    formData.append('foto', fotoFile.value);
  }

  loading.value = true;
  const res = await authService.registrar(formData);
  loading.value = false;

  if (!res || !res.success) {
    alertType.value = 'error';
    alertMessage.value = res?.message || 'No se pudo completar el registro.';
    return;
  }

  router.push({ name: 'login', query: { registered: '1' } });
}

onBeforeUnmount(() => {
  revokePreview();
});
</script>

<template>
  <section class="auth-page">
    <div class="auth-card">
      <div class="auth-card__header">
        <div class="auth-card__badge">Crear cuenta</div>
        <h1>Registro de usuario</h1>
        <p>Crea tu cuenta para gestionar tus contactos de forma privada.</p>
      </div>

      <AlertBanner
        :type="alertType"
        :message="alertMessage"
        @close="alertMessage = ''"
      />

      <form class="form" novalidate @submit.prevent="handleSubmit">
        <div class="avatar-upload">
          <AvatarImg
            :src="previewUrl"
            :name="nombreDeUsuario || 'U'"
            size="lg"
          />
          <div class="avatar-upload__meta">
            <label for="reg-foto" class="btn btn--secondary btn--sm">
              Elegir foto (opcional)
            </label>
            <input
              id="reg-foto"
              type="file"
              accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
              class="sr-only"
              @change="onFileChange"
            />
            <span class="help-text">JPG, PNG o WEBP (máx. 5 MB)</span>
          </div>
        </div>

        <div class="form__group">
          <label for="reg-usuario">Nombre de usuario *</label>
          <input
            id="reg-usuario"
            v-model="nombreDeUsuario"
            type="text"
            placeholder="Mínimo 3 caracteres"
            autocomplete="username"
            required
          />
        </div>

        <div class="form__group">
          <label for="reg-password">Contraseña *</label>
          <input
            id="reg-password"
            v-model="password"
            type="password"
            placeholder="Mínimo 6 caracteres"
            autocomplete="new-password"
            required
          />
        </div>

        <button type="submit" class="btn btn--primary btn--block" :disabled="loading">
          {{ loading ? 'Registrando...' : 'Crear cuenta' }}
        </button>
      </form>

      <p class="auth-card__footer">
        ¿Ya tienes una cuenta?
        <router-link to="/login">Inicia sesión</router-link>
      </p>
    </div>
  </section>
</template>

