<template>
    <Head title="Edit Inventory" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between py-8">
                <div class="flex items-center gap-5">
                    <div
                        class="bg-black p-4 rounded-[1.5rem] shadow-2xl shadow-emerald-500/10"
                    >
                        <Warehouse :size="24" class="text-emerald-500" />
                    </div>
                    <div>
                        <h2
                            class="text-3xl font-black tracking-tighter text-slate-900 uppercase"
                        >
                            Edit Inventory Record
                        </h2>
                        <p
                            class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]"
                        >
                            Update stock information
                        </p>
                    </div>
                </div>
            </div>
        </template>

        <div class="py-12 bg-[#fafafa] min-h-screen">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div
                    class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-8"
                    data-aos="fade-up"
                >
                    <form @submit.prevent="submit">
                        <div class="mb-6">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                Product
                            </label>
                            <select
                                v-model="form.product_id"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            >
                                <option value="">Select a product</option>
                                <option
                                    v-for="product in products"
                                    :key="product.id"
                                    :value="product.id"
                                >
                                    {{ product.name }} ({{ product.sku }})
                                </option>
                            </select>
                            <div
                                v-if="form.errors.product_id"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.product_id }}
                            </div>
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                Quantity
                            </label>
                            <input
                                v-model="form.quantity"
                                type="number"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            />
                            <div
                                v-if="form.errors.quantity"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.quantity }}
                            </div>
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                Location
                            </label>
                            <input
                                v-model="form.location"
                                type="text"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            />
                            <div
                                v-if="form.errors.location"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.location }}
                            </div>
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                Last Restocked
                            </label>
                            <input
                                v-model="form.last_restocked"
                                type="date"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            />
                            <div
                                v-if="form.errors.last_restocked"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.last_restocked }}
                            </div>
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                Minimum Stock
                            </label>
                            <input
                                v-model="form.min_stock"
                                type="number"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            />
                            <div
                                v-if="form.errors.min_stock"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.min_stock }}
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <Link
                                :href="route('inventories.index')"
                                class="px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-wider text-slate-500 hover:text-black transition-all"
                            >
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="bg-black text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-wider hover:bg-emerald-600 transition-all shadow-sm disabled:opacity-50"
                            >
                                Update Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { Warehouse } from "lucide-vue-next";
import { onMounted } from "vue";
import AOS from "aos";

onMounted(() => AOS.init({ duration: 800, once: true }));

const props = defineProps({
    inventory: Object,
    products: Array,
});

const form = useForm({
    product_id: props.inventory.product_id,
    quantity: props.inventory.quantity,
    location: props.inventory.location,
    last_restocked: props.inventory.last_restocked,
    min_stock: props.inventory.min_stock,
});

const submit = () => {
    form.put(route("inventories.update", props.inventory.id));
};
</script>
