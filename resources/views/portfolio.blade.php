
@extends('layouts.app')

@section('title', 'Projects')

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
        --gradient-primary: linear-gradient(135deg, var(--primary-color), #764ba2);
    }

    body {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        line-height: 1.6;
        background: var(--bg-light);
    }

    /* Hero Section */
    .portfolio-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 120px 0 80px;
        position: relative;
        overflow: hidden;
    }

    .portfolio-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        z-index: 1;
    }

    .portfolio-hero .container {
        position: relative;
        z-index: 2;
    }

    .portfolio-hero h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.2s forwards;
    }

    .portfolio-hero p {
        font-size: 1.3rem;
        opacity: 0.9;
        margin-bottom: 2rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.4s forwards;
    }

    .stats-container {
        display: flex;
        justify-content: center;
        gap: 3rem;
        opacity: 0;
        animation: fadeInUp 1s ease 0.6s forwards;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        display: block;
        color: white;
    }

    .stat-label {
        font-size: 1rem;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Projects Section */
    .projects-section {
        padding: 100px 0;
        position: relative;
    }

    .section-title {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1rem;
        position: relative;
    }

    .section-subtitle {
        text-align: center;
        color: var(--text-muted);
        font-size: 1.1rem;
        margin-bottom: 4rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Project Cards */
    .project-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.4s ease;
        border: none;
        margin-bottom: 3rem;
        position: relative;
    }

    .project-card:hover {
        transform: translateY(-15px);
        box-shadow: var(--shadow-hover);
    }

    .project-header {
        background: var(--gradient-primary);
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .project-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transition: all 0.4s ease;
    }

    .project-card:hover .project-header::before {
        top: -60%;
        right: -60%;
        transform: scale(1.3);
    }

    .project-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
        position: relative;
        z-index: 2;
    }

    .project-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }

    .project-type {
        opacity: 0.9;
        font-size: 1rem;
        position: relative;
        z-index: 2;
    }

    .project-body {
        padding: 2.5rem;
    }

    .tech-stack {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 2rem;
    }

    .tech-badge {
        background: rgba(108, 99, 255, 0.1);
        color: var(--primary-color);
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        border: 1px solid rgba(108, 99, 255, 0.2);
        transition: all 0.3s ease;
    }

    .tech-badge:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-2px);
    }

    .project-features {
        list-style: none;
        padding: 0;
        margin-bottom: 2rem;
    }

    .project-features li {
        padding: 0.8rem 0;
        position: relative;
        padding-left: 2rem;
        color: #666;
        line-height: 1.6;
        border-bottom: 1px solid #f0f0f0;
    }

    .project-features li:last-child {
        border-bottom: none;
    }

    .project-features li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 12px;
        height: 12px;
        background: var(--gradient-primary);
        border-radius: 50%;
    }

    .project-metrics {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid var(--bg-light);
    }

    .metric-item {
        text-align: center;
        padding: 1rem;
        background: var(--bg-light);
        border-radius: 10px;
    }

    .metric-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary-color);
        display: block;
    }

    .metric-label {
        font-size: 0.85rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 0.5rem;
    }

    .project-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
    }

    .btn-project {
        padding: 0.8rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary-custom {
        background: var(--gradient-primary);
        color: white;
        border: 2px solid transparent;
    }

    .btn-primary-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(108, 99, 255, 0.4);
        color: white;
    }

    .btn-outline-custom {
        background: transparent;
        color: var(--primary-color);
        border: 2px solid var(--primary-color);
    }

    .btn-outline-custom:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-3px);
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

    /* Scroll animations */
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

    /* CTA Section */
    .cta-section {
        background: var(--text-dark);
        color: white;
        padding: 80px 0;
        position: relative;
    }

    .cta-section h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .cta-section p {
        font-size: 1.2rem;
        opacity: 0.9;
        margin-bottom: 2rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .portfolio-hero h1 {
            font-size: 2.5rem;
        }
        
        .portfolio-hero {
            padding: 100px 0 60px;
        }
        
        .stats-container {
            flex-direction: column;
            gap: 2rem;
        }
        
        .project-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .btn-project {
            width: 100%;
            justify-content: center;
            max-width: 250px;
        }
        
        .project-metrics {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .tech-stack {
            justify-content: center;
        }
    }

    /* Additional visual enhancements */
    .projects-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100px;
        background: linear-gradient(to bottom, rgba(118, 75, 162, 0.05), transparent);
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="portfolio-hero">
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
        <h1>My Projects</h1>
        <p class="lead">Showcasing innovative solutions and technical expertise through real-world applications</p>
        
        <div class="stats-container">
            <div class="stat-item">
                <span class="stat-number">3+</span>
                <span class="stat-label">Major Projects</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">1</span>
                <span class="stat-label">Published Game</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">5+</span>
                <span class="stat-label">Technologies</span>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section class="projects-section">
    <div class="container">
        <h2 class="section-title scroll-animate">Featured Projects</h2>
        <p class="section-subtitle scroll-animate">
            Each project represents a unique challenge solved with innovative thinking and modern web technologies
        </p>
        
        <div class="row">
            <!-- Project 1 -->
            <div class="col-lg-4 mb-4">
                <div class="project-card scroll-animate">
                    <div class="project-header">
                        <div class="project-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="project-title">Manpower Management System</h3>
                        <p class="project-type">Enterprise Web Application</p>
                    </div>
                    
                    <div class="project-body">
                        <div class="tech-stack">
                            <span class="tech-badge">PHP</span>
                            <span class="tech-badge">MySQL</span>
                            <span class="tech-badge">JavaScript</span>
                            <span class="tech-badge">Bootstrap</span>
                           
                        </div>
                        
                        <ul class="project-features">
                            <li><strong>Secure Authentication:</strong> Developed role-based dashboards with multi-level user access control</li>
                            <li><strong>Performance Optimization:</strong> Reduced manual attendance tracking time by 50% through automation</li>
                            <li><strong>Industry Recognition:</strong> Successfully presented to Honda's development team for potential implementation</li>
                            <li><strong>Real-time Processing:</strong> Implemented live data updates and instant report generation</li>
                        </ul>
                        
                        <div class="project-metrics">
                            <div class="metric-item">
                                <span class="metric-value">50%</span>
                                <span class="metric-label">Time Saved</span>
                            </div>
                            <div class="metric-item">
                                <span class="metric-value">3</span>
                                <span class="metric-label">User Roles</span>
                            </div>
                            <div class="metric-item">
                                <span class="metric-value">100%</span>
                                <span class="metric-label">Secure</span>
                            </div>
                        </div>
                        
                        <div class="project-actions">
                            
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Project 2 -->
            <div class="col-lg-4 mb-4">
                <div class="project-card scroll-animate">
                    <div class="project-header">
                        <div class="project-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h3 class="project-title">Automated Calendar System</h3>
                        <p class="project-type">University Management Platform</p>
                    </div>
                    
                    <div class="project-body">
                        <div class="tech-stack">
                            <span class="tech-badge">PHP</span>
                            <span class="tech-badge">MySQL</span>
                            <span class="tech-badge">Bootstrap</span>
                            <span class="tech-badge">jQuery</span>
                            <span class="tech-badge">CSS3</span>
                        </div>
                        
                        <ul class="project-features">
                            <li><strong>Full-Stack Development:</strong> Complete scheduling application built for NU Laguna administration</li>
                            <li><strong>Smart Automation:</strong> Automated conflict detection improved scheduling efficiency by 40%</li>
                            <li><strong>Responsive Design:</strong> Intuitive UI designed with Bootstrap for seamless cross-device experience</li>
                            <li><strong>Database Optimization:</strong> Efficient MySQL queries for real-time schedule management</li>
                        </ul>
                        
                        <div class="project-metrics">
                            <div class="metric-item">
                                <span class="metric-value">40%</span>
                                <span class="metric-label">Efficiency</span>
                            </div>
                            <div class="metric-item">
                                <span class="metric-value">0</span>
                                <span class="metric-label">Conflicts</span>
                            </div>
                            <div class="metric-item">
                                <span class="metric-value">24/7</span>
                                <span class="metric-label">Available</span>
                            </div>
                        </div>
                        
                        <div class="project-actions">
                           
                        </div>
                    </div>
                </div>
            </div>
            




            <!-- Project 3 -->
            <div class="col-lg-4 mb-4">
                <div class="project-card scroll-animate">
                    <div class="project-header">
                        <div class="project-icon">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <h3 class="project-title">Mystic Adventure</h3>
                        <p class="project-type">Mobile RPG Game</p>
                    </div>
                    
                    <div class="project-body">
                        <div class="tech-stack">
                            <span class="tech-badge">RPG Maker</span>
                            <span class="tech-badge">JavaScript</span>
                            <span class="tech-badge">Google Play</span>
                            <span class="tech-badge">Mobile Development</span>
                            <span class="tech-badge">Game Design</span>
                        </div>
                        
                        <ul class="project-features">
                            <li><strong>Cultural Gaming:</strong> Co-developed a Philippine mythology-themed mobile RPG showcasing local folklore and legends</li>
                            <li><strong>Team Collaboration:</strong> Worked in a development team to create engaging gameplay mechanics and storylines</li>
                           
                            <li><strong>Creative Development:</strong> Designed immersive game world with authentic Filipino mythological elements</li>
                        </ul>
                        
                        <div class="project-metrics">
                            <div class="metric-item">
                                <span class="metric-value">✓</span>
                                <span class="metric-label">Published</span>
                            </div>
                            <div class="metric-item">
                                <span class="metric-value">RPG</span>
                                <span class="metric-label">Genre</span>
                            </div>
                            <div class="metric-item">
                                <span class="metric-value">PH</span>
                                <span class="metric-label">Themed</span>
                            </div>
                        </div>
                        
                        <div class="project-actions">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        




        <!-- Additional Projects Coming Soon -->
        <div class="text-center mt-5 scroll-animate">
            <div class="p-5" style="background: white; border-radius: 20px; box-shadow: var(--shadow);">
                <i class="fas fa-plus-circle fa-3x mb-3" style="color: var(--primary-color);"></i>
                <h3>More Projects Coming Soon</h3>
                <p class="text-muted">Currently working on exciting new projects that will be added to this portfolio. Stay tuned for updates!</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container text-center">
        <h2>Interested in Working Together?</h2>
        <p>Let's discuss how we can bring your ideas to life with innovative web solutions.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="/contact" class="btn-project btn-primary-custom">
                <i class="fas fa-paper-plane"></i> Start a Project
            </a>
            <a href="/about" class="btn-project btn-outline-custom" style="color: white; border-color: white;">
                <i class="fas fa-user"></i> Learn More About Me
            </a>
        </div>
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

    // Animate metric counters when they come into view
    function animateCounters() {
        const counters = document.querySelectorAll('.metric-value');
        
        counters.forEach(counter => {
            const counterTop = counter.getBoundingClientRect().top;
            
            if (counterTop < window.innerHeight - 100 && !counter.classList.contains('animated')) {
                counter.classList.add('animated');
                const target = parseInt(counter.textContent);
                
                if (!isNaN(target)) {
                    let current = 0;
                    const increment = target / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            counter.textContent = target + (counter.textContent.includes('%') ? '%' : '');
                            clearInterval(timer);
                        } else {
                            counter.textContent = Math.ceil(current) + (counter.textContent.includes('%') ? '%' : '');
                        }
                    }, 20);
                }
            }
        });
    }

    window.addEventListener('scroll', animateCounters);
    animateCounters();

    // Add hover effect to project cards
    const projectCards = document.querySelectorAll('.project-card');
    
    projectCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-15px) rotateX(5deg)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) rotateX(0)';
        });
    });
});
</script>
@endsection