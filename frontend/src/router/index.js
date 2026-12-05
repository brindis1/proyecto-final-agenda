import { createRouter, createWebHashHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

import LoginView from '@/views/LoginView.vue';
import RegisterView from '@/views/RegisterView.vue';
import ContactListView from '@/views/ContactListView.vue';
import ContactDetailView from '@/views/ContactDetailView.vue';
import ContactFormView from '@/views/ContactFormView.vue';
import ProfileView from '@/views/ProfileView.vue';

const routes = [
  {
    path: '/',
    redirect: '/contactos'
  },
  {
    path: '/login',
    name: 'login',
    component: LoginView,
    meta: { guestOnly: true }
  },
  {
    path: '/registro',
    name: 'registro',
    component: RegisterView,
    meta: { guestOnly: true }
  },
  {
    path: '/contactos',
    name: 'contactos',
    component: ContactListView,
    meta: { requiresAuth: true }
  },
  {
    path: '/contactos/nuevo',
    name: 'contacto-nuevo',
    component: ContactFormView,
    meta: { requiresAuth: true }
  },
  {
    path: '/contactos/:id',
    name: 'contacto-detalle',
    component: ContactDetailView,
    meta: { requiresAuth: true }
  },
  {
    path: '/contactos/:id/editar',
    name: 'contacto-editar',
    component: ContactFormView,
    meta: { requiresAuth: true }
  },
  {
    path: '/perfil',
    name: 'perfil',
    component: ProfileView,
    meta: { requiresAuth: true }
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/contactos'
  }
];

const router = createRouter({
  history: createWebHashHistory(),
  routes
});

router.beforeEach((to) => {
  const authStore = useAuthStore();

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    return { name: 'login' };
  }

  if (to.meta.guestOnly && authStore.isAuthenticated) {
    return { name: 'contactos' };
  }

  return true;
});

export default router;

