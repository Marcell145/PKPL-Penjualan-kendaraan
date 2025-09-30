<script setup>
// Vue
import { ref, onMounted } from 'vue';

// API
import api from '../../api';

// state
const kendaraans = ref([]);
const loading = ref(false);

// fetch data
const fetchDataPosts = async () => {
  loading.value = true;
  try {
    const res = await api.get('/api/kendaraan');
    // jika pakai Laravel Resource + paginate: data.data.data
    kendaraans.value = res?.data?.data?.data ?? res?.data?.data ?? [];
  } finally {
    loading.value = false;
  }
};

// delete
const deletePost = async (id) => {
  if (!confirm('Yakin hapus data ini?')) return;
  await api.delete(`/api/kendaraan/${id}`);
  fetchDataPosts();
};

// formatter harga
const formatRupiah = (val) => {
  if (val === null || val === undefined || val === '') return '-';
  const num = Number(val);
  if (Number.isNaN(num)) return val;
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num);
};

onMounted(fetchDataPosts);
</script>

<template>
  <div class="container mt-5 mb-5">
    <div class="row">
      <div class="col-md-12">
        <router-link
          :to="{ name: 'kendaraans.create' }"
          class="btn btn-md btn-success rounded shadow border-0 mb-3"
        >
          Tambah Kendaraan
        </router-link>

        <div class="card border-0 rounded shadow">
          <div class="card-body">
            <div v-if="loading" class="alert alert-info">Memuat data...</div>

            <table class="table table-bordered align-middle">
              <thead class="bg-dark text-white">
                <tr>
                  <th scope="col" style="width: 6rem;">Image</th>
                  <th scope="col">Tipe</th>
                  <th scope="col">Jenis</th>
                  <th scope="col">Nama</th>
                  <th scope="col">Harga</th>
                  <th scope="col" style="width: 15%">Actions</th>
                </tr>
              </thead>

              <tbody>
                <tr v-if="!loading && kendaraans.length === 0">
                  <td colspan="6" class="text-center">
                    <div class="alert alert-danger mb-0">Data Belum Tersedia!</div>
                  </td>
                </tr>

                <tr v-else v-for="(kendaraan, idx) in kendaraans" :key="kendaraan.id ?? idx">
                  <!-- IMAGE: accessor model mengembalikan URL atau null -->
                  <td class="text-center">
                    <img
                      v-if="kendaraan.image"
                      :src="kendaraan.image"
                      alt="thumb"
                      style="max-height: 60px; max-width: 100%; object-fit: cover;"
                    />
                    <span v-else class="text-muted">—</span>
                  </td>

                  <td>{{ kendaraan.tipe }}</td>
                  <td>{{ kendaraan.jenis }}</td>
                  <td>{{ kendaraan.nama }}</td>
                  <td>{{ formatRupiah(kendaraan.harga) }}</td>

                  <td class="text-center">
                    <router-link
                      :to="{ name: 'kendaraans.edit', params: { id: kendaraan.id } }"
                      class="btn btn-sm btn-primary rounded-sm shadow border-0 me-2"
                    >
                      EDIT
                    </router-link>
                    <button
                      @click.prevent="deletePost(kendaraan.id)"
                      class="btn btn-sm btn-danger rounded-sm shadow border-0"
                    >
                      DELETE
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
