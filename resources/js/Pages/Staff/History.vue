<script setup>
import { ref } from 'vue';
import { useForm, Head, router } from '@inertiajs/vue3';
import StaffLayout from '@/Layouts/StaffLayout.vue';
import DataTable from '@/Components/DataTable.vue';
import SearchInput from '@/Components/SearchInput.vue';
import FormDialog from '@/Components/FormDialog.vue';
import { Calendar, Eye, FileText, User } from 'lucide-vue-next';

const props = defineProps({
    transaksis: Array,
    filters: Object
});

const headers = [
    { key: 'id', label: 'ID Transaksi' },
    { key: 'tanggal', label: 'Tanggal & Waktu', class: 'hidden sm:table-cell' },
    { key: 'user', label: 'Kasir', class: 'hidden md:table-cell' },
    { key: 'grand_total', label: 'Total Bayar' },
    { key: 'status', label: 'Status', class: 'hidden lg:table-cell' },
    { key: 'actions', label: 'Detail' }
];

const showDetail = ref(false);
const detailData = ref(null);
const loadingDetail = ref(false);

const openDetail = async (id) => {
    loadingDetail.value = true;
    showDetail.value = true;
    try {
        const response = await fetch(route('staff.history.show', id));
        const data = await response.json();
        detailData.value = data.transaksi;
    } catch (e) {
        console.error(e);
    } finally {
        loadingDetail.value = false;
    }
};

const handleSearch = (v) => {
    router.get(route('staff.history.index'), { ...props.filters, search: v }, { preserveState: true });
};

const handleDateFilter = (e) => {
    router.get(route('staff.history.index'), { ...props.filters, tanggal: e.target.value }, { preserveState: true });
};

const formatCurrency = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(v);
const formatDate = (v) => new Date(v).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
</script>

<template>
    <Head title="Riwayat Transaksi" />

    <StaffLayout>
        <div class="page-container">
            <h1 class="page-title">Riwayat Transaksi</h1>

            <div class="toolbar-section">
                <div class="search-wrapper w-full md:w-auto">
                    <SearchInput v-model="filters.search" @search="handleSearch" placeholder="Cari ID Transaksi..." />
                </div>
                <div class="filters w-full md:w-auto">
                    <div class="filter-group">
                        <Calendar :size="18" class="icon" />
                        <input type="date" :value="filters.tanggal" @change="handleDateFilter" class="date-input w-full" />
                    </div>
                </div>
            </div>

            <DataTable :headers="headers" :items="transaksis">
                <template #cell-id="{ item }">
                    <span class="id-text">#{{ item.id }}</span>
                </template>
                <template #cell-tanggal="{ item }">
                    {{ formatDate(item.tanggal) }}
                </template>
                <template #cell-user="{ item }">
                    <div class="user-info">
                        <User :size="14" />
                        {{ item.user.name }}
                    </div>
                </template>
                <template #cell-grand_total="{ item }">
                    <span class="price-text">{{ formatCurrency(item.grand_total) }}</span>
                </template>
                <template #cell-status="{ item }">
                    <span class="status-badge success">Selesai</span>
                </template>
                <template #cell-actions="{ item }">
                    <button @click="openDetail(item.id)" class="action-btn view">
                        <Eye :size="16" />
                    </button>
                </template>
            </DataTable>

            <!-- Detail Modal -->
            <FormDialog :show="showDetail" title="Detail Transaksi" maxWidth="700px" @close="showDetail = false">
                <div v-if="loadingDetail" class="detail-loader">
                    <div class="loader"></div>
                    <p>Memuat data...</p>
                </div>
                <div v-else-if="detailData" class="detail-content">
                    <div class="detail-header">
                        <div class="header-main">
                            <h4>Transaksi #{{ detailData.id }}</h4>
                            <p>{{ formatDate(detailData.tanggal) }}</p>
                        </div>
                        <div class="header-side">
                            <span class="kasir-tag">Kasir: {{ detailData.user.name }}</span>
                        </div>
                    </div>

                    <div class="item-list">
                        <h5>Item Terjual</h5>
                        <div class="overflow-x-auto">
                            <table class="detail-table min-w-[500px]">
                                <thead>
                                    <tr>
                                        <th>Nama Produk</th>
                                        <th>Qty</th>
                                        <th>Harga</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in detailData.detail_transaksis" :key="item.id">
                                        <td>
                                            <div class="prod-name">{{ item.nama }}</div>
                                            <div class="prod-kat text-muted">{{ item.kategori }}</div>
                                            <div v-if="item.total_diskon > 0" class="prod-disc text-danger">
                                                Diskon: -{{ formatCurrency(item.total_diskon) }}
                                            </div>
                                        </td>
                                        <td>{{ item.jumlah }}</td>
                                        <td>{{ formatCurrency(item.harga_jual) }}</td>
                                        <td class="text-right">{{ formatCurrency(item.line_total_setelah_diskon) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="detail-summary">
                        <div class="summ-row">
                            <span>Subtotal</span>
                            <span>{{ formatCurrency(detailData.total_sebelum_diskon) }}</span>
                        </div>
                        <div class="summ-row" v-if="detailData.total_diskon > 0">
                            <span>Total Diskon</span>
                            <span class="text-danger">-{{ formatCurrency(detailData.total_diskon) }}</span>
                        </div>
                        <div class="summ-total">
                            <span>Grand Total</span>
                            <span>{{ formatCurrency(detailData.grand_total) }}</span>
                        </div>
                    </div>
                </div>
            </FormDialog>
        </div>
    </StaffLayout>
</template>

<style scoped>
.page-container { display: flex; flex-direction: column; gap: 25px; }
.page-title { font-size: 1.5rem; font-weight: 700; color: #1e1e2d; margin: 0; }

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

.filters { display: flex; gap: 15px; }
.filter-group { display: flex; align-items: center; gap: 10px; }
.icon { color: #a2a3b7; }
.date-input { border: 1px solid #ebedf3; padding: 8px 12px; border-radius: 6px; background: #f3f6f9; color: #3f4254; font-size: 0.9rem; }

.id-text { font-weight: 700; color: #3699ff; }
.user-info { display: flex; align-items: center; gap: 6px; color: #7e8299; font-size: 0.9rem; }
.price-text { font-weight: 700; color: #1e1e2d; }
.status-badge { padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 700; }
.status-badge.success { background: #c9f7f5; color: #1bc5bd; }

.action-btn.view { background: #e1f0ff; color: #3699ff; border: none; width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
.action-btn.view:hover { background: #3699ff; color: white; }

/* Detail Styles */
.detail-content { display: flex; flex-direction: column; gap: 25px; }
.detail-header { 
    display: flex; 
    justify-content: space-between; 
    align-items: flex-start; 
    border-bottom: 2px solid #f3f6f9; 
    padding-bottom: 15px; 
    gap: 15px;
}

@media (max-width: 640px) {
    .detail-header {
        flex-direction: column;
    }
}
.header-main h4 { margin: 0 0 5px 0; color: #1e1e2d; }
.header-main p { margin: 0; font-size: 0.85rem; color: #b5b5c3; }
.kasir-tag { background: #f3f6f9; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: #7e8299; display: inline-block; }

.item-list h5 { margin: 0 0 15px 0; font-size: 1rem; color: #1e1e2d; }
.detail-table { width: 100%; border-collapse: collapse; }
.detail-table th { text-align: left; font-size: 0.85rem; color: #b5b5c3; padding-bottom: 10px; border-bottom: 1px solid #f3f6f9; }
.detail-table td { padding: 12px 0; border-bottom: 1px solid #f3f6f9; font-size: 0.9rem; }
.text-right { text-align: right; }
.prod-name { font-weight: 600; color: #3f4254; }
.prod-kat { font-size: 0.75rem; }
.prod-disc { font-size: 0.75rem; font-weight: 600; margin-top: 2px; }

.detail-summary { background: #f8f9fb; padding: 20px; border-radius: 12px; display: flex; flex-direction: column; gap: 10px; }
.summ-row { display: flex; justify-content: space-between; font-size: 0.9rem; color: #7e8299; }
.summ-total { display: flex; justify-content: space-between; font-size: 1.1rem; font-weight: 800; color: #1e1e2d; margin-top: 5px; padding-top: 15px; border-top: 1px dashed #ebedf3; }
.text-danger { color: #f64e60; }

.detail-loader { padding: 40px; text-align: center; display: flex; flex-direction: column; gap: 15px; align-items: center; color: #7e8299; }
.loader { width: 30px; height: 30px; border: 3px solid #f3f3f3; border-top: 3px solid #3699ff; border-radius: 50%; animation: spin 1s linear infinite; }
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>
