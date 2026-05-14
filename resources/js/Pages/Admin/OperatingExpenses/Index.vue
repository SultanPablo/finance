<script setup>
import { ref, computed } from 'vue';
import { useForm, Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import FormDialog from '@/Components/FormDialog.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import NumberInput from '@/Components/NumberInput.vue';
import { toast } from 'vue-sonner';
import { Plus, Edit2, Trash2 } from 'lucide-vue-next';

const props = defineProps({
    periods: Array,
    selectedPeriodId: Number,
    period: Object,
    expenses: Array,
    subtotals: Object,
    total: Number,
});

const CATEGORIES = ['Gaji', 'Sewa', 'Listrik', 'Transportasi', 'Lainnya'];

const headers = [
    { key: 'description', label: 'Deskripsi' },
    { key: 'category', label: 'Kategori', class: 'hidden sm:table-cell' },
    { key: 'amount', label: 'Nominal' },
    { key: 'expense_date', label: 'Tanggal', class: 'hidden md:table-cell' },
    { key: 'actions', label: 'Aksi' },
];

const showForm = ref(false);
const showConfirm = ref(false);
const isEditing = ref(false);
const selectedId = ref(null);

const form = useForm({
    period_id: props.selectedPeriodId,
    description: '',
    category: 'Gaji',
    amount: '',
    expense_date: '',
});

const isLocked = computed(() => props.period?.status === 'final');

const changePeriod = (id) => {
    router.get(route('admin.operating-expenses.index'), { period_id: id }, { preserveState: false });
};

const openCreate = () => {
    isEditing.value = false;
    form.reset();
    form.period_id = props.selectedPeriodId;
    showForm.value = true;
};

const openEdit = (item) => {
    isEditing.value = true;
    selectedId.value = item.id;
    form.description = item.description;
    form.category = item.category;
    form.amount = item.amount;
    form.expense_date = item.expense_date;
    showForm.value = true;
};

const submit = () => {
    if (isEditing.value) {
        form.put(route('admin.operating-expenses.update', selectedId.value), {
            onSuccess: () => { showForm.value = false; toast.success('Biaya diperbarui.'); },
        });
    } else {
        form.post(route('admin.operating-expenses.store'), {
            onSuccess: () => { 
                form.reset();
                showForm.value = false; 
                toast.success('Biaya ditambahkan.'); 
            },
        });
    }
};

const openDelete = (id) => { selectedId.value = id; showConfirm.value = true; };
const confirmDelete = () => {
    router.delete(route('admin.operating-expenses.destroy', selectedId.value), {
        onSuccess: () => { showConfirm.value = false; toast.success('Biaya dihapus.'); },
    });
};

const fmt = (d) => d ? new Date(d).toLocaleDateString('id-ID') : '-';
const fmtCurrency = (v) => 'Rp ' + Number(v).toLocaleString('id-ID', { minimumFractionDigits: 0 });
</script>

<template>
    <Head title="Biaya Operasional" />
    <AdminLayout>
        <div class="page-container">
            <div class="header-section">
                <h1 class="page-title">💸 Biaya Operasional</h1>
                <button @click="openCreate" class="btn btn-primary w-full sm:w-auto" :disabled="isLocked || !period">
                    <Plus :size="18" /> <span>Tambah Biaya</span>
                </button>
            </div>

            <!-- Period Selector -->
            <div class="toolbar-section">
                <div class="form-group-inline w-full sm:w-auto">
                    <label>Pilih Periode:</label>
                    <select :value="selectedPeriodId" @change="changePeriod($event.target.value)" class="form-input flex-1">
                        <option v-for="p in periods" :key="p.id" :value="p.id">
                            {{ new Date(p.period_start).toLocaleDateString('id-ID') }} — {{ new Date(p.period_end).toLocaleDateString('id-ID') }}
                            ({{ p.status }})
                        </option>
                    </select>
                </div>
                <span v-if="isLocked" class="lock-badge w-full sm:w-auto text-center">🔒 Periode Final — Read Only</span>
            </div>

            <!-- Subtotals -->
            <div v-if="period && expenses.length > 0" class="subtotal-grid">
                <div v-for="(amount, cat) in subtotals" :key="cat" class="subtotal-card">
                    <span class="cat-label">{{ cat }}</span>
                    <span class="cat-amount">{{ fmtCurrency(amount) }}</span>
                </div>
                <div class="subtotal-card total">
                    <span class="cat-label">Total Keseluruhan</span>
                    <span class="cat-amount">{{ fmtCurrency(total) }}</span>
                </div>
            </div>

            <DataTable :headers="headers" :items="expenses">
                <template #cell-amount="{ item }">{{ fmtCurrency(item.amount) }}</template>
                <template #cell-expense_date="{ item }">{{ fmt(item.expense_date) }}</template>
                <template #cell-category="{ item }">
                    <span class="cat-badge">{{ item.category }}</span>
                </template>
                <template #cell-actions="{ item }">
                    <div class="actions-wrapper" v-if="!isLocked">
                        <button @click="openEdit(item)" class="action-btn edit"><Edit2 :size="14" /></button>
                        <button @click="openDelete(item.id)" class="action-btn delete"><Trash2 :size="14" /></button>
                    </div>
                    <span v-else class="readonly-label">—</span>
                </template>
            </DataTable>
        </div>

        <FormDialog :show="showForm" :title="isEditing ? 'Edit Biaya' : 'Tambah Biaya'" @close="showForm = false">
            <form @submit.prevent="submit" class="form-grid" autocomplete="off">
                <div class="form-group">
                    <label>Deskripsi</label>
                    <input v-model="form.description" type="text" class="form-input" placeholder="Contoh: Gaji Karyawan Maret" required />
                    <span v-if="form.errors.description" class="error">{{ form.errors.description }}</span>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select v-model="form.category" class="form-input">
                        <option v-for="c in CATEGORIES" :key="c" :value="c">{{ c }}</option>
                    </select>
                </div>
                <NumberInput 
                    v-model="form.amount" 
                    label="Nominal (Rp)" 
                    placeholder="0" 
                    :error="form.errors.amount" 
                    :required="true" 
                />
                <div class="form-group">
                    <label>Tanggal</label>
                    <input v-model="form.expense_date" type="date" class="form-input" required />
                    <span v-if="form.errors.expense_date" class="error">{{ form.errors.expense_date }}</span>
                </div>
                <div class="form-actions">
                    <button type="button" @click="showForm = false" class="btn btn-secondary">Batal</button>
                    <button type="submit" class="btn btn-primary" :disabled="form.processing">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </FormDialog>

        <ConfirmDialog :show="showConfirm" @close="showConfirm = false" @confirm="confirmDelete" />
    </AdminLayout>
</template>

<style scoped>
.page-container { display: flex; flex-direction: column; gap: 22px; }
.header-section { display: flex; align-items: center; justify-content: space-between; gap: 15px; }

@media (max-width: 640px) {
    .header-section {
        flex-direction: column;
        align-items: stretch;
    }
}

.page-title { font-size: 1.5rem; font-weight: 700; color: #1e1e2d; margin: 0; }

@media (max-width: 640px) {
    .page-title {
        font-size: 1.25rem;
    }
}

.toolbar-section { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
.form-group-inline { display: flex; align-items: center; gap: 10px; }
.form-group-inline label { font-weight: 600; color: #3f4254; white-space: nowrap; }

.lock-badge { background: #fff5f8; color: #f64e60; padding: 4px 12px; border-radius: 20px; font-size: 0.82rem; font-weight: 600; }

.subtotal-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 14px; }
.subtotal-card { background: #f8f9fc; padding: 14px 16px; border-radius: 10px; border: 1px solid #ebedf3; }
.subtotal-card.total { background: #e1f0ff; border-color: #3699ff; }
.cat-label { display: block; font-size: 0.78rem; color: #7e8299; margin-bottom: 4px; font-weight: 600; text-transform: uppercase; }
.cat-amount { font-size: 1rem; font-weight: 700; color: #1e1e2d; }
.subtotal-card.total .cat-amount { color: #3699ff; }

.cat-badge { background: #f3f6f9; padding: 3px 10px; border-radius: 4px; font-size: 0.8rem; font-weight: 600; }
.readonly-label { color: #b5b5c3; }

.btn { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; font-size: 0.9rem; }
.btn-primary { background-color: #3699ff; color: white; }
.btn-primary:hover:not(:disabled) { background-color: #187de4; }
.btn-secondary { background-color: #f3f6f9; color: #7e8299; }
.btn:disabled { opacity: 0.6; cursor: not-allowed; }

@media (max-width: 640px) {
    .btn {
        padding: 8px 16px;
        font-size: 0.85rem;
    }
}

.actions-wrapper { display: flex; gap: 6px; }
.action-btn { width: 30px; height: 30px; border-radius: 6px; display: flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; }
.action-btn.edit { background: #f3f6f9; color: #3699ff; }
.action-btn.edit:hover { background: #3699ff; color: white; }
.action-btn.delete { background: #fff5f8; color: #f64e60; }
.action-btn.delete:hover { background: #f64e60; color: white; }

.form-grid { display: flex; flex-direction: column; gap: 18px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group label { font-size: 0.9rem; font-weight: 500; color: #3f4254; }
.form-input { padding: 10px 16px; border-radius: 6px; border: 1px solid #ebedf3; font-size: 0.95rem; }
.form-input:focus { outline: none; border-color: #3699ff; }
.form-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 8px; }
.error { color: #f64e60; font-size: 0.8rem; }
</style>
