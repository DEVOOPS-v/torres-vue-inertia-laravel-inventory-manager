<script setup>
import { ref, onMounted, onUnmounted } from "vue";
import { Link, Head } from "@inertiajs/vue3";

const isScrolled = ref(false);

const handleScroll = () => {
    isScrolled.value = window.scrollY > 50;
};

onMounted(() => {
    window.addEventListener("scroll", handleScroll);
});

onUnmounted(() => {
    window.removeEventListener("scroll", handleScroll);
});
</script>

<template>
    <div
        class="min-h-screen flex flex-col bg-white selection:bg-emerald-100 selection:text-emerald-900"
    >
        <header
            :class="[
                'fixed top-0 left-0 right-0 z-[70] transition-all duration-500 ease-in-out',
                isScrolled
                    ? 'bg-white/80 backdrop-blur-md shadow-sm py-4 border-b border-slate-50'
                    : 'bg-transparent py-8',
            ]"
        >
            <div
                class="max-w-7xl mx-auto w-full px-6 lg:px-10 flex items-center justify-between"
            >
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('welcome')"
                        class="flex items-center gap-3 group"
                    >
                        <div
                            class="size-10 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold shadow-lg shadow-emerald-600/20 group-hover:scale-105 transition-transform"
                        >
                            M
                        </div>
                        <span
                            class="font-black text-xl tracking-tighter text-slate-900 uppercase"
                            >Manager.</span
                        >
                    </Link>
                </div>
            </div>
        </header>

        <main
            class="flex-grow flex items-center justify-center pt-[60px] pb-20 relative"
        >
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div
                    class="absolute top-[20%] left-[10%] h-[30%] w-[30%] rounded-full bg-emerald-500/5 blur-[100px]"
                ></div>
                <div
                    class="absolute bottom-[20%] right-[10%] h-[30%] w-[30%] rounded-full bg-slate-100/50 blur-[100px]"
                ></div>
            </div>

            <div class="w-full sm:max-w-md px-6 relative z-10">
                <slot />
            </div>
        </main>

        <footer class="w-full bg-white border-t border-slate-100 pt-20 pb-10">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex flex-col md:flex-row justify-between gap-10">
                    <div class="max-w-xs space-y-4">
                        <div
                            class="text-2xl font-black tracking-tighter text-slate-900"
                        >
                            MANAGER<span class="text-emerald-600">.</span>
                        </div>
                        <p
                            class="text-[10px] uppercase font-bold tracking-[0.25em] text-slate-400 leading-relaxed"
                        >
                            Streamlined inventory and systems integration for
                            modern teams.
                        </p>
                    </div>
                </div>
                <div
                    class="mt-16 pt-8 border-t border-slate-50 flex flex-col md:flex-row justify-between items-center gap-4"
                >
                    <div
                        class="text-[9px] text-slate-400 font-bold uppercase tracking-[0.3em]"
                    >
                        © 2026 Manager Systems • Philippines
                    </div>
                    <div class="flex items-center gap-2">
                        <span
                            class="size-1.5 rounded-full bg-emerald-500 animate-pulse"
                        ></span>
                        <span
                            class="text-[9px] text-slate-400 font-bold uppercase tracking-widest"
                            >Global Operations Live</span
                        >
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
