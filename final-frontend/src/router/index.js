import { createRouter, createWebHistory } from "vue-router";

// Auth Pages
import Login from "../pages/auth/Login.vue";
import ResetPassword from "../pages/auth/ResetPassword.vue";

// Home Page
import Home from "../pages/home/Home.vue";

// Books Pages
import BookSearch from "../pages/books/BookSearch.vue";
import BookCreate from "../pages/books/BookCreate.vue";
import BookEdit from "../pages/books/BookEdit.vue";
import BookBorrowHistory from "../pages/books/BookBorrowHistory.vue";

// Users Pages
import UserSearch from "../pages/users/UserSearch.vue";
import UserCreate from "../pages/users/UserCreate.vue";
import UserEdit from "../pages/users/UserEdit.vue";
import UserBorrowHistory from "../pages/users/UserBorrowHistory.vue";

// Ledger Pages
import LedgerList from "../pages/ledger/LedgerList.vue";
import LedgerAdvanced from "../pages/ledger/LedgerAdvanced.vue";

// Borrow Page
import BorrowBook from "../pages/borrow/BorrowBook.vue";

// Statistics Page
import Statistics from "../pages/statistics/Statistics.vue";

const routes = [
  // Auth Routes
  {
    path: "/login",
    name: "Login",
    component: Login,
    meta: { requiresAuth: false },
  },
  {
    path: "/reset-password",
    name: "ResetPassword",
    component: ResetPassword,
    meta: { requiresAuth: false },
  },

  // Home Route
  {
    path: "/",
    name: "Home",
    component: Home,
    meta: { requiresAuth: true },
  },

  // Books Routes
  {
    path: "/books",
    name: "BookSearch",
    component: BookSearch,
    meta: { requiresAuth: true },
  },
  {
    path: "/books/create",
    name: "BookCreate",
    component: BookCreate,
    meta: { requiresAuth: true },
  },
  {
    path: "/books/edit/:id",
    name: "BookEdit",
    component: BookEdit,
    meta: { requiresAuth: true },
  },
  {
    path: "/books/borrow-history",
    name: "BookBorrowHistory",
    component: BookBorrowHistory,
    meta: { requiresAuth: true },
  },

  // Users Routes
  {
    path: "/users",
    name: "UserSearch",
    component: UserSearch,
    meta: { requiresAuth: true },
  },
  {
    path: "/users/create",
    name: "UserCreate",
    component: UserCreate,
    meta: { requiresAuth: true },
  },
  {
    path: "/users/edit/:id",
    name: "UserEdit",
    component: UserEdit,
    meta: { requiresAuth: true },
  },
  {
    path: "/users/borrow-history",
    name: "UserBorrowHistory",
    component: UserBorrowHistory,
    meta: { requiresAuth: true },
  },

  // Ledger Routes
  {
    path: "/ledger",
    name: "LedgerList",
    component: LedgerList,
    meta: { requiresAuth: true },
  },
  {
    path: "/ledger/advanced",
    name: "LedgerAdvanced",
    component: LedgerAdvanced,
    meta: { requiresAuth: true },
  },

  // Borrow Route
  {
    path: "/borrow",
    name: "BorrowBook",
    component: BorrowBook,
    meta: { requiresAuth: true },
  },

  // Statistics Route
  {
    path: "/statistics",
    name: "Statistics",
    component: Statistics,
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
