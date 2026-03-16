<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    stats: Object,
    recentActivities: Array
});
</script>

<template>
    <Head title="Admin Dashboard" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="h4 fw-bold text-dark mb-0">Platform Overview</h2>
        </template>

        <!-- Stats Overview -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary text-white overflow-hidden position-relative">
                    <div class="card-body p-4 position-relative z-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-white-50 text-uppercase tracking-wider mb-0">Total Users</h6>
                            <i class="bi bi-people fs-4 text-white-50"></i>
                        </div>
                        <h2 class="display-5 fw-bold mb-0">{{ stats.users }}</h2>
                    </div>
                    <i class="bi bi-people-fill position-absolute text-white opacity-25" style="font-size: 8rem; right: -20px; bottom: -30px;"></i>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-success text-white overflow-hidden position-relative">
                    <div class="card-body p-4 position-relative z-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-white-50 text-uppercase tracking-wider mb-0">Active Jobs</h6>
                            <i class="bi bi-briefcase fs-4 text-white-50"></i>
                        </div>
                        <h2 class="display-5 fw-bold mb-0">{{ stats.jobs }}</h2>
                    </div>
                    <i class="bi bi-briefcase-fill position-absolute text-white opacity-25" style="font-size: 8rem; right: -20px; bottom: -30px;"></i>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-info text-white overflow-hidden position-relative">
                    <div class="card-body p-4 position-relative z-1">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-white-50 text-uppercase tracking-wider mb-0">Applications</h6>
                            <i class="bi bi-file-earmark-text fs-4 text-white-50"></i>
                        </div>
                        <h2 class="display-5 fw-bold mb-0">{{ stats.applications }}</h2>
                    </div>
                    <i class="bi bi-file-earmark-arrow-up-fill position-absolute text-white opacity-25" style="font-size: 8rem; right: -20px; bottom: -30px;"></i>
                </div>
            </div>
        </div>

        <!-- Recent Activities & Shortcuts -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Recent Applications <span class="badge bg-primary rounded-pill small ms-2">Live</span></h5>
                    </div>
                    
                    <div v-if="recentActivities.length === 0" class="text-center p-5 text-muted">
                        <i class="bi bi-clock-history fs-1 mb-3 d-block"></i>
                        <p class="mb-0">No recent activities on the platform yet.</p>
                    </div>

                    <div v-else class="list-group list-group-flush border-top">
                        <div v-for="activity in recentActivities" :key="activity.id" class="list-group-item p-4 border-bottom-0 border-top bg-transparent d-flex align-items-center">
                            <div class="bg-light text-primary rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-send fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="mb-1 text-dark fw-medium">
                                    <span class="fw-bold text-primary">{{ activity.user.name }}</span> applied for 
                                    <Link :href="route('jobs.show', activity.job.id)" class="text-dark fw-bold text-decoration-none hover-primary">{{ activity.job.title }}</Link>
                                </p>
                                <p class="mb-0 text-muted small"><i class="bi bi-clock me-1"></i> {{ new Date(activity.created_at).toLocaleString() }}</p>
                            </div>
                            <div>
                                <span class="badge rounded-pill bg-light text-dark px-3 py-2 border">{{ activity.status }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 p-4 pb-2">
                        <h5 class="fw-bold mb-0">Quick Management</h5>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <div class="d-grid gap-3">
                            <Link :href="route('admin.users.index')" class="btn btn-light text-start p-3 rounded-3 d-flex align-items-center border">
                                <div class="bg-white rounded p-2 me-3 shadow-sm border"><i class="bi bi-people text-primary"></i></div>
                                <div>
                                    <div class="fw-bold text-dark">Manage Users</div>
                                    <div class="small text-muted">Assign roles & manage accounts</div>
                                </div>
                                <i class="bi bi-chevron-right ms-auto text-muted"></i>
                            </Link>
                            
                            <Link :href="route('admin.reviews.index')" class="btn btn-light text-start p-3 rounded-3 d-flex align-items-center border">
                                <div class="bg-white rounded p-2 me-3 shadow-sm border"><i class="bi bi-star text-warning"></i></div>
                                <div>
                                    <div class="fw-bold text-dark">Manage Reviews</div>
                                    <div class="small text-muted">Approve pending reviews</div>
                                </div>
                                <i class="bi bi-chevron-right ms-auto text-muted"></i>
                            </Link>

                            <Link :href="route('admin.faqs.index')" class="btn btn-light text-start p-3 rounded-3 d-flex align-items-center border">
                                <div class="bg-white rounded p-2 me-3 shadow-sm border"><i class="bi bi-question-circle text-info"></i></div>
                                <div>
                                    <div class="fw-bold text-dark">Manage FAQs</div>
                                    <div class="small text-muted">Update platform information</div>
                                </div>
                                <i class="bi bi-chevron-right ms-auto text-muted"></i>
                            </Link>

                            <Link :href="route('admin.contacts.index')" class="btn btn-light text-start p-3 rounded-3 d-flex align-items-center border">
                                <div class="bg-white rounded p-2 me-3 shadow-sm border"><i class="bi bi-envelope text-success"></i></div>
                                <div>
                                    <div class="fw-bold text-dark">Contact Messages</div>
                                    <div class="small text-muted">View incoming support requests</div>
                                </div>
                                <i class="bi bi-chevron-right ms-auto text-muted"></i>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.hover-primary:hover {
    color: #4F46E5 !important;
}
</style>
