<script setup>
import { ref, watch } from 'vue';
import { Search } from 'lucide-vue-next';

const props = defineProps({
    modelValue: String,
    placeholder: {
        type: String,
        default: 'Cari...'
    }
});

const emit = defineEmits(['update:modelValue', 'search']);

const localValue = ref(props.modelValue);
let debounceTimer = null;

watch(localValue, (newValue) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        emit('update:modelValue', newValue);
        emit('search', newValue);
    }, 300);
});
</script>

<template>
    <div class="search-input">
        <Search class="search-icon" :size="20" />
        <input 
            type="text" 
            v-model="localValue" 
            :placeholder="placeholder"
            class="input"
        />
    </div>
</template>

<style scoped>
.search-input {
    position: relative;
    display: flex;
    align-items: center;
    max-width: 400px;
    width: 100%;
}

.search-icon {
    position: absolute;
    left: 15px;
    color: #a2a3b7;
}

.input {
    width: 100%;
    padding: 10px 15px 10px 45px;
    border-radius: 8px;
    border: 1px solid #ebedf3;
    background-color: #f3f6f9;
    color: #3f4254;
    font-size: 0.95rem;
    transition: all 0.2s;
}

.input:focus {
    outline: none;
    background-color: #ffffff;
    border-color: #3699ff;
    box-shadow: 0 0 0 3px rgba(54, 153, 255, 0.1);
}
</style>
