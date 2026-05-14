<script setup>
import { ref, computed } from 'vue';
import { useForm, Head, router } from '@inertiajs/vue3';
import StaffLayout from '@/Layouts/StaffLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import FormDialog from '@/Components/FormDialog.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import SearchInput from '@/Components/SearchInput.vue';
import NumberInput from '@/Components/NumberInput.vue';
import { Plus, Edit2, Trash2, Filter } from 'lucide-vue-next';
import { toast } from 'vue-sonner';

const props = defineProps({
    produks: Array,
    kategoris: Array,
    filters: Object
});

const headers = [
    { key: 'name', label: 'Nama Produk' },
    { key: 'kategori', label: 'Kategori', class: 'hidden sm:table-cell' },
    { key: 'harga_jual', label: 'Harga Jual' },
    { key: 'stock', label: 'Stok', class: 'hidden md:table-cell' },
    { key: 'is_active', label: 'Status', class: 'hidden lg:table-cell' },
    { key: 'actions', label: 'Aksi' }
];

const showForm = ref(false);
const showConfirm = ref(false);
const isEditing = ref(false);
const selectedId = ref(null);

const form = useForm({
    kategori_id: '',
    name: '',
    hpp: 0,
    harga_jual: 0,
    stock: 0,
    deskripsi: '',
    is_active: true
});

const selectedKategori = computed(() => {
    return props.kategoris.find(k => k.id === form.kategori_id);
});

const isJasa = computed(() => {
    return selectedKategori.value?.type === 'jasa';
});

const openCreate = () => {
    isEditing.value = false;
    form.reset();
    if (props.kategoris.length > 0) form.kategori_id = props.kategoris[0].id;
    showForm.value = true;
};

const openEdit = (item) => {
    isEditing.value = true;
    selectedId.value = item.id;
    form.kategori_id = item.kategori_id;
    form.name = item.name;
    form.hpp = item.hpp;
    form.harga_jual = item.harga_jual;
    form.stock = item.stock;
    form.deskripsi = item.deskripsi || '';
    form.is_active = !!item.is_active;
    showForm.value = true;
};

const submit = () => {
    const data = { ...form.data() };
    if (isJasa.value) data.stock = null;

    if (isEditing.value) {
        form.transform(() => data).put(route('staff.produk.update', selectedId.value), {
            onSuccess: () => {
                showForm.value = false;
                toast.success('Produk berhasil diperbarui');
            }
        });
    } else {
        form.transform(() => data).post(route('staff.produk.store'), {
            onSuccess: () => {
                showForm.value = false;
                toast.success('Produk berhasil ditambahkan');
            }
        });
    }
};

const openDelete = (id) => {
    selectedId.value = id;
    showConfirm.value = true;
};

const confirmDelete = () => {
    router.delete(route('staff.produk.destroy', selectedId.value), {
        onSuccess: (page) => {
            showConfirm.value = false;
            if (page.props.flash.error) {
                toast.error(page.props.flash.error);
            } else {
                toast.success('Produk berhasil dihapus');
            }
        }
    });
};

const handleSearch = (value) => {
    router.get(route('staff.produk.index'), { search: value, kategori_id: props.filters.kategori_id }, { preserveState: true, replace: true });
};

const handleFilterKategori = (e) => {
    router.get(route('staff.produk.index'), { search: props.filters.search, kategori_id: e.target.value }, { preserveState: true, replace: true });
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
};
</script>

<template>
    <Head title="Manajemen Produk" />

    <StaffLayout>
        <div class="page-container">
            <div class="header-section">
                <h1 class="page-title">Daftar Produk</h1>
                <button @click="openCreate" class="btn btn-primary w-full sm:w-auto">
                    <Plus :size="20" />
                    <span>Tambah Produk</span>
                </button>
            </div>

            <div class="toolbar-section">
                <div class="search-wrapper w-full md:w-auto">
                    <SearchInput 
                        :modelValue="filters.search" 
                        @search="handleSearch" 
                        placeholder="Cari nama produk..." 
                    />
                </div>
                <div class="filter-wrapper w-full md:w-auto">
                    <div class="filter-group">
                        <Filter :size="18" class="filter-icon" />
                        <select :value="filters.kategori_id" @change="handleFilterKategori" class="filter-select w-full">
                            <option value="">Semua Kategori</option>
                            <option v-for="kat in kategoris" :key="kat.id" :value="kat.id">
                                {{ kat.name }}
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <DataTable :headers="headers" :items="produks">
                <template #cell-kategori="{ item }">
                    <span :class="['kat-badge', item.kategori.type]">
                        {{ item.kategori.name }}
                    </span>
                </template>
                <template #cell-harga_jual="{ item }">
                    {{ formatCurrency(item.harga_jual) }}
                </template>
                <template #cell-stock="{ item }">
                    <span v-if="item.kategori.type === 'jasa'" class="text-muted">-</span>
                    <span v-else :class="['stock-text', { 'low': item.stock <= 5, 'zero': item.stock <= 0 }]">
                        {{ item.stock }}
                    </span>
                </template>
                <template #cell-is_active="{ item }">
                    <span :class="['status-dot', { 'active': item.is_active }]"></span>
                    {{ item.is_active ? 'Aktif' : 'Non-aktif' }}
                </template>
                <template #cell-actions="{ item }">
                    <div class="actions-wrapper">
                        <button @click="openEdit(item)" class="action-btn edit" title="Edit">
                            <Edit2 :size="16" />
                        </button>
                        <button @click="openDelete(item.id)" class="action-btn delete" title="Hapus">
                            <Trash2 :size="16" />
                        </button>
                    </div>
                </template>
            </DataTable>

            <!-- Form Modal -->
            <FormDialog 
                :show="showForm" 
                :title="isEditing ? 'Edit Produk' : 'Tambah Produk Baru'"
                maxWidth="600px"
                @close="showForm = false"
            >
                <form @submit.prevent="submit" class="form-grid">
                    <div class="form-row">
                        <div class="form-group flex-1">
                            <label>Kategori</label>
                            <select v-model="form.kategori_id" class="form-input" required>
                                <option v-for="kat in kategoris" :key="kat.id" :value="kat.id">
                                    {{ kat.name }}
                                </option>
                            </select>
                        </div>
                        <div class="form-group flex-2">
                            <label>Nama Produk</label>
                            <input v-model="form.name" type="text" class="form-input" placeholder="Nama produk..." required />
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group flex-1">
                            <NumberInput v-model="form.hpp" label="Harga Pokok (HPP)" placeholder="0" :error="form.errors.hpp" />
                        </div>
                        <div class="form-group flex-1">
                            <NumberInput v-model="form.harga_jual" label="Harga Jual" placeholder="0" :error="form.errors.harga_jual" />
                        </div>
                    </div>

                    <div class="form-group" v-if="!isJasa">
                        <label>Stok Tersedia</label>
                        <input v-model.number="form.stock" type="number" class="form-input" placeholder="0" />
                    </div>

                    <div class="form-group">
                        <label>Deskripsi (Opsional)</label>
                        <textarea v-model="form.deskripsi" class="form-input textarea" rows="3" placeholder="Keterangan produk..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input v-model="form.is_active" type="checkbox" />
                            Produk ini aktif dan dapat dijual
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="button" @click="showForm = false" class="btn btn-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary" :disabled="form.processing">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Produk' }}
                        </button>
                    </div>
                </form>
            </FormDialog>

            <!-- Confirm Delete -->
            <ConfirmDialog 
                :show="showConfirm" 
                @close="showConfirm = false" 
                @confirm="confirmDelete"
            />
        </div>
    </StaffLayout>
</template>

<style scoped>
.page-container { display: flex; flex-direction: column; gap: 25px; }
.header-section { 
    display: flex; 
    align-items: center; 
    justify-content: space-between; 
    gap: 15px; 
}

@media (max-width: 640px) {
    .header-section {
        flex-direction: column;
        align-items: stretch;
    }
}

.page-title { 
    font-size: 1.5rem; 
    font-weight: 700; 
    color: #1e1e2d; 
    margin: 0; 
}

@media (max-width: 640px) {
    .page-title {
        font-size: 1.25rem;
    }
}

.toolbar-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 15px 20px;
    border-radius: 8px;
    border: 1px solid #ebedf3;
    gap: 15px;
}

@media (max-width: 768px) {
    .toolbar-section {
        flex-direction: column;
        align-items: stretch;
        padding: 15px;
    }
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-icon { color: #a2a3b7; }

.filter-select {
    border: 1px solid #ebedf3;
    padding: 8px 12px;
    border-radius: 6px;
    background: #f3f6f9;
    color: #3f4254;
    font-size: 0.9rem;
}

.kat-badge {
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
}
.kat-badge.barang { background: #e1f0ff; color: #3699ff; }
.kat-badge.jasa { background: #fff4de; color: #ffa800; }

.stock-text { font-weight: 500; }
.stock-text.low { color: #ffa800; }
.stock-text.zero { color: #f64e60; font-weight: 700; }

.status-dot {
    width: 8px; height: 8px; border-radius: 50%; display: inline-block;
    background-color: #b5b5c3; margin-right: 6px;
}
.status-dot.active { background-color: #1bc5bd; }

.btn { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; font-size: 0.9rem; }
.btn-primary { background-color: #3699ff; color: white; }
.btn-primary:hover:not(:disabled) { background-color: #187de4; }
.btn-secondary { background-color: #f3f6f9; color: #7e8299; }
.btn:disabled { opacity: 0.7; cursor: not-allowed; }

@media (max-width: 640px) {
    .btn {
        padding: 8px 16px;
        font-size: 0.85rem;
    }
}

.actions-wrapper { display: flex; gap: 8px; }
.action-btn { width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; }
.action-btn.edit { background: #f3f6f9; color: #3699ff; }
.action-btn.edit:hover { background: #3699ff; color: white; }
.action-btn.delete { background: #fff5f8; color: #f64e60; }
.action-btn.delete:hover { background: #f64e60; color: white; }

.form-grid { display: flex; flex-direction: column; gap: 15px; }
.form-row { display: flex; gap: 15px; }

@media (max-width: 640px) {
    .form-row {
        flex-direction: column;
        gap: 15px;
    }
}
.flex-1 { flex: 1; }
.flex-2 { flex: 2; }
.form-group { display: flex; flex-direction: column; gap: 5px; }
.form-group label { font-size: 0.9rem; font-weight: 500; color: #3f4254; }
.form-input { padding: 10px 16px; border-radius: 6px; border: 1px solid #ebedf3; font-size: 0.95rem; }
.form-input:focus { outline: none; border-color: #3699ff; }
.textarea { resize: vertical; }
.checkbox-label { flex-direction: row !important; align-items: center; gap: 10px; cursor: pointer; }
.form-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px; }
</style>
