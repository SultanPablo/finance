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
    incomes: Array,
    expenses: Array,
    totalIncome: Number,
    totalExpense: Number,
});

const headers = [
    { key: 'description', label: 'Deskripsi' },
    { key: 'amount', label: 'Nominal' },
    { key: 'entry_date', label: 'Tanggal' },
    { key: 'actions', label: 'Aksi' },
];

const showForm = ref(false);
const showConfirm = ref(false);
const isEditing = ref(false);
const selectedId = ref(null);
const activeType = ref('income');

const form = useForm({
    period_id: props.selectedPeriodId,
    description: '',
    type: 'income',
    amount: '',
    entry_date: '',
});

const isLocked = computed(() => props.period?.status === 'final');

const changePeriod = (id) => {
    router.get(route('admin.other-income-expenses.index'), { period_id: id }, { preserveState: false });
};

const openCreate = (type) => {
    isEditing.value = false;
    activeType.value = type;
    form.reset();
    form.period_id = props.selectedPeriodId;
    form.type = type;
    showForm.value = true;
};

const openEdit = (item) => {
    isEditing.value = true;
    selectedId.value = item.id;
    activeType.value = item.type;
    form.description = item.description;
    form.type = item.type;
    form.amount = item.amount;
    form.entry_date = item.entry_date;
    showForm.value = true;
};

const submit = () => {
    if (isEditing.value) {
        form.put(route('admin.other-income-expenses.update', selectedId.value), {
            onSuccess: () => { showForm.value = false; toast.success('Entri diperbarui.'); },
        });
    } else {
        form.post(route('admin.other-income-expenses.store'), {
            onSuccess: () => { 
                form.reset();
                showForm.value = false; 
                toast.success('Entri ditambahkan.'); 
            },
        });
    }
};

const openDelete = (id) => { selectedId.value = id; showConfirm.value = true; };
const confirmDelete = () => {
    router.delete(route('admin.other-income-expenses.destroy', selectedId.value), {
        onSuccess: () => { showConfirm.value = false; toast.success('Entri dihapus.'); },
    });
};

const fmt = (d) => d ? new Date(d).toLocaleDateString('id-ID') : '-';
const fmtCurrency = (v) => 'Rp ' + Number(v).toLocaleString('id-ID', { minimumFractionDigits: 0 });
const dialogTitle = computed(() => {
    const action = isEditing.value ? 'Edit' : 'Tambah';
    const type = activeType.value === 'income' ? 'Pendapatan Lain' : 'Biaya Lain';
    return `${action} ${type}`;
});
</script>

<template>
    <Head title="Pendapatan & Biaya Lain-lain" />
    <AdminLayout>
        <div class="page-container">
            <div class="header-section">
                <h1 class="page-title">💰 Pendapatan & Biaya Lain-lain</h1>
            </div>

            <div class="toolbar-section">
                <div class="form-group-inline">
                    <label>Pilih Periode:</label>
                    <select :value="selectedPeriodId" @change="changePeriod($event.target.value)" class="form-input">
                        <option v-for="p in periods" :key="p.id" :value="p.id">
                            {{ new Date(p.period_start).toLocaleDateString('id-ID') }} — {{ new Date(p.period_end).toLocaleDateString('id-ID') }} ({{ p.status }})
                        </option>
                    </select>
                </div>
                <span v-if="isLocked" class="lock-badge">🔒 Periode Final — Read Only</span>
            </div>

            <div class="two-col-grid">
                <!-- Pendapatan Lain -->
                <div class="section-card">
                    <div class="section-header">
                        <h2 class="section-title income-title">📈 Pendapatan Lain</h2>
                        <button @click="openCreate('income')" class="btn btn-success" :disabled="isLocked || !period">
                            <Plus :size="16" /> Tambah
                        </button>
                    </div>
                    <div class="subtotal-row income">
                        Total: <strong>{{ fmtCurrency(totalIncome) }}</strong>
                    </div>
                    <DataTable :headers="headers" :items="incomes">
                        <template #cell-amount="{ item }">{{ fmtCurrency(item.amount) }}</template>
                        <template #cell-entry_date="{ item }">{{ fmt(item.entry_date) }}</template>
                        <template #cell-actions="{ item }">
                            <div class="actions-wrapper" v-if="!isLocked">
                                <button @click="openEdit(item)" class="action-btn edit"><Edit2 :size="14" /></button>
                                <button @click="openDelete(item.id)" class="action-btn delete"><Trash2 :size="14" /></button>
                            </div>
                        </template>
                    </DataTable>
                </div>

                <!-- Biaya Lain -->
                <div class="section-card">
                    <div class="section-header">
                        <h2 class="section-title expense-title">📉 Biaya Lain</h2>
                        <button @click="openCreate('expense')" class="btn btn-danger" :disabled="isLocked || !period">
                            <Plus :size="16" /> Tambah
                        </button>
                    </div>
                    <div class="subtotal-row expense">
                        Total: <strong>{{ fmtCurrency(totalExpense) }}</strong>
                    </div>
                    <DataTable :headers="headers" :items="expenses">
                        <template #cell-amount="{ item }">{{ fmtCurrency(item.amount) }}</template>
                        <template #cell-entry_date="{ item }">{{ fmt(item.entry_date) }}</template>
                        <template #cell-actions="{ item }">
                            <div class="actions-wrapper" v-if="!isLocked">
                                <button @click="openEdit(item)" class="action-btn edit"><Edit2 :size="14" /></button>
                                <button @click="openDelete(item.id)" class="action-btn delete"><Trash2 :size="14" /></button>
                            </div>
                        </template>
                    </DataTable>
                </div>
            </div>
        </div>

        <FormDialog :show="showForm" :title="dialogTitle" @close="showForm = false">
            <form @submit.prevent="submit" class="form-grid" autocomplete="off">
                <div class="form-group">
                    <label>Deskripsi</label>
                    <input v-model="form.description" type="text" class="form-input" required />
                    <span v-if="form.errors.description" class="error">{{ form.errors.description }}</span>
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
                    <input v-model="form.entry_date" type="date" class="form-input" required />
                    <span v-if="form.errors.entry_date" class="error">{{ form.errors.entry_date }}</span>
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
.header-section { display: flex; align-items: center; justify-content: space-between; }
.page-title { font-size: 1.5rem; font-weight: 700; color: #1e1e2d; margin: 0; }
.toolbar-section { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
.form-group-inline { display: flex; align-items: center; gap: 10px; }
.form-group-inline label { font-weight: 600; color: #3f4254; }
.lock-badge { background: #fff5f8; color: #f64e60; padding: 4px 12px; border-radius: 20px; font-size: 0.82rem; font-weight: 600; }

.two-col-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
@media (max-width: 900px) { .two-col-grid { grid-template-columns: 1fr; } }

.section-card { background: white; border: 1px solid #ebedf3; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 14px; }
.section-header { display: flex; align-items: center; justify-content: space-between; }
.section-title { font-size: 1.05rem; font-weight: 700; margin: 0; }
.income-title { color: #1bc5bd; }
.expense-title { color: #f64e60; }
.subtotal-row { padding: 8px 14px; border-radius: 8px; font-size: 0.9rem; }
.subtotal-row.income { background: #e8fff3; color: #1bc5bd; }
.subtotal-row.expense { background: #fff5f8; color: #f64e60; }

.btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; font-size: 0.85rem; transition: all 0.2s; }
.btn-primary { background-color: #3699ff; color: white; }
.btn-success { background-color: #1bc5bd; color: white; }
.btn-success:hover:not(:disabled) { background-color: #0bb7af; }
.btn-danger { background-color: #f64e60; color: white; }
.btn-danger:hover:not(:disabled) { background-color: #ee2d41; }
.btn-secondary { background-color: #f3f6f9; color: #7e8299; }
.btn:disabled { opacity: 0.6; cursor: not-allowed; }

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
.form-actions { display: flex; justify-content: flex-end; gap: 12px; }
.error { color: #f64e60; font-size: 0.8rem; }
</style>
