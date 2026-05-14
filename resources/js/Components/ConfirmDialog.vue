<script setup>
import { onMounted } from 'vue';
import { X, CheckCircle, AlertCircle } from 'lucide-vue-next';

const props = defineProps({
    show: Boolean,
    title: String,
    message: String,
    loading: Boolean
});

const emit = defineEmits(['close', 'confirm']);

const close = () => emit('close');
const confirm = () => emit('confirm');
</script>

<template>
    <Teleport to="body">
        <Transition name="fade">
            <div v-if="show" class="modal-backdrop" @click.self="close">
                <div class="modal-content">
                    <div class="confirm-body">
                        <div class="icon-wrapper">
                            <AlertCircle :size="48" class="warning-icon" />
                        </div>
                        <h3>{{ title || 'Konfirmasi Hapus' }}</h3>
                        <p>{{ message || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.' }}</p>
                    </div>
                    <div class="confirm-footer">
                        <button @click="close" class="btn btn-secondary" :disabled="loading">Batal</button>
                        <button @click="confirm" class="btn btn-danger" :disabled="loading">
                            <span v-if="loading" class="loader small"></span>
                            <span v-else>Hapus</span>
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2100;
}

.modal-content {
    background: white;
    width: 400px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    padding: 30px;
    text-align: center;
}

.icon-wrapper {
    margin-bottom: 20px;
}

.warning-icon {
    color: #f64e60;
}

h3 {
    margin: 0 0 10px 0;
    font-size: 1.25rem;
    color: #1e1e2d;
}

p {
    color: #7e8299;
    font-size: 0.95rem;
    margin: 0 0 30px 0;
    line-height: 1.5;
}

.confirm-footer {
    display: flex;
    gap: 12px;
}

.btn {
    flex: 1;
    padding: 12px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}

.btn-secondary {
    background: #f3f6f9;
    color: #7e8299;
}

.btn-secondary:hover:not(:disabled) {
    background: #ebedf3;
}

.btn-danger {
    background: #f64e60;
    color: white;
}

.btn-danger:hover:not(:disabled) {
    background: #ee2d41;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.loader.small {
    width: 16px;
    height: 16px;
    border-width: 2px;
    margin: 0 auto;
}

.fade-enter-active, .fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
    opacity: 0;
}
</style>
