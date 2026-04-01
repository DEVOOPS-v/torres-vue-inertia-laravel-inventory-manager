<script setup>
import { ref } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import {
    ChevronRight,
    Menu,
    X,
    Bell,
    User,
    LogOut,
    Search,
    LayoutDashboard,
    Truck,
    Package,
    Warehouse,
    Settings,
    ChevronDown,
} from "lucide-vue-next";

const isCollapsed = ref(false);
const showingMobileMenu = ref(false);
const showingUserMenu = ref(false);

const page = usePage();
const user = page.props.auth.user;
</script>

<template>
    <div
        class="flex min-h-screen bg-[#FBFBFB] font-sans text-slate-900 selection:bg-emerald-100 selection:text-emerald-900"
    >
        <!-- Desktop Sidebar -->
        <aside
            :class="[isCollapsed ? 'w-20' : 'w-72']"
            class="fixed inset-y-0 left-0 z-50 hidden flex-col border-r border-slate-100 bg-white transition-all duration-500 ease-[cubic-bezier(0.4,0,0.2,1)] sm:flex"
        >
            <button
                @click="isCollapsed = !isCollapsed"
                class="absolute -right-3 top-12 flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 text-white transition-all hover:scale-110 shadow-lg shadow-emerald-600/20 z-50 border-4 border-white"
                :class="{ 'rotate-180': isCollapsed }"
            >
                <ChevronRight :size="12" stroke-width="3" />
            </button>

            <div
                :class="[isCollapsed ? 'justify-center px-0' : 'px-7']"
                class="flex items-center gap-4 py-10 overflow-hidden transition-all"
            >
                <div
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 shadow-lg shadow-emerald-600/10 transition-transform hover:rotate-3"
                >
                    <span class="text-xl font-black text-white">M.</span>
                </div>
                <div v-if="!isCollapsed" class="whitespace-nowrap">
                    <p
                        class="text-2xl font-black tracking-tighter text-slate-900 leading-none"
                    >
                        Manager<span class="text-emerald-600">.</span>
                    </p>
                    <p
                        class="text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 mt-1"
                    >
                        Systems v1.0
                    </p>
                </div>
            </div>

            <div class="px-4 mb-8">
                <div
                    :class="[
                        isCollapsed
                            ? 'justify-center bg-transparent border-none'
                            : 'bg-slate-50 px-4 border-slate-100',
                    ]"
                    class="flex items-center gap-3 rounded-2xl py-3 border transition-all"
                >
                    <Search :size="18" class="text-slate-400 shrink-0" />
                    <input
                        v-if="!isCollapsed"
                        type="text"
                        placeholder="SEARCH SYSTEM..."
                        class="w-full bg-transparent border-none p-0 text-[10px] font-bold tracking-widest focus:ring-0 placeholder:text-slate-300 uppercase"
                    />
                </div>
            </div>

            <nav class="flex-1 space-y-1.5 px-3">
                <p
                    v-if="!isCollapsed"
                    class="px-4 mb-3 text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em]"
                >
                    Operations
                </p>

                <Link
                    :href="route('dashboard')"
                    :class="[
                        route().current('dashboard')
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900',
                    ]"
                    class="group flex items-center h-12 rounded-2xl transition-all duration-200 px-4"
                >
                    <LayoutDashboard
                        :size="20"
                        :class="
                            route().current('dashboard')
                                ? 'text-emerald-600'
                                : 'text-slate-400 group-hover:text-slate-600'
                        "
                    />
                    <span
                        v-if="!isCollapsed"
                        class="ml-4 text-xs font-bold uppercase tracking-widest"
                        >Dashboard</span
                    >
                </Link>

                <Link
                    :href="route('suppliers.index')"
                    :class="[
                        route().current('suppliers.*')
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900',
                    ]"
                    class="group flex items-center h-12 rounded-2xl transition-all duration-200 px-4"
                >
                    <Truck
                        :size="20"
                        :class="
                            route().current('suppliers.*')
                                ? 'text-emerald-600'
                                : 'text-slate-400 group-hover:text-slate-600'
                        "
                    />
                    <span
                        v-if="!isCollapsed"
                        class="ml-4 text-xs font-bold uppercase tracking-widest"
                        >Suppliers</span
                    >
                </Link>

                <Link
                    :href="route('products.index')"
                    :class="[
                        route().current('products.*')
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900',
                    ]"
                    class="group flex items-center h-12 rounded-2xl transition-all duration-200 px-4"
                >
                    <Package
                        :size="20"
                        :class="
                            route().current('products.*')
                                ? 'text-emerald-600'
                                : 'text-slate-400 group-hover:text-slate-600'
                        "
                    />
                    <span
                        v-if="!isCollapsed"
                        class="ml-4 text-xs font-bold uppercase tracking-widest"
                        >Products</span
                    >
                </Link>

                <Link
                    :href="route('inventories.index')"
                    :class="[
                        route().current('inventories.*')
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'text-slate-500 hover:bg-slate-50 hover:text-slate-900',
                    ]"
                    class="group flex items-center h-12 rounded-2xl transition-all duration-200 px-4"
                >
                    <Warehouse
                        :size="20"
                        :class="
                            route().current('inventories.*')
                                ? 'text-emerald-600'
                                : 'text-slate-400 group-hover:text-slate-600'
                        "
                    />
                    <span
                        v-if="!isCollapsed"
                        class="ml-4 text-xs font-bold uppercase tracking-widest"
                        >Stock Logs</span
                    >
                </Link>
            </nav>

            <div :class="[isCollapsed ? 'px-2' : 'p-4']" class="mt-auto pb-6">
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="flex w-full items-center h-12 rounded-2xl font-bold text-[10px] uppercase tracking-widest text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition-all px-4"
                >
                    <LogOut :size="18" />
                    <span v-if="!isCollapsed" class="ml-3">Sign Out</span>
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <div
            class="flex flex-1 flex-col transition-all duration-500"
            :class="[isCollapsed ? 'sm:ml-20' : 'sm:ml-72']"
        >
            <!-- Top Bar -->
            <header
                class="sticky top-0 z-40 flex h-20 items-center justify-between border-b border-slate-100 bg-white/80 backdrop-blur-md px-6 sm:px-10"
            >
                <div class="flex items-center gap-4">
                    <button
                        @click="showingMobileMenu = !showingMobileMenu"
                        class="h-10 w-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-500 sm:hidden"
                    >
                        <Menu v-if="!showingMobileMenu" :size="20" />
                        <X v-else :size="20" />
                    </button>

                    <div class="hidden sm:flex items-center gap-2">
                        <div
                            class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"
                        ></div>
                        <h1
                            class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]"
                        >
                            MANAGER // {{ route().current() }}
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <!-- Notifications (placeholder) -->
                    <button
                        class="relative h-10 w-10 flex items-center justify-center rounded-xl border border-slate-100 text-slate-400 hover:bg-slate-50 transition-all"
                    >
                        <Bell :size="18" />
                        <span
                            class="absolute top-2.5 right-2.5 h-1.5 w-1.5 rounded-full bg-rose-500 border-2 border-white"
                        ></span>
                    </button>

                    <!-- User Menu with Dropdown -->
                    <div class="relative">
                        <button
                            @click="showingUserMenu = !showingUserMenu"
                            class="flex items-center gap-4 pl-6 border-l border-slate-100"
                        >
                            <div class="text-right hidden md:block">
                                <p
                                    class="text-sm font-black text-slate-900 uppercase tracking-tighter"
                                >
                                    {{ user.name }}
                                </p>
                                <p
                                    class="text-[9px] font-black text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded mt-1 inline-block uppercase tracking-widest"
                                >
                                    Authorized
                                </p>
                            </div>
                            <div
                                class="h-11 w-11 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 shadow-sm"
                            >
                                <User :size="20" />
                            </div>
                            <ChevronDown :size="14" class="text-slate-400" />
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            v-if="showingUserMenu"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-50"
                        >
                            <Link
                                :href="route('profile.edit')"
                                class="flex items-center gap-3 px-4 py-3 text-[10px] font-black uppercase tracking-wider text-slate-600 hover:bg-slate-50 transition-all"
                                @click="showingUserMenu = false"
                            >
                                <Settings :size="14" />
                                Profile Settings
                            </Link>
                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                                class="flex w-full items-center gap-3 px-4 py-3 text-[10px] font-black uppercase tracking-wider text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition-all"
                                @click="showingUserMenu = false"
                            >
                                <LogOut :size="14" />
                                Sign Out
                            </Link>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Optional Header Slot -->
            <header
                v-if="$slots.header"
                class="bg-white border-b border-slate-50"
            >
                <div class="mx-auto max-w-7xl px-6 py-10 sm:px-10">
                    <slot name="header" />
                </div>
            </header>

            <!-- Main Content -->
            <main class="p-6 sm:p-10 min-w-0 overflow-hidden">
                <slot />
            </main>
        </div>

        <!-- Mobile Sidebar (overlay) -->
        <div
            v-if="showingMobileMenu"
            class="fixed inset-0 z-50 sm:hidden"
            @click="showingMobileMenu = false"
        >
            <div
                class="absolute inset-0 bg-black/30 backdrop-blur-sm"
                @click="showingMobileMenu = false"
            ></div>
            <aside
                class="absolute left-0 top-0 h-full w-72 bg-white shadow-2xl overflow-y-auto"
                @click.stop
            >
                <div
                    class="flex items-center justify-between p-6 border-b border-slate-100"
                >
                    <div class="flex items-center gap-3">
                        <div
                            class="h-10 w-10 rounded-xl bg-emerald-600 flex items-center justify-center"
                        >
                            <span class="text-lg font-black text-white"
                                >M.</span
                            >
                        </div>
                        <span
                            class="text-xl font-black tracking-tighter text-slate-900"
                            >Manager<span class="text-emerald-600"
                                >.</span
                            ></span
                        >
                    </div>
                    <button
                        @click="showingMobileMenu = false"
                        class="h-8 w-8 rounded-full bg-slate-50 flex items-center justify-center"
                    >
                        <X :size="16" class="text-slate-500" />
                    </button>
                </div>

                <nav class="p-4 space-y-2">
                    <Link
                        :href="route('dashboard')"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold uppercase tracking-wider"
                        :class="
                            route().current('dashboard')
                                ? 'bg-emerald-50 text-emerald-700'
                                : 'text-slate-600 hover:bg-slate-50'
                        "
                        @click="showingMobileMenu = false"
                    >
                        <LayoutDashboard :size="18" />
                        Dashboard
                    </Link>
                    <Link
                        :href="route('suppliers.index')"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold uppercase tracking-wider"
                        :class="
                            route().current('suppliers.*')
                                ? 'bg-emerald-50 text-emerald-700'
                                : 'text-slate-600 hover:bg-slate-50'
                        "
                        @click="showingMobileMenu = false"
                    >
                        <Truck :size="18" />
                        Suppliers
                    </Link>
                    <Link
                        :href="route('products.index')"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold uppercase tracking-wider"
                        :class="
                            route().current('products.*')
                                ? 'bg-emerald-50 text-emerald-700'
                                : 'text-slate-600 hover:bg-slate-50'
                        "
                        @click="showingMobileMenu = false"
                    >
                        <Package :size="18" />
                        Products
                    </Link>
                    <Link
                        :href="route('inventories.index')"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold uppercase tracking-wider"
                        :class="
                            route().current('inventories.*')
                                ? 'bg-emerald-50 text-emerald-700'
                                : 'text-slate-600 hover:bg-slate-50'
                        "
                        @click="showingMobileMenu = false"
                    >
                        <Warehouse :size="18" />
                        Stock Logs
                    </Link>
                </nav>

                <div
                    class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-100"
                >
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold uppercase tracking-wider text-slate-500 hover:bg-rose-50 hover:text-rose-600 w-full"
                        @click="showingMobileMenu = false"
                    >
                        <LogOut :size="18" />
                        Sign Out
                    </Link>
                </div>
            </aside>
        </div>
    </div>
</template>
