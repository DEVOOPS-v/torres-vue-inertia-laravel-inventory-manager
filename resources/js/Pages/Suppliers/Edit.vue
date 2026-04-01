<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { Users } from "lucide-vue-next";
import { onMounted } from "vue";
import AOS from "aos";

const props = defineProps({
    supplier: Object,
});

onMounted(() => {
    AOS.init({ duration: 800, once: true });
});

const form = useForm({
    name: props.supplier.name,
    contact_person: props.supplier.contact_person,
    email: props.supplier.email,
    phone: props.supplier.phone,
    address: props.supplier.address,
});

const submit = () => {
    form.put(route("suppliers.update", props.supplier.id));
};
</script>

<template>
    <Head title="Edit Supplier" />

    <AuthenticatedLayout>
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
                            Edit Supplier Profile
                        </h2>
                        <p
                            class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]"
                        >
                            Update partner credentials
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
                                Company Name
                            </label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                                placeholder="e.g. Global Logistics Corp"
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
                                Contact Person
                            </label>
                            <input
                                v-model="form.contact_person"
                                type="text"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            />
                            <div
                                v-if="form.errors.contact_person"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.contact_person }}
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label
                                    class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                                >
                                    Direct Email
                                </label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                                />
                                <div
                                    v-if="form.errors.email"
                                    class="text-red-500 text-xs mt-1"
                                >
                                    {{ form.errors.email }}
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                                >
                                    Phone Number
                                </label>
                                <input
                                    v-model="form.phone"
                                    type="text"
                                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                                />
                                <div
                                    v-if="form.errors.phone"
                                    class="text-red-500 text-xs mt-1"
                                >
                                    {{ form.errors.phone }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-8">
                            <label
                                class="block text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-2"
                            >
                                Physical Address
                            </label>
                            <textarea
                                v-model="form.address"
                                rows="3"
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all"
                            ></textarea>
                            <div
                                v-if="form.errors.address"
                                class="text-red-500 text-xs mt-1"
                            >
                                {{ form.errors.address }}
                            </div>
                        </div>

                        <div
                            class="flex items-center justify-end gap-4 border-t border-slate-100 pt-8"
                        >
                            <Link
                                :href="route('suppliers.index')"
                                class="px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-wider text-slate-500 hover:text-black transition-all"
                            >
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="bg-black text-white px-8 py-3 rounded-xl text-[10px] font-black uppercase tracking-wider hover:bg-emerald-600 transition-all shadow-sm disabled:opacity-50"
                            >
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
