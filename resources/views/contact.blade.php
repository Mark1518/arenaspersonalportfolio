@extends('layouts.app')

@section('title', 'Contact Me')

@section('styles')
<style>
    :root {
        --primary-color: #6c63ff;
        --primary-hover: #5a52ff;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --bg-light: #f8f9fa;
        --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        --shadow-hover: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    body {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        line-height: 1.6;
    }

    /* Contact Hero Section */
    .contact-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 120px 0 80px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .contact-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .contact-hero .container {
        position: relative;
        z-index: 2;
    }

    .contact-hero h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.2s forwards;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .contact-hero .lead {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 2rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.4s forwards;
    }

    .contact-hero .divider {
        width: 80px;
        height: 4px;
        background: rgba(255, 255, 255, 0.8);
        margin: 0 auto 2rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.6s forwards;
    }

    /* Particle effect background */
    .particles {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        top: 0;
        bottom: 0;
        z-index: 1;
    }

    .particle {
        position: absolute;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); opacity: 1; }
        50% { transform: translateY(-100px) rotate(180deg); opacity: 0.5; }
    }

    /* Main Contact Section */
    .main-contact-section {
        padding: 80px 0;
        background: var(--bg-light);
        position: relative;
    }

    .main-contact-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100px;
        background: linear-gradient(to bottom, rgba(118, 75, 162, 0.1), transparent);
    }

    /* Contact Info Card */
    .contact-info-card {
        background: rgb(219, 214, 214);
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: var(--shadow);
        transition: all 0.4s ease;
        height: 100%;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .contact-info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), #764ba2);
        transition: left 0.4s ease;
    }

    .contact-info-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-hover);
    }

    .contact-info-card:hover::before {
        left: 0;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 2rem;
        padding: 1rem 0;
        transition: all 0.3s ease;
    }

    .contact-item:hover {
        transform: translateX(10px);
    }

    .contact-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color), #764ba2);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
        flex-shrink: 0;
        color: white;
        font-size: 1.5rem;
        transition: all 0.3s ease;
    }

    .contact-item:hover .contact-icon {
        transform: rotateY(360deg);
        box-shadow: 0 10px 20px rgba(108, 99, 255, 0.3);
    }

    .contact-details h3 {
        color: var(--text-dark);
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .contact-details p {
        color: var(--text-muted);
        margin: 0;
        font-size: 0.95rem;
    }

    .contact-details a {
        color: var(--text-muted);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .contact-details a:hover {
        color: var(--primary-color);
    }

    /* Social Links */
    .social-section {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(0,0,0,0.1);
        text-align: center;
    }

    .social-section h4 {
        color: var(--text-dark);
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 1rem;
    }

    .social-link {
        width: 50px;
        height: 50px;
        background: rgba(108, 99, 255, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 1.2rem;
    }

    .social-link:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(108, 99, 255, 0.3);
    }

    /* Contact Form Card */
    .contact-form-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: var(--shadow);
        transition: all 0.4s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .contact-form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), #764ba2);
        transition: left 0.4s ease;
    }

    .contact-form-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .contact-form-card:hover::before {
        left: 0;
    }

    /* Form Styles */
    .form-label {
        color: var(--text-dark);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fafbfc;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.15);
        background: white;
    }

    /* Custom Button */
    .btn-custom-primary {
        background: linear-gradient(135deg, var(--primary-color), #764ba2);
        border: none;
        color: white;
        padding: 14px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .btn-custom-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(108, 99, 255, 0.4);
        color: white;
    }

    .btn-custom-primary:active {
        transform: translateY(-1px);
    }

    .btn-custom-primary:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    /* Success Modal Styles */
    .modal-content {
        border-radius: 20px;
        border: none;
        overflow: hidden;
    }

    .modal-header {
        background: linear-gradient(135deg, var(--primary-color), #764ba2);
        color: white;
        border: none;
    }

    .modal-body {
        padding: 2rem;
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #28a745, #20c997);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: white;
        font-size: 2.5rem;
        animation: successPulse 0.6s ease;
    }

    @keyframes successPulse {
        0% { transform: scale(0); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .scroll-animate {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s ease;
    }

    .scroll-animate.animate {
        opacity: 1;
        transform: translateY(0);
    }

    /* Loading Animation */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .fa-spin {
        animation: spin 1s linear infinite;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .contact-hero h1 {
            font-size: 2.5rem;
        }

        .contact-hero .lead {
            font-size: 1rem;
        }

        .contact-info-card,
        .contact-form-card {
            padding: 1.5rem;
        }

        .contact-item {
            flex-direction: column;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .contact-icon {
            margin: 0 auto 1rem;
        }

        .social-links {
            flex-wrap: wrap;
        }

        .main-contact-section {
            padding: 60px 0;
        }
    }
</style>
@endsection

@section('content')
<!-- Contact Hero Section -->
<section class="contact-hero">
    <!-- Animated particles background -->
    <div class="particles">
        <div class="particle" style="left: 10%; width: 6px; height: 6px; animation-delay: 0s;"></div>
        <div class="particle" style="left: 20%; width: 8px; height: 8px; animation-delay: 2s;"></div>
        <div class="particle" style="left: 30%; width: 4px; height: 4px; animation-delay: 4s;"></div>
        <div class="particle" style="left: 40%; width: 10px; height: 10px; animation-delay: 1s;"></div>
        <div class="particle" style="left: 50%; width: 6px; height: 6px; animation-delay: 3s;"></div>
        <div class="particle" style="left: 60%; width: 8px; height: 8px; animation-delay: 5s;"></div>
        <div class="particle" style="left: 70%; width: 5px; height: 5px; animation-delay: 2s;"></div>
        <div class="particle" style="left: 80%; width: 7px; height: 7px; animation-delay: 4s;"></div>
        <div class="particle" style="left: 90%; width: 9px; height: 9px; animation-delay: 1s;"></div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-3">Get In Touch</h1>
                <p class="lead">Have a project in mind or want to discuss opportunities? I'd love to hear from you!</p>
                <div class="divider"></div>
            </div>
        </div>
    </div>
</section>

<!-- Main Contact Section -->
<section class="main-contact-section">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="contact-info-card scroll-animate">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Location</h3>
                            <p>Santo Tomas City, Batangas</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Phone</h3>
                            <p><a href="tel:+639510162244">+63 951 016 2244</a></p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Email</h3>
                            <p><a href="mailto:markangeloarenas15@gmail.com">markangeloarenas15@gmail.com</a></p>
                        </div>
                    </div>

                    <div class="social-section">
                        <h4>Connect With Me</h4>
                        <div class="social-links">
                            <a href="https://github.com/Mark-0118" class="social-link" target="_blank" rel="noopener">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/markangeloarenas" class="social-link" target="_blank" rel="noopener">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="https://twitter.com/yourhandle" class="social-link" target="_blank" rel="noopener">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="contact-form-card scroll-animate">
                    <div class="mb-4">
                        <h2 class="h3 mb-2" style="color: var(--text-dark); font-weight: 600;">Let's Work Together</h2>
                        <p style="color: var(--text-muted);">Fill out the form below and I'll get back to you as soon as possible.</p>
                    </div>

                    <form id="contactForm" action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-12">
                                <label for="subject" class="form-label">Subject *</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control" id="message" name="message" rows="6" required placeholder="Tell me about your project or how I can help you..."></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-custom-primary">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h3 class="mb-3" style="color: var(--text-dark); font-weight: 600;">Message Sent Successfully!</h3>
                <p class="mb-4" style="color: var(--text-muted);">Thank you for reaching out. I'll get back to you within 24 hours.</p>
                <button type="button" class="btn-custom-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    const submitBtn = contactForm.querySelector('button[type="submit"]');
    
    // Scroll animations
    function animateOnScroll() {
        const elements = document.querySelectorAll('.scroll-animate');
        
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                element.classList.add('animate');
            }
        });
    }

    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Run on page load
    
    // Contact form submission
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Store original button text and disable form
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
        
        // Create FormData object
        const formData = new FormData(contactForm);
        
        // Get CSRF token
        const csrfToken = contactForm.querySelector('input[name="_token"]').value;
        
        // Set up headers
        const headers = new Headers();
        headers.append('X-CSRF-TOKEN', csrfToken);
        headers.append('Accept', 'application/json');
        
        // Make the AJAX request
        fetch(contactForm.action, {
            method: 'POST',
            headers: headers,
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Show success modal
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
                
                // Reset form
                contactForm.reset();
                
                // Add success animation to form
                contactForm.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    contactForm.style.transform = 'scale(1)';
                }, 200);
                
            } else {
                throw new Error(data.message || 'Unknown error occurred');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            // Show error message
            const errorMsg = document.createElement('div');
            errorMsg.className = 'alert alert-danger mt-3';
            errorMsg.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>There was an error sending your message. Please try again or contact me directly.';
            
            // Remove any existing error messages
            const existingError = contactForm.querySelector('.alert-danger');
            if (existingError) {
                existingError.remove();
            }
            
            contactForm.appendChild(errorMsg);
            
            // Auto-hide error message after 5 seconds
            setTimeout(() => {
                errorMsg.style.opacity = '0';
                setTimeout(() => errorMsg.remove(), 300);
            }, 5000);
        })
        .finally(() => {
            // Reset button state
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        });
    });
    
    // Form input animations
    const formInputs = document.querySelectorAll('.form-control');
    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });
    
    // Modal cleanup
    const successModal = document.getElementById('successModal');
    if (successModal) {
        successModal.addEventListener('hidden.bs.modal', function() {
            // Reset any animations or states if needed
        });
    }
});
</script>
@endpush