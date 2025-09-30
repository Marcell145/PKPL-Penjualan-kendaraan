<script setup>
import { computed } from "vue";
import { useRouter, useRoute } from "vue-router";
import Api from "./api";

const router = useRouter();
const route = useRoute();

const isAuth = computed(() => !!localStorage.getItem("token"));
const hideHeader = computed(() => route.name === "login" || route.name === "register"); // ⬅️ sembunyikan di login

async function logout() {
  try { await Api.post("/api/logout"); } catch (_) {}
  localStorage.removeItem("token");
  router.push({ name: "login" });
}
</script>

<template>
  <div>
    <!-- Tampilkan header hanya jika bukan halaman login -->
    <nav v-if="!hideHeader" class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
      <div class="container">
        <router-link :to="{ name: 'home' }" class="navbar-brand">HOME</router-link>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><router-link :to="{ name: 'kendaraans.index' }" class="nav-link">KENDARAAN</router-link></li>
            <li class="nav-item"><router-link :to="{ name: 'pembelis.index' }" class="nav-link">PEMBELI</router-link></li>
          </ul>
          <div class="d-flex gap-2">
            <router-link v-if="!isAuth" :to="{ name: 'login' }" class="btn btn-outline-light btn-sm">Login</router-link>
            <router-link v-if="!isAuth" :to="{ name: 'register' }" class="btn btn-outline-warning btn-sm">Register</router-link>
            <button v-else class="btn btn-danger btn-sm" @click="logout">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <router-view />
  </div>
</template>
