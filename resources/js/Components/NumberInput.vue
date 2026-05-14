<script setup>
import { computed } from 'vue';

const props = defineProps({
    modelValue: [Number, String],
    label: String,
    placeholder: String,
    error: String,
    required: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:modelValue']);

const formattedValue = computed({
    get() {
        if (props.modelValue === null || props.modelValue === undefined || props.modelValue === '') return '';
        return new Intl.NumberFormat('id-ID').format(props.modelValue);
    },
    set(value) {
        const number = value.replace(/\./g, '');
        if (number === '' || isNaN(number)) {
            emit('update:modelValue', '');
        } else {
            emit('update:modelValue', parseFloat(number));
        }
    }
});

const handleInput = (e) => {
    const cursor = e.target.selectionStart;
    const oldLength = e.target.value.length;
    
    formattedValue.value = e.target.value;
    
    // Maintain cursor position after formatting
    setTimeout(() => {
        const newLength = e.target.value.length;
        e.target.setSelectionRange(cursor + (newLength - oldLength), cursor + (newLength - oldLength));
    }, 0);
};
</script>

<template>
    <div class="input-group">
        <label v-if="label" class="label">{{ label }}</label>
        <div class="input-wrapper">
            <span class="prefix">Rp</span>
            <input 
                type="text" 
                class="input"
                :value="formattedValue"
                @input="handleInput"
                :placeholder="placeholder"
                :required="required"
            />
        </div>
        <p v-if="error" class="error-msg">{{ error }}</p>
    </div>
</template>

<style scoped>
.input-group {
    margin-bottom: 20px;
}

.label {
    display: block;
    font-size: 0.9rem;
    font-weight: 500;
    color: #3f4254;
    margin-bottom: 8px;
}

.input-wrapper {
    display: flex;
    align-items: center;
    border: 1px solid #ebedf3;
    border-radius: 6px;
    background: white;
    transition: border-color 0.2s;
}

.input-wrapper:focus-within {
    border-color: #3699ff;
}

.prefix {
    padding: 10px 12px;
    background: #f3f6f9;
    color: #7e8299;
    font-size: 0.9rem;
    border-right: 1px solid #ebedf3;
    border-radius: 6px 0 0 6px;
}

.input {
    flex: 1;
    border: none;
    padding: 10px 16px;
    font-size: 0.95rem;
    color: #3f4254;
    border-radius: 0 6px 6px 0;
}

.input:focus {
    outline: none;
}

.error-msg {
    margin-top: 6px;
    font-size: 0.8rem;
    color: #f64e60;
}
</style>
