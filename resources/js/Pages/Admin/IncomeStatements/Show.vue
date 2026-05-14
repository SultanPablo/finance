<script setup>
import { ref, reactive } from 'vue';
import { useForm, Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { toast } from 'vue-sonner';
import { RefreshCw, Save, ArrowLeft } from 'lucide-vue-next';
import axios from 'axios';

const props = defineProps({
    period: Object,
    statement: Object,
});

const isLocked = props.period.status === 'final';

const preview = ref(props.statement ? { ...props.statement } : null);
const generating = ref(false);
const generateError = ref(null);   // { error, reason }
const generateWarnings = ref([]);  // string[]
const generateSummary = ref(null); // { transaksi_count, biaya_operasional, ... }

const form = useForm({
    gross_revenue: 0,
    sales_discount: 0,
    net_revenue: 0,
    cogs: 0,
    gross_profit: 0,
    operating_expenses: 0,
    operating_profit: 0,
    other_income: 0,
    other_expenses: 0,
    net_profit: 0,
});

const generate = async () => {
    generating.value = true;
    generateError.value = null;
    generateWarnings.value = [];
    generateSummary.value = null;
    try {
        const res = await axios.get(route('admin.income-statements.generate', props.period.id));
        preview.value = res.data.preview;
        generateSummary.value = res.data.summary ?? null;
        generateWarnings.value = res.data.warnings ?? [];
        Object.assign(form, res.data.preview);
        toast.success('Data berhasil digenerate. Periksa dan simpan.');
    } catch (e) {
        const data = e.response?.data;
        generateError.value = {
            error:  data?.error  ?? 'Generate gagal.',
            reason: data?.reason ?? e.message ?? 'Terjadi kesalahan yang tidak diketahui.',
        };
        toast.error(data?.error ?? 'Generate gagal.');
    } finally {
        generating.value = false;
    }
};

const save = () => {
    form.post(route('admin.income-statements.store', props.period.id), {
        onSuccess: () => toast.success('Laporan Laba Rugi berhasil disimpan.'),
        onError: () => toast.error('Gagal menyimpan.'),
    });
};

const fmtCurrency = (v) => 'Rp ' + Number(v ?? 0).toLocaleString('id-ID', { minimumFractionDigits: 0 });
const fmt = (d) => d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-';

const rows = [
    { label: 'Pendapatan Bruto', key: 'gross_revenue', indent: false, highlight: false },
    { label: 'Diskon Penjualan', key: 'sales_discount', indent: true, negative: true },
    { label: 'Pendapatan Bersih', key: 'net_revenue', indent: false, highlight: true },
    { label: 'HPP (COGS)', key: 'cogs', indent: true, negative: true },
    { label: 'Laba Kotor', key: 'gross_profit', indent: false, highlight: true },
    { label: 'Biaya Operasional', key: 'operating_expenses', indent: true, negative: true },
    { label: 'Laba Operasi', key: 'operating_profit', indent: false, highlight: true },
    { label: 'Pendapatan Lain', key: 'other_income', indent: true },
    { label: 'Biaya Lain', key: 'other_expenses', indent: true, negative: true },
    { label: 'Laba Bersih', key: 'net_profit', indent: false, highlight: true, big: true },
];
</script>

<template>
    <Head title="Laporan Laba Rugi" />
    <AdminLayout>
        <div class="page-container">
            <div class="header-section">
                <div>
                    <a :href="route('admin.financial-periods.index')" class="back-link"><ArrowLeft :size="16" /> Kembali</a>
                    <h1 class="page-title">📊 Laporan Laba Rugi</h1>
                    <p class="period-label">{{ fmt(period.period_start) }} — {{ fmt(period.period_end) }}</p>
                </div>
                <div class="actions-top" v-if="!isLocked">
                    <button @click="generate" class="btn btn-secondary" :disabled="generating">
                        <RefreshCw :size="16" :class="{ spin: generating }" />
                        {{ generating ? 'Generating...' : 'Generate' }}
                    </button>
                    <button @click="save" class="btn btn-primary" :disabled="!preview || form.processing">
                        <Save :size="16" /> Simpan
                    </button>
                </div>
            </div>

            <!-- Error Banner -->
            <div v-if="generateError" class="alert-banner error">
                <div class="alert-icon">❌</div>
                <div class="alert-body">
                    <strong>{{ generateError.error }}</strong>
                    <p>{{ generateError.reason }}</p>
                </div>
            </div>

            <!-- Warning Banners -->
            <div v-for="(w, i) in generateWarnings" :key="i" class="alert-banner warning">
                <div class="alert-icon">⚠️</div>
                <div class="alert-body">
                    <strong>Peringatan</strong>
                    <p>{{ w }}</p>
                </div>
            </div>

            <!-- Data Summary -->
            <div v-if="generateSummary" class="summary-banner">
                <span class="summary-item">🧾 <strong>{{ generateSummary.transaksi_count }}</strong> transaksi</span>
                <span class="summary-item">💸 <strong>{{ generateSummary.biaya_operasional }}</strong> biaya operasional</span>
                <span class="summary-item">📈 <strong>{{ generateSummary.pendapatan_lain }}</strong> pendapatan lain</span>
                <span class="summary-item">📉 <strong>{{ generateSummary.biaya_lain }}</strong> biaya lain</span>
            </div>

            <div v-if="!preview && !generateError" class="empty-state">
                <p>Belum ada data. Klik <strong>Generate</strong> untuk menghitung laporan laba rugi secara otomatis.</p>
            </div>

            <div v-else-if="preview" class="report-card">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Keterangan</th>
                            <th class="amount-col">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="row in rows" :key="row.key" :class="{ highlight: row.highlight, big: row.big }">
                            <td :class="{ indent: row.indent }">{{ row.label }}</td>
                            <td class="amount-col" :class="{ negative: row.negative, positive: !row.negative && row.key !== 'cogs' && row.key !== 'operating_expenses' && row.key !== 'other_expenses' }">
                                {{ (row.negative ? '(' : '') + fmtCurrency(preview[row.key]) + (row.negative ? ')' : '') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.page-container { display: flex; flex-direction: column; gap: 22px; }
.header-section { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
.back-link { display: inline-flex; align-items: center; gap: 6px; color: #7e8299; font-size: 0.85rem; text-decoration: none; margin-bottom: 8px; }
.back-link:hover { color: #3699ff; }
.page-title { font-size: 1.5rem; font-weight: 700; color: #1e1e2d; margin: 0 0 4px 0; }
.period-label { color: #7e8299; font-size: 0.9rem; margin: 0; }
.actions-top { display: flex; gap: 12px; align-items: center; }

.btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; font-size: 0.9rem; transition: all 0.2s; }
.btn-primary { background-color: #3699ff; color: white; }
.btn-primary:hover:not(:disabled) { background-color: #187de4; }
.btn-secondary { background-color: #f3f6f9; color: #3f4254; }
.btn-secondary:hover:not(:disabled) { background-color: #ebedf3; }
.btn:disabled { opacity: 0.6; cursor: not-allowed; }

.empty-state { background: #f8f9fc; border-radius: 12px; padding: 48px; text-align: center; color: #7e8299; border: 2px dashed #ebedf3; }
.report-card { background: white; border-radius: 12px; border: 1px solid #ebedf3; overflow: hidden; }
.report-table { width: 100%; border-collapse: collapse; }
.report-table th { padding: 14px 20px; text-align: left; font-size: 0.82rem; font-weight: 700; color: #7e8299; text-transform: uppercase; background: #f8f9fc; border-bottom: 2px solid #ebedf3; }
.amount-col { text-align: right; }
.report-table td { padding: 12px 20px; border-bottom: 1px solid #f3f6f9; font-size: 0.95rem; }
.report-table tr:last-child td { border-bottom: none; }
.indent { padding-left: 36px !important; color: #7e8299; }
.highlight { background: #f8f9fc; }
.highlight td { font-weight: 600; color: #1e1e2d; }
.big td { font-size: 1.05rem; font-weight: 700; background: #e1f0ff; }
.big .amount-col { color: #3699ff; }
.negative { color: #f64e60; }
.positive { color: #1bc5bd; }

.spin { animation: spin 1s linear infinite; }
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

/* Error / Warning banners */
.alert-banner {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px 20px;
    border-radius: 12px;
    border: 1px solid;
}
.alert-banner.error {
    background: #fff5f8;
    border-color: #f64e60;
    color: #f64e60;
}
.alert-banner.warning {
    background: #fff8e6;
    border-color: #ffa800;
    color: #b07b00;
}
.alert-icon { font-size: 1.2rem; line-height: 1; flex-shrink: 0; }
.alert-body strong { display: block; font-size: 0.95rem; margin-bottom: 4px; }
.alert-body p { margin: 0; font-size: 0.88rem; line-height: 1.5; opacity: 0.85; }

/* Data summary */
.summary-banner {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    background: #e1f0ff;
    border: 1px solid #b8dbff;
    border-radius: 12px;
    padding: 14px 20px;
}
.summary-item {
    font-size: 0.88rem;
    color: #3f4254;
}
.summary-item strong { color: #3699ff; }

</style>
