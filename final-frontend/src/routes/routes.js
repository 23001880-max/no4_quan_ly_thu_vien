import { createRouter, createWebHistory } from "vue-router";

// Router tạm thời - chưa import các component
// Sẽ cập nhật sau khi các file Vue đã được hoàn thành

const routes = [
  // Auth Routes
  {
    path: "/login",
    name: "Login",
    component: () => import('../pages/auth/Login.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: "/reset-password",
    name: "ResetPassword",
    component: () => import('../pages/auth/ResetPassword.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: "/admin/reset-requests",
    name: "AdminReset",
    component: () => import('../pages/auth/AdminReset.vue'),
    meta: { requiresAuth: true },
  },

  // Home Route
  {
    path: "/",
    name: "Home",
    component: () => import('../pages/home/Home.vue'),
    meta: { requiresAuth: true },
  },

  // Books Routes
  {
    path: "/books",
    name: "BookSearch",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },
  {
    path: "/books/create",
    name: "BookCreate",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },
  {
    path: "/books/edit/:id",
    name: "BookEdit",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },
  {
    path: "/books/borrow-history",
    name: "BookBorrowHistory",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },

  // Users Routes
  {
    path: "/users",
    name: "UserSearch",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },
  {
    path: "/users/create",
    name: "UserCreate",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },
  {
    path: "/users/edit/:id",
    name: "UserEdit",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },
  {
    path: "/users/borrow-history",
    name: "UserBorrowHistory",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },

  // Ledger Routes
  {
    path: "/ledger",
    name: "LedgerList",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },
  {
    path: "/ledger/advanced",
    name: "LedgerAdvanced",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },

  // Borrow Route
  {
    path: "/borrow",
    name: "BorrowBook",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },

  // Statistics Route
  {
    path: "/statistics",
    name: "Statistics",
    component: null, // Sẽ cập nhật sau
    meta: { requiresAuth: true },
  },

  // Redirect to login if route not found
  {
    path: "/:pathMatch(.*)*",
    redirect: "/login",
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Navigation guard for authentication
router.beforeEach((to, from, next) => {
  const isAuthenticated = localStorage.getItem("token"); // Kiểm tra token trong localStorage

  if (to.meta.requiresAuth && !isAuthenticated) {
    // Nếu route yêu cầu auth nhưng chưa đăng nhập, chuyển đến login
    next({ name: "Login" });
  } else if (to.name === "Login" && isAuthenticated) {
    // Nếu đã đăng nhập mà vào trang login, chuyển về home
    next({ name: "Home" });
  } else {
    next();
  }
});

export default router;
