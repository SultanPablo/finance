<script setup>
import { ref } from 'vue';
import { useForm, Head, router } from '@inertiajs/vue3';
import StaffLayout from '@/Layouts/StaffLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import FormDialog from '@/Components/FormDialog.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import SearchInput from '@/Components/SearchInput.vue';
import { Plus, Edit2, Trash2 } from 'lucide-vue-next';
import { toast } from 'vue-sonner';

const props = defineProps({
    kategoris: Array,
    filters: Object
});

const headers = [
    { key: 'name', label: 'Nama Kategori' },
    { key: 'type', label: 'Tipe', class: 'hidden sm:table-cell' },
    { key: 'is_active', label: 'Status', class: 'hidden md:table-cell' },
    { key: 'actions', label: 'Aksi' }
];

const showForm = ref(false);
const showConfirm = ref(false);
const isEditing = ref(false);
const selectedId = ref(null);

const form = useForm({
    name: '',
    type: 'barang',
    is_active: true
});

const openCreate = () => {
    isEditing.value = false;
    form.reset();
    showForm.value = true;
};

const openEdit = (item) => {
    isEditing.value = true;
    selectedId.value = item.id;
    form.name = item.name;
    form.type = item.type;
    form.is_active = !!item.is_active;
    showForm.value = true;
};

const submit = () => {
    if (isEditing.value) {
        form.put(route('staff.kategori.update', selectedId.value), {
            onSuccess: () => {
                showForm.value = false;
                toast.success('Kategori berhasil diperbarui');
            }
        });
    } else {
        form.post(route('staff.kategori.store'), {
            onSuccess: () => {
                showForm.value = false;
                toast.success('Kategori berhasil ditambahkan');
            }
        });
    }
};

const openDelete = (id) => {
    selectedId.value = id;
    showConfirm.value = true;
};

const confirmDelete = () => {
    router.delete(route('staff.kategori.destroy', selectedId.value), {
        onSuccess: (page) => {
            showConfirm.value = false;
            if (page.props.flash.error) {
                toast.error(page.props.flash.error);
            } else {
                toast.success('Kategori berhasil dihapus');
            }
        }
    });
};

const handleSearch = (value) => {
    router.get(route('staff.kategori.index'), { search: value }, { preserveState: true, replace: true });
};
</script>

<template>
    <Head title="Manajemen Kategori" />

    <StaffLayout>
        <div class="page-container">
            <div class="header-section">
                <h1 class="page-title">Kategori Produk</h1>
                <button @click="openCreate" class="btn btn-primary w-full sm:w-auto">
                    <Plus :size="20" />
                    <span>Tambah Kategori</span>
                </button>
            </div>

            <div class="toolbar-section">
                <div class="w-full">
                    <SearchInput 
                        :modelValue="filters.search" 
                        @search="handleSearch" 
                        placeholder="Cari nama kategori..." 
                    />
                </div>
            </div>

            <DataTable :headers="headers" :items="kategoris">
                <template #cell-type="{ item }">
                    <span :class="['badge', item.type]">
                        {{ item.type === 'barang' ? '📦 Barang' : '⚡ Jasa' }}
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
                :title="isEditing ? 'Edit Kategori' : 'Tambah Kategori Baru'"
                @close="showForm = false"
            >
                <form @submit.prevent="submit" class="form-grid">
                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input v-model="form.name" type="text" class="form-input" placeholder="Masukkan nama kategori..." required />
                        <span v-if="form.errors.name" class="error">{{ form.errors.name }}</span>
                    </div>

                    <div class="form-group">
                        <label>Tipe</label>
                        <select v-model="form.type" class="form-input">
                            <option value="barang">Barang</option>
                            <option value="jasa">Jasa</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input v-model="form.is_active" type="checkbox" />
                            Aktifkan kategori ini
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="button" @click="showForm = false" class="btn btn-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary" :disabled="form.processing">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Kategori' }}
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
.page-container {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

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
    gap: 15px;
}

@media (max-width: 640px) {
    .toolbar-section {
        flex-direction: column;
        align-items: stretch;
    }
}

.btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
    font-size: 0.9rem;
}

@media (max-width: 640px) {
    .btn {
        padding: 8px 16px;
        font-size: 0.85rem;
    }
}

.btn-primary {
    background-color: #3699ff;
    color: white;
}

.btn-primary:hover:not(:disabled) {
    background-color: #187de4;
}

.btn-secondary {
    background-color: #f3f6f9;
    color: #7e8299;
}

.btn-secondary:hover {
    background-color: #ebedf3;
}

.btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
}

.badge.barang { background: #e1f0ff; color: #3699ff; }
.badge.jasa { background: #fff4de; color: #ffa800; }

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    background-color: #b5b5c3;
    margin-right: 6px;
}

.status-dot.active {
    background-color: #1bc5bd;
}

.actions-wrapper {
    display: flex;
    gap: 8px;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
}

.action-btn.edit { background: #f3f6f9; color: #3699ff; }
.action-btn.edit:hover { background: #3699ff; color: white; }

.action-btn.delete { background: #fff5f8; color: #f64e60; }
.action-btn.delete:hover { background: #f64e60; color: white; }

/* Form Styles */
.form-grid {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-group label {
    font-size: 0.9rem;
    font-weight: 500;
    color: #3f4254;
}

.form-input {
    padding: 10px 16px;
    border-radius: 6px;
    border: 1px solid #ebedf3;
    font-size: 0.95rem;
}

.form-input:focus {
    outline: none;
    border-color: #3699ff;
}

.checkbox-label {
    flex-direction: row !important;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 10px;
}

.error {
    color: #f64e60;
    font-size: 0.8rem;
}
</style>
