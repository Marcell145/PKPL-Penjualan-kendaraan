import { createRouter, createWebHistory } from "vue-router";

const routes = [
  { path: "/", name: "home", component: () => import("../views/home.vue") },

  // halaman butuh login? tambahkan meta requiresAuth
  {
    path: "/kendaraan",
    name: "kendaraans.index",
    component: () => import("../views/kendaraans/index.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/kendaraan/create",
    name: "kendaraans.create",
    component: () => import("../views/kendaraans/create.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/kendaraan/edit/:id",
    name: "kendaraans.edit",
    component: () => import("../views/kendaraans/edit.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/pembeli",
    name: "pembelis.index",
    component: () => import("../views/pembelis/index.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/pembeli/create",
    name: "pembelis.create",
    component: () => import("../views/pembelis/create.vue"),
    meta: { requiresAuth: true },
  },
  {
    path: "/pembeli/edit/:id",
    name: "pembelis.edit",
    component: () => import("../views/pembelis/edit.vue"),
    meta: { requiresAuth: true },
  },

  { path: "/login", name: "login", component: () => import("../views/Login.vue"), meta: { guestOnly: true } },
  { path: "/register", name: "register", component: () => import("../views/Register.vue"), meta: { guestOnly: true } },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// guard
router.beforeEach((to) => {
  const isAuth = !!localStorage.getItem("token");
  if (to.meta.requiresAuth && !isAuth) return { name: "login" };
  if (to.meta.guestOnly && isAuth) return { name: "home" };
});

export default router;
