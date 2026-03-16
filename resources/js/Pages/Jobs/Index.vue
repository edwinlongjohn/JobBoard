<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { watch, ref } from 'vue';

const props = defineProps({
    jobs: Object,
    categories: Array,
    filters: Object,
});

const form = useForm({
    search: props.filters.search || '',
    location: props.filters.location || '',
    job_type: props.filters.job_type || '',
    category_id: props.filters.category_id || '',
    sort: props.filters.sort || 'newest',
});

// Auto-submit form when filters change, debouncing text inputs
const timeout = ref(null);
const submit = () => {
    if (timeout.value) clearTimeout(timeout.value);
    timeout.value = setTimeout(() => {
        form.get(route('jobs.index'), { preserveState: true, preserveScroll: true });
    }, 300);
};

watch(() => [form.job_type, form.category_id, form.sort], () => {
    submit();
});
</script>

<template>
    <Head title="Browse Jobs" />
    <GuestLayout>
        
        <!-- Search Header -->
        <section class="bg-dark text-white py-5">
            <div class="container py-3">
                <h1 class="fw-bold mb-4">Find Your Dream Job</h1>
                <form @submit.prevent="submit" class="row g-2">
                    <div class="col-md-5">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" v-model="form.search" @input="submit" class="form-control border-0" placeholder="Job title, keywords, or company">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-0"><i class="bi bi-geo-alt text-muted"></i></span>
                            <input type="text" v-model="form.location" @input="submit" class="form-control border-0" placeholder="City, state, or zip code">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Search Jobs</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Main Content Layout -->
        <section class="py-5 bg-light min-vh-100">
            <div class="container">
                <div class="row g-4">
                    
                    <!-- Sidebar Filters -->
                    <div class="col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px; z-index: 10;">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4 d-flex align-items-center"><i class="bi bi-funnel me-2 text-primary"></i> Filters</h5>
                                
                                <div class="mb-4">
                                    <h6 class="fw-bold text-muted mb-3 fs-6">Job Type</h6>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" value="" v-model="form.job_type" id="type-all">
                                        <label class="form-check-label" for="type-all">All Types</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" value="Full-time" v-model="form.job_type" id="type-ft">
                                        <label class="form-check-label" for="type-ft">Full-time</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" value="Part-time" v-model="form.job_type" id="type-pt">
                                        <label class="form-check-label" for="type-pt">Part-time</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" value="Contract" v-model="form.job_type" id="type-ct">
                                        <label class="form-check-label" for="type-ct">Contract</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" value="Freelance" v-model="form.job_type" id="type-fl">
                                        <label class="form-check-label" for="type-fl">Freelance</label>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <h6 class="fw-bold text-muted mb-3 fs-6">Category</h6>
                                    <select class="form-select border-0 bg-light" v-model="form.category_id">
                                        <option value="">All Categories</option>
                                        <option v-for="category in categories" :key="category.id" :value="category.id">
                                            {{ category.name }}
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <h6 class="fw-bold text-muted mb-3 fs-6">Sort By</h6>
                                    <select class="form-select border-0 bg-light" v-model="form.sort">
                                        <option value="newest">Newest First</option>
                                        <option value="salary">Highest Salary</option>
                                    </select>
                                </div>
                                
                                <button type="button" @click="form.reset(); submit()" class="btn btn-outline-secondary w-100 mt-4 rounded-pill">Reset Filters</button>

                            </div>
                        </div>
                    </div>

                    <!-- Job Listings -->
                    <div class="col-lg-9">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold mb-0">Showing {{ jobs.total }} Jobs</h4>
                        </div>

                        <div v-if="jobs.data.length === 0" class="text-center bg-white p-5 rounded-4 shadow-sm">
                            <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
                            <h4 class="fw-bold">No jobs found</h4>
                            <p class="text-muted mb-0">Try adjusting your search criteria or filters to find what you're looking for.</p>
                        </div>

                        <div v-else class="d-flex flex-column gap-3">
                            <div v-for="job in jobs.data" :key="job.id" class="job-card p-4 bg-white">
                                <div class="d-flex flex-column flex-sm-row gap-4 align-items-sm-center">
                                    <div class="company-logo d-flex align-items-center justify-content-center flex-shrink-0" style="width: 70px; height: 70px;">
                                        <i class="bi bi-building fs-2 text-secondary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="mb-2">
                                            <h5 class="fw-bold mb-1"><Link :href="route('jobs.show', job.id)" class="text-dark text-decoration-none">{{ job.title }}</Link></h5>
                                            <p class="text-muted mb-0 text-sm"><i class="bi bi-building me-1"></i> {{ job.employer.name }} <span class="mx-2">&bull;</span> <i class="bi bi-geo-alt me-1"></i> {{ job.location }}</p>
                                        </div>
                                        <div class="d-flex gap-2 flex-wrap text-sm">
                                            <span class="badge badge-soft-primary px-3 py-2 rounded-pill">{{ job.job_type }}</span>
                                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill d-flex align-items-center"><i class="bi bi-folder me-1 text-muted"></i> {{ job.category?.name }}</span>
                                            <span v-if="job.salary_range" class="badge badge-soft-success px-3 py-2 rounded-pill"><i class="bi bi-cash me-1"></i> {{ job.salary_range }}</span>
                                        </div>
                                    </div>
                                    <div class="text-sm-end d-flex flex-sm-column justify-content-between h-100 flex-shrink-0">
                                        <button class="btn btn-light rounded-circle ms-auto mb-sm-auto"><i class="bi bi-bookmark text-muted"></i></button>
                                        <div class="text-muted small mt-3">{{ new Date(job.created_at).toLocaleDateString() }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-5" v-if="jobs.links.length > 3">
                            <nav aria-label="Job navigation">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item" v-for="(link, index) in jobs.links" :key="index" :class="{ 'active': link.active, 'disabled': !link.url }">
                                        <Link class="page-link shadow-none border-0 fw-medium" :href="link.url" v-html="link.label"></Link>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>

    </GuestLayout>
</template>

<style scoped>
.page-link {
    color: #4F46E5;
    background-color: transparent;
    margin: 0 4px;
    border-radius: 8px !important;
}
.page-item.active .page-link {
    background-color: #4F46E5;
    color: white;
}
</style>
