<script setup>
import { ref, computed } from 'vue';
import { useForm, Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import FormDialog from '@/Components/FormDialog.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import { toast } from 'vue-sonner';
import { Plus, Edit2, Trash2, ChevronRight, CheckCircle, XCircle, Lock } from 'lucide-vue-next';

const props = defineProps({
    periods: Array,
});

const headers = [
    { key: 'period_range', label: 'Periode' },
    { key: 'status', label: 'Status', class: 'hidden sm:table-cell' },
    { key: 'progress', label: 'Progress', class: 'hidden md:table-cell' },
    { key: 'actions', label: 'Aksi' },
];

const showForm = ref(false);
const showConfirm = ref(false);
const showFinalizeConfirm = ref(false);
const isEditing = ref(false);
const selectedId = ref(null);

const form = useForm({ period_start: '', period_end: '' });

const stepLabels = ['Biaya', 'Laba Rugi', 'Arus Kas', 'Neraca'];

const openCreate = () => {
    isEditing.value = false;
    form.reset();
    showForm.value = true;
};

const openEdit = (item) => {
    isEditing.value = true;
    selectedId.value = item.id;
    form.period_start = item.period_start;
    form.period_end = item.period_end;
    showForm.value = true;
};

const submit = () => {
    if (isEditing.value) {
        form.put(route('admin.financial-periods.update', selectedId.value), {
            onSuccess: () => { showForm.value = false; toast.success('Periode berhasil diperbarui.'); },
        });
    } else {
        form.post(route('admin.financial-periods.store'), {
            onSuccess: () => { 
                form.reset();
                showForm.value = false; 
                toast.success('Periode berhasil dibuat.'); 
            },
        });
    }
};

const openDelete = (id) => { selectedId.value = id; showConfirm.value = true; };
const confirmDelete = () => {
    router.delete(route('admin.financial-periods.destroy', selectedId.value), {
        onSuccess: () => { showConfirm.value = false; toast.success('Periode berhasil dihapus.'); },
        onError: () => toast.error('Gagal menghapus periode.'),
    });
};

const openFinalize = (id) => { selectedId.value = id; showFinalizeConfirm.value = true; };
const confirmFinalize = () => {
    router.post(route('admin.financial-periods.finalize', selectedId.value), {}, {
        onSuccess: (page) => {
            showFinalizeConfirm.value = false;
            if (page.props.flash?.error) toast.error(page.props.flash.error);
            else toast.success('Periode berhasil difinalisasi.');
        },
    });
};

const getProgressKeys = (p) => [
    p.progress.expenses,
    p.progress.income_statement,
    p.progress.cash_flow,
    p.progress.balance_sheet,
];

const canFinalize = (p) => p.status === 'draft'
    && p.progress.expenses
    && p.progress.income_statement
    && p.progress.cash_flow
    && p.progress.balance_sheet;

const fmt = (d) => d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';
</script>

<template>
    <Head title="Manajemen Periode Keuangan" />
    <AdminLayout>
        <div class="page-container">
            <div class="header-section">
                <h1 class="page-title">📅 Periode Keuangan</h1>
                <button @click="openCreate" class="btn btn-primary w-full sm:w-auto">
                    <Plus :size="18" /> <span>Buat Periode</span>
                </button>
            </div>

            <DataTable :headers="headers" :items="periods">
                <template #cell-period_range="{ item }">
                    <span class="period-range">{{ fmt(item.period_start) }} — {{ fmt(item.period_end) }}</span>
                </template>

                <template #cell-status="{ item }">
                    <span :class="['badge', item.status]">
                        <Lock v-if="item.status === 'final'" :size="12" />
                        {{ item.status === 'final' ? 'Final' : 'Draft' }}
                    </span>
                </template>

                <template #cell-progress="{ item }">
                    <div class="progress-dots">
                        <span v-for="(done, i) in getProgressKeys(item)" :key="i" :title="stepLabels[i]" class="step-label">
                            <CheckCircle v-if="done" :size="16" class="check" />
                            <XCircle v-else :size="16" class="cross" />
                            {{ stepLabels[i] }}
                        </span>
                    </div>
                </template>

                <template #cell-actions="{ item }">
                    <div class="actions-wrapper">
                        <a :href="route('admin.operating-expenses.index', { period_id: item.id })" class="action-btn view" title="Input Biaya">
                            <ChevronRight :size="15" />
                        </a>
                        <a :href="route('admin.income-statements.show', item.id)" class="action-btn view" title="Laba Rugi">L/R</a>
                        <a :href="route('admin.cash-flow.show', item.id)" class="action-btn view" title="Arus Kas">AK</a>
                        <a :href="route('admin.balance-sheet.show', item.id)" class="action-btn view" title="Neraca">N</a>
                        <button v-if="item.status === 'draft'" @click="openEdit(item)" class="action-btn edit"><Edit2 :size="14" /></button>
                        <button v-if="item.status === 'draft'" @click="openDelete(item.id)" class="action-btn delete"><Trash2 :size="14" /></button>
                        <button v-if="canFinalize(item)" @click="openFinalize(item.id)" class="action-btn finalize" title="Finalisasi">
                            <Lock :size="14" />
                        </button>
                    </div>
                </template>
            </DataTable>
        </div>

        <!-- Form Dialog -->
        <FormDialog :show="showForm" :title="isEditing ? 'Edit Periode' : 'Buat Periode Baru'" @close="showForm = false">
            <form @submit.prevent="submit" class="form-grid" autocomplete="off">
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input v-model="form.period_start" type="date" class="form-input" required />
                    <span v-if="form.errors.period_start" class="error">{{ form.errors.period_start }}</span>
                </div>
                <div class="form-group">
                    <label>Tanggal Akhir</label>
                    <input v-model="form.period_end" type="date" class="form-input" required />
                    <span v-if="form.errors.period_end" class="error">{{ form.errors.period_end }}</span>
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
        <ConfirmDialog
            :show="showFinalizeConfirm"
            title="Finalisasi Periode?"
            message="Setelah difinalisasi, semua data akan menjadi read-only dan tidak bisa diubah."
            @close="showFinalizeConfirm = false"
            @confirm="confirmFinalize"
        />
    </AdminLayout>
</template>

<style scoped>
.page-container { display: flex; flex-direction: column; gap: 24px; }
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

.btn { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; font-size: 0.9rem; }
.btn-primary { background-color: #3699ff; color: white; }
.btn-primary:hover:not(:disabled) { background-color: #187de4; }
.btn-secondary { background-color: #f3f6f9; color: #7e8299; }
.btn-secondary:hover { background-color: #ebedf3; }
.btn:disabled { opacity: 0.6; cursor: not-allowed; }

@media (max-width: 640px) {
    .btn {
        padding: 8px 16px;
        font-size: 0.85rem;
    }
}

.badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
.badge.draft { background: #fff4de; color: #ffa800; }
.badge.final { background: #e8fff3; color: #1bc5bd; }

.period-range { font-weight: 500; color: #1e1e2d; }

.progress-dots { display: flex; gap: 10px; flex-wrap: wrap; }
.step-label { display: inline-flex; align-items: center; gap: 4px; font-size: 0.78rem; color: #7e8299; }
.check { color: #1bc5bd; }
.cross { color: #f64e60; }

.actions-wrapper { display: flex; gap: 6px; flex-wrap: wrap; }
.action-btn { height: 30px; min-width: 30px; padding: 0 8px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; font-size: 0.75rem; font-weight: 600; text-decoration: none; transition: all 0.2s; }
.action-btn.view { background: #f0f8ff; color: #3699ff; }
.action-btn.view:hover { background: #3699ff; color: white; }
.action-btn.edit { background: #f3f6f9; color: #3699ff; }
.action-btn.edit:hover { background: #3699ff; color: white; }
.action-btn.delete { background: #fff5f8; color: #f64e60; }
.action-btn.delete:hover { background: #f64e60; color: white; }
.action-btn.finalize { background: #e8fff3; color: #1bc5bd; }
.action-btn.finalize:hover { background: #1bc5bd; color: white; }

.form-grid { display: flex; flex-direction: column; gap: 18px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group label { font-size: 0.9rem; font-weight: 500; color: #3f4254; }
.form-input { padding: 10px 16px; border-radius: 6px; border: 1px solid #ebedf3; font-size: 0.95rem; }
.form-input:focus { outline: none; border-color: #3699ff; }
.form-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 8px; }
.error { color: #f64e60; font-size: 0.8rem; }
</style>
