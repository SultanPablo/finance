<script setup>
defineProps({
    headers: {
        type: Array,
        required: true
    },
    items: {
        type: Array,
        required: true
    },
    loading: {
        type: Boolean,
        default: false
    }
});
</script>

<template>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th v-for="header in headers" :key="header.key" :class="header.class">
                        {{ header.label }}
                    </th>
                </tr>
            </thead>
            <tbody>
                <template v-if="loading">
                    <tr>
                        <td :colspan="headers.length" class="text-center py-8">
                            <div class="loader"></div>
                        </td>
                    </tr>
                </template>
                <template v-else-if="items.length === 0">
                    <tr>
                        <td :colspan="headers.length" class="text-center py-8">
                            Tidak ada data ditemukan.
                        </td>
                    </tr>
                </template>
                <template v-else>
                    <tr v-for="(item, index) in items" :key="index">
                        <td v-for="header in headers" :key="header.key" :class="header.class">
                            <slot :name="`cell-${header.key}`" :item="item">
                                {{ item[header.key] }}
                            </slot>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</template>

<style scoped>
.table-container {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    overflow-x: auto;
    border: 1px solid #ebedf3;
    -webkit-overflow-scrolling: touch;
}

.data-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
    text-align: left;
}

.data-table th {
    background-color: #f3f6f9;
    color: #464e5f;
    font-weight: 600;
    font-size: 0.9rem;
    padding: 16px 20px;
    border-bottom: 1px solid #ebedf3;
}

.data-table td {
    padding: 16px 20px;
    border-bottom: 1px solid #ebedf3;
    color: #3f4254;
    font-size: 0.95rem;
}

.data-table tr:last-child td {
    border-bottom: none;
}

.data-table tr:hover {
    background-color: #f9f9f9;
}

.text-center { text-align: center; }
.py-8 { padding-top: 2rem; padding-bottom: 2rem; }

.loader {
    width: 24px;
    height: 24px;
    border: 3px solid #f3f3f3;
    border-top: 3px solid #3699ff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
