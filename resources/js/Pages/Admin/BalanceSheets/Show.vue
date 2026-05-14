<script setup>
import { ref, computed } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { toast } from 'vue-sonner';
import { Save, ArrowLeft, AlertTriangle } from 'lucide-vue-next';
import NumberInput from '@/Components/NumberInput.vue';

const props = defineProps({
    period: Object,
    sheet: Object,
    autoFill: Object,
});

const isLocked = props.period.status === 'final';

const form = useForm({
    cash:                props.sheet?.cash                ?? props.autoFill.cash,
    accounts_receivable: props.sheet?.accounts_receivable ?? 0,
    inventory:           props.sheet?.inventory           ?? 0,
    fixed_assets:        props.sheet?.fixed_assets        ?? 0,
    total_assets:        props.sheet?.total_assets        ?? 0,
    accounts_payable:    props.sheet?.accounts_payable    ?? 0,
    short_term_debt:     props.sheet?.short_term_debt     ?? 0,
    long_term_debt:      props.sheet?.long_term_debt      ?? 0,
    total_liabilities:   props.sheet?.total_liabilities   ?? 0,
    owner_equity:        props.sheet?.owner_equity        ?? 0,
    retained_earnings:   props.sheet?.retained_earnings   ?? props.autoFill.retained_earnings,
    total_equity:        props.sheet?.total_equity        ?? 0,
});

// Live calculations
const totalAssets      = computed(() => Number(form.cash) + Number(form.accounts_receivable) + Number(form.inventory) + Number(form.fixed_assets));
const totalLiabilities = computed(() => Number(form.accounts_payable) + Number(form.short_term_debt) + Number(form.long_term_debt));
const totalEquity      = computed(() => Number(form.owner_equity) + Number(form.retained_earnings));
const isBalanced       = computed(() => Math.abs(totalAssets.value - (totalLiabilities.value + totalEquity.value)) < 0.01);
const selisih          = computed(() => totalAssets.value - (totalLiabilities.value + totalEquity.value));

const syncCalc = () => {
    form.total_assets      = totalAssets.value;
    form.total_liabilities = totalLiabilities.value;
    form.total_equity      = totalEquity.value;
};

const save = () => {
    syncCalc();
    if (!isBalanced.value) {
        toast.error('Neraca belum seimbang. Periksa kembali nilai-nilainya.');
        return;
    }
    form.post(route('admin.balance-sheet.store', props.period.id), {
        onSuccess: () => toast.success('Neraca berhasil disimpan.'),
        onError: (e) => {
            if (e.balance) toast.error(e.balance);
            else toast.error('Gagal menyimpan.');
        },
    });
};

const fmtCurrency = (v) => 'Rp ' + Number(v ?? 0).toLocaleString('id-ID', { minimumFractionDigits: 0 });
const fmt = (d) => d ? new Date(d).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : '-';
</script>

<template>
    <Head title="Neraca" />
    <AdminLayout>
        <div class="page-container">
            <div class="header-section">
                <div>
                    <a :href="route('admin.financial-periods.index')" class="back-link"><ArrowLeft :size="16" /> Kembali</a>
                    <h1 class="page-title">🧮 Neraca</h1>
                    <p class="period-label">{{ fmt(period.period_start) }} — {{ fmt(period.period_end) }}</p>
                </div>
                <button v-if="!isLocked" @click="save" class="btn btn-primary" :disabled="!isBalanced || form.processing">
                    <Save :size="16" /> Simpan Neraca
                </button>
            </div>

            <!-- Balance Warning -->
            <div v-if="!isLocked && !isBalanced" class="balance-warning">
                <AlertTriangle :size="18" />
                Neraca tidak seimbang. Selisih: <strong>{{ fmtCurrency(Math.abs(selisih)) }}</strong>
                ({{ selisih > 0 ? 'Aset terlalu besar' : 'Aset terlalu kecil' }})
            </div>
            <div v-if="!isLocked && isBalanced" class="balance-ok">✅ Neraca seimbang</div>

            <div class="balance-grid">
                <!-- ASET -->
                <div class="balance-section">
                    <h3 class="section-title aset-title">Aset</h3>
                    <div class="field-group">
                        <div class="field-row autofill">
                            <label>Kas (Auto)</label>
                            <NumberInput v-model="form.cash" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" class="flex-input" />
                        </div>
                        <div class="field-row">
                            <label>Piutang Usaha</label>
                            <NumberInput v-model="form.accounts_receivable" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" class="flex-input" />
                        </div>
                        <div class="field-row">
                            <label>Persediaan</label>
                            <NumberInput v-model="form.inventory" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" class="flex-input" />
                        </div>
                        <div class="field-row">
                            <label>Aset Tetap</label>
                            <NumberInput v-model="form.fixed_assets" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" class="flex-input" />
                        </div>
                        <div class="field-row total-row">
                            <label>Total Aset</label>
                            <span class="total-value">{{ fmtCurrency(totalAssets) }}</span>
                        </div>
                    </div>
                </div>

                <!-- LIABILITAS + EKUITAS -->
                <div class="balance-section">
                    <h3 class="section-title liab-title">Liabilitas</h3>
                    <div class="field-group">
                        <div class="field-row">
                            <label>Hutang Usaha</label>
                            <NumberInput v-model="form.accounts_payable" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" class="flex-input" />
                        </div>
                        <div class="field-row">
                            <label>Hutang Jangka Pendek</label>
                            <NumberInput v-model="form.short_term_debt" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" class="flex-input" />
                        </div>
                        <div class="field-row">
                            <label>Hutang Jangka Panjang</label>
                            <NumberInput v-model="form.long_term_debt" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" class="flex-input" />
                        </div>
                        <div class="field-row total-row">
                            <label>Total Liabilitas</label>
                            <span class="total-value">{{ fmtCurrency(totalLiabilities) }}</span>
                        </div>
                    </div>

                    <h3 class="section-title ekuitas-title" style="margin-top: 20px;">Ekuitas</h3>
                    <div class="field-group">
                        <div class="field-row">
                            <label>Modal Pemilik</label>
                            <NumberInput v-model="form.owner_equity" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" class="flex-input" />
                        </div>
                        <div class="field-row autofill">
                            <label>Laba Ditahan (Auto)</label>
                            <NumberInput v-model="form.retained_earnings" :disabled="isLocked" @update:model-value="syncCalc" placeholder="0" class="flex-input" />
                        </div>
                        <div class="field-row total-row">
                            <label>Total Ekuitas</label>
                            <span class="total-value">{{ fmtCurrency(totalEquity) }}</span>
                        </div>
                    </div>

                    <div class="grand-total" :class="{ balance: isBalanced, unbalance: !isBalanced }">
                        <span>Liabilitas + Ekuitas</span>
                        <strong>{{ fmtCurrency(totalLiabilities + totalEquity) }}</strong>
                    </div>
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

.balance-warning { display: flex; align-items: center; gap: 10px; background: #fff5f8; border: 1px solid #f64e60; color: #f64e60; padding: 14px 18px; border-radius: 10px; font-weight: 500; }
.balance-ok { background: #e8fff3; color: #1bc5bd; padding: 12px 18px; border-radius: 10px; font-weight: 600; }

.balance-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
@media (max-width: 900px) { .balance-grid { grid-template-columns: 1fr; } }

.balance-section { background: white; border: 1px solid #ebedf3; border-radius: 12px; padding: 22px; display: flex; flex-direction: column; gap: 10px; }
.section-title { font-size: 1rem; font-weight: 700; margin: 0 0 8px 0; padding-bottom: 8px; border-bottom: 2px solid #ebedf3; }
.aset-title { color: #3699ff; border-color: #3699ff; }
.liab-title { color: #f64e60; border-color: #f64e60; }
.ekuitas-title { color: #1bc5bd; border-color: #1bc5bd; }

.field-group { display: flex; flex-direction: column; gap: 12px; }
.field-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
.field-row label { font-size: 0.9rem; color: #3f4254; font-weight: 500; min-width: 150px; }
.autofill label { color: #7e8299; font-style: italic; }
:deep(.flex-input) { margin-bottom: 0 !important; width: 180px; }
:deep(.flex-input .input) { text-align: right; padding: 8px 14px; font-size: 0.9rem; }
.form-input { padding: 8px 14px; border-radius: 6px; border: 1px solid #ebedf3; font-size: 0.9rem; width: 180px; text-align: right; }
.form-input:focus { outline: none; border-color: #3699ff; }
.form-input:disabled { background: #f8f9fc; color: #b5b5c3; }

.total-row { background: #f8f9fc; padding: 8px 12px; border-radius: 8px; margin-top: 4px; }
.total-row label { font-weight: 700; color: #1e1e2d; }
.total-value { font-weight: 700; color: #1e1e2d; }

.grand-total { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; padding: 14px 16px; border-radius: 10px; font-size: 1rem; }
.grand-total.balance { background: #e8fff3; color: #1bc5bd; }
.grand-total.unbalance { background: #fff5f8; color: #f64e60; }

.btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; font-size: 0.9rem; transition: all 0.2s; }
.btn-primary { background-color: #3699ff; color: white; }
.btn-primary:hover:not(:disabled) { background-color: #187de4; }
.btn:disabled { opacity: 0.5; cursor: not-allowed; }
</style>
