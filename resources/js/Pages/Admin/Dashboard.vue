<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { 
    Calendar, 
    Wallet, 
    TrendingUp, 
    ArrowRight,
    TrendingDown,
    Activity
} from 'lucide-vue-next';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({})
    }
});
</script>

<template>
    <Head title="Admin Dashboard" />

    <AdminLayout>
        <div class="dashboard-container">
            <div class="welcome-section">
                <h1 class="welcome-title">Selamat Datang, Admin! 👋</h1>
                <p class="welcome-text">Kelola periode keuangan dan lihat laporan performa bisnis Anda di sini.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon period">
                        <Calendar :size="24" />
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Periode Aktif</span>
                        <span class="stat-value">Lihat Daftar</span>
                    </div>
                    <Link :href="route('admin.financial-periods.index')" class="stat-link">
                        <ArrowRight :size="16" />
                    </Link>
                </div>

                <div class="stat-card">
                    <div class="stat-icon expense">
                        <Wallet :size="24" />
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Biaya Operasional</span>
                        <span class="stat-value">Kelola Biaya</span>
                    </div>
                    <Link :href="route('admin.operating-expenses.index')" class="stat-link">
                        <ArrowRight :size="16" />
                    </Link>
                </div>

                <div class="stat-card">
                    <div class="stat-icon reports">
                        <Activity :size="24" />
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Laporan Keuangan</span>
                        <span class="stat-value">Akses Cepat</span>
                    </div>
                    <Link :href="route('admin.financial-periods.index')" class="stat-link">
                        <ArrowRight :size="16" />
                    </Link>
                </div>
            </div>

            <div class="action-section">
                <div class="section-card">
                    <h2 class="section-title">Panduan Cepat</h2>
                    <div class="guide-list">
                        <div class="guide-item">
                            <div class="guide-num">1</div>
                            <div class="guide-content">
                                <h3>Buat Periode Baru</h3>
                                <p>Mulai dengan menentukan rentang tanggal untuk laporan keuangan Anda.</p>
                            </div>
                        </div>
                        <div class="guide-item">
                            <div class="guide-num">2</div>
                            <div class="guide-content">
                                <h3>Input Data Keuangan</h3>
                                <p>Masukkan biaya operasional dan pendapatan/biaya lain yang terjadi di periode tersebut.</p>
                            </div>
                        </div>
                        <div class="guide-item">
                            <div class="guide-num">3</div>
                            <div class="guide-content">
                                <h3>Generate Laporan</h3>
                                <p>Sistem akan menghitung Laba Rugi, Arus Kas, dan Neraca secara otomatis.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.dashboard-container {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.welcome-title {
    font-size: 1.75rem;
    font-weight: 800;
    color: #1e1e2d;
    margin-bottom: 8px;
}

.welcome-text {
    color: #7e8299;
    font-size: 1rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
    border: 1px solid #ebedf3;
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon.period { background: #e1f0ff; color: #3699ff; }
.stat-icon.expense { background: #fff4de; color: #ffa800; }
.stat-icon.reports { background: #e8fff3; color: #1bc5bd; }

.stat-content {
    display: flex;
    flex-direction: column;
}

.stat-label {
    font-size: 0.85rem;
    color: #b5b5c3;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: #3f4254;
}

.stat-link {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #f3f6f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #7e8299;
}

.stat-card:hover .stat-link {
    background: #3699ff;
    color: white;
}

.section-card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    border: 1px solid #ebedf3;
}

.section-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e1e2d;
    margin-bottom: 24px;
}

.guide-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.guide-item {
    display: flex;
    gap: 20px;
}

.guide-num {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 50%;
    background: #f3f6f9;
    color: #3699ff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1.1rem;
}

.guide-content h3 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #3f4254;
    margin: 0 0 4px 0;
}

.guide-content p {
    color: #7e8299;
    font-size: 0.9rem;
    margin: 0;
    line-height: 1.5;
}
</style>
