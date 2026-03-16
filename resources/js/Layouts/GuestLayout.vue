<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div>
        <!-- Modern Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top py-3">
            <div class="container">
                <Link class="navbar-brand fw-bold text-primary fs-3" href="/">
                    <i class="bi bi-briefcase-fill me-2"></i>JobBoard
                </Link>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto fw-medium">
                        <li class="nav-item"><Link class="nav-link px-3" href="/">Home</Link></li>
                        <li class="nav-item"><Link class="nav-link px-3" :href="route('jobs.index')">Find Jobs</Link></li>
                        <li class="nav-item"><Link class="nav-link px-3" href="/about">About Us</Link></li>
                        <li class="nav-item"><Link class="nav-link px-3" href="/faq">FAQ</Link></li>
                        <li class="nav-item"><Link class="nav-link px-3" href="/contact">Contact</Link></li>
                    </ul>
                    <div class="ms-lg-3 mt-3 mt-lg-0">
                        <template v-if="$page.props.auth?.user">
                            <Link :href="route('dashboard')" class="btn btn-primary px-4 rounded-pill">Dashboard</Link>
                        </template>
                        <template v-else>
                            <Link :href="route('login')" class="btn btn-link text-decoration-none text-dark fw-medium me-3">Log in</Link>
                            <Link :href="route('register')" class="btn btn-primary px-4 rounded-pill shadow-sm">Sign Up</Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <main class="animate-fade-in">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-dark text-white py-5 mt-5">
            <div class="container pt-4">
                <div class="row gy-4">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <h4 class="fw-bold mb-3 d-flex align-items-center"><i class="bi bi-briefcase-fill text-primary me-2"></i>JobBoard</h4>
                        <p class="text-white-50 pe-lg-4">Connecting top talent with the best employers worldwide. Join us to find your dream job or the perfect candidate.</p>
                        <div class="d-flex align-items-center gap-3 mt-4">
                            <a href="#" class="text-white-50 hover-primary fs-5" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="text-white-50 hover-primary fs-5" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="#" class="text-white-50 hover-primary fs-5" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5 class="fw-bold mb-3">For Candidates</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><Link :href="route('jobs.index')" class="text-white-50 text-decoration-none hover-primary">Browse Jobs</Link></li>
                            <li class="mb-2"><Link :href="route('register')" class="text-white-50 text-decoration-none hover-primary">Register</Link></li>
                            <li class="mb-2"><Link href="/faq" class="text-white-50 text-decoration-none hover-primary">Career Tips</Link></li>
                        </ul>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5 class="fw-bold mb-3">For Employers</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><Link :href="route('register')" class="text-white-50 text-decoration-none hover-primary">Post a Job</Link></li>
                            <li class="mb-2"><Link :href="route('login')" class="text-white-50 text-decoration-none hover-primary">Log in</Link></li>
                            <li class="mb-2"><Link href="/about" class="text-white-50 text-decoration-none hover-primary">Pricing</Link></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <h5 class="fw-bold mb-3">Contact Us</h5>
                        <ul class="list-unstyled text-white-50 mt-3 mb-0">
                            <li class="d-flex align-items-start mb-3">
                                <i class="bi bi-geo-alt text-primary fs-5 me-3"></i> 
                                <span class="pt-1">123 Innovation Drive,<br>Tech City, TC 10010</span>
                            </li>
                            <li class="d-flex align-items-center mb-3">
                                <i class="bi bi-envelope text-primary fs-5 me-3"></i> 
                                <span>info@jobboard.com</span>
                            </li>
                            <li class="d-flex align-items-center">
                                <i class="bi bi-telephone text-primary fs-5 me-3"></i> 
                                <span>+234 (90) 180-4567</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <hr class="mt-4 mb-4 border-secondary opacity-25">
                <div class="text-center text-white-50 small">
                    &copy; {{ new Date().getFullYear() }} JobBoard Inc. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
.hover-primary:hover {
    color: #4F46E5 !important;
}
</style>
