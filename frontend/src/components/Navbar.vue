<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import AvatarImg from './AvatarImg.vue';

const router = useRouter();
const authStore = useAuthStore();
const menuOpen = ref(false);
const loggingOut = ref(false);

async function handleLogout() {
  loggingOut.value = true;
  await authStore.logout();
  loggingOut.value = false;
  menuOpen.value = false;
  router.push({ name: 'login' });
}
</script>

<template>
  <header class="navbar">
    <div class="container navbar__inner">
      <router-link to="/contactos" class="navbar__brand" @click="menuOpen = false">
        <span class="navbar__logo">AC</span>
        <span>Agenda de Contactos</span>
      </router-link>

      <button
        type="button"
        class="navbar__toggle"
        aria-label="Abrir menú"
        @click="menuOpen = !menuOpen"
      >
        <span></span>
        <span></span>
        <span></span>
      </button>

      <nav class="navbar__nav" :class="{ 'navbar__nav--open': menuOpen }">
        <router-link
          to="/contactos"
          class="navbar__link"
          @click="menuOpen = false"
        >
          Contactos
        </router-link>
        <router-link
          to="/contactos/nuevo"
          class="navbar__link"
          @click="menuOpen = false"
        >
          Nuevo Contacto
        </router-link>
        <router-link
          to="/perfil"
          class="navbar__link navbar__user"
          @click="menuOpen = false"
        >
          <AvatarImg
            :src="authStore.usuario?.foto || ''"
            :name="authStore.usuario?.nombre_de_usuario || 'Usuario'"
            size="sm"
          />
          <span>{{ authStore.usuario?.nombre_de_usuario || 'Mi Perfil' }}</span>
        </router-link>
        <button
          type="button"
          class="btn btn--ghost btn--sm"
          :disabled="loggingOut"
          @click="handleLogout"
        >
          {{ loggingOut ? 'Saliendo...' : 'Cerrar sesión' }}
        </button>
      </nav>
    </div>
  </header>
</template>

