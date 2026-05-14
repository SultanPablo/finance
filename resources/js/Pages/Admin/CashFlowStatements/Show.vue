<script setup>
import { ref, computed } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { toast } from 'vue-sonner';
import { Save, ArrowLeft } from 'lucide-vue-next';
import NumberInput from '@/Components/NumberInput.vue';

const props = defineProps({
    period: Object,
    statement: Object,
    openingCash: Number,
    operatingInflow: Number,
    operatingOutflow: Number,
});

const isLocked = props.period.status === 'final';

const form = useForm({
    operating_inflow:  props.statement?.operating_inflow  ?? props.operatingInflow,
    operating_outflow: props.statement?.operating_outflow ?? props.operatingOutflow,
    net_operating:     props.statement?.net_operating     ?? (props.operatingInflow - props.operatingOutflow),
    investing_inflow:  props.statement?.investing_inflow  ?? 0,
    investing_outflow: props.statement?.investing_outflow ?? 0,
    net_investing:     props.statement?.net_investing     ?? 0,
    financing_inflow:  props.statement?.financing_inflow  ?? 0,
    financing_outflow: props.statement?.financing_outflow ?? 0,
    net_financing:     props.statement?.net_financing     ?? 0,
    opening_cash:      props.statement?.opening_cash      ?? props.openingCash,
    closing_cash:      props.statement?.closing_cash      ?? 0,
});

// Live calculations
const netOperating  = computed(() => Number(form.operating_inflow) - Number(form.operating_outflow));
const netInvesting  = computed(() => Number(form.investing_inflow)  - Number(form.investing_outflow));
const netFinancing  = computed(() => Number(form.financing_inflow)  - Number(form.financing_outflow));
const closingCash   = computed(() => Number(form.opening_cash) + netOperating.value + netInvesting.value + netFinancing.value);

const syncCalc = () => {
    form.net_operating = netOperating.value;
    form.net_investing  = netInvesting.value;
    form.net_financing  = netFinancing.value;
    form.closing_cash   = closingCash.value;
};

const save = () => {
    syncCalc();
    form.post(route('admin.cash-flow.store', props.period.id), {
        onSuccess: () => toast.success('Laporan Arus Kas berhasil disimpan.'),
        onError: () => toast.error('Gagal menyimpan.'),
    });
};

const fmtCurrency = (v) => 'Rp ' + Number(v ?? 0).toLocaleString('id-ID', { minimumFractionDigits: 0 });
const fmt = (d) => d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-';
</script>

<template>
    <Head title="Laporan Arus Kas" />
    <AdminLayout>
        <div class="page-container">
            <div class="header-section">
                <div>
                    <a :href="route('admin.financial-periods.index')" class="back-link"><ArrowLeft :size="16" /> Kembali</a>
                    <h1 class="page-title">💵 Laporan Arus Kas</h1>
                    <p class="period-label">{{ fmt(period.period_start) }} — {{ fmt(period.period_end) }}</p>
                </div>
                <button v-if="!isLocked" @click="save" class="btn btn-primary" :disabled="form.processing">
                    <Save :size="16" /> Simpan
                </button>
            </div>

            <div class="sections-grid">
                <!-- Operasi -->
                <div class="cf-section">
                    <h3 class="cf-title">⚙️ Aktivitas Operasi</h3>
                    <div class="cf-row">
                        <label>Arus Masuk (Inflow)</label>
                        <NumberInput v-model="form.operating_inflow" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" />
                    </div>
                    <div class="cf-row">
                        <label>Arus Keluar (Outflow)</label>
                        <NumberInput v-model="form.operating_outflow" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" />
                    </div>
                    <div class="cf-total">Net Operasi: <strong>{{ fmtCurrency(netOperating) }}</strong></div>
                </div>

                <!-- Investasi -->
                <div class="cf-section">
                    <h3 class="cf-title">📦 Aktivitas Investasi</h3>
                    <div class="cf-row">
                        <label>Arus Masuk</label>
                        <NumberInput v-model="form.investing_inflow" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" />
                    </div>
                    <div class="cf-row">
                        <label>Arus Keluar</label>
                        <NumberInput v-model="form.investing_outflow" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" />
                    </div>
                    <div class="cf-total">Net Investasi: <strong>{{ fmtCurrency(netInvesting) }}</strong></div>
                </div>

                <!-- Pendanaan -->
                <div class="cf-section">
                    <h3 class="cf-title">🏦 Aktivitas Pendanaan</h3>
                    <div class="cf-row">
                        <label>Arus Masuk</label>
                        <NumberInput v-model="form.financing_inflow" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" />
                    </div>
                    <div class="cf-row">
                        <label>Arus Keluar</label>
                        <NumberInput v-model="form.financing_outflow" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" />
                    </div>
                    <div class="cf-total">Net Pendanaan: <strong>{{ fmtCurrency(netFinancing) }}</strong></div>
                </div>
            </div>

            <!-- Cash Summary -->
            <div class="summary-card">
                <div class="summary-row">
                    <span>Saldo Awal</span>
                    <span>{{ fmtCurrency(form.opening_cash) }}</span>
                </div>
                <div class="summary-row">
                    <span>+ Net Operasi</span>
                    <span :class="netOperating >= 0 ? 'pos' : 'neg'">{{ fmtCurrency(netOperating) }}</span>
                </div>
                <div class="summary-row">
                    <span>+ Net Investasi</span>
                    <span :class="netInvesting >= 0 ? 'pos' : 'neg'">{{ fmtCurrency(netInvesting) }}</span>
                </div>
                <div class="summary-row">
                    <span>+ Net Pendanaan</span>
                    <span :class="netFinancing >= 0 ? 'pos' : 'neg'">{{ fmtCurrency(netFinancing) }}</span>
                </div>
                <div class="summary-row total">
                    <span>Saldo Akhir (Closing Cash)</span>
                    <strong>{{ fmtCurrency(closingCash) }}</strong>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.page-container { display: flex; flex-direction: column; gap: 24px; }
.header-section { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
.back-link { display: inline-flex; align-items: center; gap: 6px; color: #7e8299; font-size: 0.85rem; text-decoration: none; margin-bottom: 8px; }
.back-link:hover { color: #3699ff; }
.page-title { font-size: 1.5rem; font-weight: 700; color: #1e1e2d; margin: 0 0 4px 0; }
.period-label { color: #7e8299; font-size: 0.9rem; margin: 0; }

.sections-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
@media (max-width: 900px) { .sections-grid { grid-template-columns: 1fr; } }

.cf-section { background: white; border: 1px solid #ebedf3; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; gap: 14px; }
.cf-title { font-size: 1rem; font-weight: 700; margin: 0 0 4px 0; color: #1e1e2d; }
.cf-row { display: flex; flex-direction: column; gap: 6px; }
.cf-row label { font-size: 0.85rem; font-weight: 500; color: #7e8299; }
.cf-total { background: #f8f9fc; padding: 10px 14px; border-radius: 8px; font-size: 0.9rem; color: #3f4254; }
.cf-total strong { color: #3699ff; }

.summary-card { background: white; border: 1px solid #ebedf3; border-radius: 12px; overflow: hidden; }
.summary-row { display: flex; justify-content: space-between; padding: 12px 20px; border-bottom: 1px solid #f3f6f9; font-size: 0.95rem; }
.summary-row.total { background: #e1f0ff; font-weight: 700; font-size: 1rem; color: #1e1e2d; }
.pos { color: #1bc5bd; }
.neg { color: #f64e60; }

.btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; font-size: 0.9rem; transition: all 0.2s; }
.btn-primary { background-color: #3699ff; color: white; }
.btn-primary:hover:not(:disabled) { background-color: #187de4; }
.btn:disabled { opacity: 0.6; cursor: not-allowed; }

.form-input { padding: 10px 16px; border-radius: 6px; border: 1px solid #ebedf3; font-size: 0.95rem; }
.form-input:focus { outline: none; border-color: #3699ff; }
.form-input:disabled { background: #f8f9fc; color: #b5b5c3; }
</style>
