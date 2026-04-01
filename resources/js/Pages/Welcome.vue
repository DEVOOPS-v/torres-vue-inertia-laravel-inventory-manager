<script setup>
import { Head, Link } from "@inertiajs/vue3";
import { onMounted, ref } from "vue"; // Added ref
import axios from "axios"; // Added axios
import AOS from "aos";
import "aos/dist/aos.css";

defineProps({
    canLogin: { type: Boolean },
    canRegister: { type: Boolean },
    laravelVersion: { type: String, required: true },
    phpVersion: { type: String, required: true },
    developer: { type: Object }, // Catch developer prop
});

const products = ref([]);
const loading = ref(true);

const fetchProducts = async () => {
    try {
        const response = await axios.get(route("public.products"));
        products.value = response.data.payload.data;
    } catch (error) {
        console.error("API Error:", error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchProducts(); // Fetch API data
    AOS.init({
        duration: 1000,
        once: true,
        easing: "ease-in-out",
    });
});
</script>

<template>
    <Head title="Welcome - Manager" />

    <div
        class="min-h-screen bg-white text-slate-900 selection:bg-emerald-100 overflow-x-hidden"
    >
        <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
            <div
                class="absolute top-[-10%] left-[-10%] w-[60%] h-[60%] bg-emerald-50 blur-[130px] rounded-full opacity-50"
            ></div>
        </div>

        <nav
            class="relative z-10 mx-auto flex max-w-7xl items-center justify-between px-6 py-8"
            data-aos="fade-down"
        >
            <div class="flex items-center gap-2">
                <div
                    class="size-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold shadow-lg shadow-emerald-600/20"
                >
                    M
                </div>
                <span class="text-xl font-semibold tracking-tight uppercase"
                    >Manager</span
                >
            </div>

            <div v-if="canLogin" class="flex gap-4">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="text-sm font-medium hover:text-emerald-600 transition"
                    >Dashboard</Link
                >
                <template v-else>
                    <Link
                        :href="route('login')"
                        class="text-sm font-medium hover:text-emerald-600 transition"
                        >Log in</Link
                    >
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="rounded-full bg-slate-900 px-5 py-2 text-sm font-medium text-white transition hover:bg-emerald-600 shadow-md"
                    >
                        Get Started
                    </Link>
                </template>
            </div>
        </nav>

        <main class="relative z-10 mx-auto max-w-7xl px-6 pt-16 lg:pt-32">
            <div class="max-w-3xl" data-aos="fade-up">
                <h1
                    class="text-5xl font-bold tracking-tight sm:text-7xl text-slate-900"
                >
                    Inventory management
                    <span class="text-emerald-600 block sm:inline"
                        >reimagined.</span
                    >
                </h1>
                <p
                    class="mt-8 text-lg leading-8 text-slate-500"
                    data-aos="fade-up"
                    data-aos-delay="100"
                >
                    A streamlined experience for the modern warehouse. Track
                    stock, manage suppliers, and generate beautiful reports in
                    one unified interface.
                </p>
            </div>

            <div class="mt-20 grid gap-6 md:grid-cols-3 lg:gap-8 pb-10">
                <div
                    data-aos="fade-up"
                    data-aos-delay="200"
                    class="group relative col-span-1 md:col-span-2 overflow-hidden rounded-3xl bg-white p-8 border border-slate-100 transition-all hover:shadow-2xl hover:border-emerald-100"
                >
                    <div class="flex h-full flex-col justify-between">
                        <div>
                            <div
                                class="inline-flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="size-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                    />
                                </svg>
                            </div>
                            <h2 class="mt-6 text-2xl font-semibold">
                                Live Inventory Tracking
                            </h2>
                            <p class="mt-2 text-slate-500">
                                Monitor stock levels across multiple locations
                                in real-time with automated low-stock alerts.
                            </p>
                        </div>

                        <div class="mt-12 perspective-1000">
                            <div
                                class="relative transform transition-all duration-700 ease-out group-hover:rotate-x-12 group-hover:-translate-y-4 group-hover:scale-105"
                            >
                                <div
                                    class="overflow-hidden rounded-xl border border-slate-100 bg-white shadow-2xl"
                                >
                                    <div
                                        class="flex items-center gap-2 border-b border-slate-50 px-4 py-3"
                                    >
                                        <div class="flex gap-1.5">
                                            <div
                                                class="size-2 rounded-full bg-red-400"
                                            ></div>
                                            <div
                                                class="size-2 rounded-full bg-amber-400"
                                            ></div>
                                            <div
                                                class="size-2 rounded-full bg-emerald-400"
                                            ></div>
                                        </div>
                                    </div>
                                    <div
                                        class="h-48 w-full bg-gradient-to-br from-emerald-50/50 to-slate-50 p-6"
                                    >
                                        <div class="flex flex-col gap-4">
                                            <div
                                                class="h-4 w-3/4 rounded-full bg-emerald-100"
                                            ></div>
                                            <div class="grid grid-cols-3 gap-3">
                                                <div
                                                    class="h-20 rounded-lg bg-white shadow-sm border border-slate-100"
                                                ></div>
                                                <div
                                                    class="h-20 rounded-lg bg-white shadow-sm border border-slate-100"
                                                ></div>
                                                <div
                                                    class="h-20 rounded-lg bg-white shadow-sm border border-slate-100"
                                                ></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    data-aos="fade-up"
                    data-aos-delay="300"
                    class="rounded-3xl bg-emerald-600 p-8 text-white transition-all hover:bg-emerald-700 hover:scale-[1.02] shadow-xl shadow-emerald-600/20"
                >
                    <div class="flex h-full flex-col justify-between">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="size-8"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                            />
                        </svg>
                        <div>
                            <h2 class="text-2xl font-semibold">
                                Smart Insights
                            </h2>
                            <p class="mt-2 text-emerald-100/80">
                                Predictive analytics to help you understand
                                buying patterns.
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    data-aos="fade-up"
                    data-aos-delay="400"
                    class="rounded-3xl bg-white p-8 border border-slate-100 transition-all hover:shadow-lg hover:border-emerald-100"
                >
                    <h2 class="text-xl font-semibold">Vendor Portal</h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Connect directly with suppliers to automate reordering.
                    </p>
                </div>

                <div
                    data-aos="fade-up"
                    data-aos-delay="500"
                    class="rounded-3xl bg-white p-8 border border-slate-100 transition-all hover:shadow-lg hover:border-emerald-100"
                >
                    <h2 class="text-xl font-semibold">Multi-User</h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Role-based permissions for your entire warehouse team.
                    </p>
                </div>
            </div>

            <div
                v-if="products.length > 0"
                class="mt-12 pb-24"
                data-aos="fade-up"
            >
                <div class="flex items-center gap-4 mb-8">
                    <h2
                        class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400"
                    >
                        Public Catalog Showcase
                    </h2>
                    <div class="h-px flex-1 bg-slate-100"></div>
                </div>
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"
                >
                    <div
                        v-for="product in products"
                        :key="product.identity.sku"
                        class="bg-white p-6 rounded-[2rem] border border-slate-100 hover:shadow-xl transition-all group"
                    >
                        <div
                            class="size-12 rounded-2xl bg-slate-50 flex items-center justify-center mb-4 group-hover:bg-emerald-50 transition-colors"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="size-6 text-slate-300 group-hover:text-emerald-500"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                                />
                            </svg>
                        </div>
                        <h3
                            class="font-bold text-sm uppercase tracking-tight line-clamp-1"
                        >
                            {{ product.identity.name }}
                        </h3>
                        <p
                            class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1"
                        >
                            {{ product.brand }}
                        </p>
                        <div class="mt-6 flex items-center justify-between">
                            <span class="font-black text-lg"
                                >${{ product.pricing.amount }}</span
                            >
                            <span
                                :class="
                                    product.availability.in_stock
                                        ? 'text-emerald-600 bg-emerald-50'
                                        : 'text-rose-500 bg-rose-50'
                                "
                                class="text-[8px] font-black px-2 py-1 rounded-md uppercase"
                            >
                                {{
                                    product.availability.in_stock
                                        ? "In Stock"
                                        : "Out"
                                }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer
            class="border-t border-slate-100 py-10 text-center text-xs text-slate-400"
        >
            {{ developer?.system || "Manager System" }} • Laravel v{{
                laravelVersion
            }}
            (PHP v{{ phpVersion }})
        </footer>
    </div>
</template>

<style scoped>
.perspective-1000 {
    perspective: 1000px;
}
</style>
