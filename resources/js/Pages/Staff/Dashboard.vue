<script setup>
import StaffLayout from '@/Layouts/StaffLayout.vue';
import { Head } from '@inertiajs/vue3';
import { 
    TrendingUp, 
    Calendar, 
    BarChart3, 
    AlertTriangle,
    ArrowRight
} from 'lucide-vue-next';

defineProps({
    stats: Object,
    lowStockProducts: Array
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(value);
};
</script>

<template>
    <Head title="Staff Dashboard" />

    <StaffLayout>
        <div class="dashboard-page">
            <h1 class="page-title">Dashboard Pengawasan</h1>

            <!-- Statistics Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon daily">
                        <TrendingUp :size="24" />
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Penjualan Hari Ini</span>
                        <h2 class="stat-value">{{ formatCurrency(stats.daily_sales) }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon weekly">
                        <Calendar :size="24" />
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Penjualan Minggu Ini</span>
                        <h2 class="stat-value">{{ formatCurrency(stats.weekly_sales) }}</h2>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon monthly">
                        <BarChart3 :size="24" />
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Penjualan Bulan Ini</span>
                        <h2 class="stat-value">{{ formatCurrency(stats.monthly_sales) }}</h2>
                    </div>
                </div>
            </div>

            <!-- Alerts Section -->
            <div class="alerts-section" v-if="lowStockProducts.length > 0">
                <div class="section-header">
                    <AlertTriangle class="text-warning" :size="20" />
                    <h3>Peringatan Stok Habis</h3>
                </div>
                <div class="alerts-list">
                    <div v-for="product in lowStockProducts" :key="product.id" class="alert-item">
                        <div class="product-info">
                            <span class="product-name">{{ product.name }}</span>
                            <span class="product-category">{{ product.kategori.name }}</span>
                        </div>
                        <div class="stock-badge zero">Stok: 0</div>
                    </div>
                </div>
            </div>
            
            <div class="welcome-section" v-else>
                <div class="welcome-card">
                    <h3>Selamat Datang!</h3>
                    <p>Semua stok produk aman dan operasional berjalan lancar.</p>
                </div>
            </div>
        </div>
    </StaffLayout>
</template>

<style scoped>
.dashboard-page {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e1e2d;
    margin: 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.stat-card {
    background: white;
    padding: 24px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    border: 1px solid #ebedf3;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    width: 54px;
    height: 54px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon.daily { background: #e1f0ff; color: #3699ff; }
.stat-icon.weekly { background: #fff4de; color: #ffa800; }
.stat-icon.monthly { background: #c9f7f5; color: #1bc5bd; }

.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-label {
    font-size: 0.9rem;
    color: #b5b5c3;
    font-weight: 500;
}

.stat-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: #3f4254;
    margin: 4px 0 0 0;
}

.alerts-section {
    background: white;
    border-radius: 12px;
    padding: 24px;
    border: 1px solid #ebedf3;
}

.section-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f3f6f9;
}

.section-header h3 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1e1e2d;
    margin: 0;
}

.text-warning { color: #f64e60; }

.alerts-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.alert-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: #fff5f8;
    border-radius: 8px;
    border: 1px solid #ffe2e5;
}

.product-info {
    display: flex;
    flex-direction: column;
}

.product-name {
    font-weight: 600;
    color: #3f4254;
}

.product-category {
    font-size: 0.8rem;
    color: #b5b5c3;
}

.stock-badge.zero {
    background: #f64e60;
    color: white;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
}

.welcome-card {
    background: #e1f0ff;
    padding: 30px;
    border-radius: 12px;
    color: #3699ff;
    text-align: center;
}

.welcome-card h3 {
    margin: 0 0 10px 0;
}

.welcome-card p {
    margin: 0;
    opacity: 0.8;
}
</style>
