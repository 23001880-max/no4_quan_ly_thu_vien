import { createRouter, createWebHistory } from 'vue-router';
import BookSearch from '../pages/books/BookSearch.vue';

const routes = [
  // Book Search as the default route
  {
    path: "/",
    name: "BookSearch",
    component: BookSearch,
    meta: { requiresAuth: false },
  },
  // Alias for /books to the root path
  {
    path: "/books",
    redirect: "/"
  },
  // Catch all route - redirect to home
  {
    path: '/:pathMatch(.*)*',
    redirect: '/'
  }
];

// Create router instance
const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
