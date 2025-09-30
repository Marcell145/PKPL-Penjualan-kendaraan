<script setup>
const items = [
  { type: "Motor", image: "Motor Ninja.jpg", description: "Berbagai pilihan motor modern." },
  { type: "Mobil", image: "Mobil Avanza.jpg", description: "Mobil keluarga yang nyaman." },
  { type: "Mobil Listrik", image: "Mobil Listrik Wuling.jpg", description: "Masa depan mobil ramah lingkungan." },
];
</script>

<template>
  <div>
    <!-- Hero Section -->
    <div class="p-5 mb-4 bg-primary text-white rounded-3 text-center">
      <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold animated-text">Selamat Datang di Showroom Car</h1>
        <p class="col-md-8 mx-auto fs-4 animated-text">Eksplorasi pilihan kendaraan terbaik untuk Anda!</p>
      </div>
    </div>

    <!-- Menu Section -->
    <div class="container">
      <div class="row g-4">
        <div v-for="(item, index) in items" :key="index" class="col-md-4">
          <div class="card shadow-sm h-100">
            <img :src="item.image" class="card-img-top" :alt="item.type" />
            <div class="card-body">
              <h5 class="card-title">{{ item.type }}</h5>
              <p class="card-text">{{ item.description }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style>
body {
  background-color: #add8e6; /* Light blue background */
  font-family: 'Arial', sans-serif;
}
.card img {
  height: 200px;
  object-fit: cover;
}
.card {
  border: 1px solid #ddd;
  border-radius: 10px;
  transition: transform 0.2s;
}
.card:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}
h1.display-5 {
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}
.animated-text {
  animation: fadeInUp 2s ease-in-out;
}
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
