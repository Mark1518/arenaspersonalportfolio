@extends('layouts.app')

@section('title', 'About Mark')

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
        --hobby-color: #28a745;
        --hobby-hover: #218838;
    }

    body {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        line-height: 1.6;
        background: var(--bg-light);
    }

    /* Hero Section */
    .about-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 120px 0 80px;
        position: relative;
        overflow: hidden;
    }

    .about-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .about-hero .container {
        position: relative;
        z-index: 2;
    }

    .about-hero h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.2s forwards;
    }

    .about-hero p {
        font-size: 1.2rem;
        opacity: 0.9;
        opacity: 0;
        animation: fadeInUp 1s ease 0.4s forwards;
    }

    /* Profile Card */
    .profile-card {
        background: white;
        border-radius: 20px;
        box-shadow: var(--shadow);
        border: none;
        overflow: hidden;
        transform: translateY(-50px);
        margin-bottom: 50px;
        transition: all 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-60px);
        box-shadow: var(--shadow-hover);
    }

    .profile-card .card-body {
        padding: 2.5rem;
    }

    .profile-image {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid var(--primary-color);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(108, 99, 255, 0.3);
    }

    .profile-image:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 35px rgba(108, 99, 255, 0.4);
    }

    .profile-card h2 {
        color: var(--text-dark);
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .profile-card .text-muted {
        color: var(--primary-color) !important;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .social-link {
        width: 50px;
        height: 50px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .social-link:hover {
        background: var(--primary-hover);
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(108, 99, 255, 0.4);
        color: white;
    }

    .contact-info {
        background: var(--bg-light);
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 1rem;
    }

    .contact-info p {
        margin-bottom: 0.8rem;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        font-weight: 500;
    }

    .contact-info i {
        color: var(--primary-color);
        margin-right: 0.8rem;
        width: 20px;
    }

    /* Content Cards */
    .content-card {
        background: white;
        border-radius: 20px;
        box-shadow: var(--shadow);
        border: none;
        margin-bottom: 2rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .content-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .content-card .card-body {
        padding: 2.5rem;
    }

    .content-card h3 {
        color: var(--text-dark);
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.8rem;
    }

    .content-card h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-color), #764ba2);
        border-radius: 2px;
    }

    .content-card p {
        color: #666;
        line-height: 1.8;
        font-size: 1.1rem;
    }

    /* Skills Section */
    .skills-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .skill-item {
        background: var(--bg-light);
        padding: 1.5rem;
        border-radius: 15px;
        border-left: 4px solid var(--primary-color);
        transition: all 0.3s ease;
    }

    .skill-item:hover {
        background: white;
        transform: translateX(10px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .skill-item strong {
        color: var(--text-dark);
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .skill-item {
        color: #666;
    }

    /* Hobbies Section */
    .hobbies-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    .hobby-item {
        background: linear-gradient(135deg, var(--hobby-color) 0%, #20c997 100%);
        padding: 2rem;
        border-radius: 15px;
        color: white;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .hobby-item::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .hobby-item:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 15px 30px rgba(40, 167, 69, 0.3);
    }

    .hobby-item:hover::before {
        top: -60%;
        right: -60%;
        transform: scale(1.2);
    }

    .hobby-item i {
        font-size: 3rem;
        margin-bottom: 1rem;
        position: relative;
        z-index: 2;
    }

    .hobby-item h4 {
        font-weight: 700;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }

    .hobby-item p {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-bottom: 0;
        position: relative;
        z-index: 2;
        color: white !important;
    }

    /* Special styling for different hobbies */
    .hobby-photography {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    }

    .hobby-photography:hover {
        box-shadow: 0 15px 30px rgba(255, 107, 107, 0.3);
    }

    .hobby-drawing {
        background: linear-gradient(135deg, #a55eea 0%, #8854d0 100%);
    }

    .hobby-drawing:hover {
        box-shadow: 0 15px 30px rgba(165, 94, 234, 0.3);
    }

    .hobby-gaming {
        background: linear-gradient(135deg, #26de81 0%, #20bf6b 100%);
    }

    .hobby-gaming:hover {
        box-shadow: 0 15px 30px rgba(38, 222, 129, 0.3);
    }

    /* Education Section */
    .education-item {
        background: linear-gradient(135deg, var(--primary-color), #764ba2);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .education-item::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .education-item:hover::before {
        top: -60%;
        right: -60%;
        transform: scale(1.2);
    }

    .education-item strong {
        font-size: 1.3rem;
        display: block;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }

    .education-item li:last-child {
        position: relative;
        z-index: 2;
        opacity: 0.9;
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

    /* Floating particles */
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

    /* Responsive Design */
    @media (max-width: 768px) {
        .about-hero h1 {
            font-size: 2.2rem;
        }
        
        .about-hero {
            padding: 100px 0 60px;
        }
        
        .profile-card {
            transform: translateY(-30px);
            margin-bottom: 30px;
        }
        
        .profile-card:hover {
            transform: translateY(-35px);
        }
        
        .profile-image {
            width: 150px;
            height: 150px;
        }
        
        .skills-grid, .hobbies-grid {
            grid-template-columns: 1fr;
        }
        
        .social-links {
            flex-wrap: wrap;
        }
    }

    /* Additional visual enhancements */
    .content-section {
        padding: 80px 0;
    }

    .section-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
        border: none;
        margin: 3rem 0;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="about-hero">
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
    
    <div class="container text-center">
        <h1>About Mark Angelo Arenas</h1>
        <p class="lead">Passionate Full Stack Web Developer from Batangas</p>
    </div>
</section>

<!-- Main Content -->
<section class="content-section">
    <div class="container">
        <div class="row">
            <!-- Profile Card -->
            <div class="col-lg-4 mb-4">
                <div class="card profile-card scroll-animate">
                    <div class="card-body text-center">
                        <img src="{{ asset('images/mark.jpg') }}" 
                             class="profile-image" 
                             alt="Mark Angelo Arenas">
                        <h2 class="h4">Mark Angelo Arenas</h2>
                        <p class="text-muted">Full Stack Web Developer</p>
                        
                        <div class="social-links">
                            <a href="https://github.com/markangeloarenas" class="social-link">
                                <i class="fab fa-github fa-lg"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/markangeloarenas" class="social-link">
                                <i class="fab fa-linkedin fa-lg"></i>
                            </a>
                            <a href="tel:+639510162244" class="social-link">
                                <i class="fas fa-phone fa-lg"></i>
                            </a>
                        </div>
                        
                        <div class="contact-info">
                            <p><i class="fas fa-map-marker-alt"></i> Santo Tomas City, Batangas</p>
                            <p><i class="fas fa-envelope"></i> markangeloarenas15@gmail.com</p>
                            <p><i class="fas fa-graduation-cap"></i> BS Information Technology</p>
                            <p><i class="fas fa-calendar"></i> Graduating 2025</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content Column -->
            <div class="col-lg-8">
                <!-- Objective Card -->
                <div class="card content-card scroll-animate">
                    <div class="card-body">
                        <h3><i class="fas fa-bullseye me-3" style="color: var(--primary-color);"></i>Objective</h3>
                        <p>Dedicated Web Developer with hands-on experience in PHP, MySQL, and JavaScript, seeking an entry-level role to build scalable web applications. Passionate about creating efficient, user-friendly solutions that make a real impact.</p>
                        <p>Currently pursuing a Bachelor's degree in Information Technology with a focus on modern web development practices and emerging technologies.</p>
                    </div>
                </div>

                <hr class="section-divider">

                <!-- Technical Skills Card -->
                <div class="card content-card scroll-animate">
                    <div class="card-body">
                        <h3><i class="fas fa-code me-3" style="color: var(--primary-color);"></i>Technical Skills</h3>
                        <div class="skills-grid">
                            <div class="skill-item">
                                <strong><i class="fas fa-desktop me-2"></i>Front-End:</strong>
                                HTML5, CSS3, Bootstrap, JavaScript, Responsive Design
                            </div>
                            <div class="skill-item">
                                <strong><i class="fas fa-server me-2"></i>Back-End:</strong>
                                PHP, MySQL, Laravel Framework, RESTful APIs
                            </div>
                            <div class="skill-item">
                                <strong><i class="fas fa-tools me-2"></i>Tools & Environment:</strong>
                                Git, VS Code, XAMPP, GitHub, Command Line
                            </div>
                            <div class="skill-item">
                                <strong><i class="fas fa-users me-2"></i>Soft Skills:</strong>
                                Problem-Solving, Teamwork, Communication, Adaptability
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="section-divider">

                <!-- Personal Interests & Hobbies Card -->
                <div class="card content-card scroll-animate">
                    <div class="card-body">
                        <h3><i class="fas fa-heart me-3" style="color: var(--hobby-color);"></i>Personal Interests & Hobbies</h3>
                        <p>When I'm not coding, I enjoy exploring creative outlets and engaging in activities that help me unwind and stay inspired. These hobbies not only provide balance but also contribute to my creativity and problem-solving skills as a developer.</p>
                        
                        <div class="hobbies-grid">
                            <div class="hobby-item hobby-photography">
                                <i class="fas fa-camera"></i>
                                <h4>Photography</h4>
                                <p>Capturing moments and exploring composition, lighting, and visual storytelling through the lens.</p>
                            </div>
                            <div class="hobby-item hobby-drawing">
                                <i class="fas fa-paint-brush"></i>
                                <h4>Drawing</h4>
                                <p>Expressing creativity through sketches and digital art, enhancing my eye for design and aesthetics.</p>
                            </div>
                            <div class="hobby-item hobby-gaming">
                                <i class="fas fa-gamepad"></i>
                                <h4>Mobile Legends</h4>
                                <p>Strategic gaming that sharpens quick thinking, teamwork, and decision-making under pressure.</p>
                            </div>
                        </div>
                    </div>
                </div>

                
                <hr class="section-divider">

                <!-- Education Card -->
                <div class="card content-card scroll-animate">
                    <div class="card-body">
                        <h3><i class="fas fa-graduation-cap me-3" style="color: var(--primary-color);"></i>Education</h3>
                        
                        <!-- College Education -->
                        <div class="education-item mb-3">
                            <strong>Bachelor of Science in Information Technology</strong>
                            <div class="mt-2">
                                <i class="fas fa-university me-2"></i>National University Laguna
                            </div>
                        </div>

                        <div class="education-item mb-3">
                            <strong>General Academic strand </strong>
                            <div class="mt-2">
                                <i class="fas fa-university me-2"></i>Pinagturilan National Senior High School
                            </div>
                             </div>
                            
                         <div class="education-item mb-3">
                            <strong>Secondary</strong>
                            <div class="mt-2">
                                <i class="fas fa-university me-2"></i>Pinagturilan National  High School
                            </div> </div>
                       <div class="education-item mb-3">
                            <strong>Primary</strong>
                            <div class="mt-2">
                                <i class="fas fa-university me-2"></i>Bagong Sikat Elementary School
                            </div>
</section>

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

    // Animate progress bars when they come into view
    function animateProgressBars() {
        const progressBars = document.querySelectorAll('.progress-bar');
        
        progressBars.forEach(bar => {
            const barTop = bar.getBoundingClientRect().top;
            
            if (barTop < window.innerHeight - 100) {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                    bar.style.transition = 'width 1s ease-in-out';
                }, 200);
            }
        });
    }

    window.addEventListener('scroll', animateProgressBars);
    animateProgressBars();
});
</script>
@endsection