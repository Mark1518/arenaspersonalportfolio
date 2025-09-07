<!DOCTYPE html>
<html>
<head>
    <title>My Portfolio</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f9f9f9;
        }
        .navbar {
            background: #222;
            padding: 20px 0;
            display: flex;
            justify-content: center;
            gap: 40px;
        }
        .navbar a {
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            padding: 8px 16px;
            transition: background 0.2s;
        }
        .navbar a:hover {
            background: #444;
            border-radius: 4px;
        }
        .hero-section {
            text-align: center;
            margin-top: 80px;
        }
        .hero-section h1 {
            font-size: 48px;
            margin-bottom: 16px;
        }
        .hero-section p {
            font-size: 22px;
            color: #555;
        }
        .success {
            color: green;
            font-size: 24px;
            margin: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="#">Portfolio</a>
        <a href="#">Contact</a>
    </nav>

    <section class="hero-section">
        <h1>Welcome to My Portfolio</h1>
        <div class="success">
            ✔ Laravel is working!
        </div>
        <p>Development server test page</p>
    </section>