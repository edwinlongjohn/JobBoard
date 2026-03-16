<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    jobs: Object
});

const form = useForm({});

const duplicateJob = (id) => {
    form.post(route('employer.jobs.duplicate', id), {
        preserveScroll: true,
    });
};

const deleteJob = (id) => {
    if (confirm('Are you sure you want to delete this job posting? This action cannot be undone.')) {
        form.delete(route('employer.jobs.destroy', id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="My Jobs" />
    <AuthenticatedLayout>
        
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h4 fw-bold text-dark mb-0">My Job Postings</h2>
                <Link :href="route('employer.jobs.create')" class="btn btn-primary btn-sm px-3 rounded-pill shadow-sm"><i class="bi bi-plus-lg me-1"></i> Post New Job</Link>
            </div>
        </template>

        <div class="row">
            <div class="col-lg-12">
                
                <div v-if="$page.props.flash?.success" class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ $page.props.flash.success }}
                </div>

                <div v-if="!jobs.data || jobs.data.length === 0" class="card border-0 shadow-sm rounded-4 text-center p-5">
                    <div class="card-body py-5">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-briefcase text-muted fs-1"></i>
                        </div>
                        <h4 class="fw-bold">No jobs posted yet</h4>
                        <p class="text-muted">You haven't posted any jobs to the platform. Create your first job posting to start receiving applications!</p>
                        <Link :href="route('employer.jobs.create')" class="btn btn-primary btn-lg rounded-pill px-5 mt-2 shadow-sm"><i class="bi bi-plus-lg me-2"></i> Create Job Posting</Link>
                    </div>
                </div>

                <div v-else class="card border-0 shadow-sm rounded-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="border-0 ps-4 py-3 text-muted fw-bold">Role</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Status</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold text-center">Applications</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold text-center">Date Posted</th>
                                    <th scope="col" class="border-0 pe-4 py-3 text-muted fw-bold text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="job in jobs.data" :key="job.id">
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark mb-1">{{ job.title }}</div>
                                        <div class="d-flex text-muted small">
                                            <span class="me-3"><i class="bi bi-geo-alt me-1"></i>{{ job.location }}</span>
                                            <span><i class="bi bi-briefcase me-1"></i>{{ job.job_type }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge rounded-pill px-3 py-2" :class="job.is_active ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning'">
                                            <i class="bi bi-circle-fill small me-1"></i> {{ job.is_active ? 'Active' : 'Pending Approval' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <Link :href="route('employer.applications.index', job.id)" class="text-decoration-none fw-bold" :class="job.applications_count > 0 ? 'text-primary' : 'text-muted'">
                                            <span class="fs-5">{{ job.applications_count || 0 }}</span>
                                            <span class="d-block small fw-normal">Candidates</span>
                                        </Link>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span class="text-muted">{{ new Date(job.created_at).toLocaleDateString() }}</span>
                                    </td>
                                    <td class="pe-4 py-3 text-end">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm rounded-circle px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-1">
                                                <li><Link class="dropdown-item py-2" :href="route('jobs.show', job.id)"><i class="bi bi-eye text-muted me-2"></i> View Posting</Link></li>
                                                <li><Link class="dropdown-item py-2" :href="route('employer.applications.index', job.id)"><i class="bi bi-people text-muted me-2"></i> View Applicants</Link></li>
                                                <li><Link class="dropdown-item py-2" :href="route('employer.jobs.edit', job.id)"><i class="bi bi-pencil text-muted me-2"></i> Edit Job</Link></li>
                                                <li><button class="dropdown-item py-2" @click="duplicateJob(job.id)"><i class="bi bi-copy text-muted me-2"></i> Duplicate</button></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><button class="dropdown-item py-2 text-danger" @click="deleteJob(job.id)"><i class="bi bi-trash me-2"></i> Delete Job</button></li>
                                            </ul>
                                        </div>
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
