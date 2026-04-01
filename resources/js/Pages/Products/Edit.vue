<template>
    <Head title="Edit Product" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between py-8">
                <div class="flex items-center gap-5">
                    <div
                        class="bg-black p-4 rounded-[1.5rem] shadow-2xl shadow-emerald-500/10"
                    >
                        <Package :size="24" class="text-emerald-500" />
                    </div>
                    <div>
                        <h2
                            class="text-3xl font-black tracking-tighter text-slate-900 uppercase"
                        >
                            Edit Product
                        </h2>
                        <p
                            class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]"
                        >
                            Update product details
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
                                Name
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            />
                            <div
                                v-if="form.errors.name"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.name }}
                            </div>
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                Description
                            </label>
                            <textarea
                                v-model="form.description"
                                rows="3"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            ></textarea>
                            <div
                                v-if="form.errors.description"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.description }}
                            </div>
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                Price ($)
                            </label>
                            <input
                                v-model="form.price"
                                type="number"
                                step="0.01"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            />
                            <div
                                v-if="form.errors.price"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.price }}
                            </div>
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                SKU
                            </label>
                            <input
                                v-model="form.sku"
                                type="text"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            />
                            <div
                                v-if="form.errors.sku"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.sku }}
                            </div>
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                Supplier
                            </label>
                            <select
                                v-model="form.supplier_id"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            >
                                <option value="">Select a supplier</option>
                                <option
                                    v-for="supplier in suppliers"
                                    :key="supplier.id"
                                    :value="supplier.id"
                                >
                                    {{ supplier.name }}
                                </option>
                            </select>
                            <div
                                v-if="form.errors.supplier_id"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.supplier_id }}
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <Link
                                :href="route('products.index')"
                                class="px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-wider text-slate-500 hover:text-black transition-all"
                            >
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="bg-black text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-wider hover:bg-emerald-600 transition-all shadow-sm disabled:opacity-50"
                            >
                                Update Product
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
import { Package } from "lucide-vue-next";
import { onMounted } from "vue";
import AOS from "aos";

onMounted(() => AOS.init({ duration: 800, once: true }));

const props = defineProps({
    product: Object,
    suppliers: Array,
});

const form = useForm({
    name: props.product.name,
    description: props.product.description,
    price: props.product.price,
    sku: props.product.sku,
    supplier_id: props.product.supplier_id,
});

const submit = () => {
    form.put(route("products.update", props.product.id));
};
</script>
