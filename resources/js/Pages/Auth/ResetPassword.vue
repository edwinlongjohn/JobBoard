<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Reset Password" />

         <div class="row justify-content-center py-5">
            <div class="col-md-7 col-lg-5 col-xl-4 py-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="bg-primary text-white p-4 text-center">
                        <i class="bi bi-shield-lock display-4 mb-2"></i>
                        <h4 class="fw-bold mb-0">Set New Password</h4>
                        <p class="text-white-50 small mb-0 mt-1">Please enter your new desired password</p>
                    </div>

                    <div class="card-body p-5">
                        <form @submit.prevent="submit">
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Email Address</label>
                                <input id="email" type="email" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.email}" v-model="form.email" required autofocus autocomplete="username" readonly>
                                <div class="invalid-feedback">{{ form.errors.email }}</div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold small text-muted text-uppercase tracking-wider">New Password</label>
                                <input id="password" type="password" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.password}" v-model="form.password" required autocomplete="new-password" placeholder="••••••••">
                                <div class="invalid-feedback">{{ form.errors.password }}</div>
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Confirm New Password</label>
                                <input id="password_confirmation" type="password" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.password_confirmation}" v-model="form.password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                                <div class="invalid-feedback">{{ form.errors.password_confirmation }}</div>
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill text-uppercase tracking-wider shadow-sm" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    Reset Password <i class="bi bi-check2 ms-2" v-if="!form.processing"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
