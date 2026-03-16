<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'seeker' // Added default role selection
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Create an Account" />

        <div class="row justify-content-center py-5">
            <div class="col-md-8 col-lg-6 col-xl-5 py-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="bg-primary text-white p-4 text-center">
                        <i class="bi bi-person-plus display-4 mb-2"></i>
                        <h4 class="fw-bold mb-0">Join JobBoard</h4>
                        <p class="text-white-50 small mb-0 mt-1">Create an account to start your journey</p>
                    </div>

                    <div class="card-body p-5">
                        <form @submit.prevent="submit">
                            
                            <!-- Role Selection -->
                            <div class="mb-5">
                                <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">I am a...</label>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="role" id="role-seeker" value="seeker" autocomplete="off" v-model="form.role">
                                        <label class="btn btn-outline-primary w-100 py-3 rounded-3 fw-bold bg-white" for="role-seeker">
                                            <i class="bi bi-search fs-3 d-block mb-2"></i>Job Seeker
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="role" id="role-employer" value="employer" autocomplete="off" v-model="form.role">
                                        <label class="btn btn-outline-primary w-100 py-3 rounded-3 fw-bold bg-white" for="role-employer">
                                            <i class="bi bi-building fs-3 d-block mb-2"></i>Employer
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="name" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Full Name / Company Name</label>
                                <input id="name" type="text" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.name}" v-model="form.name" required autofocus autocomplete="name" placeholder="John Doe">
                                <div class="invalid-feedback">{{ form.errors.name }}</div>
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Email Address</label>
                                <input id="email" type="email" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.email}" v-model="form.email" required autocomplete="username" placeholder="name@example.com">
                                <div class="invalid-feedback">{{ form.errors.email }}</div>
                            </div>

                            <div class="row g-3 mb-5">
                                <div class="col-sm-6">
                                    <label for="password" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Password</label>
                                    <input id="password" type="password" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.password}" v-model="form.password" required autocomplete="new-password" placeholder="••••••••">
                                    <div class="invalid-feedback">{{ form.errors.password }}</div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="password_confirmation" class="form-label fw-bold small text-muted text-uppercase tracking-wider">Confirm Password</label>
                                    <input id="password_confirmation" type="password" class="form-control form-control-lg bg-light border-0" :class="{'is-invalid': form.errors.password_confirmation}" v-model="form.password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                                    <div class="invalid-feedback">{{ form.errors.password_confirmation }}</div>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill text-uppercase tracking-wider" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    Create Account <i class="bi bi-arrow-right ms-2" v-if="!form.processing"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer bg-light border-0 text-center py-4">
                        <p class="text-muted small mb-0">Already registered? <Link :href="route('login')" class="fw-bold text-decoration-none ms-1 hover-primary">Sign in instead</Link></p>
                    </div>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<style scoped>
.btn-check:checked + .btn-outline-primary {
    background-color: var(--bs-primary) !important;
    color: white !important;
    border-color: var(--bs-primary) !important;
}
.btn-check:checked + .btn-outline-primary i {
    color: white !important;
}
</style>
