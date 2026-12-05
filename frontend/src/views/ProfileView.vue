<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { authService } from '@/services/authService';
import { useAuthStore } from '@/stores/auth';
import { validarImagen, validarUsuarioFormulario } from '@/utils/validators';
import AlertBanner from '@/components/AlertBanner.vue';
import AvatarImg from '@/components/AvatarImg.vue';

const authStore = useAuthStore();

const nombreDeUsuario = ref('');
const password = ref('');
const currentFotoUrl = ref('');
const fotoFile = ref(null);
const previewUrl = ref('');
const fechaRegistro = ref('');

const loading = ref(true);
const saving = ref(false);
const alertType = ref('success');
const alertMessage = ref('');

const displayedPhoto = computed(() => previewUrl.value || currentFotoUrl.value);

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

  const error = validarImagen(file, { obligatorio: false });
  if (error) {
    fotoFile.value = null;
    event.target.value = '';
    alertType.value = 'error';
    alertMessage.value = error;
    return;
  }

  alertMessage.value = '';
  fotoFile.value = file;
  previewUrl.value = URL.createObjectURL(file);
}

async function cargarPerfil() {
  loading.value = true;
  const res = await authStore.fetchPerfil();
  loading.value = false;

  if (!res || !res.success) {
    alertType.value = 'error';
    alertMessage.value = res?.message || 'No se pudo cargar el perfil.';
    return;
  }

  const perfil = res.data || res.usuario || {};
  nombreDeUsuario.value = perfil.nombre_de_usuario || '';
  currentFotoUrl.value = perfil.foto || '';
  fechaRegistro.value = perfil.fecha_registro || '';
}

async function handleSubmit() {
  alertMessage.value = '';

  const error = validarUsuarioFormulario({
    nombre_de_usuario: nombreDeUsuario.value,
    password: password.value,
    fotoFile: fotoFile.value,
    requirePassword: false
  });

  if (error) {
    alertType.value = 'error';
    alertMessage.value = error;
    return;
  }

  const formData = new FormData();
  formData.append('nombre_de_usuario', nombreDeUsuario.value.trim());
  if (password.value) {
    formData.append('password', password.value);
  }
  if (fotoFile.value) {
    formData.append('foto', fotoFile.value);
  }

  saving.value = true;
  const res = await authService.editarPerfil(formData);
  saving.value = false;

  if (!res || !res.success) {
    alertType.value = 'error';
    alertMessage.value = res?.message || 'No se pudo actualizar el perfil.';
    return;
  }

  password.value = '';
  fotoFile.value = null;
  revokePreview();

  if (res.usuario) {
    authStore.updateUsuario(res.usuario);
    currentFotoUrl.value = res.usuario.foto || currentFotoUrl.value;
    nombreDeUsuario.value = res.usuario.nombre_de_usuario || nombreDeUsuario.value;
  } else {
    await cargarPerfil();
  }

  alertType.value = 'success';
  alertMessage.value = res.message || 'Perfil actualizado correctamente.';
}

onMounted(() => {
  cargarPerfil();
});

onBeforeUnmount(() => {
  revokePreview();
});
</script>

<template>
  <section class="container page page--narrow">
    <div class="page-header">
      <div>
        <h1>Mi Perfil</h1>
        <p class="page-subtitle">
          Actualiza tu nombre de usuario, contraseña o foto de perfil.
        </p>
      </div>
      <router-link to="/contactos" class="btn btn--ghost btn--sm">
        &larr; Volver a contactos
      </router-link>
    </div>

    <AlertBanner
      :type="alertType"
      :message="alertMessage"
      @close="alertMessage = ''"
    />

    <div v-if="loading" class="state-box">
      <div class="spinner"></div>
      <p>Cargando perfil...</p>
    </div>

    <form v-else class="card form" novalidate @submit.prevent="handleSubmit">
      <div class="avatar-upload">
        <AvatarImg
          :src="displayedPhoto"
          :name="nombreDeUsuario || 'Usuario'"
          size="xl"
        />
        <div class="avatar-upload__meta">
          <label for="perfil-foto" class="btn btn--secondary btn--sm">
            Cambiar foto de perfil
          </label>
          <input
            id="perfil-foto"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="sr-only"
            @change="onFileChange"
          />
          <span class="help-text">JPG, PNG o WEBP (máx. 5 MB)</span>
          <span v-if="fechaRegistro" class="help-text">
            Miembro desde: {{ fechaRegistro }}
          </span>
        </div>
      </div>

      <div class="form__group">
        <label for="perfil-usuario">Nombre de usuario *</label>
        <input
          id="perfil-usuario"
          v-model="nombreDeUsuario"
          type="text"
          maxlength="50"
          required
        />
      </div>

      <div class="form__group">
        <label for="perfil-password">Nueva contraseña (opcional)</label>
        <input
          id="perfil-password"
          v-model="password"
          type="password"
          placeholder="Déjalo vacío para conservar tu contraseña actual"
          autocomplete="new-password"
        />
      </div>

      <div class="form__actions">
        <button type="submit" class="btn btn--primary" :disabled="saving">
          {{ saving ? 'Guardando cambios...' : 'Guardar cambios' }}
        </button>
      </div>
    </form>
  </section>
</template>

