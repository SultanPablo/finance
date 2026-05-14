<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { 
    LayoutDashboard, 
    Calendar, 
    Wallet, 
    TrendingUp,
    ChevronLeft, 
    ChevronRight,
    Menu as MenuIcon,
    PieChart,
    BarChart3
} from 'lucide-vue-next';

const isCollapsed = ref(localStorage.getItem('sidebar_collapsed') === 'true');
const props = defineProps({
    isMobileOpen: Boolean
});

const emit = defineEmits(['toggle', 'close-mobile']);

const toggleSidebar = () => {
    isCollapsed.value = !isCollapsed.value;
    localStorage.setItem('sidebar_collapsed', isCollapsed.value);
    emit('toggle', isCollapsed.value);
};

const menuItems = [
    { name: 'Dashboard', icon: LayoutDashboard, route: 'admin.dashboard', component: 'Dashboard' },
    { name: 'Periode Keuangan', icon: Calendar, route: 'admin.financial-periods.index', component: 'FinancialPeriods' },
    { name: 'Biaya Operasional', icon: Wallet, route: 'admin.operating-expenses.index', component: 'OperatingExpenses' },
    { name: 'Pendapatan/Biaya Lain', icon: TrendingUp, route: 'admin.other-income-expenses.index', component: 'OtherIncomeExpenses' },
];
</script>

<template>
    <aside :class="['sidebar', { 'collapsed': isCollapsed, 'mobile-open': isMobileOpen }]">
        <div class="sidebar-header">
            <div v-if="!isCollapsed" class="logo-text">ADMIN FINANCE</div>
            <button @click="toggleSidebar" class="toggle-btn desktop-only">
                <MenuIcon v-if="isCollapsed" />
                <ChevronLeft v-else />
            </button>
            <button @click="$emit('close-mobile')" class="toggle-btn mobile-only">
                <ChevronLeft />
            </button>
        </div>

        <nav class="sidebar-nav">
            <Link 
                v-for="item in menuItems" 
                :key="item.name" 
                :href="route().has(item.route) ? route(item.route) : '#'"
                :class="['nav-item', { 'active': $page.component.includes(item.component) }]"
                :title="item.name"
            >
                <component :is="item.icon" class="nav-icon" />
                <span v-if="!isCollapsed" class="nav-text">{{ item.name }}</span>
            </Link>
        </nav>
    </aside>
</template>

<style scoped>
.sidebar {
    width: 260px;
    height: 100vh;
    background-color: #1a1a27;
    color: #a2a3b7;
    transition: width 0.3s ease;
    display: flex;
    flex-direction: column;
    z-index: 1000;
    position: sticky;
    top: 0;
}

.sidebar.collapsed {
    width: 80px;
}

.sidebar-header {
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    border-bottom: 1px solid #2d2d3f;
}

.logo-text {
    font-weight: 700;
    color: #ffffff;
    font-size: 1.1rem;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

.toggle-btn {
    background: none;
    border: none;
    color: #a2a3b7;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px;
    border-radius: 6px;
    transition: background 0.2s;
}

.toggle-btn:hover {
    background-color: #2d2d3f;
    color: #ffffff;
}

.sidebar-nav {
    flex: 1;
    padding: 20px 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.nav-item {
    display: flex;
    align-items: center;
    padding: 12px 24px;
    text-decoration: none;
    color: #a2a3b7;
    transition: all 0.2s;
    border-left: 3px solid transparent;
}

.nav-item:hover {
    background-color: #2d2d3f;
    color: #ffffff;
}

.nav-item.active {
    background-color: #1b1b28;
    color: #3699ff;
    border-left-color: #3699ff;
}

.nav-icon {
    width: 20px;
    height: 20px;
    min-width: 20px;
}

.nav-text {
    margin-left: 15px;
    font-weight: 500;
    white-space: nowrap;
    font-size: 0.9rem;
}

.sidebar.collapsed .nav-item {
    justify-content: center;
    padding: 12px 0;
}

.sidebar.collapsed .nav-text {
    display: none;
}

.sidebar-footer {
    padding: 20px;
    border-top: 1px solid #2d2d3f;
}

.footer-hint {
    font-size: 0.7rem;
    color: #565674;
    text-align: center;
}

.sidebar.mobile-open {
    transform: translateX(0) !important;
}

.desktop-only { display: flex; }
.mobile-only { display: none; }

@media (max-width: 768px) {
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        transform: translateX(-100%);
    }
    .desktop-only { display: none; }
    .mobile-only { display: flex; }
}
</style>
