import { createRouter, createWebHistory } from 'vue-router';
import BookSearchPage from '@/views/BookSearchPage.vue';

const routes = [
  {
    path: '/',
    name: 'Home',
    component: BookSearchPage,
    meta: {
      title: 'Book Search System'
    }
  },
  // Add more routes here if needed in the future
  {
    path: '/:pathMatch(.*)*',
    redirect: '/'
  }
];

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
  scrollBehavior(to, from, savedPosition) {
    // Scroll to top when navigating to a new route
    return { top: 0, behavior: 'smooth' };
  }
});

// Update page title based on route meta
router.beforeEach((to, from, next) => {
  document.title = to.meta.title || 'Book Search System';
  next();
});

export default router;
