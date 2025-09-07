@extends('layouts.app')

@section('title', 'Home')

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

    /* Hero Section Styles */
    .hero-section {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        display: flex;
        align-items: center;
        color: white;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .hero-section .container {
        position: relative;
        z-index: 2;
    }

    .hero-section h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.2s forwards;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .hero-section h2 {
        font-size: 1.8rem;
        font-weight: 300;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 2rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.4s forwards;
    }

    .hero-section .lead {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 3rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.6s forwards;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .hero-section hr {
        border-color: rgba(255, 255, 255, 0.3) !important;
        opacity: 0;
        animation: fadeInUp 1s ease 0.8s forwards;
    }

    .hero-buttons {
        opacity: 0;
        animation: fadeInUp 1s ease 1s forwards;
        margin-bottom: 3rem;
    }

    .hero-contact {
        opacity: 0;
        animation: fadeInUp 1s ease 1.2s forwards;
    }

    /* Button Styles */
    .btn-custom-primary {
        background: var(--primary-color);
        border: 2px solid var(--primary-color);
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-custom-primary:hover {
        background: var(--primary-hover);
        border-color: var(--primary-hover);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(108, 99, 255, 0.4);
        color: white;
    }

    .btn-custom-outline {
        background: transparent;
        border: 2px solid white;
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-custom-outline:hover {
        background: white;
        color: var(--primary-color);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
    }

    /* Quick Contact Links */
    .hero-contact a {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .hero-contact a:hover {
        color: white;
        transform: translateY(-2px);
    }

    .hero-contact p {
        color: rgba(255, 255, 255, 0.8);
        margin-top: 1rem;
        font-size: 0.95rem;
    }

    /* Skills Section */
    .skills-section {
        padding: 100px 0;
        background: var(--bg-light);
        position: relative;
    }

    .skills-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100px;
        background: linear-gradient(to bottom, rgba(118, 75, 162, 0.1), transparent);
    }

    .skill-card {
        background: white;
        padding: 2.5rem 1.5rem;
        border-radius: 15px;
        border: none;
        transition: all 0.4s ease;
        box-shadow: var(--shadow);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .skill-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), #764ba2);
        transition: left 0.4s ease;
    }

    .skill-card:hover {
        transform: translateY(-15px);
        box-shadow: var(--shadow-hover);
    }

    .skill-card:hover::before {
        left: 0;
    }

    .skill-card i {
        color: var(--primary-color);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .skill-card:hover i {
        transform: scale(1.1) rotateY(360deg);
    }

    .skill-card h3 {
        color: var(--text-dark);
        font-weight: 600;
        margin-bottom: 0;
    }

    /* Floating Animation */
    @keyframes floating {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .skill-card:nth-child(1) {
        animation: floating 3s ease-in-out infinite;
    }

    .skill-card:nth-child(2) {
        animation: floating 3s ease-in-out infinite 1s;
    }

    .skill-card:nth-child(3) {
        animation: floating 3s ease-in-out infinite 2s;
    }

    /* Fade In Up Animation */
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

    /* Scroll Animations */
    .scroll-animate {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s ease;
    }

    .scroll-animate.animate {
        opacity: 1;
        transform: translateY(0);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 2.5rem;
        }
        
        .hero-section h2 {
            font-size: 1.4rem;
        }
        
        .hero-section .lead {
            font-size: 1rem;
        }
        
        .hero-buttons {
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }
        
        .hero-contact .d-flex {
            flex-direction: column;
            gap: 1rem;
        }
        
        .skill-card {
            margin-bottom: 2rem;
        }
    }

    /* Additional visual effects */
    .hero-section {
        background-attachment: fixed;
        background-size: cover;
        background-position: center;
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
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section">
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
            <div class="col-lg-10 text-center">
                <!-- Main Heading -->
                <h1 class="display-3 fw-bold mb-3">I'm Mark Angelo Arenas</h1>
                
                <!-- Subheading -->
                <h2 class="h2 mb-4">Web Developer</h2>
                
                <!-- Description -->
                <p class="lead mb-5">
                    Passionate about creating efficient, user-friendly solutions from backend logic 
                    to responsive interfaces. Specializing in PHP, MySQL, and JavaScript development.
                </p>
                
                <!-- Divider -->
                <hr class="w-25 mx-auto mb-5" style="border-top: 3px solid rgba(255, 255, 255, 0.3);">
                
                <!-- Action Buttons -->
                <div class="hero-buttons d-flex gap-3 justify-content-center flex-wrap">
                    <a href="/portfolio" class="btn-custom-primary">
                        <i class="fas fa-code me-2"></i>View Projects
                    </a>
                    <a href="/contact" class="btn-custom-outline">
                        <i class="fas fa-paper-plane me-2"></i>Hire Me
                    </a>
                </div>

                <!-- Quick Contact -->
                <div class="hero-contact mt-5">
                    <div class="d-flex gap-4 justify-content-center flex-wrap">
                        <a href="tel:+639510162244" class="text-decoration-none">
                            <i class="fas fa-phone-alt me-2"></i>+63 951 016 2244
                        </a>
                        <a href="mailto:markangeloarenas15@gmail.com" class="text-decoration-none">
                            <i class="fas fa-envelope me-2"></i>markangeloarenas15@gmail.com
                        </a>
                    </div>
                    <p class="mt-3 mb-0">
                        <i class="fas fa-map-marker-alt me-2"></i>Santo Tomas City, Batangas
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Preview Section -->
<section class="skills-section">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="skill-card scroll-animate">
                    <i class="fab fa-php fa-4x mb-3"></i>
                    <h3 class="h4">PHP</h3>
                    <p class="text-muted mb-0 mt-2">Server-side development</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="skill-card scroll-animate">
                    <i class="fab fa-laravel fa-4x mb-3"></i>
                    <h3 class="h4">Laravel</h3>
                    <p class="text-muted mb-0 mt-2">PHP framework</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="skill-card scroll-animate">
                    <i class="fab fa-js-square fa-4x mb-3"></i>
                    <h3 class="h4">JavaScript</h3>
                    <p class="text-muted mb-0 mt-2">Interactive frontend</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="skill-card scroll-animate">
                    <i class="fas fa-database fa-4x mb-3"></i>
                    <h3 class="h4">MySQL</h3>
                    <p class="text-muted mb-0 mt-2">Database management</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Section -->
<section id="about" class="about-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2 class="section-title text-center mb-5 scroll-animate">About Me</h2>
                <div class="row align-items-center">
                    <div class="col-lg-4 text-center mb-4 mb-lg-0">
                        <div class="about-image scroll-animate">
                           <img src="{{ asset('images/profile.jpg') }}"
                                 alt="Mark Angelo Arenas" class="profile-img">
                        </div>
                    </div>
                   <div class="col-lg-8">
    <div class="about-content scroll-animate">
        <h3 class="mb-4">Hello, I'm a Passionate Web Developer</h3>
        <p class="mb-4">
            As a fresh graduate with a strong foundation in web development, I'm excited to 
            create engaging and functional websites that provide great user experiences. My 
            academic journey and personal projects have equipped me with the skills to build 
            modern web applications from concept to deployment.
        </p>
        <p class="mb-4">
            I enjoy working with both frontend and backend technologies, always eager to 
            learn new frameworks and best practices. My goal is to contribute to meaningful 
            projects while continuously growing my expertise in the dynamic field of web development.
        </p>
        <div class="skills-tags mb-4">
            <span class="skill-tag">Laravel</span>
            <span class="skill-tag">PHP</span>
            <span class="skill-tag">JavaScript</span>
            <span class="skill-tag">MySQL</span>
            
            <span class="skill-tag">Bootstrap</span>
        </div>
        <a href="/portfolio" class="btn-custom-primary">
            <i class="fas fa-eye me-2"></i>View My Work
        </a>
    </div>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Services Section -->
<section id="services" class="services-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2 class="section-title text-center mb-5 scroll-animate">Services</h2>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="service-card scroll-animate">
                            <div class="service-icon">
                                <i class="fas fa-code"></i>
                            </div>
                            <h3>Web Development</h3>
                            <p>Creating responsive, modern websites and web applications using the latest 
                            technologies and frameworks. From simple landing pages to complex web platforms.</p>
                            <ul class="service-features">
                                <li>Custom PHP Development</li>
                                <li>Laravel Applications</li>
                                <li>Responsive Design</li>
                                <li>API Integration</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="service-card scroll-animate">
                            <div class="service-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <h3>Database Design</h3>
                            <p>Designing and optimizing database structures for maximum performance and 
                            scalability. Ensuring data integrity and efficient query operations.</p>
                            <ul class="service-features">
                                <li>MySQL Optimization</li>
                                <li>Database Architecture</li>
                                <li>Data Migration</li>
                                <li>Performance Tuning</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="service-card scroll-animate">
                            <div class="service-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h3>Frontend Development</h3>
                            <p>Building interactive, user-friendly interfaces that work seamlessly across 
                            all devices. Focus on performance, accessibility, and modern design principles.</p>
                            <ul class="service-features">
                                <li>JavaScript Applications</li>
                                <li>Vue.js Development</li>
                                <li>Mobile-First Design</li>
                                <li>UI/UX Implementation</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="service-card scroll-animate">
                            <div class="service-icon">
                                <i class="fas fa-palette"></i>
                            </div>
                            <h3>Design & Documentation</h3>
                            <p>Creating visual designs and comprehensive documentation to support web projects. 
                            From mockups to technical documentation and data analysis.</p>
                            <ul class="service-features">
                                <li>Adobe Photoshop Design</li>
                                <li>Technical Documentation</li>
                                <li>Data Analysis (Excel)</li>
                                <li>Project Reports</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Section 
<section id="portfolio" class="portfolio-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h2 class="section-title text-center mb-5 scroll-animate">Portfolio</h2>
                <div class="row g-4">
                    <div class="col-lg-6 col-md-6">
                        <div class="portfolio-item scroll-animate">
                            <div class="portfolio-image">
                                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop" 
                                     alt="Project 1" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <div class="portfolio-overlay-content">
                                        <h4>Project Title 1</h4>
                                        <p>Web Application</p>
                                        <div class="portfolio-links">
                                            <a href="#" class="btn btn-sm btn-outline-light me-2">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="#" class="btn btn-sm btn-outline-light">
                                                <i class="fab fa-github"></i> Code
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="portfolio-content">
                                <h3>E-Commerce Platform</h3>
                                <p class="text-muted mb-3">A full-featured e-commerce solution built with Laravel, featuring user authentication, payment integration, and admin dashboard.</p>
                                <div class="portfolio-tags">
                                    <span class="tag">Laravel</span>
                                    <span class="tag">MySQL</span>
                                    <span class="tag">Bootstrap</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="portfolio-item scroll-animate">
                            <div class="portfolio-image">
                                <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?w=600&h=400&fit=crop" 
                                     alt="Project 2" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <div class="portfolio-overlay-content">
                                        <h4>Project Title 2</h4>
                                        <p>Dashboard Application</p>
                                        <div class="portfolio-links">
                                            <a href="#" class="btn btn-sm btn-outline-light me-2">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="#" class="btn btn-sm btn-outline-light">
                                                <i class="fab fa-github"></i> Code
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="portfolio-content">
                                <h3>Analytics Dashboard</h3>
                                <p class="text-muted mb-3">Real-time analytics dashboard with interactive charts and data visualization, built with modern JavaScript frameworks.</p>
                                <div class="portfolio-tags">
                                    <span class="tag">Vue.js</span>
                                    <span class="tag">PHP</span>
                                    <span class="tag">Chart.js</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="portfolio-item scroll-animate">
                            <div class="portfolio-image">
                                <img src="https://images.unsplash.com/photo-1555421689-d68471e189f2?w=600&h=400&fit=crop" 
                                     alt="Project 3" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <div class="portfolio-overlay-content">
                                        <h4>Project Title 3</h4>
                                        <p>Mobile App</p>
                                        <div class="portfolio-links">
                                            <a href="#" class="btn btn-sm btn-outline-light me-2">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="#" class="btn btn-sm btn-outline-light">
                                                <i class="fab fa-github"></i> Code
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="portfolio-content">
                                <h3>Task Management System</h3>
                                <p class="text-muted mb-3">Collaborative task management application with real-time updates, team collaboration features, and project tracking.</p>
                                <div class="portfolio-tags">
                                    <span class="tag">Laravel</span>
                                    <span class="tag">WebSocket</span>
                                    <span class="tag">JavaScript</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="portfolio-item scroll-animate">
                            <div class="portfolio-image">
                                <img src="https://images.unsplash.com/photo-1517180102446-f3ece451e9d8?w=600&h=400&fit=crop" 
                                     alt="Project 4" class="img-fluid">
                                <div class="portfolio-overlay">
                                    <div class="portfolio-overlay-content">
                                        <h4>Project Title 4</h4>
                                        <p>Web Platform</p>
                                        <div class="portfolio-links">
                                            <a href="#" class="btn btn-sm btn-outline-light me-2">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="#" class="btn btn-sm btn-outline-light">
                                                <i class="fab fa-github"></i> Code
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="portfolio-content">
                                <h3>Learning Management System</h3>
                                <p class="text-muted mb-3">Complete LMS platform with course management, student tracking, and interactive learning modules.</p>
                                <div class="portfolio-tags">
                                    <span class="tag">PHP</span>
                                    <span class="tag">MySQL</span>
                                    <span class="tag">JavaScript</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>-->

<!-- Additional CSS for the new sections -->
<style>
/* Section General Styles */
.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-dark);
    position: relative;
    padding-bottom: 1rem;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-color), #764ba2);
    border-radius: 2px;
}

/* About Section */
.about-section {
    background: var(--bg-light);
}

.profile-img {
    width: 300px;
    height: 350px;
    border-radius: 200%;
    object-position: center top
    border: 10px solid var(--primary-color);
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
}

.profile-img:hover {
    transform: scale(1.05);
    box-shadow: var(--shadow-hover);
}

.about-content h3 {
    color: var(--text-dark);
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.about-content p {
    color: #666;
    line-height: 1.8;
    font-size: 1.1rem;
}

.skills-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.skill-tag {
    background: var(--primary-color);
    color: white;
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 500;
}

/* Services Section */
.services-section {
    background: white;
}

.service-card {
    background: white;
    padding: 2.5rem 1.5rem;
    border-radius: 15px;
    box-shadow: var(--shadow);
    transition: all 0.4s ease;
    height: 100%;
    border: 1px solid rgba(0,0,0,0.05);
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-hover);
}

.service-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-color), #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: white;
    font-size: 2rem;
    transition: all 0.3s ease;
}

.service-card:hover .service-icon {
    transform: rotateY(360deg);
}

.service-card h3 {
    color: var(--text-dark);
    font-weight: 600;
    margin-bottom: 1rem;
}

.service-card p {
    color: #666;
    line-height: 1.7;
    margin-bottom: 1.5rem;
}

.service-features {
    list-style: none;
    padding: 0;
    margin: 0;
}

.service-features li {
    color: #666;
    padding: 0.3rem 0;
    position: relative;
    padding-left: 1.5rem;
}

.service-features li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: var(--primary-color);
    font-weight: bold;
}

/* Portfolio Section */
.portfolio-section {
    background: var(--bg-light);
}

.portfolio-item {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: all 0.4s ease;
    margin-bottom: 2rem;
}

.portfolio-item:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-hover);
}

.portfolio-image {
    position: relative;
    overflow: hidden;
}

.portfolio-image img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: all 0.4s ease;
}

.portfolio-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(108, 99, 255, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
}

.portfolio-item:hover .portfolio-overlay {
    opacity: 1;
}

.portfolio-item:hover .portfolio-image img {
    transform: scale(1.1);
}

.portfolio-overlay-content {
    text-align: center;
    color: white;
}

.portfolio-overlay-content h4 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.portfolio-content {
    padding: 1.5rem;
}

.portfolio-content h3 {
    color: var(--text-dark);
    font-weight: 600;
    margin-bottom: 0.8rem;
}

.portfolio-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.tag {
    background: rgba(108, 99, 255, 0.1);
    color: var(--primary-color);
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 500;
}

/* Contact Section */
.contact-section {
    background: var(--text-dark);
    color: white;
}

.contact-section .section-title {
    color: white;
}

.contact-section .section-title::after {
    background: linear-gradient(90deg, white, rgba(255,255,255,0.7));
}

.contact-info h3 {
    color: white;
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.contact-info p {
    color: rgba(255,255,255,0.8);
    line-height: 1.8;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 2rem;
}

.contact-icon {
    width: 50px;
    height: 50px;
    background: var(--primary-color);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    flex-shrink: 0;
}

.contact-details h4 {
    color: white;
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.contact-details a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: color 0.3s ease;
}

.contact-details a:hover {
    color: white;
}

.social-links {
    display: flex;
    gap: 1rem;
}

.social-link {
    width: 45px;
    height: 45px;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: var(--primary-color);
    transform: translateY(-3px);
    color: white;
}

/* Contact Form */
.contact-form-container {
    background: rgba(255,255,255,0.05);
    padding: 2rem;
    border-radius: 15px;
    backdrop-filter: blur(10px);
}

.contact-form .form-label {
    color: white;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.contact-form .form-control {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 10px;
    padding: 0.8rem 1rem;
    color: white;
    transition: all 0.3s ease;
}

.contact-form .form-control:focus {
    background: rgba(255,255,255,0.15);
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
    color: white;
}

.contact-form .form-control::placeholder {
    color: rgba(255,255,255,0.6);
}

/* Responsive Design */
@media (max-width: 768px) {
    .section-title {
        font-size: 2rem;
    }
    
    .profile-img {
        width: 250px;
        height: 250px;
    }
    
    .skills-tags {
        justify-content: center;
    }
    
    .portfolio-item {
        margin-bottom: 1.5rem;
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
        justify-content: center;
    }
}
</style>
<!-- Additional JavaScript for animations -->
<script>
document.addEventListener('DOMContentLoaded', function() {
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

    // Smooth scrolling for internal links
    document.querySelectorAll('a[href^="/"]').forEach(anchor => {
        if (anchor.hostname === window.location.hostname) {
            anchor.addEventListener('click', function (e) {
                // Only prevent default for hash links
                if (this.getAttribute('href').includes('#')) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href').split('#')[1]);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        }
    });
});


</script>
@endsection