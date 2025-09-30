<script setup>
// Vue
import { ref, computed, watch } from "vue";
import { useRouter } from "vue-router";
import api from "../../api";

const router = useRouter();

// state
const tipe = ref("");
const jenis = ref("");
const nama = ref("");
const harga = ref("");
const image = ref(null); // NEW: simpan file gambar

const errors = ref({});

// mapping jenis per tipe
const jenisMap = {
  Motor: ["Matic", "Sport", "Bebek", "Trail"],
  Mobil: ["SUV", "MPV", "Sedan", "Hatchback", "Van"],
  Pickup: ["Single Cabin", "Double Cabin", "Box"],
};

const jenisOptions = computed(() => (tipe.value ? jenisMap[tipe.value] : []));

watch(tipe, () => {
  jenis.value = "";
});

// handle file input
const handleFileChange = (e) => {
  const file = e.target.files?.[0] || null;
  image.value = file;
};

// submit
const storePost = async () => {
  const formData = new FormData();
  formData.append("tipe", tipe.value);
  formData.append("jenis", jenis.value);
  formData.append("nama", nama.value);
  formData.append("harga", harga.value);
  if (image.value) formData.append("image", image.value);

  try {
    await api.post("/api/kendaraan", formData, {
      headers: { "Content-Type": "multipart/form-data" },
    });
    router.push({ path: "/kendaraan" });
  } catch (error) {
    // ambil pesan error yang umum dipakai Laravel: { errors: {field: []} }
    const serverErrors = error?.response?.data?.errors ?? error?.response?.data ?? {};
    errors.value = serverErrors;
  }
};
</script>

<template>
  <div class="container mt-5">
    <div class="row">
      <div class="col-md-12">
        <div class="card border-0 rounded shadow">
          <div class="card-body">
            <form @submit.prevent="storePost()">
              <!-- TIPE -->
              <div class="mb-3">
                <label class="form-label fw-bold">Tipe</label>
                <select class="form-select" v-model="tipe">
                  <option value="" disabled>-- Pilih Tipe --</option>
                  <option value="Motor">Motor</option>
                  <option value="Mobil">Mobil</option>
                  <option value="Pickup">Pickup</option>
                </select>
                <div v-if="errors.tipe" class="alert alert-danger mt-2">
                  <span>{{ errors.tipe[0] }}</span>
                </div>
              </div>

              <!-- JENIS -->
              <div class="mb-3">
                <label class="form-label fw-bold">Jenis</label>
                <select class="form-select" v-model="jenis" :disabled="!tipe">
                  <option value="" disabled>
                    {{ tipe ? '-- Pilih Jenis ' + tipe + ' --' : 'Pilih Tipe terlebih dahulu' }}
                  </option>
                  <option v-for="opt in jenisOptions" :key="opt" :value="opt">{{ opt }}</option>
                </select>
                <div v-if="errors.jenis" class="alert alert-danger mt-2">
                  <span>{{ errors.jenis[0] }}</span>
                </div>
              </div>

              <!-- NAMA -->
              <div class="mb-3">
                <label class="form-label fw-bold">Nama</label>
                <input type="text" class="form-control" v-model="nama" placeholder="Nama" />
                <div v-if="errors.nama" class="alert alert-danger mt-2">
                  <span>{{ errors.nama[0] }}</span>
                </div>
              </div>

              <!-- HARGA -->
              <div class="mb-3">
                <label class="form-label fw-bold">Harga</label>
                <input type="number" class="form-control" v-model="harga" placeholder="Harga" />
                <div v-if="errors.harga" class="alert alert-danger mt-2">
                  <span>{{ errors.harga[0] }}</span>
                </div>
              </div>

              <!-- IMAGE -->
              <div class="mb-3">
                <label class="form-label fw-bold">Image</label>
                <input type="file" class="form-control" accept="image/*" @change="handleFileChange" />
                <div v-if="errors.image" class="alert alert-danger mt-2">
                  <span>{{ errors.image[0] }}</span>
                </div>
              </div>

              <button type="submit" class="btn btn-md btn-primary rounded-sm shadow border-0">
                Save
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
