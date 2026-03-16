<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    applications: Object
});
</script>

<template>
    <Head title="Admin - All Applications" />
    <AuthenticatedLayout>
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h4 fw-bold text-dark mb-0">Platform Applications</h2>
            </div>
        </template>

        <div class="row">
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <h5 class="fw-bold mb-0">All Candidate Applications</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 mt-3">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col" class="border-0 ps-4 py-3 text-muted fw-bold">Candidate</th>
                                        <th scope="col" class="border-0 py-3 text-muted fw-bold">Job Post</th>
                                        <th scope="col" class="border-0 py-3 text-muted fw-bold">Employer</th>
                                        <th scope="col" class="border-0 py-3 text-muted fw-bold">Status</th>
                                        <th scope="col" class="border-0 pe-4 py-3 text-muted fw-bold text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="application in applications.data" :key="application.id">
                                        <td class="ps-4 py-3">
                                            <div class="fw-bold text-dark">{{ application.user.name }}</div>
                                            <div class="small text-muted">{{ application.user.email }}</div>
                                        </td>
                                        <td class="py-3">
                                            <div class="fw-medium text-dark text-truncate" style="max-width: 200px;" :title="application.job.title">{{ application.job.title }}</div>
                                            <div class="small text-muted">{{ new Date(application.created_at).toLocaleDateString() }}</div>
                                        </td>
                                        <td class="py-3">
                                            <span class="text-muted"><i class="bi bi-building me-1"></i>{{ application.job.employer.name }}</span>
                                        </td>
                                        <td class="py-3">
                                            <span class="badge rounded-pill px-3 py-2" :class="{
                                                'bg-warning text-dark': application.status === 'pending',
                                                'bg-info text-white': application.status === 'reviewed',
                                                'bg-success': application.status === 'accepted',
                                                'bg-danger': application.status === 'rejected'
                                            }">
                                                {{ application.status.charAt(0).toUpperCase() + application.status.slice(1) }}
                                            </span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <Link :href="route('admin.applications.show', application.id)" class="btn btn-light btn-sm rounded-pill fw-medium text-primary">View</Link>
                                        </td>
                                    </tr>
                                    <tr v-if="applications.data.length === 0">
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <div class="display-6 mb-3"><i class="bi bi-inbox"></i></div>
                                            No applications found.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4" v-if="applications.links.length > 3">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm justify-content-end mb-0">
                                <li class="page-item" v-for="(link, index) in applications.links" :key="index" :class="{ 'active': link.active, 'disabled': !link.url }">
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
