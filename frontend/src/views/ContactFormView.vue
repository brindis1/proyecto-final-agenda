<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { contactosService } from '@/services/contactosService';
import { validarContactoFormulario, validarImagen } from '@/utils/validators';
import AlertBanner from '@/components/AlertBanner.vue';
import AvatarImg from '@/components/AvatarImg.vue';

const route = useRoute();
const router = useRouter();

const isEditMode = computed(() => Boolean(route.params.id));

const form = reactive({
  nombre: '',
  apellido: '',
  telefono: '',
  email: '',
  direccion: '',
  notas: ''
});

const currentFotoUrl = ref('');
const fotoFile = ref(null);
const previewUrl = ref('');

const loadingData = ref(false);
const submitting = ref(false);
const alertType = ref('error');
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

  const error = validarImagen(file, { obligatorio: !isEditMode.value });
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

async function cargarContacto() {
  if (!isEditMode.value) return;

  loadingData.value = true;
  const res = await contactosService.detalle(route.params.id);
  loadingData.value = false;

  if (!res || !res.success || !res.data) {
    alertType.value = 'error';
    alertMessage.value = res?.message || 'No se pudo cargar la información del contacto.';
    return;
  }

  const c = res.data;
  form.nombre = c.nombre || '';
  form.apellido = c.apellido || '';
  form.telefono = c.telefono || '';
  form.email = c.email || '';
  form.direccion = c.direccion || '';
  form.notas = c.notas || '';
  currentFotoUrl.value = c.foto || '';
}

async function handleSubmit() {
  alertMessage.value = '';

  const error = validarContactoFormulario({
    ...form,
    fotoFile: fotoFile.value,
    requireFoto: !isEditMode.value
  });

  if (error) {
    alertType.value = 'error';
    alertMessage.value = error;
    return;
  }

  const formData = new FormData();
  if (isEditMode.value) {
    formData.append('id', String(route.params.id));
  }
  formData.append('nombre', form.nombre.trim());
  formData.append('apellido', form.apellido.trim());
  formData.append('telefono', form.telefono.trim());
  formData.append('email', form.email.trim());
  formData.append('direccion', form.direccion.trim());
  formData.append('notas', form.notas.trim());

  if (fotoFile.value) {
    formData.append('foto', fotoFile.value);
  }

  submitting.value = true;
  const res = isEditMode.value
    ? await contactosService.actualizar(formData)
    : await contactosService.crear(formData);
  submitting.value = false;

  if (!res || !res.success) {
    alertType.value = 'error';
    alertMessage.value = res?.message || 'No se pudo guardar el contacto.';
    return;
  }

  router.push({
    name: 'contactos',
    query: {
      msg:
        res.message ||
        (isEditMode.value
          ? 'Contacto actualizado correctamente.'
          : 'Contacto creado correctamente.')
    }
  });
}

onMounted(() => {
  cargarContacto();
});

onBeforeUnmount(() => {
  revokePreview();
});
</script>

<template>
  <section class="container page page--narrow">
    <div class="page-header">
      <div>
        <h1>{{ isEditMode ? 'Editar Contacto' : 'Nuevo Contacto' }}</h1>
        <p class="page-subtitle">
          {{
            isEditMode
              ? 'Modifica los datos del contacto. Si no eliges nueva foto, se conservará la actual.'
              : 'Completa los campos obligatorios marcados con *.'
          }}
        </p>
      </div>
      <router-link to="/contactos" class="btn btn--ghost btn--sm">
        Cancelar
      </router-link>
    </div>

    <AlertBanner
      :type="alertType"
      :message="alertMessage"
      @close="alertMessage = ''"
    />

    <div v-if="loadingData" class="state-box">
      <div class="spinner"></div>
      <p>Cargando datos del contacto...</p>
    </div>

    <form v-else class="card form" novalidate @submit.prevent="handleSubmit">
      <div class="avatar-upload">
        <AvatarImg
          :src="displayedPhoto"
          :name="`${form.nombre} ${form.apellido}`"
          size="lg"
        />
        <div class="avatar-upload__meta">
          <label for="contacto-foto" class="btn btn--secondary btn--sm">
            {{ isEditMode ? 'Cambiar fotografía (opcional)' : 'Seleccionar fotografía *' }}
          </label>
          <input
            id="contacto-foto"
            type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="sr-only"
            @change="onFileChange"
          />
          <span class="help-text">Formatos permitidos: JPG, PNG o WEBP (máx. 5 MB)</span>
        </div>
      </div>

      <div class="form-grid">
        <div class="form__group">
          <label for="contacto-nombre">Nombre *</label>
          <input
            id="contacto-nombre"
            v-model="form.nombre"
            type="text"
            placeholder="Ej. Ana"
            maxlength="100"
            required
          />
        </div>

        <div class="form__group">
          <label for="contacto-apellido">Apellido</label>
          <input
            id="contacto-apellido"
            v-model="form.apellido"
            type="text"
            placeholder="Ej. López"
            maxlength="100"
          />
        </div>

        <div class="form__group">
          <label for="contacto-telefono">Teléfono *</label>
          <input
            id="contacto-telefono"
            v-model="form.telefono"
            type="tel"
            placeholder="Ej. 9611234567"
            maxlength="20"
            required
          />
        </div>

        <div class="form__group">
          <label for="contacto-email">Correo electrónico</label>
          <input
            id="contacto-email"
            v-model="form.email"
            type="email"
            placeholder="Ej. ana@correo.com"
            maxlength="120"
          />
        </div>
      </div>

      <div class="form__group">
        <label for="contacto-direccion">Dirección</label>
        <input
          id="contacto-direccion"
          v-model="form.direccion"
          type="text"
          placeholder="Ej. Av. Central #123"
          maxlength="255"
        />
      </div>

      <div class="form__group">
        <label for="contacto-notas">Notas</label>
        <textarea
          id="contacto-notas"
          v-model="form.notas"
          rows="3"
          placeholder="Notas adicionales sobre el contacto..."
        ></textarea>
      </div>

      <div class="form__actions">
        <router-link to="/contactos" class="btn btn--secondary">
          Cancelar
        </router-link>
        <button type="submit" class="btn btn--primary" :disabled="submitting">
          {{
            submitting
              ? 'Guardando...'
              : isEditMode
                ? 'Actualizar contacto'
                : 'Guardar contacto'
          }}
        </button>
      </div>
    </form>
  </section>
</template>

