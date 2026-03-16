<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Forgot Password" />

        <div class="row justify-content-center py-5">
            <div class="col-md-7 col-lg-5 col-xl-4 py-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="bg-primary text-white p-4 text-center">
                        <i class="bi bi-key display-4 mb-2"></i>
                        <h4 class="fw-bold mb-0">Reset Password</h4>
                        <p class="text-white-50 small mb-0 mt-1">We'll send you instructions in email</p>
                    </div>

                    <div class="card-body p-5">
                        <div class="alert alert-info border-0 small py-3 mb-4 d-flex">
                            <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                            <div>Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.</div>
                        </div>

                        <div v-if="status" class="alert alert-success border-0 small py-3 mb-4 d-flex">
                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                            <div>{{ status }}</div>
                        </div>

                        <form @submit.prevent="submit">
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Email Address</label>
                                <input id="email" type="email" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.email}" v-model="form.email" required autofocus autocomplete="username" placeholder="name@example.com">
                                <div class="invalid-feedback">{{ form.errors.email }}</div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill text-uppercase tracking-wider shadow-sm" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    Email Reset Link <i class="bi bi-send ms-2" v-if="!form.processing"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-light border-0 text-center py-4">
                        <p class="text-muted small mb-0">Remembered your password? <Link :href="route('login')" class="fw-bold text-decoration-none ms-1 hover-primary">Back to Sign In</Link></p>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
