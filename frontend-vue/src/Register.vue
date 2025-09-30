<template>
  <div class="register-page">
    <h1>Register</h1>
    <form @submit.prevent="handleRegister">
      <div class="form-group">
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" v-model="form.name" placeholder="Masukkan nama lengkap" required />
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" v-model="form.email" placeholder="Masukkan email" required />
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" v-model="form.password" placeholder="Masukkan password" required />
      </div>

      <div class="form-group">
        <label for="confirmPassword">Konfirmasi Password</label>
        <input type="password" id="confirmPassword" v-model="form.confirmPassword" placeholder="Ulangi password" required />
      </div>

      <button type="submit">Daftar</button>
    </form>

    <p class="switch-auth">
      Sudah punya akun?
      <router-link to="/login">Login di sini</router-link>
    </p>
  </div>
</template>

<script setup>
import { reactive } from 'vue'

const form = reactive({
  name: '',
  email: '',
  password: '',
  confirmPassword: ''
})

function handleRegister() {
  if (form.password !== form.confirmPassword) {
    alert('Password tidak sama!')
    return
  }
  // sementara tampilkan data, nanti bisa diganti API call
  console.log('Data register:', form)
  alert(`Registrasi berhasil untuk ${form.name}`)
}
</script>

<style scoped>
.register-page {
  max-width: 400px;
  margin: 50px auto;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 8px;
  background: #fff;
}

h1 {
  text-align: center;
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 15px;
  display: flex;
  flex-direction: column;
}

label {
  margin-bottom: 5px;
  font-weight: bold;
}

input {
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

button {
  width: 100%;
  padding: 10px;
  background: #42b983;
  color: #fff;
  font-weight: bold;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

button:hover {
  background: #369f6e;
}

.switch-auth {
  margin-top: 15px;
  text-align: center;
}
</style>
