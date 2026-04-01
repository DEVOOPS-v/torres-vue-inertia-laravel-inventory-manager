<script setup>
import Checkbox from "@/Components/Checkbox.vue";
import GuestLayout from "@/Layouts/GuestLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { onMounted } from "vue";
import AOS from "aos";
import "aos/dist/aos.css";

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

const form = useForm({
    email: "",
    password: "",
    remember: false,
});

onMounted(() => {
    AOS.init({
        duration: 800,
        once: true,
    });
});

const submit = () => {
    form.post(route("login"), {
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
            <div
                class="absolute top-[-10%] left-[-10%] w-[60%] h-[60%] bg-emerald-100/40 blur-[130px] rounded-full animate-float-slow"
            ></div>
            <div
                class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-slate-100/60 blur-[130px] rounded-full animate-float-delayed"
            ></div>
        </div>

        <div
            class="relative z-10 w-full max-w-md px-6 py-12"
            data-aos="fade-up"
        >
            <div class="flex flex-col items-center mb-12">
                <div
                    class="h-1 w-12 bg-emerald-600 mb-6 shadow-[0_4px_10px_rgba(5,150,105,0.2)]"
                ></div>
                <h1
                    class="text-4xl font-black tracking-tighter text-center text-slate-900"
                >
                    Welcome Back.
                </h1>
                <p
                    class="mt-3 text-slate-400 text-[10px] tracking-[0.3em] uppercase font-bold"
                >
                    Access your secure vault
                </p>
            </div>

            <div
                v-if="status"
                class="mb-6 text-sm font-medium text-emerald-600 text-center italic animate-pulse"
            >
                {{ status }}
            </div>

            <form @submit.prevent="submit" class="space-y-7">
                <div class="group">
                    <InputLabel
                        for="email"
                        value="Username / Email"
                        class="text-slate-400 group-focus-within:text-emerald-600 uppercase text-[9px] font-bold tracking-[0.3em] ml-1 mb-2 transition-colors"
                    />
                    <TextInput
                        id="email"
                        type="email"
                        class="block w-full bg-slate-50 border-slate-200 text-slate-900 focus:border-emerald-600 focus:ring-emerald-600 rounded-xl py-4 transition-all duration-500 placeholder:text-slate-300"
                        v-model="form.email"
                        required
                        autofocus
                        placeholder="admin@manager.com"
                    />
                    <InputError
                        class="mt-2 text-red-500 text-xs italic"
                        :message="form.errors.email"
                    />
                </div>

                <div class="group">
                    <div class="flex justify-between items-center ml-1 mb-2">
                        <InputLabel
                            for="password"
                            value="Password"
                            class="text-slate-400 group-focus-within:text-emerald-600 uppercase text-[9px] font-bold tracking-[0.3em] transition-colors"
                        />
                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-[9px] uppercase font-bold tracking-widest text-slate-400 hover:text-emerald-600 transition-colors"
                        >
                            Forgot?
                        </Link>
                    </div>
                    <TextInput
                        id="password"
                        type="password"
                        class="block w-full bg-slate-50 border-slate-200 text-slate-900 focus:border-emerald-600 focus:ring-emerald-600 rounded-xl py-4 transition-all duration-500 placeholder:text-slate-300"
                        v-model="form.password"
                        required
                        placeholder="••••••••"
                    />
                    <InputError
                        class="mt-2 text-red-500 text-xs italic"
                        :message="form.errors.password"
                    />
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center cursor-pointer group">
                        <Checkbox
                            name="remember"
                            v-model:checked="form.remember"
                            class="bg-slate-50 border-slate-200 text-emerald-600 focus:ring-emerald-600 rounded"
                        />
                        <span
                            class="ms-2 text-[10px] text-slate-400 uppercase tracking-widest font-bold group-hover:text-slate-600 transition-colors"
                        >
                            Stay logged in
                        </span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-full transition-all duration-500 shadow-lg shadow-emerald-600/10 hover:shadow-emerald-600/25 active:scale-[0.98] uppercase text-xs tracking-[0.2em]"
                    :disabled="form.processing"
                >
                    Sign In
                </button>
            </form>

            <p
                class="mt-12 text-center text-[10px] text-slate-400 uppercase font-bold tracking-[0.3em]"
            >
                New Here?
                <Link
                    :href="route('register')"
                    class="text-slate-900 hover:text-emerald-600 transition-colors ml-1 underline underline-offset-4 decoration-emerald-600/30"
                >
                    Register Account
                </Link>
            </p>
        </div>
    </GuestLayout>
</template>

<style scoped>
@keyframes float-slow {
    0%,
    100% {
        transform: translate(0, 0) scale(1);
        opacity: 0.3;
    }
    50% {
        transform: translate(5%, 8%) scale(1.1);
        opacity: 0.5;
    }
}
@keyframes float-delayed {
    0%,
    100% {
        transform: translate(0, 0) scale(1.1);
        opacity: 0.4;
    }
    50% {
        transform: translate(-5%, -8%) scale(1);
        opacity: 0.2;
    }
}
.animate-float-slow {
    animation: float-slow 15s ease-in-out infinite;
}
.animate-float-delayed {
    animation: float-delayed 18s ease-in-out infinite;
}

/* Light Theme Input Overrides */
:deep(input) {
    background-color: #f9fafb !important; /* slate-50 */
    border: 1px solid #e2e8f0 !important; /* slate-200 */
    color: #0f172a !important; /* slate-900 */
}
:deep(input:focus) {
    background-color: #ffffff !important;
    border-color: #059669 !important; /* emerald-600 */
    box-shadow: 0 0 0 1px #059669 !important;
}
/* Removed background-color override to stay consistent with Layout */
</style>
