
<template>
  <div class="container mt-4" style="max-width:480px;">
    <h3>Register</h3>
    <form @submit.prevent="submit">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input v-model="form.name" type="text" class="form-control" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input v-model="form.email" type="email" class="form-control" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Password (min 8)</label>
        <input v-model="form.password" type="password" minlength="8" class="form-control" required />
      </div>
      <button class="btn btn-success" :disabled="loading">
        {{ loading ? 'Loading...' : 'Daftar' }}
      </button>
      <router-link class="btn btn-link" :to="{ name: 'login' }">Sudah punya akun?</router-link>

      <p v-if="error" class="text-danger mt-3">{{ error }}</p>
      <p v-if="ok" class="text-success mt-3">{{ ok }}</p>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import Api from "../api";

const router = useRouter();
const form = reactive({ name: "", email: "", password: "" });
const loading = ref(false);
const error = ref("");

async function submit() {
  loading.value = true; error.value = "";
  try {
    await Api.post("/api/register", form);

    // Popup sukses + redirect ke login
    alert("Registrasi berhasil! Silakan login.");
    router.push({ name: "login" });

  } catch (e) {
    error.value = e?.response?.data?.message || "Registrasi gagal";
  } finally {
    loading.value = false;
  }
}
</script>

