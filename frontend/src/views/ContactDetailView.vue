<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { contactosService } from '@/services/contactosService';
import AlertBanner from '@/components/AlertBanner.vue';
import AvatarImg from '@/components/AvatarImg.vue';
import ConfirmModal from '@/components/ConfirmModal.vue';

const route = useRoute();
const router = useRouter();

const contacto = ref(null);
const loading = ref(true);
const errorMessage = ref('');
const showConfirm = ref(false);
const deleting = ref(false);

async function cargarDetalle() {
  loading.value = true;
  errorMessage.value = '';

  const res = await contactosService.detalle(route.params.id);
  loading.value = false;

  if (!res || !res.success || !res.data) {
    errorMessage.value = res?.message || 'No se pudo cargar el contacto.';
    contacto.value = null;
    return;
  }

  contacto.value = res.data;
}

async function eliminarContacto() {
  if (!contacto.value) return;
  deleting.value = true;
  const res = await contactosService.eliminar(contacto.value.id);
  deleting.value = false;

  if (!res || !res.success) {
    showConfirm.value = false;
    errorMessage.value = res?.message || 'No se pudo eliminar el contacto.';
    return;
  }

  router.push({
    name: 'contactos',
    query: { msg: res.message || 'Contacto eliminado correctamente.' }
  });
}

onMounted(() => {
  cargarDetalle();
});
</script>

<template>
  <section class="container page page--narrow">
    <div class="page-header">
      <router-link to="/contactos" class="btn btn--ghost btn--sm">
        &larr; Volver al listado
      </router-link>
    </div>

    <AlertBanner
      type="error"
      :message="errorMessage"
      @close="errorMessage = ''"
    />

    <div v-if="loading" class="state-box">
      <div class="spinner"></div>
      <p>Cargando información del contacto...</p>
    </div>

    <div v-else-if="contacto" class="detail-card">
      <div class="detail-card__hero">
        <AvatarImg
          :src="contacto.foto"
          :name="`${contacto.nombre} ${contacto.apellido || ''}`"
          size="xl"
        />
        <div>
          <h1>{{ contacto.nombre }} {{ contacto.apellido }}</h1>
          <p class="detail-card__phone">{{ contacto.telefono }}</p>
        </div>
      </div>

      <dl class="detail-list">
        <div class="detail-list__item">
          <dt>Nombre</dt>
          <dd>{{ contacto.nombre }}</dd>
        </div>
        <div class="detail-list__item">
          <dt>Apellido</dt>
          <dd>{{ contacto.apellido || 'No especificado' }}</dd>
        </div>
        <div class="detail-list__item">
          <dt>Teléfono</dt>
          <dd>{{ contacto.telefono }}</dd>
        </div>
        <div class="detail-list__item">
          <dt>Correo electrónico</dt>
          <dd>{{ contacto.email || 'No especificado' }}</dd>
        </div>
        <div class="detail-list__item">
          <dt>Dirección</dt>
          <dd>{{ contacto.direccion || 'No especificada' }}</dd>
        </div>
        <div class="detail-list__item detail-list__item--full">
          <dt>Notas</dt>
          <dd>{{ contacto.notas || 'Sin notas adicionales' }}</dd>
        </div>
      </dl>

      <div class="detail-card__actions">
        <router-link
          :to="{ name: 'contacto-editar', params: { id: contacto.id } }"
          class="btn btn--primary"
        >
          Editar contacto
        </router-link>
        <button
          type="button"
          class="btn btn--danger-outline"
          @click="showConfirm = true"
        >
          Eliminar contacto
        </button>
      </div>
    </div>

    <ConfirmModal
      :open="showConfirm"
      title="Eliminar contacto"
      :message="`¿Seguro que deseas eliminar a ${contacto?.nombre || ''} ${contacto?.apellido || ''}?`"
      confirm-text="Sí, eliminar"
      :loading="deleting"
      @confirm="eliminarContacto"
      @cancel="showConfirm = false"
    />
  </section>
</template>

