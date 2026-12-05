<script setup>
defineProps({
  open: {
    type: Boolean,
    default: false
  },
  title: {
    type: String,
    default: 'Confirmar acción'
  },
  message: {
    type: String,
    default: '¿Estás seguro de que deseas continuar?'
  },
  confirmText: {
    type: String,
    default: 'Confirmar'
  },
  loading: {
    type: Boolean,
    default: false
  }
});

defineEmits(['confirm', 'cancel']);
</script>

<template>
  <div v-if="open" class="modal-backdrop" @click.self="$emit('cancel')">
    <div class="modal-card" role="dialog" aria-modal="true">
      <h3 class="modal-card__title">{{ title }}</h3>
      <p class="modal-card__message">{{ message }}</p>
      <div class="modal-card__actions">
        <button
          type="button"
          class="btn btn--secondary"
          :disabled="loading"
          @click="$emit('cancel')"
        >
          Cancelar
        </button>
        <button
          type="button"
          class="btn btn--danger"
          :disabled="loading"
          @click="$emit('confirm')"
        >
          {{ loading ? 'Eliminando...' : confirmText }}
        </button>
      </div>
    </div>
  </div>
</template>

