<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">{{ config('app.name', 'Portfolio') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('/')) active fw-bold @endif" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('about')) active fw-bold @endif" href="/about">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('portfolio')) active fw-bold @endif" href="/portfolio">Portfolio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('contact')) active fw-bold @endif" href="/contact">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->is('blog')) active fw-bold @endif" href="/blog">Blog</a>
                </li>
            </ul>
        </div>
    </div>
</nav>