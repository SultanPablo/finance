<script setup>
import { onMounted, onUnmounted } from 'vue';
import { X } from 'lucide-vue-next';

const props = defineProps({
    show: Boolean,
    title: String,
    maxWidth: {
        type: String,
        default: '500px'
    }
});

const emit = defineEmits(['close']);

const close = () => emit('close');

const handleEsc = (e) => {
    if (e.key === 'Escape' && props.show) close();
};

onMounted(() => window.addEventListener('keydown', handleEsc));
onUnmounted(() => window.removeEventListener('keydown', handleEsc));
</script>

<template>
    <Teleport to="body">
        <Transition name="fade">
            <div v-if="show" class="modal-backdrop" @click.self="close">
                <div class="modal-content" :style="{ maxWidth: maxWidth }">
                    <div class="modal-header">
                        <h3>{{ title }}</h3>
                        <button @click="close" class="close-btn">
                            <X :size="20" />
                        </button>
                    </div>
                    <div class="modal-body">
                        <slot />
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
    z-index: 2000;
    backdrop-filter: blur(2px);
}

.modal-content {
    background: white;
    width: 95%;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    overflow: hidden;
    margin: 20px auto;
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    border-bottom: 1px solid #ebedf3;
}

.modal-header h3 {
    margin: 0;
    font-size: 1rem;
    color: #1e1e2d;
}

.close-btn {
    background: none;
    border: none;
    color: #a2a3b7;
    cursor: pointer;
    display: flex;
    transition: color 0.2s;
}

.close-btn:hover {
    color: #3f4254;
}

.modal-body {
    padding: 20px;
    max-height: 80vh;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
}

.fade-enter-active, .fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
    opacity: 0;
}
</style>
