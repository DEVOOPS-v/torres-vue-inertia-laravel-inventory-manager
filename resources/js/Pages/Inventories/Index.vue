<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";
import {
    Warehouse,
    Plus,
    Search,
    Edit3,
    Trash2,
    CheckCircle2,
    X,
} from "lucide-vue-next";
import { ref, watch, onMounted, onUnmounted } from "vue";
import debounce from "lodash/debounce";
import AOS from "aos";

const props = defineProps({
    inventories: Object,
    filters: Object,
});

// --- FLASH LOGIC ---
const page = usePage();
const showFlash = ref(false);
const flashMessage = ref("");

const removeFinishListener = router.on("finish", () => {
    const success = page.props.flash.success;
    if (success) {
        flashMessage.value = success;
        showFlash.value = true;
        setTimeout(() => (showFlash.value = false), 4000);
    }
});

onUnmounted(() => removeFinishListener());
// -------------------

const search = ref(props.filters?.search || "");

onMounted(() => AOS.init({ duration: 800, once: true }));

watch(
    search,
    debounce((value) => {
        router.get(
            route("inventories.index"),
            { search: value },
            {
                preserveState: true,
                replace: true,
                preserveScroll: true,
            },
        );
    }, 300),
);

const destroy = (id) => {
    if (confirm("Delete this inventory record?")) {
        router.delete(route("inventories.destroy", id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Inventory Management" />

    <AuthenticatedLayout>
        <Transition
            enter-active-class="transform transition duration-500 ease-out"
            enter-from-class="translate-y-[-100%] opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-300 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="showFlash" class="fixed top-8 right-8 z-[100]">
                <div
                    class="bg-black text-white px-6 py-4 rounded-[2rem] shadow-2xl flex items-center gap-4 border border-emerald-500/20"
                >
                    <div class="bg-emerald-500/20 p-2 rounded-full">
                        <CheckCircle2 class="text-emerald-500" :size="20" />
                    </div>
                    <p
                        class="text-[10px] font-black uppercase tracking-[0.2em] pr-4"
                    >
                        {{ flashMessage }}
                    </p>
                    <button
                        @click="showFlash = false"
                        class="text-slate-500 hover:text-white transition-colors"
                    >
                        <X :size="16" />
                    </button>
                </div>
            </div>
        </Transition>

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
                            Inventory Tracker
                        </h2>
                        <p
                            class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]"
                        >
                            Stock levels & locations
                        </p>
                    </div>
                </div>

                <Link
                    :href="route('inventories.create')"
                    class="flex items-center gap-3 bg-black text-white px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.15em] hover:bg-emerald-600 hover:scale-105 transition-all active:scale-95 shadow-xl shadow-black/10"
                >
                    <Plus
                        :size="16"
                        stroke-width="3"
                        class="text-emerald-500"
                    />
                    Add Inventory
                </Link>
            </div>
        </template>

        <div class="pb-20 bg-[#fafafa] min-h-screen">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-8 relative group" data-aos="fade-down">
                    <Search
                        :size="18"
                        class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors"
                    />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="SEARCH BY PRODUCT OR LOCATION..."
                        class="w-full bg-white border-slate-200 border rounded-3xl py-5 pl-16 text-[11px] font-black tracking-widest uppercase focus:ring-4 focus:ring-emerald-500/5 focus:border-emerald-500 transition-all shadow-sm"
                    />
                </div>

                <div v-if="inventories.data.length > 0" data-aos="fade-up">
                    <table
                        class="min-w-full text-left border-separate border-spacing-y-3"
                    >
                        <thead>
                            <tr
                                class="text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]"
                            >
                                <th class="px-8 py-4">Product</th>
                                <th class="px-8 py-4">Quantity</th>
                                <th class="px-8 py-4">Location</th>
                                <th class="px-8 py-4">Last Restocked</th>
                                <th class="px-8 py-4">Min Stock</th>
                                <th class="px-8 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="inventory in inventories.data"
                                :key="inventory.id"
                                class="group bg-white hover:shadow-xl hover:shadow-black/5 hover:-translate-y-0.5 transition-all duration-300"
                            >
                                <td
                                    class="px-8 py-6 first:rounded-l-[2rem] border-y border-l border-slate-100 group-hover:border-emerald-100"
                                >
                                    <p
                                        class="font-black text-slate-900 text-sm uppercase tracking-tight"
                                    >
                                        {{ inventory.product.name }}
                                    </p>
                                    <p
                                        class="text-[9px] font-bold text-slate-400 mt-0.5"
                                    >
                                        {{ inventory.product.sku }}
                                    </p>
                                </td>
                                <td
                                    class="px-8 py-6 border-y border-slate-100 group-hover:border-emerald-100"
                                >
                                    <span
                                        :class="{
                                            'text-emerald-600 bg-emerald-50':
                                                inventory.quantity >
                                                inventory.min_stock,
                                            'text-amber-600 bg-amber-50':
                                                inventory.quantity <=
                                                    inventory.min_stock &&
                                                inventory.quantity > 0,
                                            'text-red-600 bg-red-50':
                                                inventory.quantity === 0,
                                        }"
                                        class="font-black text-sm px-3 py-1 rounded-full uppercase"
                                    >
                                        {{ inventory.quantity }} units
                                    </span>
                                </td>
                                <td
                                    class="px-8 py-6 border-y border-slate-100 group-hover:border-emerald-100"
                                >
                                    <p
                                        class="text-xs font-mono font-bold text-slate-600"
                                    >
                                        {{ inventory.location }}
                                    </p>
                                </td>
                                <td
                                    class="px-8 py-6 border-y border-slate-100 group-hover:border-emerald-100"
                                >
                                    <p
                                        class="text-xs font-medium text-slate-500"
                                    >
                                        {{
                                            inventory.last_restocked || "NEVER"
                                        }}
                                    </p>
                                </td>
                                <td
                                    class="px-8 py-6 border-y border-slate-100 group-hover:border-emerald-100"
                                >
                                    <span
                                        class="text-xs font-mono font-bold text-slate-400"
                                    >
                                        {{ inventory.min_stock }}
                                    </span>
                                </td>
                                <td
                                    class="px-8 py-6 last:rounded-r-[2rem] border-y border-r border-slate-100 text-right space-x-2 group-hover:border-emerald-100"
                                >
                                    <Link
                                        :href="
                                            route(
                                                'inventories.edit',
                                                inventory.id,
                                            )
                                        "
                                        class="inline-flex items-center justify-center h-10 w-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-black hover:text-white transition-all shadow-sm"
                                    >
                                        <Edit3 :size="16" />
                                    </Link>
                                    <button
                                        @click="destroy(inventory.id)"
                                        class="inline-flex items-center justify-center h-10 w-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-rose-500 hover:text-white transition-all shadow-sm"
                                    >
                                        <Trash2 :size="16" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div
                        v-if="inventories.links.length > 3"
                        class="mt-12 flex justify-center items-center gap-2"
                    >
                        <template
                            v-for="(link, k) in inventories.links"
                            :key="k"
                        >
                            <div
                                v-if="link.url === null"
                                class="px-4 py-2 text-[10px] font-black text-slate-300 uppercase tracking-widest"
                                v-html="link.label"
                            />
                            <Link
                                v-else
                                :href="link.url"
                                class="px-4 py-2 text-[10px] font-black uppercase tracking-widest transition-all rounded-xl border border-transparent"
                                :class="{
                                    'bg-black text-emerald-500 shadow-xl border-slate-800':
                                        link.active,
                                    'text-slate-400 hover:text-black hover:bg-slate-100':
                                        !link.active,
                                }"
                                v-html="link.label"
                                preserve-state
                            />
                        </template>
                    </div>
                </div>

                <div
                    v-else
                    class="py-20 text-center bg-white rounded-[3rem] border border-dashed border-slate-200"
                    data-aos="zoom-in"
                >
                    <p
                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest"
                    >
                        No inventory records found.
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
