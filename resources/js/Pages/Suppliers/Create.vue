<template>
    <Head title="Add New Supplier" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between py-8">
                <div class="flex items-center gap-5">
                    <div
                        class="bg-black p-4 rounded-[1.5rem] shadow-2xl shadow-emerald-500/10"
                    >
                        <UserPlus :size="24" class="text-emerald-500" />
                    </div>
                    <div>
                        <h2
                            class="text-3xl font-black tracking-tighter text-slate-900 uppercase"
                        >
                            Register Partner
                        </h2>
                        <p
                            class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]"
                        >
                            Add New Connection to Network
                        </p>
                    </div>
                </div>

                <Link
                    :href="route('suppliers.index')"
                    class="flex items-center gap-2 text-slate-400 hover:text-black text-[10px] font-black uppercase tracking-widest transition-all"
                >
                    <ArrowLeft :size="14" stroke-width="3" />
                    Back to Directory
                </Link>
            </div>
        </template>

        <div class="pb-20 bg-[#fafafa] min-h-screen">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <div
                    class="bg-white border border-slate-200 rounded-[3rem] shadow-sm overflow-hidden"
                    data-aos="fade-up"
                >
                    <div class="p-12">
                        <form @submit.prevent="submit" class="space-y-8">
                            <div class="group">
                                <label
                                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-focus-within:text-emerald-500 transition-colors"
                                >
                                    Entity Name
                                </label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    placeholder="LEGAL BUSINESS NAME"
                                    class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6 text-sm font-bold text-slate-900 uppercase placeholder:text-slate-300 focus:ring-4 focus:ring-emerald-500/5 transition-all"
                                />
                                <p
                                    v-if="form.errors.name"
                                    class="text-rose-500 text-[10px] font-black uppercase mt-2 tracking-tight"
                                >
                                    {{ form.errors.name }}
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="group">
                                    <label
                                        class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-focus-within:text-emerald-500 transition-colors"
                                    >
                                        Primary Liaison
                                    </label>
                                    <input
                                        v-model="form.contact_person"
                                        type="text"
                                        placeholder="FULL NAME"
                                        class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6 text-sm font-bold text-slate-900 uppercase placeholder:text-slate-300 focus:ring-4 focus:ring-emerald-500/5 transition-all"
                                    />
                                    <p
                                        v-if="form.errors.contact_person"
                                        class="text-rose-500 text-[10px] font-black uppercase mt-2 tracking-tight"
                                    >
                                        {{ form.errors.contact_person }}
                                    </p>
                                </div>

                                <div class="group">
                                    <label
                                        class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-focus-within:text-emerald-500 transition-colors"
                                    >
                                        Contact Number
                                    </label>
                                    <input
                                        v-model="form.phone"
                                        type="text"
                                        placeholder="+63 000 000 0000"
                                        class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6 text-sm font-bold text-slate-900 uppercase placeholder:text-slate-300 focus:ring-4 focus:ring-emerald-500/5 transition-all"
                                    />
                                    <p
                                        v-if="form.errors.phone"
                                        class="text-rose-500 text-[10px] font-black uppercase mt-2 tracking-tight"
                                    >
                                        {{ form.errors.phone }}
                                    </p>
                                </div>
                            </div>

                            <div class="group">
                                <label
                                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-focus-within:text-emerald-500 transition-colors"
                                >
                                    Electronic Mail
                                </label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    placeholder="PARTNER@EXAMPLE.COM"
                                    class="w-full bg-slate-50 border-none rounded-2xl py-4 px-6 text-sm font-bold text-slate-900 placeholder:text-slate-300 focus:ring-4 focus:ring-emerald-500/5 transition-all"
                                />
                                <p
                                    v-if="form.errors.email"
                                    class="text-rose-500 text-[10px] font-black uppercase mt-2 tracking-tight"
                                >
                                    {{ form.errors.email }}
                                </p>
                            </div>

                            <div class="group">
                                <label
                                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-focus-within:text-emerald-500 transition-colors"
                                >
                                    Physical Headquarters
                                </label>
                                <textarea
                                    v-model="form.address"
                                    rows="3"
                                    placeholder="STREET, CITY, PROVINCE, ZIP"
                                    class="w-full bg-slate-50 border-none rounded-3xl py-4 px-6 text-sm font-bold text-slate-900 placeholder:text-slate-300 focus:ring-4 focus:ring-emerald-500/5 transition-all"
                                ></textarea>
                                <p
                                    v-if="form.errors.address"
                                    class="text-rose-500 text-[10px] font-black uppercase mt-2 tracking-tight"
                                >
                                    {{ form.errors.address }}
                                </p>
                            </div>

                            <div class="pt-6 flex items-center gap-4">
                                <button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="flex-1 bg-black text-emerald-500 py-5 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:scale-[1.02] active:scale-[0.98] transition-all shadow-xl shadow-black/10 disabled:opacity-50"
                                >
                                    Confirm Registration
                                </button>
                                <Link
                                    :href="route('suppliers.index')"
                                    class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-rose-500 transition-colors"
                                >
                                    Discard
                                </Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { UserPlus, ArrowLeft, CheckCircle } from "lucide-vue-next";
import { onMounted } from "vue";
import AOS from "aos";

const form = useForm({
    name: "",
    contact_person: "",
    email: "",
    phone: "",
    address: "",
});

onMounted(() => {
    AOS.init({ duration: 800, once: true });
});

const submit = () => {
    form.post(route("suppliers.store"), {
        onSuccess: () => {
            // Optional: Add a custom toast notification here
        },
    });
};
</script>
