<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div class="row justify-content-center py-5">
            <div class="col-md-6 col-lg-5 col-xl-4 py-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="bg-primary text-white p-4 text-center">
                        <i class="bi bi-person-circle display-4 mb-2"></i>
                        <h4 class="fw-bold mb-0">Welcome Back</h4>
                        <p class="text-white-50 small mb-0 mt-1">Sign in to your account to continue</p>
                    </div>

                    <div class="card-body p-5">
                        <div v-if="status" class="alert alert-success border-0 small py-2 mb-4">
                            {{ status }}
                        </div>

                        <form @submit.prevent="submit">
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Email Address</label>
                                <input id="email" type="email" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.email}" v-model="form.email" required autofocus autocomplete="username" placeholder="name@example.com">
                                <div class="invalid-feedback">{{ form.errors.email }}</div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label fw-bold small text-muted text-uppercase tracking-wider mb-0">Password</label>
                                    <Link v-if="canResetPassword" :href="route('password.request')" class="small text-decoration-none hover-primary">Forgot password?</Link>
                                </div>
                                <input id="password" type="password" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.password}" v-model="form.password" required autocomplete="current-password" placeholder="••••••••">
                                <div class="invalid-feedback">{{ form.errors.password }}</div>
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" v-model="form.remember">
                                <label class="form-check-label text-muted small" for="remember">Keep me logged in</label>
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill text-uppercase tracking-wider" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    Sign In <i class="bi bi-box-arrow-in-right ms-2" v-if="!form.processing"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-light border-0 text-center py-4">
                        <p class="text-muted small mb-0">Don't have an account? <Link :href="route('register')" class="fw-bold text-decoration-none ms-1 hover-primary">Sign up now</Link></p>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
