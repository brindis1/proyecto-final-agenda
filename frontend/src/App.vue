<script setup>
import { useAuthStore } from '@/stores/auth';
import Navbar from '@/components/Navbar.vue';

const authStore = useAuthStore();
</script>

<template>
  <div class="app-shell">
    <Navbar v-if="authStore.isAuthenticated" />
    <main class="main-content">
      <router-view />
    </main>
  </div>
</template>

