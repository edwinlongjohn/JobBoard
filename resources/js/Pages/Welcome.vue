<script setup>
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

defineProps({
    featuredJobs: {
        type: Array,
        required: true
    },
    categories: {
        type: Array,
        required: true
    },
    stats: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <Head title="Find Your Dream Job" />
    <GuestLayout>
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <span class="badge bg-white text-primary rounded-pill mb-3 px-3 py-2 fw-medium shadow-sm">Over {{ stats.jobs }}+ active jobs</span>
                        <h1 class="display-3 fw-bold mb-4 text-white lh-tight">Find Your Next <br/> <span class="text-warning">Dream Job</span> Today</h1>
                        <p class="lead mb-5 text-white-50">Connect with thousands of employers worldwide. Discover opportunities in tech, design, marketing, and more.</p>
                        
                        <!-- Search Bar -->
                        <div class="hero-search-bar p-2 mx-auto" style="max-width: 800px;">
                            <form :action="route('jobs.index')" method="GET" class="d-flex flex-column flex-md-row gap-2">
                                <div class="input-group flex-grow-1">
                                    <span class="input-group-text bg-transparent border-0 text-muted"><i class="bi bi-search"></i></span>
                                    <input type="text" name="search" class="form-control form-control-lg fs-6" placeholder="Job title, keyword, or company...">
                                </div>
                                <div class="vr d-none d-md-block mx-2"></div>
                                <div class="input-group flex-grow-1">
                                    <span class="input-group-text bg-transparent border-0 text-muted"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" name="location" class="form-control form-control-lg fs-6" placeholder="City, state, or zip code">
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg px-5">Search</button>
                            </form>
                        </div>
                        
                        <div class="mt-4 text-white-50 small">
                            Popular searches: <a href="#" class="text-white text-decoration-none me-2">Frontend</a> <a href="#" class="text-white text-decoration-none me-2">Backend</a> <a href="#" class="text-white text-decoration-none">Design</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="py-5 bg-white border-bottom">
            <div class="container">
                <div class="row text-center g-4">
                    <div class="col-md-4">
                        <div class="p-3">
                            <h2 class="display-4 fw-bold text-primary mb-2">{{ stats.jobs }}+</h2>
                            <p class="text-muted fs-5 mb-0">Live Jobs</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border-start border-end">
                            <h2 class="display-4 fw-bold text-primary mb-2">{{ stats.companies }}+</h2>
                            <p class="text-muted fs-5 mb-0">Companies</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <h2 class="display-4 fw-bold text-primary mb-2">{{ stats.users }}+</h2>
                            <p class="text-muted fs-5 mb-0">Candidates</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Popular Categories -->
        <section class="py-5 my-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Popular Categories</h2>
                    <p class="text-muted">Explore the most required roles in the market</p>
                </div>
                <div class="row g-4 justify-content-center">
                    <div v-for="category in categories.slice(0, 8)" :key="category.id" class="col-lg-3 col-md-4 col-sm-6">
                        <Link :href="route('jobs.index', { category_id: category.id })" class="text-decoration-none text-dark">
                            <div class="category-card p-4 text-center h-100">
                                <i :class="[category.icon || 'bi bi-briefcase', 'fs-1', 'text-primary', 'mb-3']"></i>
                                <h5 class="fw-bold">{{ category.name }}</h5>
                                <p class="text-muted mb-0 small">{{ category.jobs_count }} open positions</p>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Jobs -->
        <section class="py-5 bg-light my-5">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <div>
                        <h2 class="fw-bold mb-1">Featured Jobs</h2>
                        <p class="text-muted mb-0">Hand-picked opportunities for you</p>
                    </div>
                    <Link :href="route('jobs.index')" class="btn btn-outline-primary d-none d-md-block">Browse All Jobs <i class="bi bi-arrow-right ms-2"></i></Link>
                </div>
                
                <div class="row g-4">
                    <div v-for="job in featuredJobs" :key="job.id" class="col-lg-6">
                        <div class="job-card p-4">
                            <div class="d-flex align-items-sm-center flex-column flex-sm-row gap-3">
                                <div class="company-logo d-flex align-items-center justify-content-center flex-shrink-0">
                                    <!-- Placeholder logo -->
                                    <i class="bi bi-building fs-3 text-secondary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="fw-bold mb-1"><Link :href="route('jobs.show', job.id)" class="text-dark text-decoration-none">{{ job.title }}</Link></h5>
                                            <p class="text-muted mb-2"><i class="bi bi-building me-1"></i> {{ job.employer.name }} &bull; <i class="bi bi-geo-alt me-1"></i> {{ job.location }}</p>
                                        </div>
                                        <button class="btn btn-light btn-sm text-muted rounded-circle"><i class="bi bi-bookmark"></i></button>
                                    </div>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <span class="badge badge-soft-primary px-3 py-2 rounded-pill">{{ job.job_type }}</span>
                                        <span v-if="job.salary_range" class="badge badge-soft-success px-3 py-2 rounded-pill"><i class="bi bi-cash me-1"></i> {{ job.salary_range }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-5 d-md-none">
                    <Link :href="route('jobs.index')" class="btn btn-primary w-100">Browse All Jobs</Link>
                </div>
            </div>
        </section>

        <!-- How it works -->
        <section class="py-5 my-5">
            <div class="container text-center">
                <h2 class="fw-bold mb-2">How It Works</h2>
                <p class="text-muted mb-5">Your dream job is just three steps away</p>
                
                <div class="row g-4 position-relative z-1">
                    <div class="col-md-4">
                        <div class="p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                <i class="bi bi-person-plus fs-2"></i>
                            </div>
                            <h4 class="fw-bold">Create Account</h4>
                            <p class="text-muted">Sign up and complete your profile to stand out to employers.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                <i class="bi bi-search fs-2"></i>
                            </div>
                            <h4 class="fw-bold">Search Jobs</h4>
                            <p class="text-muted">Find the perfect match based on your skills and preferences.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-4">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                <i class="bi bi-send-check fs-2"></i>
                            </div>
                            <h4 class="fw-bold">Apply & Get Hired</h4>
                            <p class="text-muted">Apply instantly to the most suitable positions and get hired.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-5 bg-primary text-white text-center mt-5 position-relative overflow-hidden">
            <div class="container py-5 position-relative z-1">
                <h2 class="display-5 fw-bold mb-4">Are You An Employer?</h2>
                <p class="lead mb-5 text-white-50 mx-auto" style="max-width: 600px;">Join thousands of companies completely changing the way they hire. Post jobs easily and reach top-tier candidates.</p>
                <Link :href="route('register')" class="btn btn-light btn-lg px-5 text-primary fw-bold rounded-pill shadow">Post a Job Now</Link>
            </div>
            
            <!-- Decorative circles -->
            <div class="position-absolute top-0 start-0 w-100 h-100 pt-5 mt-5">
                <div class="bg-white rounded-circle position-absolute opacity-10" style="width: 300px; height: 300px; top: -100px; left: -100px;"></div>
                <div class="bg-white rounded-circle position-absolute opacity-10" style="width: 400px; height: 400px; bottom: -200px; right: -100px;"></div>
            </div>
        </section>
    </GuestLayout>
</template>
