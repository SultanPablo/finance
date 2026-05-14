<script setup>
import StaffLayout from '@/Layouts/StaffLayout.vue';
import DeleteUserForm from '@/Pages/Profile/Partials/DeleteUserForm.vue';
import UpdatePasswordForm from '@/Pages/Profile/Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from '@/Pages/Profile/Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});
</script>

<template>
    <Head title="Pengaturan Akun" />

    <StaffLayout>
        <div class="profile-page">
            <h1 class="page-title">Pengaturan Akun</h1>

            <div class="profile-grid">
                <div class="card p-6">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="card p-6">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="card p-6 border-danger">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </StaffLayout>
</template>

<style scoped>
.profile-page {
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

.profile-grid {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.card {
    background: white;
    border-radius: 12px;
    border: 1px solid #ebedf3;
}

.p-6 { padding: 24px; }
.max-w-xl { max-width: 36rem; }
.border-danger { border-color: #ffe2e5; }
</style>
