<script setup>
import { ref, computed, watch } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';
import StaffLayout from '@/Layouts/StaffLayout.vue';
import SearchInput from '@/Components/SearchInput.vue';
import NumberInput from '@/Components/NumberInput.vue';
import FormDialog from '@/Components/FormDialog.vue';
import { 
    Search, 
    ShoppingCart, 
    Trash2, 
    Plus, 
    Minus, 
    Tag, 
    Layers,
    ChevronRight,
    CheckCircle2,
    Maximize2,
    Minimize2
} from 'lucide-vue-next';
import { toast } from 'vue-sonner';

const props = defineProps({
    produks: Array,
    kategoris: Array
});

// State
const cart = ref([]);
const searchQuery = ref('');
const selectedKategoriId = ref('');
const showDiscountModal = ref(false);
const editingItemIndex = ref(null);
const discountForm = ref({
    type: 'nominal',
    value: 0
});

const showCategoryDiscountModal = ref(false);
const selectedCategoryIdForDiscount = ref(null);
const isCartMobileOpen = ref(false);
const isCartWide = ref(false);
const categoryDiscountForm = ref({
    type: 'nominal',
    value: 0
});

// Filtering
const filteredProduks = computed(() => {
    return props.produks.filter(p => {
        const matchesSearch = p.name.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesKat = !selectedKategoriId.value || p.kategori_id === selectedKategoriId.value;
        return matchesSearch && matchesKat;
    });
});

// Cart Logic
const addToCart = (product) => {
    const existing = cart.value.find(item => item.id === product.id);
    if (existing) {
        existing.quantity++;
    } else {
        cart.value.push({
            ...product,
            quantity: 1,
            discount_type: null,
            discount_value: 0,
            category_discount_type: null,
            category_discount_value: 0
        });
    }
};

const removeFromCart = (index) => cart.value.splice(index, 1);

const updateQuantity = (index, delta) => {
    const item = cart.value[index];
    if (item.kategori.type === 'jasa') {
        item.quantity = Math.max(1, item.quantity + delta);
    } else {
        item.quantity = Math.max(1, Math.min(item.stock, item.quantity + delta));
    }
};

// Calculations
const calculateItemTotal = (item) => {
    const subtotal = item.harga_jual * item.quantity;
    
    // 1. Item Discount
    let itemDiscount = 0;
    if (item.discount_type === 'persen') {
        itemDiscount = subtotal * (item.discount_value / 100);
    } else if (item.discount_type === 'nominal') {
        itemDiscount = item.discount_value;
    }

    // 2. Category Discount (calculated AFTER item discount or based on subtotal? Requirement says both support.)
    // We calculate category discount based on subtotal too.
    let katDiscount = 0;
    if (item.category_discount_type === 'persen') {
        katDiscount = subtotal * (item.category_discount_value / 100);
    } else if (item.category_discount_type === 'nominal') {
        katDiscount = item.category_discount_value;
    }

    const totalDiscount = itemDiscount + katDiscount;
    return {
        line_total_sebelum_diskon: subtotal,
        total_discount_item: itemDiscount,
        total_discount_category: katDiscount,
        total_discount: totalDiscount,
        line_total_setelah_diskon: Math.max(0, subtotal - totalDiscount)
    };
};

const cartSummary = computed(() => {
    let total_sebelum_diskon = 0;
    let total_diskon_item = 0;
    let total_diskon_kategori = 0;
    let grand_total = 0;

    const itemsWithFullCalc = cart.value.map(item => {
        const calcs = calculateItemTotal(item);
        total_sebelum_diskon += calcs.line_total_sebelum_diskon;
        total_diskon_item += calcs.total_discount_item;
        total_diskon_kategori += calcs.total_discount_category;
        grand_total += calcs.line_total_setelah_diskon;
        
        return { ...item, ...calcs };
    });

    return {
        items: itemsWithFullCalc,
        total_sebelum_diskon,
        total_diskon_item,
        total_diskon_kategori,
        total_diskon: total_diskon_item + total_diskon_kategori,
        grand_total
    };
});

// Discount Modals
const openItemDiscount = (index) => {
    editingItemIndex.value = index;
    const item = cart.value[index];
    discountForm.value.type = item.discount_type || 'nominal';
    discountForm.value.value = item.discount_value || 0;
    showDiscountModal.value = true;
};

const applyItemDiscount = () => {
    const item = cart.value[editingItemIndex.value];
    item.discount_type = discountForm.value.type;
    item.discount_value = discountForm.value.value;
    showDiscountModal.value = false;
};

const openCategoryDiscount = (categoryId) => {
    selectedCategoryIdForDiscount.value = categoryId;
    const firstItem = cart.value.find(i => i.kategori_id === categoryId);
    categoryDiscountForm.value.type = firstItem?.category_discount_type || 'nominal';
    categoryDiscountForm.value.value = firstItem?.category_discount_value || 0;
    showCategoryDiscountModal.value = true;
};

const applyCategoryDiscount = () => {
    cart.value.forEach(item => {
        if (item.kategori_id === selectedCategoryIdForDiscount.value) {
            item.category_discount_type = categoryDiscountForm.value.type;
            item.category_discount_value = categoryDiscountForm.value.value;
        }
    });
    showCategoryDiscountModal.value = false;
};

// Checkout
const checkoutForm = useForm({
    items: [],
    summary: {}
});

const saveTransaction = () => {
    if (cart.value.length === 0) return;
    
    checkoutForm.items = cartSummary.value.items;
    checkoutForm.summary = cartSummary.value;
    
    checkoutForm.post(route('staff.pos.store'), {
        onSuccess: () => {
            cart.value = [];
            toast.success('Transaksi berhasil disimpan!');
        }
    });
};

const formatCurrency = (v) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(v);
</script>

<template>
    <Head title="Point of Sale" />

    <StaffLayout>
        <div class="pos-container">
            <!-- Left: Product Selection -->
            <div class="product-area">
                <div class="pos-header">
                    <SearchInput v-model="searchQuery" placeholder="Cari produk..." />
                    <div class="kat-filter-chips">
                        <button 
                            @click="selectedKategoriId = ''" 
                            :class="['chip', { active: selectedKategoriId === '' }]"
                        >
                            Semua
                        </button>
                        <button 
                            v-for="kat in kategoris" 
                            :key="kat.id" 
                            @click="selectedKategoriId = kat.id"
                            :class="['chip', { active: selectedKategoriId === kat.id }]"
                        >
                            {{ kat.name }}
                        </button>
                    </div>
                </div>

                <div class="products-grid">
                    <div 
                        v-for="product in filteredProduks" 
                        :key="product.id" 
                        class="product-card"
                        @click="addToCart(product)"
                    >
                        <div class="prod-badge">{{ product.kategori.name }}</div>
                        <div class="prod-info">
                            <h4 class="prod-name">{{ product.name }}</h4>
                            <p class="prod-price">{{ formatCurrency(product.harga_jual) }}</p>
                        </div>
                        <div class="prod-footer">
                            <span v-if="product.kategori.type === 'barang'" class="prod-stock">Stok: {{ product.stock }}</span>
                            <span v-else class="prod-stock">Jasa</span>
                            <Plus :size="16" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Cart -->
            <div :class="['cart-area', { 'mobile-open': isCartMobileOpen, 'wide': isCartWide }]">
                <div class="cart-title">
                    <div class="title-main">
                        <ShoppingCart :size="20" />
                        <h3>Keranjang Belanja</h3>
                    </div>
                    <div class="cart-title-actions">
                        <button @click="isCartWide = !isCartWide" class="expand-btn desktop-only">
                            <Minimize2 v-if="isCartWide" :size="18" />
                            <Maximize2 v-else :size="18" />
                        </button>
                        <button @click="isCartMobileOpen = false" class="close-cart-btn">
                            <Plus :size="20" style="transform: rotate(45deg)" />
                        </button>
                    </div>
                </div>

                <div class="cart-list">
                    <template v-if="cart.length > 0">
                        <div v-for="(item, idx) in cart" :key="idx" class="cart-item">
                            <div class="item-main">
                                <div class="item-name">{{ item.name }}</div>
                                <div class="item-controls">
                                    <button @click="updateQuantity(idx, -1)" class="qty-btn"><Minus :size="14" /></button>
                                    <span class="qty-text">{{ item.quantity }}</span>
                                    <button @click="updateQuantity(idx, 1)" class="qty-btn"><Plus :size="14" /></button>
                                </div>
                            </div>
                            <div class="item-meta">
                                <span class="item-price">{{ formatCurrency(item.harga_jual * item.quantity) }}</span>
                                <div class="item-actions">
                                    <button @click="openItemDiscount(idx)" class="disc-btn" title="Diskon Item">
                                        <Tag :size="14" />
                                        <span v-if="item.discount_value > 0" class="disc-badge">!</span>
                                    </button>
                                    <button @click="openCategoryDiscount(item.kategori_id)" class="disc-btn" title="Diskon Kategori">
                                        <Layers :size="14" />
                                        <span v-if="item.category_discount_value > 0" class="disc-badge">!</span>
                                    </button>
                                    <button @click="removeFromCart(idx)" class="remove-btn"><Trash2 :size="14" /></button>
                                </div>
                            </div>
                            <div v-if="item.discount_value > 0 || item.category_discount_value > 0" class="item-discounts">
                                <small v-if="item.discount_value > 0">Disc. Item: -{{ item.discount_type === 'persen' ? item.discount_value + '%' : formatCurrency(item.discount_value) }}</small>
                                <small v-if="item.category_discount_value > 0">Disc. Kat: -{{ item.category_discount_type === 'persen' ? item.category_discount_value + '%' : formatCurrency(item.category_discount_value) }}</small>
                            </div>
                        </div>
                    </template>
                    <div v-else class="cart-empty">
                        <ShoppingCart :size="48" class="empty-icon" />
                        <p>Keranjang masih kosong</p>
                    </div>
                </div>

                <div class="cart-summary">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>{{ formatCurrency(cartSummary.total_sebelum_diskon) }}</span>
                    </div>
                    <div class="summary-row" v-if="cartSummary.total_diskon > 0">
                        <span>Total Diskon</span>
                        <span class="text-danger">-{{ formatCurrency(cartSummary.total_diskon) }}</span>
                    </div>
                    <div class="summary-total">
                        <span>Grand Total</span>
                        <span>{{ formatCurrency(cartSummary.grand_total) }}</span>
                    </div>
                    
                    <button 
                        @click="saveTransaction" 
                        class="checkout-btn" 
                        :disabled="cart.length === 0 || checkoutForm.processing"
                    >
                        {{ checkoutForm.processing ? 'Memproses...' : 'Simpan Transaksi' }}
                        <ChevronRight :size="20" />
                    </button>
                </div>
            </div>

            <!-- Item Discount Modal -->
            <FormDialog :show="showDiscountModal" title="Set Diskon Per Item" @close="showDiscountModal = false">
                <div class="modal-form">
                    <div class="form-group">
                        <label>Tipe Diskon</label>
                        <div class="radio-group">
                            <label><input type="radio" value="nominal" v-model="discountForm.type" /> Nominal (Rp)</label>
                            <label><input type="radio" value="persen" v-model="discountForm.type" /> Persentase (%)</label>
                        </div>
                    </div>
                    <div class="form-group" v-if="discountForm.type === 'nominal'">
                        <NumberInput v-model="discountForm.value" label="Jumlah (Rp)" />
                    </div>
                    <div class="form-group" v-else>
                        <label>Persen (%)</label>
                        <input type="number" v-model.number="discountForm.value" class="form-input" min="0" max="100" />
                    </div>
                    <button @click="applyItemDiscount" class="btn btn-primary w-full mt-4">Terapkan</button>
                </div>
            </FormDialog>

            <!-- Category Discount Modal -->
            <FormDialog :show="showCategoryDiscountModal" title="Set Diskon Per Kategori" @close="showCategoryDiscountModal = false">
                <div class="modal-form">
                    <p class="mb-4 text-sm text-gray-500">Diskon ini akan diterapkan ke semua item dalam kategori yang sama dalam keranjang.</p>
                    <div class="form-group">
                        <label>Tipe Diskon</label>
                        <div class="radio-group">
                            <label><input type="radio" value="nominal" v-model="categoryDiscountForm.type" /> Nominal (Rp)</label>
                            <label><input type="radio" value="persen" v-model="categoryDiscountForm.type" /> Persentase (%)</label>
                        </div>
                    </div>
                    <div class="form-group" v-if="categoryDiscountForm.type === 'nominal'">
                        <NumberInput v-model="categoryDiscountForm.value" label="Jumlah (Rp)" />
                    </div>
                    <div class="form-group" v-else>
                        <label>Persen (%)</label>
                        <input type="number" v-model.number="categoryDiscountForm.value" class="form-input" min="0" max="100" />
                    </div>
                    <button @click="applyCategoryDiscount" class="btn btn-primary w-full mt-4">Terapkan ke Kategori</button>
                </div>
            </FormDialog>
            <!-- Mobile Cart Toggle FAB -->
            <button @click="isCartMobileOpen = true" class="mobile-cart-fab">
                <div class="fab-badge" v-if="cart.length > 0">{{ cart.length }}</div>
                <ShoppingCart :size="24" />
            </button>
        </div>
    </StaffLayout>
</template>

<style scoped>
.pos-container {
    display: flex;
    gap: 20px;
    height: calc(100vh - 124px);
    overflow: hidden;
    max-width: 100%;
}

.product-area {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 20px;
    overflow-y: auto;
    padding-right: 10px;
    min-width: 0;
}

.pos-header {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.kat-filter-chips {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 5px;
}

.chip {
    padding: 8px 16px;
    border-radius: 20px;
    background: white;
    border: 1px solid #ebedf3;
    color: #7e8299;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s;
}

.chip.active {
    background: #3699ff;
    color: white;
    border-color: #3699ff;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.product-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    border: 1px solid #ebedf3;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-color: #3699ff;
}

.prod-badge {
    background: #f3f6f9;
    color: #7e8299;
    font-size: 0.7rem;
    padding: 2px 8px;
    border-radius: 4px;
    align-self: flex-start;
}

.prod-name {
    font-size: 1rem;
    font-weight: 600;
    color: #1e1e2d;
    margin: 0;
}

.prod-price {
    font-size: 0.9rem;
    color: #3699ff;
    font-weight: 700;
    margin: 4px 0 0 0;
}

.prod-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #b5b5c3;
    font-size: 0.8rem;
    margin-top: auto;
}

/* Cart Styles */
.cart-area {
    width: 350px;
    flex-shrink: 0;
    background: white;
    border-radius: 15px;
    border: 1px solid #ebedf3;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
}

.cart-title {
    padding: 20px;
    border-bottom: 1px solid #f3f6f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #1e1e2d;
}

.title-main { display: flex; align-items: center; gap: 12px; }
.cart-title h3 { margin: 0; font-size: 1.1rem; font-weight: 700; }

.cart-area.wide {
    /* Replaced by vertical expansion */
}

.cart-title-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.expand-btn {
    background: none;
    border: none;
    color: #7e8299;
    cursor: pointer;
    display: flex;
    align-items: center;
    padding: 4px;
    border-radius: 4px;
    transition: background 0.2s;
}

.expand-btn:hover {
    background: #f3f6f9;
    color: #3699ff;
}

.close-cart-btn {
    display: none;
    background: none;
    border: none;
    color: #7e8299;
    cursor: pointer;
}

.cart-list {
    flex: 1;
    overflow-y: auto;
    padding: 15px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.cart-item {
    background: #f8f9fb;
    border-radius: 12px;
    padding: 12px;
    border: 1px solid #ebedf3;
}

.item-main {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.item-name { font-weight: 600; font-size: 0.95rem; color: #3f4254; }

.item-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    background: white;
    padding: 4px;
    border-radius: 6px;
    border: 1px solid #ebedf3;
}

.qty-btn { background: none; border: none; font-size: 12px; cursor: pointer; color: #3699ff; }
.qty-text { font-size: 0.85rem; font-weight: 700; min-width: 20px; text-align: center; }

.item-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.item-price { font-size: 0.9rem; font-weight: 700; color: #1e1e2d; }

.item-actions { display: flex; gap: 8px; }
.disc-btn { background: #e1f0ff; color: #3699ff; border: none; padding: 6px; border-radius: 6px; cursor: pointer; position: relative; }
.disc-badge { position: absolute; top: -5px; right: -5px; background: #f64e60; color: white; border-radius: 50%; width: 12px; height: 12px; font-size: 8px; display: flex; align-items: center; justify-content: center; }
.remove-btn { background: #fff5f8; color: #f64e60; border: none; padding: 6px; border-radius: 6px; cursor: pointer; }

.item-discounts { margin-top: 8px; display: flex; flex-direction: column; color: #f64e60; font-size: 0.75rem; }

.cart-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: #b5b5c3; }
.empty-icon { opacity: 0.2; margin-bottom: 15px; }

.cart-summary {
    padding: 20px;
    background: #f3f6f9;
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.summary-row { display: flex; justify-content: space-between; font-size: 0.9rem; color: #7e8299; }
.summary-total { display: flex; justify-content: space-between; font-size: 1.15rem; font-weight: 800; color: #1e1e2d; margin-top: 5px; padding-top: 15px; border-top: 1px dashed #b5b5c3; }
.text-danger { color: #f64e60; }

.checkout-btn {
    margin-top: 10px;
    background: #1bc5bd;
    color: white;
    border: none;
    padding: 15px;
    border-radius: 10px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.2s;
    cursor: pointer;
}

.checkout-btn:hover:not(:disabled) { background: #18afaa; }
.checkout-btn:disabled { opacity: 0.5; cursor: not-allowed; }

/* Modal helper classes */
.radio-group { display: flex; gap: 20px; padding: 10px 0; }
.radio-group label { display: flex; align-items: center; gap: 8px; font-size: 0.9rem; cursor: pointer; }
.w-full { width: 100%; }
.mt-4 { margin-top: 1rem; }
.mb-4 { margin-bottom: 1rem; }
.text-sm { font-size: 0.85rem; }
.text-gray-500 { color: #7e8299; }
.btn-primary { background: #3699ff; color: white; padding: 12px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; }

.mobile-cart-fab {
    display: none;
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: #3699ff;
    color: white;
    border-radius: 50%;
    border: none;
    box-shadow: 0 10px 20px rgba(54, 153, 255, 0.4);
    z-index: 1001;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.fab-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #f64e60;
    color: white;
    font-size: 0.75rem;
    font-weight: 700;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid white;
}

@media (max-width: 1024px) {
    .pos-container { flex-direction: column; height: auto; }
    .cart-area {
        position: fixed;
        left: 0;
        right: 0;
        bottom: -100%;
        top: auto;
        width: 100%;
        height: 85vh;
        z-index: 1010;
        transition: bottom 0.3s ease;
        border-radius: 20px 20px 0 0;
        box-shadow: 0 -10px 30px rgba(0,0,0,0.1);
    }
    .cart-area.mobile-open { bottom: 0; }
    .mobile-cart-fab { display: flex; }
    .close-cart-btn { display: block; }
}

.cart-area.wide {
    position: fixed;
    top: 100%;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100vw;
    height: 100vh;
    z-index: 2000;
    border-radius: 0;
    margin: 0;
    transition: top 0.3s ease;
}

.cart-area.wide.mobile-open,
.cart-area.wide {
    /* When wide on desktop, it slides up to cover screen */
}

/* Override cart-area.wide for desktop when active */
.cart-area.wide {
    top: 0; /* Slide up to cover all */
    height: 100vh;
}
</style>
