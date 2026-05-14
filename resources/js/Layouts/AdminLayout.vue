<script setup>
import SidebarAdmin from '@/Components/SidebarAdmin.vue';
import { Toaster } from 'vue-sonner';
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { useForm, router, Link } from '@inertiajs/vue3';
import { User, LogOut, Settings, ChevronDown, ArrowUp, ShieldCheck } from 'lucide-vue-next';

const isSidebarCollapsed = ref(localStorage.getItem('sidebar_collapsed') === 'true');
const isUserDropdownOpen = ref(false);
const isMobileSidebarOpen = ref(false);
const showScrollTop = ref(false);

const handleScroll = () => {
    showScrollTop.value = window.scrollY > 300;
};

const scrollToTop = () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const toggleUserDropdown = () => {
    isUserDropdownOpen.value = !isUserDropdownOpen.value;
};

const toggleMobileSidebar = () => {
    isMobileSidebarOpen.value = !isMobileSidebarOpen.value;
};

const closeDropdowns = (e) => {
    if (!e.target.closest('.user-actions')) {
        isUserDropdownOpen.value = false;
    }
};

onMounted(() => {
    window.addEventListener('click', closeDropdowns);
    window.addEventListener('scroll', handleScroll);
});

onBeforeUnmount(() => {
    window.removeEventListener('click', closeDropdowns);
    window.removeEventListener('scroll', handleScroll);
});

const handleToggle = (val) => {
    isSidebarCollapsed.value = val;
};

const logout = () => {
    router.post(route('logout'));
};
</script>

<template>
    <div class="app-layout">
        <SidebarAdmin 
            @toggle="handleToggle" 
            :is-mobile-open="isMobileSidebarOpen"
            @close-mobile="isMobileSidebarOpen = false"
        />
        
        <main :class="['main-content', { 'collapsed': isSidebarCollapsed }]">
            <header class="top-nav">
                <div class="nav-left">
                    <button @click="toggleMobileSidebar" class="mobile-toggle">
                        <div class="hamburger-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </button>
                    <div class="breadcrumb">
                        <span class="user-role-badge">
                            <ShieldCheck :size="12" class="mr-1" />
                            ADMIN MODE
                        </span>
                    </div>
                </div>
                <div class="user-actions">
                    <button @click.stop="toggleUserDropdown" class="user-btn">
                        <div class="user-avatar admin">
                            <User :size="18" />
                        </div>
                        <span class="username">{{ $page.props.auth.user.name }}</span>
                        <ChevronDown :size="14" :class="['arrow', { 'open': isUserDropdownOpen }]" />
                    </button>

                    <div v-if="isUserDropdownOpen" class="user-dropdown">
                        <div class="dropdown-header">
                            <p class="user-role">Administrator</p>
                        </div>
                        <hr class="dropdown-divider" />
                        <Link :href="route('staff.profile')" class="dropdown-item">
                            <Settings :size="16" />
                            Pengaturan
                        </Link>
                        <hr class="dropdown-divider" />
                        <button @click="logout" class="dropdown-item logout">
                            <LogOut :size="16" />
                            Keluar
                        </button>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <slot />
            </div>
        </main>

        <Toaster position="top-right" richColors />

        <button 
            v-if="showScrollTop"
            @click="scrollToTop"
            class="back-to-top"
        >
            <ArrowUp :size="20" />
        </button>
    </div>
</template>

<style scoped>
.app-layout {
    display: flex;
    min-height: 100vh;
    background-color: #f7f9fc;
}

.main-content {
    flex: 1;
    transition: margin-left 0.3s ease;
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.top-nav {
    height: 64px;
    background-color: #ffffff;
    border-bottom: 1px solid #ebedf3;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    position: sticky;
    top: 0;
    z-index: 100;
}

@media (max-width: 768px) {
    .top-nav {
        padding: 0 15px;
        height: 60px;
    }
}

.nav-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.mobile-toggle {
    display: none;
    background: none;
    border: none;
    padding: 10px;
    cursor: pointer;
}

.hamburger-icon {
    width: 20px;
    height: 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.hamburger-icon span {
    display: block;
    height: 2px;
    width: 100%;
    background-color: #3f4254;
    border-radius: 2px;
}

@media (max-width: 768px) {
    .mobile-toggle {
        display: block;
    }
}

.user-role-badge {
    background-color: #e1f0ff;
    color: #3699ff;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    letter-spacing: 0.2px;
}

.mr-1 { margin-right: 4px; }

.user-actions {
    position: relative;
}

.user-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 6px 10px;
    border-radius: 8px;
    transition: background 0.2s;
}

.user-btn:hover {
    background: #f3f6f9;
}

.user-avatar {
    width: 34px;
    height: 34px;
    background: #e1f0ff;
    color: #3699ff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.user-avatar.admin {
    background: #fff4de;
    color: #ffa800;
}

.username {
    font-weight: 600;
    color: #3f4254;
    font-size: 0.9rem;
}

.arrow {
    color: #b5b5c3;
    transition: transform 0.2s;
}

.arrow.open {
    transform: rotate(180deg);
}

.user-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 220px;
    background: white;
    border: 1px solid #ebedf3;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    z-index: 1000;
    padding: 8px;
    display: flex;
    flex-direction: column;
}

.dropdown-header {
    padding: 8px 12px;
}

.user-role {
    font-size: 0.75rem;
    font-weight: 600;
    color: #b5b5c3;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 8px;
    color: #3f4254;
    font-size: 0.9rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
    background: none;
    border: none;
    width: 100%;
    cursor: pointer;
}

.dropdown-item:hover {
    background: #f3f6f9;
    color: #3699ff;
}

.dropdown-item.logout:hover {
    background: #fff5f8;
    color: #f64e60;
}

.dropdown-divider {
    margin: 8px 0;
    border: none;
    border-top: 1px solid #ebedf3;
}

.content-wrapper {
    padding: 30px;
    flex: 1;
}

@media (max-width: 768px) {
    .content-wrapper {
        padding: 15px;
    }
}

.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 45px;
    height: 45px;
    background-color: #3699ff;
    color: white;
    border: none;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 10px 20px rgba(54, 153, 255, 0.4);
    transition: all 0.3s ease;
    z-index: 1000;
}

.back-to-top:hover {
    background-color: #187de4;
    transform: translateY(-5px);
}
</style>
