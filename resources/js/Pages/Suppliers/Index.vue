<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";
import {
    Users,
    Plus,
    Edit3,
    Trash2,
    Search,
    CheckCircle2,
    X,
} from "lucide-vue-next";
import { onMounted, ref, watch, onUnmounted } from "vue";
import debounce from "lodash/debounce";
import AOS from "aos";

const props = defineProps({
    suppliers: Object,
    filters: Object,
});

const page = usePage();
const showFlash = ref(false);
const flashMessage = ref("");

/**
 * FLASH NOTIFICATION LOGIC
 * We use the router.on('finish') listener. This is more reliable than
 * watching props because it catches the flash data immediately
 * after the Inertia request completes.
 */
const removeFinishListener = router.on("finish", () => {
    const success = page.props.flash.success;
    if (success) {
        flashMessage.value = success;
        showFlash.value = true;

        // Auto-hide after 4 seconds
        setTimeout(() => {
            showFlash.value = false;
        }, 4000);
    }
});

// Cleanup the listener when component is destroyed to prevent memory leaks
onUnmounted(() => {
    removeFinishListener();
});

const search = ref(props.filters.search || "");

onMounted(() => {
    AOS.init({ duration: 800, once: true });
});

// Search functionality
watch(
    search,
    debounce((value) => {
        router.get(
            route("suppliers.index"),
            { search: value },
            { preserveState: true, replace: true },
        );
    }, 300),
);

// Delete functionality
const destroy = (id) => {
    if (confirm("Terminate this supplier connection?")) {
        router.delete(route("suppliers.destroy", id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="Supplier Management" />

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
                        <Users :size="24" class="text-emerald-500" />
                    </div>
                    <div>
                        <h2
                            class="text-3xl font-black tracking-tighter text-slate-900 uppercase"
                        >
                            Supplier Network
                        </h2>
                        <p
                            class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]"
                        >
                            Partner & Vendor Directory
                        </p>
                    </div>
                </div>

                <Link
                    :href="route('suppliers.create')"
                    class="flex items-center gap-3 bg-black text-white px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.15em] hover:bg-emerald-600 hover:scale-105 transition-all active:scale-95 shadow-xl shadow-black/10"
                >
                    <Plus
                        :size="16"
                        stroke-width="3"
                        class="text-emerald-500"
                    />
                    Add Supplier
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
                        placeholder="SEARCH VENDORS..."
                        class="w-full bg-white border-slate-200 border rounded-3xl py-5 pl-16 text-[11px] font-black tracking-widest uppercase focus:ring-4 focus:ring-emerald-500/5 focus:border-emerald-500 transition-all shadow-sm"
                    />
                </div>

                <div v-if="suppliers.data.length > 0" data-aos="fade-up">
                    <table
                        class="min-w-full text-left border-separate border-spacing-y-3"
                    >
                        <thead>
                            <tr
                                class="text-[10px] font-black text-slate-400 uppercase tracking-[0.25em]"
                            >
                                <th class="px-8 py-4">Name</th>
                                <th class="px-8 py-4">Contact</th>
                                <th class="px-8 py-4">Direct Email</th>
                                <th class="px-8 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="supplier in suppliers.data"
                                :key="supplier.id"
                                class="group bg-white hover:shadow-xl hover:shadow-black/5 hover:-translate-y-0.5 transition-all duration-300"
                            >
                                <td
                                    class="px-8 py-6 first:rounded-l-[2rem] border-y border-l border-slate-100 group-hover:border-emerald-100"
                                >
                                    <p
                                        class="font-black text-slate-900 text-sm uppercase tracking-tight"
                                    >
                                        {{ supplier.name }}
                                    </p>
                                    <p
                                        class="text-[9px] font-bold text-slate-400 mt-0.5 truncate max-w-[200px]"
                                    >
                                        {{ supplier.address }}
                                    </p>
                                </td>
                                <td
                                    class="px-8 py-6 border-y border-slate-100 group-hover:border-emerald-100 text-xs font-bold text-slate-600 uppercase"
                                >
                                    {{ supplier.contact_person }}
                                </td>
                                <td
                                    class="px-8 py-6 border-y border-slate-100 group-hover:border-emerald-100 text-xs text-slate-500 font-medium"
                                >
                                    {{ supplier.email }}
                                </td>
                                <td
                                    class="px-8 py-6 last:rounded-r-[2rem] border-y border-r border-slate-100 text-right space-x-2 group-hover:border-emerald-100"
                                >
                                    <Link
                                        :href="
                                            route('suppliers.edit', supplier.id)
                                        "
                                        class="inline-flex items-center justify-center h-10 w-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-black hover:text-white transition-all shadow-sm"
                                    >
                                        <Edit3 :size="16" />
                                    </Link>
                                    <button
                                        @click="destroy(supplier.id)"
                                        class="inline-flex items-center justify-center h-10 w-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-rose-500 hover:text-white transition-all shadow-sm"
                                    >
                                        <Trash2 :size="16" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div
                        v-if="suppliers.links.length > 3"
                        class="mt-12 flex justify-center items-center gap-2"
                    >
                        <template v-for="(link, k) in suppliers.links" :key="k">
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
                        No active suppliers found in the network.
                    </p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
