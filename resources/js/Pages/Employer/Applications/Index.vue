<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    job: Object,
    applications: Object
});

const form = useForm({
    status: ''
});

const updateStatus = (applicationId, status) => {
    form.status = status;
    form.patch(route('employer.applications.updateStatus', applicationId), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Applications - ${job.title}`" />
    <AuthenticatedLayout>
        <template #header>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <Link :href="route('employer.jobs.index')" class="text-muted text-decoration-none small mb-1 d-block"><i class="bi bi-arrow-left me-1"></i> Back to Jobs</Link>
                    <h2 class="h4 fw-bold text-dark mb-0">Applications for: {{ job.title }}</h2>
                </div>
            </div>
        </template>

        <div class="row">
            <div class="col-lg-12">
                <div v-if="$page.props.flash?.success" class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ $page.props.flash.success }}
                </div>

                <div v-if="applications.data.length === 0" class="card border-0 shadow-sm rounded-4 text-center p-5">
                    <div class="card-body py-5">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-inbox text-muted fs-1"></i>
                        </div>
                        <h4 class="fw-bold">No applications received</h4>
                        <p class="text-muted">There are no candidates entirely applied for this position yet.</p>
                    </div>
                </div>

                <div v-else class="card border-0 shadow-sm rounded-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th scope="col" class="border-0 ps-4 py-3 text-muted fw-bold">Candidate</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Cover Letter</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Resume</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Applied On</th>
                                    <th scope="col" class="border-0 py-3 text-muted fw-bold">Status</th>
                                    <th scope="col" class="border-0 pe-4 py-3 text-muted fw-bold text-end">Update</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="application in applications.data" :key="application.id">
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                                {{ application.user.name.charAt(0).toUpperCase() }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ application.user.name }}</div>
                                                <div class="small text-muted"><i class="bi bi-envelope me-1"></i> {{ application.user.email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3" style="max-width: 250px;">
                                        <p class="mb-0 text-truncate text-muted small" :title="application.cover_letter">
                                            {{ application.cover_letter || 'No cover letter provided.' }}
                                        </p>
                                    </td>
                                    <td class="py-3">
                                        <a v-if="application.resume_path" :href="'/storage/' + application.resume_path" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-file-earmark-pdf me-1"></i> View</a>
                                        <span v-else class="text-muted small">None</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="text-muted small">{{ new Date(application.created_at).toLocaleDateString() }}</span>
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
                                        <Link :href="route('employer.applications.show', application.id)" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                                            View Details
                                        </Link>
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
