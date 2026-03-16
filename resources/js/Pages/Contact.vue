<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: ''
});

const submit = () => {
    form.post(route('contact.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset()
    });
};
</script>

<template>
    <Head title="Contact Us" />
    <GuestLayout>
        
        <!-- Header Section -->
        <section class="bg-primary text-white py-5">
            <div class="container py-4 text-center">
                <h1 class="display-4 fw-bold mb-3">Get in Touch</h1>
                <p class="lead mb-0 text-white-50 mx-auto" style="max-width: 600px;">
                    Have questions or feedback? We'd love to hear from you. Fill out the form below and our team will get back to you within 24 hours.
                </p>
            </div>
        </section>

        <!-- Main Content Section -->
        <section class="py-5 my-4">
            <div class="container">
                <div class="row g-5">
                    
                    <!-- Contact Information column -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                            <div class="card-body p-5">
                                <h3 class="fw-bold mb-4">Contact Information</h3>
                                
                                <div class="d-flex align-items-start mb-4">
                                    <div class="bg-light rounded-circle p-3 me-3 text-primary d-flex align-items-center justify-content-center">
                                        <i class="bi bi-geo-alt fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Our Location</h5>
                                        <p class="text-muted mb-0">123 Innovation Drive,<br>Tech City, TC 10010, USA</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-start mb-4">
                                    <div class="bg-light rounded-circle p-3 me-3 text-primary d-flex align-items-center justify-content-center">
                                        <i class="bi bi-envelope fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Email Address</h5>
                                        <p class="text-muted mb-0">info@jobboard.com<br>support@jobboard.com</p>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-start mb-5">
                                    <div class="bg-light rounded-circle p-3 me-3 text-primary d-flex align-items-center justify-content-center">
                                        <i class="bi bi-telephone fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Phone Number</h5>
                                        <p class="text-muted mb-0">+1 (555) 123-4567<br>Mon-Fri 9am-6pm EST</p>
                                    </div>
                                </div>

                                <h5 class="fw-bold mb-3">Follow Us</h5>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-outline-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px"><i class="bi bi-facebook"></i></a>
                                    <a href="#" class="btn btn-outline-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px"><i class="bi bi-twitter-x"></i></a>
                                    <a href="#" class="btn btn-outline-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px"><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form Column -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                            <div class="card-body p-5">
                                <h3 class="fw-bold mb-4">Send us a Message</h3>
                                
                                <div v-if="$page.props.flash?.success" class="alert alert-success border-0 rounded-3 mb-4">
                                    <i class="bi bi-check-circle-fill me-2"></i> {{ $page.props.flash.success }}
                                </div>

                                <form @submit.prevent="submit">
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-dark">Your Name</label>
                                            <input type="text" v-model="form.name" class="form-control form-control-lg bg-light border-0" :class="{ 'is-invalid': form.errors.name }" required>
                                            <div class="invalid-feedback">{{ form.errors.name }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium text-dark">Your Email</label>
                                            <input type="email" v-model="form.email" class="form-control form-control-lg bg-light border-0" :class="{ 'is-invalid': form.errors.email }" required>
                                            <div class="invalid-feedback">{{ form.errors.email }}</div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-medium text-dark">Subject</label>
                                        <input type="text" v-model="form.subject" class="form-control form-control-lg bg-light border-0" :class="{ 'is-invalid': form.errors.subject }" required>
                                        <div class="invalid-feedback">{{ form.errors.subject }}</div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-medium text-dark">Message</label>
                                        <textarea v-model="form.message" rows="5" class="form-control form-control-lg bg-light border-0" :class="{ 'is-invalid': form.errors.message }" required></textarea>
                                        <div class="invalid-feedback">{{ form.errors.message }}</div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill px-4" :disabled="form.processing">
                                        <span v-if="form.processing" class="spinner-border spinner-border-sm me-2" role="status"></span>
                                        Send Message <i v-if="!form.processing" class="bi bi-send ms-2"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        
        <!-- Map Section (Optional Placeholder) -->
        <section class="mb-0">
            <div class="w-100 bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                <div class="text-center text-muted">
                    <i class="bi bi-map fs-1 mb-2 d-block"></i>
                    <p class="mb-0 fw-medium">Google Maps Integration Area</p>
                </div>
            </div>
        </section>

    </GuestLayout>
</template>
