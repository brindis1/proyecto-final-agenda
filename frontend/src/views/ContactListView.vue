<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { contactosService } from '@/services/contactosService';
import AlertBanner from '@/components/AlertBanner.vue';
import AvatarImg from '@/components/AvatarImg.vue';
import ConfirmModal from '@/components/ConfirmModal.vue';

const route = useRoute();

const contactos = ref([]);
const searchQuery = ref('');
const loading = ref(true);
const alertType = ref('success');
const alertMessage = ref('');

const contactoAEliminar = ref(null);
const deleting = ref(false);

const contactosFiltrados = computed(() => {
  const q = searchQuery.value.trim().toLowerCase();
  if (!q) return contactos.value;

  return contactos.value.filter((c) => {
    const nombreCompleto = `${c.nombre || ''} ${c.apellido || ''}`.toLowerCase();
    return (
      nombreCompleto.includes(q) ||
      String(c.telefono || '').toLowerCase().includes(q) ||
      String(c.email || '').toLowerCase().includes(q)
    );
  });
});

async function cargarContactos() {
  loading.value = true;
  const res = await contactosService.listar();
  loading.value = false;

  if (!res || !res.success) {
    alertType.value = 'error';
    alertMessage.value = res?.message || 'Error al cargar los contactos.';
    contactos.value = [];
    return;
  }

  contactos.value = Array.isArray(res.data) ? res.data : [];
}

function solicitarEliminacion(contacto) {
  contactoAEliminar.value = contacto;
}

async function confirmarEliminacion() {
  if (!contactoAEliminar.value) return;

  deleting.value = true;
  const res = await contactosService.eliminar(contactoAEliminar.value.id);
  deleting.value = false;

  if (!res || !res.success) {
    alertType.value = 'error';
    alertMessage.value = res?.message || 'No se pudo eliminar el contacto.';
    contactoAEliminar.value = null;
    return;
  }

  contactos.value = contactos.value.filter(
    (item) => item.id !== contactoAEliminar.value.id
  );
  alertType.value = 'success';
  alertMessage.value = res.message || 'Contacto eliminado correctamente.';
  contactoAEliminar.value = null;
}

onMounted(() => {
  if (route.query.msg) {
    alertType.value = 'success';
    alertMessage.value = String(route.query.msg);
  }
  cargarContactos();
});
</script>

<template>
  <section class="container page">
    <div class="page-header">
      <div>
        <h1>Mis Contactos</h1>
        <p class="page-subtitle">
          Administra tus contactos personales de forma segura.
        </p>
      </div>
      <router-link to="/contactos/nuevo" class="btn btn--primary">
        + Nuevo Contacto
      </router-link>
    </div>

    <AlertBanner
      :type="alertType"
      :message="alertMessage"
      @close="alertMessage = ''"
    />

    <div class="toolbar">
      <input
        v-model="searchQuery"
        type="search"
        class="search-input"
        placeholder="Buscar por nombre, teléfono o correo..."
      />
      <span class="toolbar__count">
        {{ contactosFiltrados.length }} contacto(s)
      </span>
    </div>

    <div v-if="loading" class="state-box">
      <div class="spinner"></div>
      <p>Cargando contactos...</p>
    </div>

    <div v-else-if="contactos.length === 0" class="state-box">
      <h3>Aún no tienes contactos</h3>
      <p>Comienza agregando tu primer contacto a la agenda.</p>
      <router-link to="/contactos/nuevo" class="btn btn--primary">
        Agregar primer contacto
      </router-link>
    </div>

    <div v-else-if="contactosFiltrados.length === 0" class="state-box">
      <h3>Sin coincidencias</h3>
      <p>No se encontraron contactos para "{{ searchQuery }}".</p>
    </div>

    <div v-else class="contacts-grid">
      <article
        v-for="contacto in contactosFiltrados"
        :key="contacto.id"
        class="contact-card"
      >
        <div class="contact-card__top">
          <AvatarImg
            :src="contacto.foto"
            :name="`${contacto.nombre} ${contacto.apellido || ''}`"
            size="md"
          />
          <div class="contact-card__info">
            <h2 class="contact-card__name">
              {{ contacto.nombre }} {{ contacto.apellido }}
            </h2>
            <p class="contact-card__meta">{{ contacto.telefono }}</p>
            <p v-if="contacto.email" class="contact-card__meta contact-card__email">
              {{ contacto.email }}
            </p>
          </div>
        </div>

        <div class="contact-card__actions">
          <router-link
            :to="{ name: 'contacto-detalle', params: { id: contacto.id } }"
            class="btn btn--secondary btn--sm"
          >
            Ver detalle
          </router-link>
          <router-link
            :to="{ name: 'contacto-editar', params: { id: contacto.id } }"
            class="btn btn--ghost btn--sm"
          >
            Editar
          </router-link>
          <button
            type="button"
            class="btn btn--danger-outline btn--sm"
            @click="solicitarEliminacion(contacto)"
          >
            Eliminar
          </button>
        </div>
      </article>
    </div>

    <ConfirmModal
      :open="Boolean(contactoAEliminar)"
      title="Eliminar contacto"
      :message="`¿Seguro que deseas eliminar a ${contactoAEliminar?.nombre || ''} ${contactoAEliminar?.apellido || ''}? Esta acción no se puede deshacer.`"
      confirm-text="Sí, eliminar"
      :loading="deleting"
      @confirm="confirmarEliminacion"
      @cancel="contactoAEliminar = null"
    />
  </section>
</template>

