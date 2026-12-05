<script setup>
import { computed, ref, watch } from 'vue';

const props = defineProps({
  src: {
    type: String,
    default: ''
  },
  name: {
    type: String,
    default: ''
  },
  size: {
    type: String,
    default: 'md'
  }
});

const imageError = ref(false);

watch(
  () => props.src,
  () => {
    imageError.value = false;
  }
);

const initials = computed(() => {
  const clean = String(props.name || '').trim();
  if (!clean) return '?';
  const parts = clean.split(/\s+/);
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase();
  }
  return clean.slice(0, 2).toUpperCase();
});

const hasValidImage = computed(() => Boolean(props.src) && !imageError.value);
</script>

<template>
  <div class="avatar" :class="`avatar--${size}`">
    <img
      v-if="hasValidImage"
      :src="src"
      :alt="name || 'Foto'"
      class="avatar__img"
      @error="imageError = true"
    />
    <span v-else class="avatar__fallback">{{ initials }}</span>
  </div>
</template>

