<script setup>
defineProps({
  type: {
    type: String,
    default: 'info'
  },
  message: {
    type: String,
    default: ''
  }
});

defineEmits(['close']);
</script>

<template>
  <div v-if="message" class="alert" :class="`alert--${type}`" role="alert">
    <span>{{ message }}</span>
    <button
      type="button"
      class="alert__close"
      aria-label="Cerrar mensaje"
      @click="$emit('close')"
    >
      &times;
    </button>
  </div>
</template>

