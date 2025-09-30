<script setup>
// Vue
import { ref, computed, watch, onMounted, nextTick } from "vue";
import { useRouter, useRoute } from "vue-router";
import api from "../../api";

const router = useRouter();
const route  = useRoute();

const tipe  = ref("");
const jenis = ref("");
const nama  = ref("");
const harga = ref("");
const image = ref(null);
const imagePreview = ref(null);
const errors = ref({});

const jenisMap = {
  Motor: ["Matic", "Sport", "Bebek", "Trail"],
  Mobil: ["SUV", "MPV", "Sedan", "Hatchback", "Van"],
  Pickup: ["Single Cabin", "Double Cabin", "Box"],
};

// flag agar watcher tidak mereset saat initial load
const initialized = ref(false);

// opsi jenis: tambahkan nilai jenis dari DB jika tidak ada di mapping,
// supaya tetap tampil auto-selected
const jenisOptions = computed(() => {
  const base = tipe.value ? (jenisMap[tipe.value] || []) : [];
  if (jenis.value && !base.includes(jenis.value)) {
    return [jenis.value, ...base];
  }
  return base;
});

watch(tipe, (newVal, oldVal) => {
  // hanya reset saat user benar-benar mengubah tipe setelah initial load
  if (initialized.value && newVal !== oldVal) {
    jenis.value = "";
  }
});

onMounted(async () => {
  try {
    const res  = await api.get(`/api/kendaraan/${route.params.id}`);
    const data = res?.data?.data ?? res?.data;

    // 1) set TIPE lebih dulu
    tipe.value  = (data?.tipe ?? "").toString().trim();

    // 2) tunggu DOM/reactivity update agar jenisOptions siap
    await nextTick();

    // 3) baru set JENIS, NAMA, HARGA, PREVIEW
    jenis.value = (data?.jenis ?? "").toString().trim();
    nama.value  = data?.nama ?? "";
    harga.value = data?.harga ?? "";
    imagePreview.value = data?.image || null;

    // 4) aktifkan watcher reset
    initialized.value = true;
  } catch (e) {
    router.push({ path: "/kendaraan" });
  }
});

// handle file input
const handleFileChange = (e) => {
  const file = e.target.files?.[0] || null;
  image.value = file;
  // update preview jika ada file baru
  if (file) {
    imagePreview.value = URL.createObjectURL(file);
  }
};

// submit update
const updatePost = async () => {
  const formData = new FormData();
  formData.append("tipe", tipe.value);
  formData.append("jenis", jenis.value);
  formData.append("nama", nama.value);
  formData.append("harga", harga.value);

  // hanya append image jika user memilih gambar baru
  if (image.value) formData.append("image", image.value);

  // pakai PATCH (Laravel apiResource menerima PUT/PATCH)
  formData.append("_method", "PATCH");

  try {
    await api.post(`/api/kendaraan/${route.params.id}`, formData, {
      headers: { "Content-Type": "multipart/form-data" },
    });
    router.push({ path: "/kendaraan" });
  } catch (error) {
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
            <form @submit.prevent="updatePost()">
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

              <!-- JENIS (ikut TIPE) -->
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

              <!-- IMAGE (opsional) -->
              <div class="mb-3">
                <label class="form-label fw-bold">Image</label>
                <input type="file" class="form-control" accept="image/*" @change="handleFileChange" />
                <div v-if="errors.image" class="alert alert-danger mt-2">
                  <span>{{ errors.image[0] }}</span>
                </div>
                <!-- Preview -->
                <div v-if="imagePreview" class="mt-2">
                  <img :src="imagePreview" alt="Preview" style="max-height: 150px;" />
                </div>
              </div>

              <button type="submit" class="btn btn-md btn-primary rounded-sm shadow border-0">
                Update
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
