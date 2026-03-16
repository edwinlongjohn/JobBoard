<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    applications: Object
});
</script>

<template>
    <Head title="My Applications" />
    <AuthenticatedLayout>
        
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h4 fw-bold text-dark mb-0">My Applications</h2>
                <Link :href="route('jobs.index')" class="btn btn-primary btn-sm px-3 rounded-pill"><i class="bi bi-search me-1"></i> Browse More Jobs</Link>
            </div>
        </template>

        <div class="row">
            <div class="col-lg-12">
                
                <div v-if="applications.data.length === 0" class="card border-0 shadow-sm rounded-4 text-center p-5">
                    <div class="card-body py-5">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-file-earmark-text text-muted fs-1"></i>
                        </div>
                        <h4 class="fw-bold">No applications yet</h4>
                        <p class="text-muted">You haven't applied to any jobs yet. Start browsing to find your next opportunity!</p>
                        <Link :href="route('jobs.index')" class="btn btn-primary rounded-pill px-4 mt-2">Find Jobs</Link>
                    </div>
                </div>

                <div v-else class="card border-0 shadow-sm rounded-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="border-0 ps-4 py-3 text-muted fw-bold">Job Title</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Company</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Applied On</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Status</th>
                                    <th scope="col" class="border-0 pe-4 py-3 text-muted fw-bold text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="application in applications.data" :key="application.id">
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold"><Link :href="route('jobs.show', application.job.id)" class="text-dark text-decoration-none">{{ application.job.title }}</Link></div>
                                        <div class="small text-muted">{{ application.job.location }}</div>
                                    </td>
                                    <td class="py-3">
                                        <span class="text-dark fw-medium"><i class="bi bi-building me-1 text-muted"></i> {{ application.job.employer.name }}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="text-muted"><i class="bi bi-calendar me-1"></i> {{ new Date(application.created_at).toLocaleDateString() }}</span>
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
                                        <Link :href="route('applications.show', application.id)" class="btn btn-primary btn-sm rounded-pill fw-medium px-3 shadow-sm">View Details</Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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
