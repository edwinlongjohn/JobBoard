<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    jobs: Object
});

const form = useForm({});

const toggleStatus = (jobId) => {
    form.patch(route('admin.jobs.toggle-status', jobId), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Manage Jobs" />
    <AuthenticatedLayout>
        
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h4 fw-bold text-dark mb-0">Manage Jobs</h2>
            </div>
        </template>

        <div class="row">
            <div class="col-lg-12">
                
                <div v-if="$page.props.flash?.success" class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ $page.props.flash.success }}
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 p-4">
                        <h5 class="fw-bold mb-0">Total {{ jobs.total }} Jobs</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="border-0 ps-4 py-3 text-muted fw-bold">Job Title</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Employer</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Category</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Status</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Posted</th>
                                    <th scope="col" class="border-0 pe-4 py-3 text-muted fw-bold text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="job in jobs.data" :key="job.id">
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark">{{ job.title }}</div>
                                        <div class="small text-muted">{{ job.location }} • {{ job.job_type }}</div>
                                    </td>
                                    <td class="py-3 text-muted">
                                        {{ job.employer.name }}
                                    </td>
                                    <td class="py-3 text-muted">
                                        {{ job.category.name }}
                                    </td>
                                    <td class="py-3">
                                        <span class="badge rounded-pill px-3 py-2" :class="job.is_active ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning'">
                                            <i class="bi me-1" :class="job.is_active ? 'bi-check-circle-fill' : 'bi-clock-fill'"></i>
                                            {{ job.is_active ? 'Active' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-muted small">
                                        {{ new Date(job.created_at).toLocaleDateString() }}
                                    </td>
                                    <td class="pe-4 py-3 border-start-0 text-end">
                                         <button class="btn btn-sm fw-medium shadow-sm rounded-pill px-3" 
                                                :class="job.is_active ? 'btn-outline-danger' : 'btn-success'"
                                                @click="toggleStatus(job.id)">
                                            <i class="bi me-1" :class="job.is_active ? 'bi-x-circle' : 'bi-check-circle'"></i>
                                            {{ job.is_active ? 'Deactivate' : 'Approve' }}
                                        </button>
                                        <Link :href="route('jobs.show', job.id)" class="btn btn-outline-secondary btn-sm fw-medium shadow-sm rounded-pill px-3 ms-2">
                                            View
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4" v-if="jobs.links.length > 3">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm justify-content-end mb-0">
                                <li class="page-item" v-for="(link, index) in jobs.links" :key="index" :class="{ 'active': link.active, 'disabled': !link.url }">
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
