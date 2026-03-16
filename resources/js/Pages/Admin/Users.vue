<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    users: Object
});

const form = useForm({
    role: ''
});

const updateRole = (userId, newRole) => {
    form.role = newRole;
    form.patch(route('admin.users.update', userId), {
        preserveScroll: true,
    });
};

const toggleApproval = (userId) => {
    form.patch(route('admin.users.toggle-approval', userId), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Manage Users" />
    <AuthenticatedLayout>
        
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h4 fw-bold text-dark mb-0">Manage Platform Users</h2>
            </div>
        </template>

        <div class="row">
            <div class="col-lg-12">
                
                <div v-if="$page.props.flash?.success" class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ $page.props.flash.success }}
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 p-4">
                        <h5 class="fw-bold mb-0">Total {{ users.total }} Users</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="border-0 ps-4 py-3 text-muted fw-bold">User</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Email</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Registered</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Current Role</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Status</th>
                                    <th scope="col" class="border-0 pe-4 py-3 text-muted fw-bold text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="user in users.data" :key="user.id">
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                            <div class="fw-bold text-dark">{{ user.name }}</div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-muted">
                                        {{ user.email }}
                                    </td>
                                    <td class="py-3 text-muted small">
                                        {{ new Date(user.created_at).toLocaleDateString() }}
                                    </td>
                                    <td class="py-3">
                                        <span class="badge rounded-pill px-3 py-2 text-capitalize" :class="{
                                            'bg-primary': user.role === 'admin',
                                            'bg-success': user.role === 'employer',
                                            'bg-info text-white': user.role === 'seeker'
                                        }">
                                            {{ user.role }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <template v-if="user.role !== 'admin'">
                                            <span class="badge rounded-pill px-3 py-2" :class="user.is_approved ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning'">
                                                <i class="bi me-1" :class="user.is_approved ? 'bi-check-circle-fill' : 'bi-clock-fill'"></i>
                                                {{ user.is_approved ? 'Approved' : 'Pending' }}
                                            </span>
                                        </template>
                                        <template v-else>
                                             <span class="text-muted small">-</span>
                                        </template>
                                    </td>
                                    <td class="pe-4 py-3 border-start-0 text-end">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm fw-medium shadow-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false" :disabled="user.id === $page.props.auth.user.id">
                                                Change
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-1">
                                                <li><h6 class="dropdown-header">Select New Role</h6></li>
                                                <li><button class="dropdown-item py-2" :class="{'active': user.role === 'seeker'}" @click="updateRole(user.id, 'seeker')">Job Seeker</button></li>
                                                <li><button class="dropdown-item py-2" :class="{'active': user.role === 'employer'}" @click="updateRole(user.id, 'employer')">Employer</button></li>
                                                <li><button class="dropdown-item py-2" :class="{'active': user.role === 'admin'}" @click="updateRole(user.id, 'admin')">Admin</button></li>
                                                <template v-if="user.role !== 'admin'">
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button class="dropdown-item py-2 d-flex align-items-center" @click="toggleApproval(user.id)">
                                                            <i class="bi me-2" :class="user.is_approved ? 'bi-x-circle text-danger' : 'bi-check-circle text-success'"></i>
                                                            {{ user.is_approved ? 'Revoke Approval' : 'Approve Account' }}
                                                        </button>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                        <div v-if="user.id === $page.props.auth.user.id" class="small text-muted mt-1 fst-italic">Current session</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4" v-if="users.links.length > 3">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm justify-content-end mb-0">
                                <li class="page-item" v-for="(link, index) in users.links" :key="index" :class="{ 'active': link.active, 'disabled': !link.url }">
                                    <Link class="page-link shadow-none rounded mx-1" :href="link.url" v-html="link.label"></Link>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>

            </div>
        </div>

    </AuthenticatedLayout>
</template>
