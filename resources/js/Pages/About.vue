<script setup>
import { Head } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
</script>

<template>
    <Head title="About Us" />
    <GuestLayout>
        <!-- Hero Section -->
        <section class="bg-primary text-white py-5">
            <div class="container py-5 text-center">
                <h1 class="display-4 fw-bold mb-4">About JobBoard</h1>
                <p class="lead mb-0 text-white-50 mx-auto" style="max-width: 800px;">
                    We are on a mission to completely transform the hiring process, connecting top-tier talent with world-class employers through a seamless, intuitive platform.
                </p>
            </div>
        </section>

        <!-- Our Mission & Vision -->
        <section class="py-5 my-5">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Our Team" class="img-fluid rounded-4 shadow-lg">
                    </div>
                    <div class="col-lg-6">
                        <h2 class="fw-bold mb-4">Our Mission</h2>
                        <p class="text-muted fs-5 mb-5">
                            To empower professionals to find work they love, and help businesses build teams they can be proud of, by providing the most comprehensive and user-friendly job search platform in the world.
                        </p>
                        
                        <h2 class="fw-bold mb-4">Our Vision</h2>
                        <p class="text-muted fs-5 mb-0">
                            A world where everyone has access to fulfilling career opportunities regardless of their location, background, or network. We believe that talent is universal, but opportunity is not, and we are here to bridge that gap.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics -->
        <section class="py-5 bg-light">
            <div class="container py-4">
                <div class="row text-center g-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="p-3">
                            <h2 class="display-5 fw-bold text-primary mb-2">50K+</h2>
                            <p class="text-muted fs-5 mb-0">Active Users</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="p-3">
                            <h2 class="display-5 fw-bold text-primary mb-2">12K+</h2>
                            <p class="text-muted fs-5 mb-0">Companies</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="p-3">
                            <h2 class="display-5 fw-bold text-primary mb-2">100K+</h2>
                            <p class="text-muted fs-5 mb-0">Jobs Posted</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="p-3">
                            <h2 class="display-5 fw-bold text-primary mb-2">98%</h2>
                            <p class="text-muted fs-5 mb-0">Satisfaction Rate</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Values -->
        <section class="py-5 my-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Our Core Values</h2>
                    <p class="text-muted">The principles that guide everything we do</p>
                </div>
                
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="category-card p-5 text-center h-100">
                            <i class="bi bi-shield-check fs-1 text-primary mb-4 d-block"></i>
                            <h4 class="fw-bold mb-3">Integrity</h4>
                            <p class="text-muted mb-0">We operate with complete transparency and honesty in all our interactions with candidates and employers.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="category-card p-5 text-center h-100">
                            <i class="bi bi-people fs-1 text-primary mb-4 d-block"></i>
                            <h4 class="fw-bold mb-3">Community</h4>
                            <p class="text-muted mb-0">We build meaningful connections that foster career growth and business success for our global unhindered community.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="category-card p-5 text-center h-100">
                            <i class="bi bi-lightning-charge fs-1 text-primary mb-4 d-block"></i>
                            <h4 class="fw-bold mb-3">Innovation</h4>
                            <p class="text-muted mb-0">We constantly improve our technology to make the hiring process faster, fairer, and more accurate.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </GuestLayout>
</template>
