<template>
  <div class="container mt-4" style="max-width:480px;">
    <h3>Login</h3>
    <form @submit.prevent="submit">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input v-model="form.email" type="email" class="form-control" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input v-model="form.password" type="password" class="form-control" required />
      </div>
      <button class="btn btn-primary" :disabled="loading">
        {{ loading ? 'Loading...' : 'Login' }}
      </button>
      <router-link class="btn btn-link" :to="{ name: 'register' }">Register</router-link>

      <p v-if="error" class="text-danger mt-3">{{ error }}</p>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import Api from "../api";

const router = useRouter();
const form = reactive({ email: "", password: "" });
const loading = ref(false);
const error = ref("");

async function submit() {
  loading.value = true; error.value = "";
  try {
    const { data } = await Api.post("/api/login", form);
    localStorage.setItem("token", data.token);
    router.push({ name: "home" });
  } catch (e) {
    error.value = e?.response?.data?.message || "Login gagal";
  } finally {
    loading.value = false;
  }
}
</script>
