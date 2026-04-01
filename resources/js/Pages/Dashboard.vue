<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
import { ref, onMounted } from "vue";
import AOS from "aos";
import "aos/dist/aos.css";

// --- CHART.JS ---
import { Line } from "vue-chartjs";
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    LineElement,
    CategoryScale,
    LinearScale,
    PointElement,
    Filler,
} from "chart.js";

// --- ICONS ---
import {
    Activity,
    UserPlus,
    Users,
    AlertCircle,
    Calendar,
    ArrowUpRight,
    ArrowDownRight,
    MoreHorizontal,
    BarChart3,
    Plus,
    Package,
    Layers,
} from "lucide-vue-next";

// Register Chart.js
ChartJS.register(
    Title,
    Tooltip,
    Legend,
    LineElement,
    CategoryScale,
    LinearScale,
    PointElement,
    Filler,
);

const props = defineProps({
    stats: Array,
    recentStudents: Array,
    upcomingEvents: Array,
    chartData: Object,
    marketTrend: Object,
});

const iconMap = { Users, UserPlus, AlertCircle, Package, Layers };

// Updated chart colors to match Emerald-600 (#059669)
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: "#000",
            padding: 12,
            cornerRadius: 8,
            titleFont: { size: 12, weight: "900" },
        },
    },
    scales: {
        y: {
            grid: { color: "#f1f5f9" },
            border: { display: false },
            ticks: { color: "#94a3b8", font: { size: 10 } },
        },
        x: {
            grid: { display: false },
            border: { display: false },
            ticks: { color: "#94a3b8", font: { size: 10 } },
        },
    },
};

// Manually override chart dataset colors for Emerald theme
onMounted(() => {
    if (props.chartData.datasets && props.chartData.datasets[0]) {
        props.chartData.datasets[0].borderColor = "#059669";
        props.chartData.datasets[0].backgroundColor = "rgba(5, 150, 105, 0.1)";
    }
    AOS.init({ duration: 800, once: true });
});
</script>

<template>
    <Head title="Inventory Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between py-6">
                <div class="flex items-center gap-4">
                    <div class="bg-black p-3 rounded-2xl shadow-xl">
                        <Activity :size="20" class="text-emerald-500" />
                    </div>
                    <div>
                        <h2
                            class="text-2xl font-black tracking-tighter text-slate-900 uppercase"
                        >
                            Inventory Command
                        </h2>
                        <p
                            class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]"
                        >
                            Live System Analytics
                        </p>
                    </div>
                </div>

                <button
                    class="flex items-center gap-2 bg-emerald-600 text-white px-6 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-emerald-700 hover:scale-105 transition-all active:scale-95 shadow-xl shadow-emerald-900/20"
                >
                    <Plus :size="14" stroke-width="3" />
                    Add New Product
                </button>
            </div>
        </template>

        <div class="pb-20 bg-[#fafafa] min-h-screen">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div
                    class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-10"
                    data-aos="fade-up"
                >
                    <div
                        v-for="stat in stats"
                        :key="stat.name"
                        class="group bg-white border border-slate-200 p-6 rounded-[2.5rem] hover:border-emerald-600 transition-all duration-500"
                    >
                        <div class="flex justify-between items-start">
                            <div>
                                <p
                                    class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 group-hover:text-emerald-600 transition-colors"
                                >
                                    {{ stat.name }}
                                </p>
                                <p
                                    class="text-3xl font-black tracking-tighter text-slate-900 mt-1"
                                >
                                    {{ stat.value }}
                                </p>
                            </div>
                            <div
                                class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl group-hover:rotate-12 transition-transform"
                            >
                                <component
                                    :is="iconMap[stat.icon]"
                                    :size="20"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-8">
                        <div
                            class="bg-white border border-slate-200 rounded-[3rem] p-8 shadow-sm"
                            data-aos="fade-up"
                            data-aos-delay="100"
                        >
                            <div
                                class="flex items-center justify-between mb-10"
                            >
                                <div class="flex items-center gap-3">
                                    <BarChart3
                                        :size="16"
                                        class="text-emerald-600"
                                    />
                                    <h3
                                        class="font-black text-slate-900 uppercase text-[10px] tracking-[0.3em]"
                                    >
                                        Growth Metrics
                                    </h3>
                                </div>
                                <div
                                    class="bg-emerald-50 px-4 py-2 rounded-full flex items-center gap-2 border border-emerald-100"
                                >
                                    <ArrowUpRight
                                        :size="14"
                                        class="text-emerald-600"
                                    />
                                    <span
                                        class="text-[10px] font-black text-emerald-700"
                                    >
                                        {{ marketTrend.enrolleeGrowth }}% Growth
                                    </span>
                                </div>
                            </div>
                            <div class="h-72 w-full">
                                <Line
                                    :data="chartData"
                                    :options="chartOptions"
                                />
                            </div>
                        </div>

                        <div
                            class="bg-white border border-slate-200 rounded-[3rem] shadow-sm overflow-hidden"
                            data-aos="fade-up"
                        >
                            <div
                                class="border-b border-slate-100 p-8 flex justify-between items-center"
                            >
                                <h3
                                    class="font-black text-slate-900 uppercase text-[10px] tracking-[0.3em]"
                                >
                                    Latest Inventory
                                </h3>
                                <button
                                    class="h-10 w-10 rounded-full border border-slate-100 flex items-center justify-center text-slate-400 hover:bg-emerald-600 hover:text-white transition-all"
                                >
                                    <MoreHorizontal :size="18" />
                                </button>
                            </div>
                            <div class="px-4 pb-4">
                                <table class="w-full text-left">
                                    <tbody>
                                        <tr
                                            v-for="product in recentStudents"
                                            :key="product.id"
                                            class="group hover:bg-slate-50/80 transition-colors"
                                        >
                                            <td
                                                class="px-6 py-5 flex items-center gap-4"
                                            >
                                                <div
                                                    class="h-12 w-12 rounded-2xl bg-slate-100 text-slate-900 flex items-center justify-center font-black text-sm group-hover:bg-emerald-600 group-hover:text-white transition-all"
                                                >
                                                    {{ product.name.charAt(0) }}
                                                </div>
                                                <div>
                                                    <p
                                                        class="font-black text-slate-900 text-sm uppercase tracking-tight"
                                                    >
                                                        {{ product.name }}
                                                    </p>
                                                    <p
                                                        class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1"
                                                    >
                                                        SKU: {{ product.sku }} •
                                                        {{ product.supplier }}
                                                    </p>
                                                </div>
                                            </td>
                                            <td class="px-6 py-5 text-right">
                                                <span
                                                    class="text-[10px] font-black bg-slate-100 px-4 py-1.5 rounded-full text-slate-600 group-hover:bg-emerald-100 group-hover:text-emerald-700 transition-colors"
                                                >
                                                    ${{ product.price }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div
                            class="bg-black p-8 rounded-[3.5rem] text-white relative overflow-hidden shadow-2xl"
                            data-aos="fade-up"
                            data-aos-delay="200"
                        >
                            <div
                                class="absolute -top-10 -right-10 w-40 h-40 bg-emerald-600/20 rounded-full blur-3xl"
                            ></div>

                            <div class="relative z-10">
                                <div
                                    class="flex justify-between items-center mb-12"
                                >
                                    <div class="bg-emerald-600 p-3 rounded-2xl">
                                        <AlertCircle
                                            :size="24"
                                            class="text-white"
                                        />
                                    </div>
                                    <div class="text-right">
                                        <span
                                            class="text-[9px] font-black tracking-[0.3em] text-emerald-500 uppercase"
                                            >Urgent</span
                                        >
                                        <p
                                            class="text-xs font-bold text-slate-500 uppercase"
                                        >
                                            Stock Alerts
                                        </p>
                                    </div>
                                </div>

                                <div class="space-y-8">
                                    <div
                                        v-for="alert in upcomingEvents"
                                        :key="alert.id"
                                        class="flex items-start gap-5 group cursor-default"
                                    >
                                        <div class="flex flex-col items-center">
                                            <p
                                                class="text-[10px] font-black text-emerald-500 uppercase tracking-tighter"
                                            >
                                                {{ alert.month }}
                                            </p>
                                            <p
                                                class="text-2xl font-black leading-none group-hover:scale-110 transition-transform"
                                            >
                                                {{ alert.day }}
                                            </p>
                                        </div>
                                        <div
                                            class="h-10 w-px bg-white/10 mt-1"
                                        ></div>
                                        <div class="overflow-hidden">
                                            <p
                                                class="font-black text-sm uppercase tracking-tight group-hover:text-emerald-500 transition-colors truncate"
                                            >
                                                {{ alert.title }}
                                            </p>
                                            <p
                                                class="text-[9px] uppercase font-black text-slate-500 tracking-widest mt-1"
                                            >
                                                Action Required
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <button
                                    class="w-full mt-12 py-4 border border-white/10 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-emerald-600 hover:border-emerald-600 transition-all"
                                >
                                    View Low Stock Report
                                </button>
                            </div>
                        </div>

                        <div
                            class="bg-emerald-600 p-8 rounded-[3rem] text-white shadow-lg"
                        >
                            <p
                                class="text-[10px] font-black uppercase tracking-[0.3em] mb-2 opacity-60"
                            >
                                Total Global Assets
                            </p>
                            <div class="flex items-end gap-2">
                                <span
                                    class="text-5xl font-black tracking-tighter"
                                    >{{ marketTrend.total }}</span
                                >
                                <span
                                    class="text-xs font-black uppercase mb-2 opacity-40"
                                    >Unique SKUs</span
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
