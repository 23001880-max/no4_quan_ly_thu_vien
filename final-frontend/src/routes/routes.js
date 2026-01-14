import { createRouter, createWebHistory } from "vue-router";

const routes = [
  // --- AUTH MODULE (No1, No2) ---
  {
    path: "/login",
    name: "Login",
    component: () => import("../pages/auth/Login.vue"),
    meta: { requiresAuth: false },
  },
  {
    path: "/reset-password",
    name: "ResetPassword",
    component: () => import("../pages/auth/ResetPassword.vue"),
    meta: { requiresAuth: false },
  },
  {
    path: "/admin/reset-requests",
    name: "AdminReset",
    component: () => import("../pages/auth/AdminReset.vue"),
    meta: { requiresAuth: true },
  },

  // --- DASHBOARD (HOME) ---
  {
    path: "/",
    name: "Home",
    component: () => import("../pages/home/Home.vue"),
    meta: { requiresAuth: true },
  },

  // --- BOOKS MODULE (No3, No4, No5, No12) ---
  {
    path: "/books",
    name: "BookSearch", //  No3
    component: () => import("../pages/books/BookSearch.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/books/create",
    name: "BookCreate", // No4
    component: () => import("../pages/books/BookCreate.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/books/edit/:id",
    name: "BookEdit", //  No5
    component: () => import("../pages/books/BookEdit.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/books/borrow-history",
    name: "BookBorrowHistory",
    component: () => import("../pages/books/BookBorrowHistory.vue"),
    meta: { requiresAuth: true },
  },

  // --- USERS MODULE (No6, No7, No8, No13) ---
  {
    path: "/users",
    name: "UserSearch", //  No6
    component: () => import("../pages/users/UserSearch.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/users/create",
    name: "UserCreate", //  No7
    component: () => import("../pages/users/UserCreate.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/users/edit/:id",
    name: "UserEdit", //  No8
    component: () => import("../pages/users/UserEdit.vue"),
    meta: { requiresAuth: true },
  },

  {
    path: "/users/borrow-history",
    name: "UserBorrowHistory", //  No13
    component: () => import("../pages/users/UserBorrowHistory.vue"),
    meta: { requiresAuth: true },
  },

  {
    path: "/complete",
    name: "Complete",
    component: () => import("../pages/Complete.vue"),
    meta: { requiresAuth: true },
  },

  // --- LEDGER & STATS (No9, 10, 14) ---
  {
    path: "/ledger",
    name: "LedgerList",
    component: () => import("../pages/ledger/LedgerList.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/ledger/advanced",
    name: "LedgerAdvanced", //  (No10)
    component: () => import("../pages/ledger/LedgerAdvanced.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/borrow",
    name: "BorrowBook", // No11
    component: () => import("../pages/borrow/BorrowBook.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/statistics",
    name: "Statistics", // No14
    component: null,
    meta: { requiresAuth: true },
  },

  // --- CATCH ALL ---
  {
    path: "/:pathMatch(.*)*",
    redirect: "/login", // Mặc định đẩy về Login nếu sai đường dẫn
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Navigation Guard: Kiểm tra đăng nhập
router.beforeEach((to, from, next) => {
  const isAuthenticated = localStorage.getItem("token");

  if (to.meta.requiresAuth && !isAuthenticated) {
    next({ name: "Login" });
  } else if (to.name === "Login" && isAuthenticated) {
    next({ name: "Home" });
  } else {
    next();
  }
});

export default router;
