<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;
</script>

<template>
    <Head title="Profile Settings" />

    <AuthenticatedLayout>
        <div class="container py-5">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="fw-bold text-dark">
                        <i class="bi bi-person-gear text-primary me-2"></i>Profile Settings
                    </h2>
                    <p class="text-muted">Manage your account information, security, and preferences.</p>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4 p-md-5">
                            <UpdateProfileInformationForm
                                :must-verify-email="mustVerifyEmail"
                                :status="status"
                            />
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4 p-md-5">
                            <UpdatePasswordForm />
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 border-danger border-top border-3 mb-4">
                        <div class="card-body p-4 p-md-5">
                            <DeleteUserForm />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
