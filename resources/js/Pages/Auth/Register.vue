<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { onMounted } from "vue";
import AOS from "aos";
import "aos/dist/aos.css";

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});

onMounted(() => {
    AOS.init({
        duration: 800,
        once: true,
    });
});

const submit = () => {
    form.post(route("register"), {
        onFinish: () => form.reset("password", "password_confirmation"),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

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
            <div class="flex flex-col items-center mb-10">
                <div
                    class="h-1 w-12 bg-emerald-600 mb-6 shadow-[0_4px_10px_rgba(5,150,105,0.2)]"
                ></div>
                <h1
                    class="text-4xl font-black tracking-tighter text-center text-slate-900"
                >
                    Create Account.
                </h1>
                <p
                    class="mt-3 text-slate-400 text-[10px] tracking-[0.3em] uppercase font-bold text-center"
                >
                    Join the modern inventory system
                </p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <div class="group">
                    <InputLabel
                        for="name"
                        value="Full Name"
                        class="text-slate-400 group-focus-within:text-emerald-600 uppercase text-[9px] font-bold tracking-[0.3em] ml-1 mb-2 transition-colors"
                    />
                    <TextInput
                        id="name"
                        type="text"
                        class="block w-full bg-slate-50 border-slate-200 text-slate-900 focus:border-emerald-600 focus:ring-emerald-600 rounded-xl py-4 transition-all duration-500 placeholder:text-slate-300"
                        v-model="form.name"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="John Doe"
                    />
                    <InputError
                        class="mt-2 text-red-500 text-xs italic"
                        :message="form.errors.name"
                    />
                </div>

                <div class="group">
                    <InputLabel
                        for="email"
                        value="Email Address"
                        class="text-slate-400 group-focus-within:text-emerald-600 uppercase text-[9px] font-bold tracking-[0.3em] ml-1 mb-2 transition-colors"
                    />
                    <TextInput
                        id="email"
                        type="email"
                        class="block w-full bg-slate-50 border-slate-200 text-slate-900 focus:border-emerald-600 focus:ring-emerald-600 rounded-xl py-4 transition-all duration-500 placeholder:text-slate-300"
                        v-model="form.email"
                        required
                        autocomplete="username"
                        placeholder="john@example.com"
                    />
                    <InputError
                        class="mt-2 text-red-500 text-xs italic"
                        :message="form.errors.email"
                    />
                </div>

                <div class="group">
                    <InputLabel
                        for="password"
                        value="Password"
                        class="text-slate-400 group-focus-within:text-emerald-600 uppercase text-[9px] font-bold tracking-[0.3em] ml-1 mb-2 transition-colors"
                    />
                    <TextInput
                        id="password"
                        type="password"
                        class="block w-full bg-slate-50 border-slate-200 text-slate-900 focus:border-emerald-600 focus:ring-emerald-600 rounded-xl py-4 transition-all duration-500 placeholder:text-slate-300"
                        v-model="form.password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                    />
                    <InputError
                        class="mt-2 text-red-500 text-xs italic"
                        :message="form.errors.password"
                    />
                </div>

                <div class="group">
                    <InputLabel
                        for="password_confirmation"
                        value="Confirm Password"
                        class="text-slate-400 group-focus-within:text-emerald-600 uppercase text-[9px] font-bold tracking-[0.3em] ml-1 mb-2 transition-colors"
                    />
                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="block w-full bg-slate-50 border-slate-200 text-slate-900 focus:border-emerald-600 focus:ring-emerald-600 rounded-xl py-4 transition-all duration-500 placeholder:text-slate-300"
                        v-model="form.password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                    />
                    <InputError
                        class="mt-2 text-red-500 text-xs italic"
                        :message="form.errors.password_confirmation"
                    />
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-full transition-all duration-500 shadow-lg shadow-emerald-600/10 hover:shadow-emerald-600/25 active:scale-[0.98] uppercase text-xs tracking-[0.2em]"
                        :disabled="form.processing"
                    >
                        Register Account
                    </button>
                </div>
            </form>

            <p
                class="mt-12 text-center text-[10px] text-slate-400 uppercase font-bold tracking-[0.3em]"
            >
                Already registered?
                <Link
                    :href="route('login')"
                    class="text-slate-900 hover:text-emerald-600 transition-colors ml-1 underline underline-offset-4 decoration-emerald-600/30"
                >
                    Sign In instead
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

:deep(input) {
    background-color: #f9fafb !important;
    border: 1px solid #e2e8f0 !important;
    color: #0f172a !important;
}
:deep(input:focus) {
    background-color: #ffffff !important;
    border-color: #059669 !important;
    box-shadow: 0 0 0 1px #059669 !important;
}
</style>
