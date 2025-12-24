<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>The Grand Thakar</title>
    <meta name="description"
        content="The Grand Thakar offers world fusion cuisine in Hong Kong. Enjoy a unique culinary experience with our Michelin-starred chefs.">
    <meta name="keywords" content="restaurant, fusion, cuisine, Hong Kong, Michelin, food, dining, reservation">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#b22222">
    <link rel="canonical" href="https://yourdomain.com/">
    <link rel="icon" type="image/png" href="img/logo.png">
    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="The Grand Thakar | World Fusion Cuisine in Hong Kong">
    <meta property="og:description"
        content="Enjoy a unique culinary experience with our Michelin-starred chefs in Hong Kong.">
    <meta property="og:image" content="img/logo.png">
    <meta property="og:url" content="https://yourdomain.com/">
    <meta property="og:type" content="website">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="The Grand Thakar | World Fusion Cuisine in Hong Kong">
    <meta name="twitter:description"
        content="Enjoy a unique culinary experience with our Michelin-starred chefs in Hong Kong.">
    <meta name="twitter:image" content="img/logo.png">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Centralized site UI overrides -->
    <link rel="stylesheet" href="assets/css/site-ui.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        :root {
            --primary: #1e293b;
            --primary-light: #334155;
            --secondary: #f1f5f9;
            --accent: #3b82f6;
            --accent-light: #60a5fa;
            --dark: #0f172a;
            --light: #f8fafc;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --card-bg: #ffffff;
            --card-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            --card-shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            color: var(--primary);
            font-weight: 400;
            line-height: 1.6;
            min-height: 100vh;
        }

        .navbar {
            box-shadow: var(--card-shadow);
            background: var(--card-bg);
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 0;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: -0.01em;
            color: var(--primary) !important;
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            letter-spacing: -0.01em;
        }

        .btn {
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            letter-spacing: 0.025em;
            border-radius: 0.5rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 0.625rem 1.25rem;
            border: none;
        }

        .btn:active {
            box-shadow: none;
            transform: scale(0.98);
        }

        .btn:hover,
        .btn:focus {
            box-shadow: var(--card-shadow-lg);
            transform: translateY(-2px);
            outline: none;
        }

        .form-control,
        .form-label {
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
        }

        .form-control {
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.625rem 0.875rem;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-label {
            font-weight: 500;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .modal-content {
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow-lg);
            border: none;
        }

        .modal-header {
            border-bottom: 1px solid #e2e8f0;
            background: var(--light);
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary);
        }

        .card {
            background: var(--card-bg);
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card:hover {
            box-shadow: var(--card-shadow-lg);
            transform: translateY(-4px);
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary);
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-img-top {
            border-radius: 0.75rem 0.75rem 0 0;
        }

        .activity-card {
            margin-bottom: 1.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #64748b;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .footer {
            background: #22223b;
            color: #fff;
            padding: 2rem 0 1rem 0;
            font-size: 1rem;
        }

        .footer h5,
        .footer h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: #f39c12;
        }

        .footer a {
            color: #fff;
            text-decoration: underline;
        }

        .footer a:hover {
            color: #f39c12;
        }

        .alert {
            border-radius: 1rem;
            font-size: 1rem;
        }

        .input-group-text {
            background: var(--secondary);
            border-radius: 1rem;
        }

        .invalid-feedback {
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            .section-title {
                font-size: 1.5rem;
            }

            .navbar-brand {
                font-size: 1.3rem;
            }

            .card-title {
                font-size: 1.1rem;
            }
        }

        /* Typography System */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            line-height: 1.3;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .btn {
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            letter-spacing: 0.025em;
            border-radius: 2rem;
            box-shadow: 0 2px 8px rgba(178, 34, 34, 0.07);
            transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.2s;
        }

        .btn:active {
            box-shadow: 0 1px 2px rgba(44, 62, 80, 0.12);
        }

        .btn:hover,
        .btn:focus {
            box-shadow: 0 8px 32px rgba(44, 62, 80, 0.15);
            transform: translateY(-2px) scale(1.01);
        }

        .form-control,
        .form-label {
            font-family: 'Inter', sans-serif;
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .footer h5,
        .footer h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        /* Enhanced Typography */
        .lead {
            font-family: 'Inter', sans-serif;
            font-weight: 400;
            line-height: 1.7;
        }

        .text-muted {
            font-family: 'Inter', sans-serif;
            font-weight: 400;
        }

        .small {
            font-family: 'Inter', sans-serif;
            font-weight: 400;
        }

        /* Card typography */
        .card-body {
            font-family: 'Inter', sans-serif;
        }

        .card-text {
            line-height: 1.6;
        }

        /* Form typography */
        .form-text {
            font-family: 'Inter', sans-serif;
            font-weight: 400;
        }

        .invalid-feedback {
            font-family: 'Inter', sans-serif;
            font-weight: 500;
        }

        /* --- Enhanced Animated Navbar Design --- */
        .navbar {
            background: linear-gradient(90deg, #2c3e50 0%, #34495e 100%) !important;
            box-shadow: 0 4px 24px rgba(44, 62, 80, 0.15);
            border-bottom: 2px solid #3498db;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            transform: translateY(-20px);
            animation: navbarSlideIn 1.2s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            position: relative;
            overflow: hidden;
        }

        .navbar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .navbar:hover::before {
            left: 100%;
        }

        @keyframes navbarSlideIn {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            50% {
                opacity: 0.8;
                transform: translateY(-5px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #fff !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .navbar-brand::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: #ffe0e0;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar-brand:hover::after {
            width: 100%;
        }

        .navbar-brand img {
            height: 44px;
            margin-right: 12px;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .navbar-brand:hover img {
            transform: scale(1.1) rotate(-5deg);
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        }

        .navbar-nav {
            animation: navItemsFadeIn 0.8s ease-out 0.3s both;
        }

        @keyframes navItemsFadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar-nav .nav-item {
            animation: navItemSlideIn 0.6s ease-out both;
            animation-delay: calc(0.1s * var(--item-index, 0));
        }

        @keyframes navItemSlideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 500;
            letter-spacing: 0.5px;
            position: relative;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            margin: 0 2px;
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .navbar-nav .nav-link:hover::before {
            left: 100%;
        }

        .navbar-nav .nav-link::after {
            content: '';
            display: block;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #ffe0e0, #fff);
            border-radius: 2px;
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            box-shadow: 0 0 10px rgba(255, 224, 224, 0.5);
        }

        .navbar-nav .nav-link.active,
        .navbar-nav .nav-link:focus,
        .navbar-nav .nav-link:hover {
            color: #ffe0e0 !important;
            transform: translateY(-2px);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .navbar-nav .nav-link.active::after,
        .navbar-nav .nav-link:focus::after,
        .navbar-nav .nav-link:hover::after {
            width: 80%;
            box-shadow: 0 0 15px rgba(255, 224, 224, 0.8);
        }

        .navbar-toggler {
            border-radius: 50%;
            border: none;
            background: #ffe0e0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .navbar-toggler::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 126, 95, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .navbar-toggler:hover::before {
            left: 100%;
        }

        .navbar-toggler:hover {
            background: #ff7e5f;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(255, 126, 95, 0.3);
        }

        .navbar-toggler:focus {
            background: #ff7e5f;
            box-shadow: 0 0 0 3px #ffe0e0;
            transform: scale(1.05);
        }

        /* Shopping cart button animation */
        .navbar .btn-primary {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .navbar .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .navbar .btn-primary:hover::before {
            left: 100%;
        }

        .navbar .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(178, 34, 34, 0.3);
        }

        /* Login/Logout button animations */
        .navbar-nav .nav-link[href="#"] {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .navbar-nav .nav-link[href="#"]:hover {
            transform: translateY(-1px);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Responsive animations */
        @media (max-width: 768px) {
            .navbar-nav .nav-link {
                animation: mobileNavSlideIn 0.5s ease-out both;
                animation-delay: calc(0.1s * var(--item-index, 0));
            }

            @keyframes mobileNavSlideIn {
                from {
                    opacity: 0;
                    transform: translateX(-15px);
                }

                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
        }

        .jumbotron {
            background: linear-gradient(135deg, #ecf0f1 0%, #bdc3c7 100%);
            border-radius: 1rem;
            margin-top: 90px;
            padding: 3rem 2rem;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.07);
        }

        .jumbotron h1 {
            font-size: 3.2rem;
            font-weight: 700;
            color: #2c3e50;
            letter-spacing: -0.02em;
        }

        .jumbotron p {
            font-size: 1.2rem;
            color: #444;
        }

        .carousel-item img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 1rem;
        }

        .carousel-caption {
            background: rgba(34, 34, 34, 0.7);
            border-radius: 0.5rem;
            padding: 1.5rem;
        }

        .carousel-caption h2,
        .carousel-caption p {
            color: #fff;
        }

        .btn-primary {
            background-color: #3498db !important;
            border-color: #3498db !important;
        }

        .btn-warning {
            background-color: #f39c12 !important;
            border-color: #f39c12 !important;
        }

        .btn-success {
            background-color: #27ae60 !important;
            border-color: #27ae60 !important;
        }

        .btn-danger {
            background-color: #e74c3c !important;
            border-color: #e74c3c !important;
        }

        .btn-primary,
        .btn-warning,
        .btn-success,
        .btn-danger {
            border-radius: 2rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: background 0.2s, color 0.2s;
        }

        .btn-primary:focus,
        .btn-warning:focus,
        .btn-success:focus,
        .btn-danger:focus {
            outline: 2px solid #2c3e50;
            outline-offset: 2px;
        }

        .btn-primary:hover,
        .btn-warning:hover,
        .btn-success:hover,
        .btn-danger:hover {
            filter: brightness(1.1);
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            letter-spacing: -0.01em;
        }

        .row-content {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .media-object {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 1rem;
        }

        .modal-content {
            border-radius: 1.25rem;
            box-shadow: 0 8px 32px rgba(178, 34, 34, 0.15);
        }

        .form-label {
            font-weight: 500;
        }

        .footer {
            background: var(--dark);
            color: #fff;
            padding: 2rem 0 1rem 0;
        }

        .footer a {
            color: #fff;
            text-decoration: underline;
        }

        .footer a:hover {
            color: var(--accent);
        }

        .btn-social-icon {
            margin-right: 0.5rem;
            color: #fff;
            background: #2c3e50;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: background 0.2s;
        }

        .btn-social-icon:hover {
            background: #3498db;
            color: #2c3e50;
        }

        .form-control,
        .input-group-text {
            border-radius: 0.75rem;
        }

        .btn-outline-primary:hover,
        .btn-success:hover,
        .btn-danger:hover {
            filter: brightness(1.08);
        }

        #reserveSuccess {
            transition: opacity 0.5s;
            opacity: 1;
        }

        #reserveSuccess.d-none {
            opacity: 0;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0.5rem 1rem;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .jumbotron {
                margin-top: 60px;
                padding: 2rem 1rem;
            }

            .carousel-item img {
                height: 200px;
            }
        }

        /* === Professional Polish Enhancements === */
        section.container,
        .jumbotron,
        .card,
        .modal-content {
            border-radius: 1.25rem;
            box-shadow: 0 4px 24px rgba(34, 34, 34, 0.07);
            background: #fff;
        }

        section.container {
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #ececec;
        }

        .footer {
            border-top: 2px solid #3498db;
            padding-top: 2.5rem;
            margin-top: 3rem;
        }

        .navbar .fa,
        .footer .fa {
            color: #2c3e50 !important;
        }

        /* Subtle divider for sections */
        .row-content:not(:last-child) {
            border-bottom: 1px solid #ececec;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
        }

        /* Force navbar icons to be pure black for maximum contrast */
        .navbar .fa {
            color: #222 !important;
        }

        /* Make only the cart, signup, and login icons in the navbar dark */
        #Shopping .fa,
        #signupButton .fa,
        #loginButton .fa {
            color: #222 !important;
        }

        /* Ensure consistent menu card alignment */
        #menu .card {
            display: flex;
            flex-direction: column;
            height: 100%;
            align-items: stretch;
        }

        #menu .card-img-top {
            height: 200px;
            object-fit: cover;
            width: 100%;
            flex-shrink: 0;
        }

        #menu .card-body {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            justify-content: space-between;
        }

        #menu .card-text {
            flex-grow: 1;
            margin-bottom: 1rem;
            min-height: 4.5rem;
        }

        #menu .d-flex.justify-content-between {
            margin-top: auto;
            align-items: center;
        }

        /* Ensure all cards in a row have equal height */
        #menu .row {
            align-items: stretch;
        }

        #menu .col-md-4 {
            display: flex;
            flex-direction: column;
        }
    </style>
    <!-- Modern UI overrides: professional, cohesive visual system -->
    <style>
        /* Layout and typography */
        :root{--brand:#0f172a;--muted:#64748b;--accent:#2563eb;--card:#ffffff;--glass:rgba(255,255,255,0.6)}
        body{color:var(--brand);-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility}

        /* Navbar: compact, clear CTA */
        .navbar{padding:0.6rem 0;border-bottom:1px solid #e6eefb}
        .navbar .nav-link{color:var(--muted)!important;padding:0.5rem 0.75rem;border-radius:0.5rem}
        .navbar .nav-link.active,.navbar .nav-link:hover{color:var(--brand)!important;background:linear-gradient(90deg,rgba(37,99,235,0.06),rgba(37,99,235,0.02))}
        .navbar .btn-primary{background:var(--accent);border-color:var(--accent);box-shadow:none}

        /* Cards and surfaces: subtle elevation and consistent radii */
        .card{border-radius:0.75rem!important;background:var(--card);box-shadow:0 6px 18px rgba(15,23,42,0.06);border:1px solid rgba(15,23,42,0.04)}
        .card .card-header{background:transparent;border-bottom:none;padding:0.9rem 1.25rem}
        .card-title{margin-bottom:0.35rem;color:var(--brand)}
        .card-body{padding:1.25rem}

        /* Buttons: consistent sizes and focus rings */
        .btn{border-radius:0.5rem}
        .btn-outline-primary{border-color:var(--accent);color:var(--accent)}
        .btn:focus{outline:3px solid rgba(37,99,235,0.12);outline-offset:2px}

        /* Forms: larger hit targets, clearer states */
        .form-control{border-radius:0.5rem;padding:0.6rem 0.8rem;border:1px solid #e2e8f0}
        .form-control:focus{border-color:var(--accent);box-shadow:0 6px 18px rgba(37,99,235,0.06)}
        .form-label{font-weight:600;color:var(--brand)}

        /* Menu cards: consistent image treatment */
        #menu .card-img-top{height:180px;object-fit:cover;border-top-left-radius:0.75rem;border-top-right-radius:0.75rem}
        #menu .card-body{display:flex;flex-direction:column}
        #menu .price{font-weight:700;color:var(--brand)}

        /* Tables: readable, compact */
        .table{border-collapse:separate;border-spacing:0 0.5rem}
        .table tbody tr{background:transparent}
        .table td,.table th{vertical-align:middle;border-top:0;padding:0.65rem 0.8rem}
        .table thead th{color:var(--muted);font-weight:600;border-bottom:0}
        .table-responsive{overflow:auto}

        /* Empty state & subtle helpers */
        .empty-state{color:var(--muted)}
        .activity-badge{background:#f1f5f9;color:var(--brand);padding:0.25rem 0.6rem;border-radius:999px;font-weight:600}

        /* Responsive tweaks */
        @media (max-width:768px){.navbar .container{padding:0 0.6rem}.card-body{padding:1rem}.card-title{font-size:1rem}}
    </style>
    <style>
        /* --- Additional Responsive Enhancements --- */
        @media (max-width: 992px) {
            .jumbotron h1 {
                font-size: 2.2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .navbar .container {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 768px) {
            .jumbotron {
                padding: 1.5rem 0.5rem;
            }

            .jumbotron h1 {
                font-size: 1.5rem;
            }

            .section-title {
                font-size: 1.2rem;
            }

            .navbar-nav {
                text-align: left;
            }

            .footer .row>div {
                text-align: center !important;
            }

            .footer address {
                font-size: 0.95rem;
            }

            .card-img-top,
            #menu .card-img-top {
                height: 140px;
            }

            .modal-dialog {
                max-width: 95vw;
                margin: 1rem auto;
            }
        }

        @media (max-width: 576px) {

            .container,
            section.container {
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }

            .row-content {
                margin-top: 1rem;
                margin-bottom: 1rem;
            }

            .navbar-brand img {
                height: 32px;
                margin-right: 6px;
            }

            .footer {
                padding: 1rem 0 0.5rem 0;
            }

            .footer h5 {
                font-size: 1rem;
            }

            .footer .btn-social-icon {
                width: 32px;
                height: 32px;
                font-size: 1rem;
            }

            .modal-content {
                padding: 0.5rem;
            }

            .card-title {
                font-size: 1rem;
            }

            .card-text {
                font-size: 0.95rem;
            }
        }

        @media (max-width: 400px) {
            .navbar-brand {
                font-size: 0.95rem;
            }

            .btn,
            .btn-lg,
            .btn-primary,
            .btn-danger,
            .btn-success,
            .btn-warning {
                font-size: 0.9rem;
                padding: 0.4rem 0.8rem;
            }

            .modal-content {
                padding: 0.2rem;
            }
        }

        /* Responsive table for cart modal */
        @media (max-width: 576px) {
            .table {
                font-size: 0.9rem;
            }

            .table thead {
                display: none;
            }

            .table,
            .table tbody,
            .table tr,
            .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                margin-bottom: 1rem;
                border-bottom: 1px solid #ececec;
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            .table td:before {
                position: absolute;
                left: 0.5rem;
                top: 0.5rem;
                width: 45%;
                white-space: nowrap;
                font-weight: bold;
                text-align: left;
                content: attr(data-label);
            }
        }

        /* Responsive utility for images */
        img,
        .img-fluid {
            max-width: 100%;
            height: auto;
        }

        /* Professional Dashboard Styling */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .list-group-item-action {
            transition: all 0.3s ease;
            border: none;
            border-radius: 8px !important;
            margin-bottom: 4px;
        }

        .list-group-item-action:hover {
            background-color: #f8f9fa;
            transform: translateX(4px);
        }

        .list-group-item-action.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }

        .list-group-item-action.active small {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .activity-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .activity-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }

        .activity-card .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid #dee2e6;
            border-radius: 12px 12px 0 0 !important;
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .stats-card .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-card .stats-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .activity-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .tab-content {
            min-height: 400px;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .btn-group .btn.active {
            background-color: #667eea;
            border-color: #667eea;
            color: white;
        }
    </style>
</head>

<body class="user-layout">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <img src="img/logo1.png" alt="The Grand Thakar logo" loading="lazy">
                The Grand Thakar
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="navbarNav" class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home" aria-current="page">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <button class="btn btn-primary me-2" id="Shopping" type="button" aria-label="Shopping cart">
                            <i class="fa fa-shopping-cart"></i> <span id="cart-count">0</span> items N<span
                                id="cart-total">0.00</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="signupButton" href="#" aria-label="Sign Up">
                            <i class="fa fa-user-plus"></i> Sign Up
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="loginButton" href="#" aria-label="Login">
                            <i class="fa fa-sign-in"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="activityButton" href="#" aria-label="My Activity" style="display:none;">
                            <i class="fa fa-user-circle"></i> My Activity
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="logoutButton" href="#" aria-label="Logout" style="display:none;">
                            <i class="fa fa-sign-out"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Modal -->
    <div id="loginModal" class="modal fade" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true"
        role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="loginForm" autocomplete="off" novalidate>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="Email" required
                                aria-required="true">
                            <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" placeholder="Password" required
                                aria-required="true">
                            <div class="invalid-feedback">Please enter your password.</div>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        <button type="submit" class="btn btn-success w-100 mb-2">Sign in</button>
                        <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Cancel</button>
                    </form>
                    <div class="text-center mt-3">
                        <small class="text-muted">Don't have an account? <a href="#" id="showSignupLink">Sign up
                                here</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sign Up Modal -->
    <div id="signupModal" class="modal fade" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true"
        role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <div class="d-flex align-items-center">
                        <i class="fa fa-user-plus me-2"></i>
                        <div>
                            <h5 class="modal-title mb-0" id="signupModalLabel">Create Your Account</h5>
                            <small>Join The Grand Thakar for exclusive dining experiences</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <form id="signupForm" autocomplete="off" novalidate>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="signupName" class="form-label fw-semibold">
                                            <i class="fa fa-user me-1"></i>Full Name
                                        </label>
                                        <input type="text" class="form-control" id="signupName"
                                            placeholder="Enter your full name" required aria-required="true">
                                        <div class="invalid-feedback">Please enter your full name.</div>
                                        <small class="form-text text-muted">As it appears on your ID</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="signupPhone" class="form-label fw-semibold">
                                            <i class="fa fa-phone me-1"></i>Phone Number
                                        </label>
                                        <input type="tel" class="form-control" id="signupPhone"
                                            placeholder="+1 (555) 123-4567">
                                        <small class="form-text text-muted">Optional - for reservations</small>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="signupEmail" class="form-label fw-semibold">
                                        <i class="fa fa-envelope me-1"></i>Email Address
                                    </label>
                                    <input type="email" class="form-control" id="signupEmail"
                                        placeholder="your.email@example.com" required aria-required="true">
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                    <small class="form-text text-muted">We'll send order confirmations to this
                                        email</small>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="signupPassword" class="form-label fw-semibold">
                                            <i class="fa fa-lock me-1"></i>Password
                                        </label>
                                        <input type="password" class="form-control" id="signupPassword"
                                            placeholder="Create a strong password" required aria-required="true"
                                            minlength="6">
                                        <div class="invalid-feedback">Password must be at least 6 characters.</div>
                                        <small class="form-text text-muted">Minimum 6 characters</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="signupConfirmPassword" class="form-label fw-semibold">
                                            <i class="fa fa-lock me-1"></i>Confirm Password
                                        </label>
                                        <input type="password" class="form-control" id="signupConfirmPassword"
                                            placeholder="Confirm your password" required aria-required="true">
                                        <div class="invalid-feedback">Passwords do not match.</div>
                                        <small class="form-text text-muted">Must match your password</small>
                                    </div>
                                </div>

                                <div class="form-check mb-3">
                                    <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                                    <label class="form-check-label" for="agreeTerms">
                                        I agree to the <a href="#" class="text-primary">Terms and Conditions</a> and <a
                                            href="#" class="text-primary">Privacy Policy</a>
                                    </label>
                                    <div class="invalid-feedback">You must agree to the terms.</div>
                                </div>
                                <div class="form-check mb-3">
                                    <input type="checkbox" class="form-check-input" id="newsletterSignup">
                                    <label class="form-check-label" for="newsletterSignup">
                                        Subscribe to our newsletter for exclusive offers and updates
                                    </label>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fa fa-user-plus me-2"></i>Create Account
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        <i class="fa fa-times me-2"></i>Cancel
                                    </button>
                                </div>
                            </form>
                            <div class="text-center mt-3">
                                <small class="text-muted">Already have an account? <a href="#" id="showLoginLink"
                                        class="text-primary fw-semibold">Login here</a></small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded h-100">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="fa fa-star me-2"></i>Why Sign Up?
                                </h6>
                                <ul class="list-unstyled small">
                                    <li class="mb-2">
                                        <i class="fa fa-check-circle text-success me-2"></i>
                                        <strong>Easy Reservations</strong><br>
                                        Book tables with one click
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa fa-check-circle text-success me-2"></i>
                                        <strong>Order History</strong><br>
                                        Track your past orders
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa fa-check-circle text-success me-2"></i>
                                        <strong>Exclusive Offers</strong><br>
                                        Get special discounts
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa fa-check-circle text-success me-2"></i>
                                        <strong>Quick Checkout</strong><br>
                                        Save payment info securely
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa fa-check-circle text-success me-2"></i>
                                        <strong>Personalized Menu</strong><br>
                                        Recommendations based on preferences
                                    </li>
                                </ul>
                                <hr>
                                <div class="text-center">
                                    <small class="text-muted">
                                        <i class="fa fa-shield-alt me-1"></i>
                                        Your data is protected with 256-bit encryption
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Modal -->
    <div id="cartModal" class="modal fade" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true"
        role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cartModalLabel">Your Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="cartItems"></div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <strong>Total: N<span id="cartModalTotal">0.00</span></strong>
                        <button class="btn btn-success" id="checkoutBtn" disabled>Checkout</button>
                    </div>
                    <!-- Payment Option for Cart -->
                    <div class="mt-3">
                        <label class="form-label fw-semibold">Payment Method</label>
                        <select class="form-select" id="cartPaymentMethod" required>
                            <option value="">Select payment method</option>
                            <option value="card">Credit/Debit Card</option>
                            <option value="upi">UPI</option>
                            <option value="cash">Cash (Pay at Restaurant)</option>
                        </select>
                        <div class="invalid-feedback">Please select a payment method.</div>
                    </div>
                    <div class="mt-3 d-none" id="cartCardDetails">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold mb-0">Card Details</label>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="openQRImage()"><i
                                    class="fa fa-qrcode me-1"></i>Scan QR</button>
                        </div>
                        <input type="text" class="form-control mb-2" id="cartCardNumber" placeholder="Card Number"
                            maxlength="19">
                        <input type="text" class="form-control mb-2" id="cartCardName" placeholder="Name on Card">
                        <input type="text" class="form-control mb-2" id="cartCardExpiry" placeholder="MM/YY"
                            maxlength="5">
                        <input type="text" class="form-control mb-2" id="cartCardCVV" placeholder="CVV" maxlength="4">
                    </div>
                    <div class="mt-3 d-none" id="cartUPIDetails">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold mb-0">Enter UPI ID</label>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="openQRImage()"><i
                                    class="fa fa-qrcode me-1"></i>Scan QR</button>
                        </div>
                        <input type="text" class="form-control mb-2" id="cartUPIID"
                            placeholder="Enter your UPI ID (required)">
                        <div class="alert alert-info p-2 mt-2 mb-0">
                            <div><strong>Transfer to UPI:</strong> <span
                                    class="text-primary">Dharmilkotecha4@oxsbi</span></div>
                            <div><small class="text-muted">Transfer time will be validated and recorded with your
                                    order.</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- User Activity Dashboard Modal -->
    <div id="activityModal" class="modal fade" tabindex="-1" aria-labelledby="activityModalLabel" aria-hidden="true"
        role="dialog">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                    <div class="d-flex align-items-center w-100 justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
                                <i class="fa fa-user-circle fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="modal-title mb-0" id="activityModalLabel">My Activity Dashboard</h5>
                                <small class="opacity-75">Manage your account and view activity history</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-light btn-sm" id="refreshDashboardBtn" title="Refresh Dashboard"><i
                                    class="fa fa-sync"></i></button>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                    </div>
                </div>
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-3 border-end">
                            <div class="p-3">
                                <div class="list-group list-group-flush" id="activityTabs" role="tablist">
                                    <a class="list-group-item list-group-item-action active d-flex align-items-center"
                                        id="orders-tab" data-bs-toggle="tab" href="#orders" role="tab">
                                        <i class="fa fa-shopping-cart me-3 text-success"></i>
                                        <div>
                                            <div class="fw-semibold">Orders</div>
                                            <small class="text-muted">Purchase History</small>
                                        </div>
                                    </a>
                                    <a class="list-group-item list-group-item-action d-flex align-items-center"
                                        id="reservations-tab" data-bs-toggle="tab" href="#reservations" role="tab">
                                        <i class="fa fa-calendar me-3 text-info"></i>
                                        <div>
                                            <div class="fw-semibold">Reservations</div>
                                            <small class="text-muted">Table Bookings</small>
                                        </div>
                                    </a>
                                    <a class="list-group-item list-group-item-action d-flex align-items-center"
                                        id="feedback-tab" data-bs-toggle="tab" href="#feedback" role="tab">
                                        <i class="fa fa-comment me-3 text-warning"></i>
                                        <div>
                                            <div class="fw-semibold">Feedback</div>
                                            <small class="text-muted">Your Reviews</small>
                                        </div>
                                    </a>
                                    <a class="list-group-item list-group-item-action d-flex align-items-center"
                                        id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab">
                                        <i class="fa fa-user me-3 text-secondary"></i>
                                        <div>
                                            <div class="fw-semibold">Profile</div>
                                            <small class="text-muted">Account Details</small>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="tab-content p-4" id="activityTabContent">
                                <!-- Orders Tab -->
                                <div class="tab-pane fade show active" id="orders" role="tabpanel" tabindex="0">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="mb-0">Order History</h5>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-secondary active"
                                                onclick="filterOrders('all', event)">All</button>
                                            <button type="button" class="btn btn-outline-secondary"
                                                onclick="filterOrders('recent', event)">Recent</button>
                                        </div>
                                    </div>
                                    <div id="ordersList"></div>
                                </div>

                                <!-- Reservations Tab -->
                                <div class="tab-pane fade" id="reservations" role="tabpanel" tabindex="0">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="mb-0">Reservation History</h5>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-secondary active"
                                                onclick="filterReservations('all', event)">All</button>
                                            <button type="button" class="btn btn-outline-secondary"
                                                onclick="filterReservations('upcoming', event)">Upcoming</button>
                                        </div>
                                    </div>
                                    <div id="reservationsList"></div>
                                </div>

                                <!-- Feedback Tab -->
                                <div class="tab-pane fade" id="feedback" role="tabpanel" tabindex="0">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="mb-0">Feedback History</h5>
                                        <button class="btn btn-primary btn-sm" onclick="showFeedbackForm()">
                                            <i class="fa fa-plus me-1"></i>New Feedback
                                        </button>
                                    </div>
                                    <div id="feedbackList"></div>
                                </div>

                                <!-- Profile Tab -->
                                <div class="tab-pane fade" id="profile" role="tabpanel" tabindex="0">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h5 class="mb-0">Account Information</h5>
                                        <button class="btn btn-outline-primary btn-sm" onclick="editProfile()">
                                            <i class="fa fa-edit me-1"></i>Edit Profile
                                        </button>
                                    </div>
                                    <div id="profileInfo"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="jumbotron text-center" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 text-lg-start text-center">
                    <h1>The Grand Thakar</h1>
                    <h6>-Welcome Drink on Arrival...</h6>
                    <h6>-Buffet Breakfast...</h6>
                    <h6>-Pick-up and Drop Facilities...</h6>
                    <h6>-24-Hours Reception...</h6>
                    <button id="Reserve" type="button" class="btn btn-warning mt-3 protected-action">Reserve
                        Table</button>
                </div>
                <div class="col-lg-4 text-center mt-4 mt-lg-0">
                    <img src="img/logo1.png" class="img-fluid" alt="The Grand Thakar logo" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- Reserve Table Modal -->
    <div id="reserveModal" class="modal fade" tabindex="-1" aria-labelledby="reserveModalLabel" aria-hidden="true"
        role="dialog">
        <div class="modal-dialog">
            <div class="modal-content shadow-lg border-0"
                style="background: linear-gradient(135deg, #fffbe6 0%, #ffe0e0 100%);">
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center gap-2">
                        <span class="bg-warning rounded-circle d-flex align-items-center justify-content-center"
                            style="width:40px;height:40px;">
                            <i class="fa fa-calendar fa-lg text-white"></i>
                        </span>
                        <div>
                            <h5 class="modal-title mb-0" id="reserveModalLabel">Reserve Your Table</h5>
                            <small class="text-muted">Book your experience with us</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <!-- Professional Details Section -->
                    <div class="mb-4 p-3 rounded bg-light border shadow-sm">
                        <h6 class="fw-bold mb-2" style="color:#b22222"><i class="fa fa-info-circle me-2"></i>Reservation
                            Details</h6>
                        <ul class="mb-2 ps-3">
                            <li>Enjoy world fusion cuisine prepared by Michelin-starred chefs.</li>
                            <li>Online reservations available for up to 6 guests.</li>
                            <li>Let us know if you are celebrating a special occasion.</li>
                            <li>For assistance, call <a href="tel:+85212345678">+852 1234 5678</a>.</li>
                            <li>Secure your table with instant confirmation and payment options.</li>
                        </ul>
                        <div class="d-flex gap-3 align-items-center">
                            <span class="badge bg-primary"><i class="fa fa-credit-card me-1"></i> Multiple Payment
                                Methods</span>
                            <span class="badge bg-info"><i class="fa fa-gift me-1"></i> Special Occasions Welcome</span>
                        </div>
                    </div>
                    <hr>
                    <form id="reserveForm" novalidate>
                        <!-- Payment Method for Reservation -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold mb-0">Payment Method</label>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="openQRImage()"><i
                                        class="fa fa-qrcode me-1"></i>Scan QR</button>
                            </div>
                            <select class="form-select" id="reservePaymentMethod" required>
                                <option value="">Select payment method</option>
                                <option value="card">Credit/Debit Card</option>
                                <option value="upi">UPI</option>
                                <option value="cash">Cash (Pay at Restaurant)</option>
                            </select>
                            <div class="invalid-feedback">Please select a payment method.</div>
                        </div>
                        <div class="mb-3 d-none" id="reserveCardDetails">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold mb-0">Card Details</label>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="openQRImage()"><i
                                        class="fa fa-qrcode me-1"></i>Scan QR</button>
                            </div>
                            <input type="text" class="form-control mb-2" id="reserveCardNumber"
                                placeholder="Card Number" maxlength="19">
                            <input type="text" class="form-control mb-2" id="reserveCardName"
                                placeholder="Name on Card">
                            <input type="text" class="form-control mb-2" id="reserveCardExpiry" placeholder="MM/YY"
                                maxlength="5">
                            <input type="text" class="form-control mb-2" id="reserveCardCVV" placeholder="CVV"
                                maxlength="4">
                        </div>
                        <div class="mb-3 d-none" id="reserveUPIDetails">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold mb-0">Enter UPI ID</label>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="openQRImage()"><i
                                        class="fa fa-qrcode me-1"></i>Scan QR</button>
                            </div>
                            <input type="text" class="form-control mb-2" id="reserveUPIID"
                                placeholder="Enter your UPI ID (required)">
                            <div class="alert alert-info p-2 mt-2 mb-0">
                                <div><strong>Transfer to UPI:</strong> <span
                                        class="text-primary">Dharmilkotecha4@oxsbi</span></div>
                                <div><small class="text-muted">Transfer time will be validated and recorded with your
                                        reservation.</small></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Number of Guests</label>
                            <div>
                                <div class="btn-group w-100" role="group" aria-label="Number of guests">
                                    <input type="radio" class="btn-check" name="guests" id="guest1" autocomplete="off"
                                        value="1" required>
                                    <label class="btn btn-outline-primary" for="guest1">1</label>
                                    <input type="radio" class="btn-check" name="guests" id="guest2" autocomplete="off"
                                        value="2">
                                    <label class="btn btn-outline-primary" for="guest2">2</label>
                                    <input type="radio" class="btn-check" name="guests" id="guest3" autocomplete="off"
                                        value="3">
                                    <label class="btn btn-outline-primary" for="guest3">3</label>
                                    <input type="radio" class="btn-check" name="guests" id="guest4" autocomplete="off"
                                        value="4">
                                    <label class="btn btn-outline-primary" for="guest4">4</label>
                                    <input type="radio" class="btn-check" name="guests" id="guest5" autocomplete="off"
                                        value="5">
                                    <label class="btn btn-outline-primary" for="guest5">5</label>
                                    <input type="radio" class="btn-check" name="guests" id="guest6" autocomplete="off"
                                        value="6">
                                    <label class="btn btn-outline-primary" for="guest6">6</label>
                                </div>
                                <div class="invalid-feedback d-block" id="guestsFeedback" style="display:none;">Please
                                    select the number of guests.</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="alert alert-info mb-0" id="reservationAmountInfo">
                                <i class="fa fa-info-circle me-1"></i>
                                <span>Confirmation Amount: <strong id="reservationAmount">₹100</strong> per guest.
                                    Total: <strong id="reservationTotal">₹100</strong></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Occasion <span
                                    class="text-muted small">(optional)</span></label>
                            <select class="form-select" id="reserveOccasion">
                                <option value="">None</option>
                                <option value="Birthday">Birthday</option>
                                <option value="Anniversary">Anniversary</option>
                                <option value="Business">Business</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Special Requests <span
                                    class="text-muted small">(optional)</span></label>
                            <input type="text" class="form-control" id="reserveRequests" maxlength="100"
                                placeholder="Let us know any special requests">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Contact Number</label>
                            <input type="tel" class="form-control" id="reserveContact" maxlength="20"
                                placeholder="e.g. +91 98765 43210" required>
                            <div class="invalid-feedback">Please enter a valid contact number.</div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold">Date</label>
                                <div class="input-group">
                                    <input class="form-control" type="date" id="reserveDate" required
                                        aria-required="true">
                                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                    <div class="invalid-feedback">Please select a date.</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold">Time</label>
                                <div class="input-group">
                                    <input class="form-control" type="time" id="reserveTime" required
                                        aria-required="true">
                                    <span class="input-group-text"><i class="fa fa-clock"></i></span>
                                    <div class="invalid-feedback">Please select a time.</div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill"><i class="fa fa-check"></i>
                                Reserve</button>
                            <button type="button" class="btn btn-secondary flex-fill" data-bs-dismiss="modal"><i
                                    class="fa fa-times"></i> Cancel</button>
                        </div>
                        <div class="alert alert-danger mt-2 d-none" id="reserveError" role="alert">
                            <strong>Error!</strong> <span id="reserveErrorMessage"></span>
                        </div>
                        <div class="alert alert-success mt-2 d-none" id="reserveSuccess" role="alert">
                            <strong>Success!</strong> Your reservation has been submitted.<br>
                            <span id="reservationSummary"></span>
                            <div class="mt-2 d-flex gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm"
                                    id="changeReservationBtn"><i class="fa fa-edit"></i> Change</button>
                                <button type="button" class="btn btn-outline-danger btn-sm" id="cancelReservationBtn"><i
                                        class="fa fa-trash"></i> Cancel</button>
                            </div>
                        </div>
                    </form>
                    <div class="mt-3">
                        <button class="btn btn-primary w-100 d-none" id="changeReservationBtn">
                            <i class="fa fa-pencil-alt"></i> Change Reservation
                        </button>
                        <button class="btn btn-danger w-100 d-none" id="cancelReservationBtn">
                            <i class="fa fa-times"></i> Cancel Reservation
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <section class="container" id="about">
        <div class="row row-content align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="section-title">About Us</h2>
                <p>The Grand Thakar is a popular hotel and restaurant in Rajkot, known for its well-regarded Gujarati
                    Thali and diverse culinary offerings.
                    Located on Jawahar Road in the Sadar area, it is a 3-star establishment with amenities like free
                    WiFi, parking, and breakfast,
                    offering a range of room types and convenient services such as airport transfers and tours</p>
                <ul class="list-unstyled">
                    <li><strong>Founded:</strong> 1998</li>
                    <li><strong>Location:</strong> Jawahar Road, Opp. Jubeli Garden, Rajkot – 360001, Gujarat</li>
                    <li><strong>Specialty:</strong> Gujarati Thali/li>
                </ul>
            </div>
            <div class="col-lg-6 text-center">
                <img src="img/hotel1.jfif" class="img-fluid rounded shadow" alt="Buffet" loading="lazy">
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="container" id="menu">
        <div class="row row-content">
            <div class="col-12 text-center mb-4">
                <h2 class="section-title">Our Menu</h2>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="img/gujarati_food.jfif" class="card-img-top" alt="Uthappizza" loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">Gujarati Food <span class="badge bg-danger"></span></h5>
                        <p class="card-text">Gujarati cuisine is known for its predominantly vegetarian dishes,
                            featuring a balance of
                            sweet, sour, and salty flavors.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">200₹</span>
                            <a class="btn btn-danger btn-sm protected-action" href="#">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="img/punjabi.jfif" class="card-img-top" alt="Afang Soup Pot" loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">Punjabi Food <span class="badge bg-danger"></span></h5>
                        <p class="card-text">I can eat vegetarian Punjabi food daily. The dishes are hearty, satiating,
                            and just feel meaty. Whether I'm making
                            shalgam, bharta, or chole, I never feel like I'm missing out on meat.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">250₹</span>
                            <a class="btn btn-danger btn-sm protected-action" href="#">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="img/chinese_food.jfif" class="card-img-top" alt="Egusi Pot of Soup" loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">Chinese Food <span class="badge bg-danger"></span></h5>
                        <p class="card-text">Chinese cuisine is incredibly diverse, featuring staple foods like rice,
                            noodles, and vegetables,
                            with a focus on freshness and communal dining</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">180₹</span>
                            <a class="btn btn-danger btn-sm protected-action" href="#">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="img/south_indian.jfif" class="card-img-top" alt="Vegetable Soup" loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">South Indian <span class="badge bg-danger"></span></h5>
                        <p class="card-text">South Indian food is primarily rice-based and incorporates lentil dishes
                            like Sambar and Rasam,
                            along with coconut-based chutneys and vegetables</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">150₹</span>
                            <a class="btn btn-danger btn-sm protected-action" href="#">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="img/italian_food.jfif" class="card-img-top" alt="Sweet Aroma Soup" loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">Italian Food <span class="badge bg-danger"></span></h5>
                        <p class="card-text">Pizza is a popular Italian dish, originating in Naples, consisting of a
                            round,flattened bread base
                            topped with tomato sauce, cheese, and various other ingredients like vegetables or meat,
                            which is then baked at a high temperature</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">300₹</span>
                            <a class="btn btn-danger btn-sm protected-action" href="#">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="img/dessert_food.jfif" class="card-img-top" alt="Weekend Grand Buffet" loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">Dessert Food <span class="badge bg-danger"></span></h5>
                        <p class="card-text">A dessert is a sweet dish, or a typically sweet course, that is served at
                            the end of a meal,
                            originating from the French word "desservir," meaning to "clear the table"</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">400₹</span>
                            <a class="btn btn-danger btn-sm protected-action" href="#">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="container" id="contact">
        <div class="row row-content">
            <div class="col-12 text-center mb-4">
                <h2 class="section-title">Contact Us</h2>
            </div>
            <div class="col-md-6 mb-4">
                <h5>Our Address</h5>
                <address>
                    Jawahar Road,<br>
                    Opp. Jubeli Garden,<br>
                    Rajkot – 360001,<br>
                    Gujarat.<br>
                    <i class="fa fa-phone"></i>: +919016610433 <br>
                    <i class="fa fa-fax"></i>: +919875101414<br>
                    <i class="fa fa-envelope"></i>: <a href="hingrajiyaruchi@gnail.com"></a><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="1a7273747d687b7073637b686f7972735a7d777b737634797577">[email&#160;protected]</a>
                </address>
                <div class="btn-group mt-2" role="group" aria-label="Contact options">
                    <a type="button" class="btn btn-primary protected-action" href="tel:" aria-label="Call us"><i
                            class="fa fa-phone"></i> Call</a>
                    <!--                    <a type="button" class="btn btn-info protected-action" href="#" aria-label="Skype us"><i class="fa fa-skype"></i> Skype</a>
--> <a type="button" class="btn btn-success protected-action" href="/cdn-cgi/l/email-protection#a0c3cfcec6d5d3c9cfcee0c6cfcfc48ecec5d4" aria-label="Email us"><i
                            class="fa fa-envelope-o"></i> Email</a>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <h6>Send us your Feedback</h6>
                <form id="feedbackForm" novalidate>
                    <div class="mb-3">
                        <label for="firstname" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="firstname" name="firstname"
                            placeholder="Enter First Name" required aria-required="true">
                        <div class="invalid-feedback">Please enter your first name.</div>
                    </div>
                    <div class="mb-3">
                        <label for="lastname" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lastname" name="lastname"
                            placeholder="Enter Last Name" required aria-required="true">
                        <div class="invalid-feedback">Please enter your last name.</div>
                    </div>
                    <div class="mb-3">
                        <label for="emailid" class="form-label">Email</label>
                        <input type="email" class="form-control" id="emailid" name="emailid" placeholder="Email"
                            required aria-required="true">
                        <div class="invalid-feedback">Please enter a valid email address.</div>
                    </div>
                    <div class="mb-3">
                        <label for="feedback" class="form-label">Your Feedback</label>
                        <textarea class="form-control" id="feedback" name="feedback" rows="5" required
                            aria-required="true"></textarea>
                        <div class="invalid-feedback">Please enter your feedback.</div>
                        <div class="mt-2" id="starRatingContainer">
                            <span class="form-label d-block mb-1">Click the stars to rate:</span>
                            <div id="starRating" style="font-size: 1.7rem; color: #f5c518; cursor: pointer;">
                                <i class="fa fa-star-o" data-value="1"></i>
                                <i class="fa fa-star-o" data-value="2"></i>
                                <i class="fa fa-star-o" data-value="3"></i>
                                <i class="fa fa-star-o" data-value="4"></i>
                                <i class="fa fa-star-o" data-value="5"></i>
                            </div>
                            <input type="hidden" id="feedbackRating" name="feedbackRating" value="0">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 protected-action">Send Feedback</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <h5>Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#menu">Menu</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <h5>Our Address</h5>
                    <address>
                        Jawahar Rd, opp. Jubilee Road,<br>
                        Lohana Para, Rajkot, Gujarat<br>
                        Rajkot, Gujarat<br>
                        <i class="fa fa-phone"></i>: +91 9016610433<br>
                        <i class="fa fa-fax"></i>: +91 9875101414<br>
                        <i class="fa fa-envelope"></i>: <a href="/cdn-cgi/l/email-protection#0e6d6160687b7d6761604e6861616a20606b7a"><span class="__cf_email__" data-cfemail="5d3e32333b282e3432331d3b32323973333829">[email&#160;protected]</span></a>
                    </address>
                </div>
<!--                <div class="col-md-4 text-center">
                    <div class="mb-2">
                        <a class="btn btn-social-icon" href="http://google.com/+" title="Google Plus"
                            aria-label="Google Plus"><i class="fa fa-google-plus"></i></a>
                        <a class="btn btn-social-icon" href="http://www.facebook.com/profile.php?id=" title="Facebook"
                            aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                        <a class="btn btn-social-icon" href="http://www.linkedin.com/in/" title="LinkedIn"
                            aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                        <a class="btn btn-social-icon" href="http://twitter.com/" title="Twitter"
                            aria-label="Twitter"><i class="fa fa-twitter"></i></a>
                        <a class="btn btn-social-icon" href="http://youtube.com/" title="YouTube"
                            aria-label="YouTube"><i class="fa fa-youtube"></i></a>
                        <a class="btn btn-social-icon" href="/cdn-cgi/l/email-protection#9e" title="Email" aria-label="Email"><i
                                class="fa fa-envelope-o"></i></a>
                    </div>
                    <p class="mb-0">&copy; 2024 The Grand Thakar</p>
                </div>
            </div>

            <!-- Professional Details - Only visible when logged in -->
            <div id="professionalFooter" class="row mt-4" style="display: none;">
                <div class="col-12">
                    <hr class="border-light">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <h6 class="text-warning fw-bold">
                                <i class="fa fa-certificate me-2"></i>Certifications
                            </h6>
                            <ul class="list-unstyled small">
                                <li><i class="fa fa-check-circle text-success me-1"></i>ISO 22000 Food Safety</li>
                                <li><i class="fa fa-check-circle text-success me-1"></i>HACCP Certified</li>
                                <li><i class="fa fa-check-circle text-success me-1"></i>Michelin Star Rated</li>
                                <li><i class="fa fa-check-circle text-success me-1"></i>Halal Certified</li>
                            </ul>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h6 class="text-warning fw-bold">
                                <i class="fa fa-clock me-2"></i>Business Hours
                            </h6>
                            <ul class="list-unstyled small">
                                <li><strong>Mon-Fri:</strong> 11:00 AM - 10:00 PM</li>
                                <li><strong>Saturday:</strong> 10:00 AM - 11:00 PM</li>
                                <li><strong>Sunday:</strong> 10:00 AM - 9:00 PM</li>
                                <li><strong>Holidays:</strong> 12:00 PM - 8:00 PM</li>
                            </ul>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h6 class="text-warning fw-bold">
                                <i class="fa fa-credit-card me-2"></i>Payment Methods
                            </h6>
                            <ul class="list-unstyled small">
                                <li><i class="fa fa-mobile me-1"></i>Apple Pay</li>
                                <li><i class="fa fa-mobile me-1"></i>Google Pay</li>
                            </ul>
                        </div>
                        <div class="col-md-3 mb-3">
                            <h6 class="text-warning fw-bold">
                                <i class="fa fa-info-circle me-2"></i>Additional Info
                            </h6>
                            <ul class="list-unstyled small">
                                <li><i class="fa fa-wheelchair me-1"></i>Wheelchair Accessible</li>
                                <li><i class="fa fa-car me-1"></i>Free Parking</li>
                                <li><i class="fa fa-wifi me-1"></i>Free Wi-Fi</li>
                                <li><i class="fa fa-baby me-1"></i>High Chairs Available</li>
                            </ul>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="bg-dark p-3 rounded">
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <h6 class="text-warning mb-2">
                                            <i class="fa fa-trophy me-2"></i>Awards & Recognition
                                        </h6>
                                        <p class="small mb-0">Best Fine Dining 2023 - Hong Kong Food Awards</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="text-warning mb-2">
                                            <i class="fa fa-users me-2"></i>Capacity
                                        </h6>
                                        <p class="small mb-0">Seats 120 guests • Private dining rooms available</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="text-warning mb-2">
                                            <i class="fa fa-phone me-2"></i>Reservations
                                        </h6>
                                        <p class="small mb-0">Call +91 9016610433 or book online</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openQRImage() {
            window.open('img/gpay-qr.jpg', '_blank');
        }
    </script>
    <script>
        // Set animation delays for navbar items
        document.querySelectorAll('.navbar-nav .nav-item').forEach((item, index) => {
            item.style.setProperty('--item-index', index);
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    target.tabIndex = -1;
                    target.focus({ preventScroll: true });
                }
            });
        });
        // Show login modal
        document.getElementById('loginButton').addEventListener('click', function (e) {
            e.preventDefault();
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        });

        // Show signup modal
        document.getElementById('signupButton').addEventListener('click', function (e) {
            e.preventDefault();
            var signupModal = new bootstrap.Modal(document.getElementById('signupModal'));
            signupModal.show();
        });

        // Switch between login and signup modals
        document.getElementById('showSignupLink').addEventListener('click', function (e) {
            e.preventDefault();
            var loginModal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
            loginModal.hide();
            var signupModal = new bootstrap.Modal(document.getElementById('signupModal'));
            signupModal.show();
        });

        document.getElementById('showLoginLink').addEventListener('click', function (e) {
            e.preventDefault();
            var signupModal = bootstrap.Modal.getInstance(document.getElementById('signupModal'));
            signupModal.hide();
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        });

        // Simple login state management (server-backed)
        let isLoggedIn = false;
        // Store minimal current user locally for UI; server session is authoritative
        function apiPost(action, payload) {
            const url = `api.php?action=${encodeURIComponent(action)}`;
            return fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload || {})
            }).then(r => r.json());
        }

        async function checkAuth() {
            try {
                const res = await fetch('api.php?action=check_auth');
                const json = await res.json();
                if (json.isLoggedIn) {
                    isLoggedIn = true;
                    // store minimal info
                    const current = { name: json.user.name || '', role: json.user.role || 'user' };
                    localStorage.setItem('ristorante_logged_in', 'true');
                    localStorage.setItem('ristorante_current_user', JSON.stringify(current));
                    enableProtectedUI();
                } else {
                    isLoggedIn = false;
                    enableLoginUI();
                }
            } catch (err) {
                console.warn('checkAuth failed:', err);
                // Fallback to local storage state for offline/demo
                if (localStorage.getItem('ristorante_logged_in') === 'true') {
                    isLoggedIn = true;
                    enableProtectedUI();
                } else {
                    isLoggedIn = false;
                    enableLoginUI();
                }
            }
        }

        // Show/hide login/logout buttons based on login state
        function updateAuthButtons() {
            const signupBtn = document.getElementById('signupButton');
            const loginBtn = document.getElementById('loginButton');
            const logoutBtn = document.getElementById('logoutButton');
            const activityBtn = document.getElementById('activityButton');
            if (isLoggedIn) {
                signupBtn.style.display = 'none';
                loginBtn.style.display = 'none';
                logoutBtn.style.display = '';
                activityBtn.style.display = '';
            } else {
                signupBtn.style.display = '';
                loginBtn.style.display = '';
                logoutBtn.style.display = 'none';
                activityBtn.style.display = 'none';
            }
        }

        // Logout button logic (server call)
        document.getElementById('logoutButton').addEventListener('click', async function (e) {
            e.preventDefault();
            try {
                await fetch('api.php?action=logout', { method: 'POST' });
            } catch (err) {
                console.warn('Logout API call failed:', err);
            }
            isLoggedIn = false;
            localStorage.removeItem('ristorante_logged_in');
            localStorage.removeItem('ristorante_current_user');
            enableLoginUI();
        });

        function enableLoginUI() {
            disableProtectedActions();
            updateAuthButtons();
            // Hide professional footer
            document.getElementById('professionalFooter').style.display = 'none';
        }

        function enableProtectedUI() {
            enableProtectedActions();
            updateAuthButtons();
            // Show professional footer
            document.getElementById('professionalFooter').style.display = 'block';
        }

        // Initialize auth state from server
        checkAuth();

        // Login form logic -> call API
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            let valid = true;
            const email = this.email;
            const password = this.password;
            if (!email.value || !email.validity.valid) {
                email.classList.add('is-invalid');
                valid = false;
            } else {
                email.classList.remove('is-invalid');
            }
            if (!password.value) {
                password.classList.add('is-invalid');
                valid = false;
            } else {
                password.classList.remove('is-invalid');
            }
            if (!valid) return;

            try {
                const res = await apiPost('login', { email: email.value, password: password.value });
                if (res.success) {
                    isLoggedIn = true;
                    const current = { name: res.user?.name || '', email: email.value };
                    localStorage.setItem('ristorante_logged_in', 'true');
                    localStorage.setItem('ristorante_current_user', JSON.stringify(current));
                    enableProtectedUI();
                    var loginModal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
                    if (loginModal) loginModal.hide();
                    showToast('Login successful! Welcome back, ' + (res.user?.name || '') + '!', 'success');
                } else {
                    showToast(res.message || 'Login failed', 'warning');
                }
            } catch (err) {
                console.error('Login error', err);
                showToast('Login failed due to network/server error.', 'warning');
            }
        });

        // Sign up form logic -> call API
        document.getElementById('signupForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            let valid = true;
            const name = this.querySelector('#signupName');
            const email = this.querySelector('#signupEmail');
            const phone = this.querySelector('#signupPhone');
            const password = this.querySelector('#signupPassword');
            const confirmPassword = this.querySelector('#signupConfirmPassword');
            const agreeTerms = this.querySelector('#agreeTerms');
            const newsletterSignup = this.querySelector('#newsletterSignup');

            // Validate name
            if (!name.value.trim()) { name.classList.add('is-invalid'); valid = false; } else { name.classList.remove('is-invalid'); }
            // Validate email
            if (!email.value || !email.validity.valid) { email.classList.add('is-invalid'); valid = false; } else { email.classList.remove('is-invalid'); }
            // Validate password
            if (!password.value || password.value.length < 6) { password.classList.add('is-invalid'); valid = false; } else { password.classList.remove('is-invalid'); }
            // Confirm password
            if (!confirmPassword.value || confirmPassword.value !== password.value) { confirmPassword.classList.add('is-invalid'); valid = false; } else { confirmPassword.classList.remove('is-invalid'); }
            // Terms
            if (!agreeTerms.checked) { agreeTerms.classList.add('is-invalid'); valid = false; } else { agreeTerms.classList.remove('is-invalid'); }

            if (!valid) return;

            try {
                const res = await apiPost('signup', { name: name.value.trim(), email: email.value, phone: phone.value, password: password.value, newsletter: newsletterSignup.checked });
                if (res.success) {
                    isLoggedIn = true;
                    const current = { name: name.value.trim(), email: email.value };
                    localStorage.setItem('ristorante_logged_in', 'true');
                    localStorage.setItem('ristorante_current_user', JSON.stringify(current));
                    enableProtectedUI();
                    var signupModal = bootstrap.Modal.getInstance(document.getElementById('signupModal'));
                    if (signupModal) signupModal.hide();
                    showToast('Account created. Welcome, ' + current.name + '!', 'success');
                } else {
                    showToast(res.message || 'Signup failed', 'warning');
                }
            } catch (err) {
                console.error('Signup error', err);
                showToast('Signup failed due to network/server error.', 'warning');
            }
        });

        // Disable protected actions if not logged in
        function disableProtectedActions() {
            document.querySelectorAll('.protected-action').forEach(btn => {
                btn.disabled = true;
            });
            // Disable cart buttons but keep them clickable for login modal
            document.querySelectorAll('#menu .btn-danger.btn-sm').forEach(btn => {
                btn.disabled = true; // Actually disable the buttons
                btn.style.opacity = '0.5';
                btn.style.cursor = 'not-allowed';
                btn.setAttribute('data-disabled', 'true'); // Use custom attribute
            });
            // Disable shopping cart button but keep clickable
            document.getElementById('Shopping').disabled = true; // Actually disable
            document.getElementById('Shopping').style.opacity = '0.5';
            document.getElementById('Shopping').style.cursor = 'not-allowed';
            document.getElementById('Shopping').setAttribute('data-disabled', 'true');
        }

        // Enable protected actions if logged in
        function enableProtectedActions() {
            document.querySelectorAll('.protected-action').forEach(btn => {
                btn.disabled = false;
            });
            // Enable cart buttons
            document.querySelectorAll('#menu .btn-danger.btn-sm').forEach(btn => {
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.style.cursor = 'pointer';
                btn.removeAttribute('data-disabled');
            });
            // Enable shopping cart button
            document.getElementById('Shopping').disabled = false;
            document.getElementById('Shopping').style.opacity = '1';
            document.getElementById('Shopping').style.cursor = 'pointer';
            document.getElementById('Shopping').removeAttribute('data-disabled');
        }

        // Protect Reserve Table and Cart actions
        document.getElementById('Reserve').addEventListener('click', function (e) {
            e.preventDefault();
            if (!isLoggedIn) {
                var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
                return;
            }
            // Reset the reservation form and hide success message
            var reserveForm = document.getElementById('reserveForm');
            var reserveSuccess = document.getElementById('reserveSuccess');
            reserveForm.reset();
            reserveForm.classList.remove('d-none');
            reserveSuccess.classList.add('d-none');
            // Hide card details if previously shown
            var reserveCardDetails = document.getElementById('reserveCardDetails');
            reserveCardDetails.classList.add('d-none');
            var reserveModal = new bootstrap.Modal(document.getElementById('reserveModal'));
            reserveModal.show();
        });
        // Shopping cart button - only work if logged in
        document.getElementById('Shopping').addEventListener('mousedown', function (e) {
            if (!isLoggedIn || this.getAttribute('data-disabled') === 'true') {
                e.preventDefault();
                e.stopPropagation();
                try {
                    var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                    loginModal.show();
                } catch (error) {
                    alert('Please login first to view your cart.');
                }
                return;
            }
        });

        document.getElementById('Shopping').addEventListener('click', function (e) {
            e.preventDefault();
            if (!isLoggedIn || this.getAttribute('data-disabled') === 'true') {
                try {
                    var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                    loginModal.show();
                } catch (error) {
                    alert('Please login first to view your cart.');
                }
                return;
            }
            // Only show cart if logged in
            renderCartModal();
            cartModal.show();
        });

        // Add to Cart buttons - only work if logged in
        document.querySelectorAll('#menu .btn-danger.btn-sm').forEach((btn, idx) => {
            // Handle clicks on disabled buttons
            btn.addEventListener('mousedown', function (e) {
                if (!isLoggedIn || this.getAttribute('data-disabled') === 'true') {
                    e.preventDefault();
                    e.stopPropagation();
                    try {
                        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                        loginModal.show();
                    } catch (error) {
                        alert('Please login first to add items to cart.');
                    }
                    return;
                }
            });

            // Handle normal clicks when enabled
            btn.addEventListener('click', function (e) {
                if (!isLoggedIn || this.getAttribute('data-disabled') === 'true') {
                    e.preventDefault();
                    try {
                        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                        loginModal.show();
                    } catch (error) {
                        alert('Please login first to add items to cart.');
                    }
                    return;
                }
                // Only add to cart if logged in
                addToCart(menuItems[idx].id);
            });
        });
        // Reserve form validation and success
        document.getElementById('reserveForm').addEventListener('submit', function (e) {
            let valid = true;
            const guests = this.querySelector('input[name="guests"]:checked');
            const occasion = document.getElementById('reserveOccasion');
            const specialRequests = document.getElementById('reserveRequests');
            const contactNumber = document.getElementById('reserveContact');
            const date = this.querySelector('#reserveDate');
            const time = this.querySelector('#reserveTime');
            const paymentMethod = document.getElementById('reservePaymentMethod');
            const cardNumber = document.getElementById('reserveCardNumber');
            const cardName = document.getElementById('reserveCardName');
            const cardExpiry = document.getElementById('reserveCardExpiry');
            const cardCVV = document.getElementById('reserveCardCVV');
            const upiID = document.getElementById('reserveUPIID');
            const successMsg = this.querySelector('#reserveSuccess');
            const errorMsg = document.getElementById('reserveError');
            const summary = document.getElementById('reservationSummary');
            const reserveBtn = this.querySelector('button[type="submit"]');
            
            // Hide any previous error messages
            errorMsg.classList.add('d-none');
            // Update and show reservation amount
            let numGuests = guests ? parseInt(guests.value) : 1;
            let totalAmount = numGuests * 100;
            document.getElementById('reservationTotal').textContent = `₹${totalAmount}`;
            // Remove any previous spinner
            if (reserveBtn) {
                reserveBtn.disabled = true;
                let oldSpinner = reserveBtn.querySelector('.spinner-border');
                if (oldSpinner) oldSpinner.remove();
                let spinner = document.createElement('span');
                spinner.className = 'spinner-border spinner-border-sm ms-2';
                spinner.setAttribute('role', 'status');
                spinner.setAttribute('aria-hidden', 'true');
                reserveBtn.appendChild(spinner);
            }
            let feedbackMsg = '';
            if (!guests) {
                document.getElementById('guestsFeedback').style.display = 'block';
                valid = false;
            } else {
                document.getElementById('guestsFeedback').style.display = 'none';
            }
            // Client-side date validation: ensure date present and within allowed range
            const minDate = new Date().toISOString().slice(0, 10);
            const maxDateObj = new Date();
            maxDateObj.setMonth(maxDateObj.getMonth() + 3);
            const maxDate = maxDateObj.toISOString().slice(0, 10);
            // Set min/max attributes on the date input for UX
            date.setAttribute('min', minDate);
            date.setAttribute('max', maxDate);

            if (!date.value) {
                date.classList.add('is-invalid');
                date.nextElementSibling.nextElementSibling.textContent = 'Please select a date.';
                valid = false;
            } else {
                // Check range - no reservations for past dates
                if (date.value < minDate) {
                    date.classList.add('is-invalid');
                    date.nextElementSibling.nextElementSibling.textContent = 'Reservation date cannot be in the past. Please select today or a future date.';
                    valid = false;
                } else if (date.value > maxDate) {
                    date.classList.add('is-invalid');
                    date.nextElementSibling.nextElementSibling.textContent = 'Reservation date cannot be more than 3 months in the future.';
                    valid = false;
                } else {
                    date.classList.remove('is-invalid');
                }
            }
            if (!time.value) {
                time.classList.add('is-invalid');
                valid = false;
            } else {
                time.classList.remove('is-invalid');
            }
            if (!paymentMethod.value) {
                paymentMethod.classList.add('is-invalid');
                valid = false;
            } else {
                paymentMethod.classList.remove('is-invalid');
            }
            // Validate contact number (required, basic pattern)
            if (!contactNumber.value || !/^\+?\d[\d\s-]{7,}$/.test(contactNumber.value)) {
                contactNumber.classList.add('is-invalid');
                valid = false;
            } else {
                contactNumber.classList.remove('is-invalid');
            }
            if (paymentMethod.value === 'card') {
                if (paymentMethod.value === 'upi') {
                    if (!upiID.value || !/^[\w.-]+@[\w.-]+$/.test(upiID.value)) {
                        upiID.classList.add('is-invalid');
                        valid = false;
                    } else {
                        upiID.classList.remove('is-invalid');
                    }
                    // Record transfer time for validation
                    if (valid) {
                        const now = new Date();
                        if (typeof window !== 'undefined') {
                            window.lastUPITransferTime = now.toISOString();
                        }
                    }
                } else if (upiID) {
                    upiID.classList.remove('is-invalid');
                }
                if (!cardNumber.value || cardNumber.value.length < 12) {
                    cardNumber.classList.add('is-invalid');
                    valid = false;
                } else {
                    cardNumber.classList.remove('is-invalid');
                }
                if (!cardName.value) {
                    cardName.classList.add('is-invalid');
                    valid = false;
                } else {
                    cardName.classList.remove('is-invalid');
                }
                if (!cardExpiry.value || !/^\d{2}\/\d{2}$/.test(cardExpiry.value)) {
                    cardExpiry.classList.add('is-invalid');
                    valid = false;
                } else {
                    cardExpiry.classList.remove('is-invalid');
                }
                if (!cardCVV.value || cardCVV.value.length < 3) {
                    cardCVV.classList.add('is-invalid');
                    valid = false;
                } else {
                    cardCVV.classList.remove('is-invalid');
                }
            }
            if (!valid) {
                if (reserveBtn) reserveBtn.disabled = false;
                if (spinner) spinner.remove();
                e.preventDefault();
                return;
            }
            e.preventDefault();
            // Simulate payment processing (show spinner for 1s)
            setTimeout(() => {
                let paymentSuccess = true;
                if (paymentMethod.value === 'card') {
                    paymentSuccess = true;
                } else if (paymentMethod.value === 'upi') {
                    paymentSuccess = true; // Simulate UPI payment success
                }
                if (!paymentSuccess) {
                    feedbackMsg = '<div class="alert alert-danger mt-2">Payment failed. Please try again.</div>';
                    if (reserveBtn) reserveBtn.disabled = false;
                    let spinner = reserveBtn ? reserveBtn.querySelector('.spinner-border') : null;
                    if (spinner) spinner.remove();
                    successMsg.insertAdjacentHTML('beforebegin', feedbackMsg);
                    return;
                }
                if (paymentMethod.value === 'upi') {
                    upiID.value = '';
                }
                // Save reservation to user's history
                const currentUser = getCurrentUser();
                const reservation = {
                    id: Date.now(),
                    guests: guests.value,
                    occasion: occasion.value,
                    specialRequests: specialRequests.value,
                    contactNumber: contactNumber.value,
                    date: date.value,
                    time: time.value,
                    payment: paymentMethod.value,
                    amount: totalAmount,
                    createdAt: new Date().toISOString(),
                    status: 'Pending'
                };
                if (currentUser && isLoggedIn) {
                    (async () => {
                        try {
                            const res = await apiPost('submit_reservation', { details: reservation, total_amount: reservation.amount });
                            if (res.success) {
                                if (!currentUser.reservations) currentUser.reservations = [];
                                currentUser.reservations.push(reservation);
                                localStorage.setItem('ristorante_current_user', JSON.stringify(currentUser));
                                // Show success message
                                summary.innerHTML = `
            <ul class="mb-1">
                <li><strong>Guests:</strong> ${guests.value || ''}</li>
                <li><strong>Occasion:</strong> ${occasion.value ? occasion.options[occasion.selectedIndex].text : 'None'}</li>
                <li><strong>Special Requests:</strong> ${specialRequests.value || 'None'}</li>
                <li><strong>Contact Number:</strong> ${contactNumber.value || ''}</li>
                <li><strong>Date:</strong> ${date.value || ''}</li>
                <li><strong>Time:</strong> ${time.value || ''}</li>
                <li><strong>Payment:</strong> ${paymentMethod.options[paymentMethod.selectedIndex].text}</li>
                <li><strong>Confirmation Amount Paid:</strong> ₹${totalAmount}</li>
            </ul>
        `;
                                successMsg.classList.remove('d-none');
                                document.getElementById('reserveForm').classList.add('d-none');
                            } else if (res.error) {
                                // Show server error message
                                document.getElementById('reserveErrorMessage').textContent = res.error;
                                errorMsg.classList.remove('d-none');
                                if (reserveBtn) reserveBtn.disabled = false;
                                let spinner = reserveBtn ? reserveBtn.querySelector('.spinner-border') : null;
                                if (spinner) spinner.remove();
                                return;
                            }
                        } catch (err) {
                            document.getElementById('reserveErrorMessage').textContent = 'Failed to submit reservation. Please try again.';
                            errorMsg.classList.remove('d-none');
                            if (reserveBtn) reserveBtn.disabled = false;
                            let spinner = reserveBtn ? reserveBtn.querySelector('.spinner-border') : null;
                            if (spinner) spinner.remove();
                            return;
                        }
                    })();
                } else if (currentUser) {
                    if (!currentUser.reservations) currentUser.reservations = [];
                    currentUser.reservations.push(reservation);
                    const userIndex = registeredUsers.findIndex(u => u.email === currentUser.email);
                    if (userIndex !== -1) {
                        registeredUsers[userIndex] = currentUser;
                        localStorage.setItem('ristorante_users', JSON.stringify(registeredUsers));
                        localStorage.setItem('ristorante_current_user', JSON.stringify(currentUser));
                    }
                }
                if (reserveBtn) reserveBtn.disabled = false;
                let spinner = reserveBtn ? reserveBtn.querySelector('.spinner-border') : null;
                if (spinner) spinner.remove();
                // Reset payment fields
                if (paymentMethod.value === 'card') {
                    cardNumber.value = '';
                    cardName.value = '';
                    cardExpiry.value = '';
                    cardCVV.value = '';
                }
                paymentMethod.value = '';
                // Refresh activity dashboard if open
                if (document.getElementById('activityModal').classList.contains('show')) {
                    loadActivityDashboard();
                }
            }, 1000);
        });

        // Change reservation: show the form again
        document.getElementById('changeReservationBtn').addEventListener('click', function () {
            document.getElementById('reserveForm').classList.remove('d-none');
            document.getElementById('reserveSuccess').classList.add('d-none');
        });

        // Cancel reservation: reset form and close modal
        document.getElementById('cancelReservationBtn').addEventListener('click', function () {
            document.getElementById('reserveForm').reset();
            document.getElementById('reserveForm').classList.remove('d-none');
            document.getElementById('reserveSuccess').classList.add('d-none');
            var reserveModal = bootstrap.Modal.getInstance(document.getElementById('reserveModal'));
            reserveModal.hide();
        });
        // Feedback form validation
        document.getElementById('feedbackForm').addEventListener('submit', function (e) {
            let valid = true;
            const firstname = this.firstname;
            const lastname = this.lastname;
            const emailid = this.emailid;
            const feedback = this.feedback;
            if (!firstname.value) {
                firstname.classList.add('is-invalid');
                valid = false;
            } else {
                firstname.classList.remove('is-invalid');
            }
            if (!lastname.value) {
                lastname.classList.add('is-invalid');
                valid = false;
            } else {
                lastname.classList.remove('is-invalid');
            }
            if (!emailid.value || !emailid.validity.valid) {
                emailid.classList.add('is-invalid');
                valid = false;
            } else {
                emailid.classList.remove('is-invalid');
            }
            if (!feedback.value) {
                feedback.classList.add('is-invalid');
                valid = false;
            } else {
                feedback.classList.remove('is-invalid');
            }
            if (!valid) {
                e.preventDefault();
                return;
            }

            // Save feedback to user's history
            const currentUser = getCurrentUser();
            const feedbackEntry = {
                id: Date.now(),
                firstName: firstname.value,
                lastName: lastname.value,
                email: emailid.value,
                message: feedback.value,
                createdAt: new Date().toISOString()
            };
            if (currentUser && isLoggedIn) {
                (async () => {
                    try {
                        const res = await apiPost('submit_feedback', { details: feedbackEntry });
                        if (res.success) {
                            if (!currentUser.feedback) currentUser.feedback = [];
                            currentUser.feedback.push(feedbackEntry);
                            localStorage.setItem('ristorante_current_user', JSON.stringify(currentUser));
                        } else {
                            if (!currentUser.feedback) currentUser.feedback = [];
                            currentUser.feedback.push(feedbackEntry);
                            const userIndex = registeredUsers.findIndex(u => u.email === currentUser.email);
                            if (userIndex !== -1) { registeredUsers[userIndex] = currentUser; localStorage.setItem('ristorante_users', JSON.stringify(registeredUsers)); }
                        }
                    } catch (err) {
                        if (!currentUser.feedback) currentUser.feedback = [];
                        currentUser.feedback.push(feedbackEntry);
                        const userIndex = registeredUsers.findIndex(u => u.email === currentUser.email);
                        if (userIndex !== -1) { registeredUsers[userIndex] = currentUser; localStorage.setItem('ristorante_users', JSON.stringify(registeredUsers)); }
                    }
                })();
            } else if (currentUser) {
                if (!currentUser.feedback) currentUser.feedback = [];
                currentUser.feedback.push(feedbackEntry);
                const userIndex = registeredUsers.findIndex(u => u.email === currentUser.email);
                if (userIndex !== -1) {
                    registeredUsers[userIndex] = currentUser;
                    localStorage.setItem('ristorante_users', JSON.stringify(registeredUsers));
                    localStorage.setItem('ristorante_current_user', JSON.stringify(currentUser));
                }
            }

            // Show success message
            alert('Thank you for your feedback! It has been submitted successfully.');
            this.reset();
            // Refresh activity dashboard if open
            if (document.getElementById('activityModal').classList.contains('show')) {
                loadActivityDashboard();
            }
        });
        // Cart logic with user-specific storage
        const cartCount = document.getElementById('cart-count');
        const cartTotal = document.getElementById('cart-total');
        const cartModalTotal = document.getElementById('cartModalTotal');
        const cartItemsDiv = document.getElementById('cartItems');
        const checkoutBtn = document.getElementById('checkoutBtn');
        const cartButton = document.getElementById('Shopping');
        const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));

        // Payment method logic for Cart Modal
        const cartPaymentMethod = document.getElementById('cartPaymentMethod');
        const cartCardDetails = document.getElementById('cartCardDetails');
        cartPaymentMethod.addEventListener('change', function () {
            const cartUPIDetails = document.getElementById('cartUPIDetails');
            if (this.value === 'card') {
                cartCardDetails.classList.remove('d-none');
                cartUPIDetails.classList.add('d-none');
            } else if (this.value === 'upi') {
                cartCardDetails.classList.add('d-none');
                cartUPIDetails.classList.remove('d-none');
            } else {
                cartCardDetails.classList.add('d-none');
                cartUPIDetails.classList.add('d-none');
            }
            // Enable/disable checkout button based on selection
            const checkoutBtn = document.getElementById('checkoutBtn');
            if (checkoutBtn) {
                const cart = getCart();
                checkoutBtn.disabled = cart.length === 0 || !this.value;
            }
        });

        // Payment method logic for Reserve Modal
        const reservePaymentMethod = document.getElementById('reservePaymentMethod');
        const reserveCardDetails = document.getElementById('reserveCardDetails');
        reservePaymentMethod.addEventListener('change', function () {
            const reserveUPIDetails = document.getElementById('reserveUPIDetails');
            if (this.value === 'card') {
                reserveCardDetails.classList.remove('d-none');
                reserveUPIDetails.classList.add('d-none');
            } else if (this.value === 'upi') {
                reserveCardDetails.classList.add('d-none');
                reserveUPIDetails.classList.remove('d-none');
            } else {
                reserveCardDetails.classList.add('d-none');
                reserveUPIDetails.classList.add('d-none');
            }
        });

        // Menu items data (keeps names/prices in sync with the menu cards)
        const menuItems = [
            {
                id: 'gujarati-food',
                name: 'Gujarati Food',
                price: 200.00,
                image_url: 'img/gujarati_food.jfif',
                description: 'Gujarati cuisine is known for its predominantly vegetarian dishes, featuring a balance of sweet, sour, and salty flavors.'
            },     
            {
                id: 'punjabi-food',
                name: 'Punjabi Food',
                price: 250.00,
                image_url: 'img/punjabi.jfif',
                description: 'I can eat vegetarian Punjabi food daily. The dishes are hearty, satiating, and just feel meaty.'
            },
            {
                id: 'chinese-food',
                name: 'Chinese Food',
                price: 180.00,
                image_url: 'img/chinese_food.jfif',
                description: 'Chinese cuisine is incredibly diverse, featuring staple foods like rice, noodles, and vegetables, with a focus on freshness and communal dining'
            },
            {
                id: 'south-indian',
                name: 'South Indian',
                price: 150.00,
                image_url: 'img/south_indian.jfif',
                description: 'South Indian food is primarily rice-based and incorporates lentil dishes like Sambar and Rasam, along with coconut-based chutneys and vegetables'
            },
            {
                id: 'italian-food',
                name: 'Italian Food',
                price: 300.00,
                image_url: 'img/italian_food.jfif',
                description: 'Pizza is a popular Italian dish, originating in Naples, consisting of a round,flattened bread base topped with tomato sauce, cheese, and various other ingredients'
            },
            {
                id: 'dessert-food',
                name: 'Dessert Food',
                price: 400.00,
                image_url: 'img/dessert_food.jfif',
                description: 'A dessert is a sweet dish, or a typically sweet course, that is served at the end of a meal'
            }
        ];

        // Persist menu for admin panel and other pages to read
        try {
            localStorage.setItem('ristorante_menu', JSON.stringify(menuItems));
        } catch (e) {
            console.warn('Unable to save menu to localStorage:', e);
        }

        // Migration: ensure existing users' carts and orders include name/desc/price fields from menu
        (function migrateUserData() {
            try {
                const users = JSON.parse(localStorage.getItem('ristorante_users') || '[]');
                let changed = false;
                users.forEach(u => {
                    if (u.cart && Array.isArray(u.cart)) {
                        u.cart = u.cart.map(ci => {
                            const menuItem = menuItems.find(m => m.id === ci.id);
                            if (menuItem) {
                                changed = true;
                                return { id: menuItem.id, name: menuItem.name, price: menuItem.price, desc: menuItem.desc || '', qty: ci.qty || 1 };
                            }
                            return ci;
                        });
                    }
                    if (u.orders && Array.isArray(u.orders)) {
                        u.orders = u.orders.map(o => {
                            if (o.items && Array.isArray(o.items)) {
                                const newItems = o.items.map(it => {
                                    const menuItem = menuItems.find(m => m.id === it.id);
                                    if (menuItem) {
                                        changed = true;
                                        return { id: menuItem.id, name: menuItem.name, price: menuItem.price, desc: menuItem.desc || '', qty: it.qty || 1 };
                                    }
                                    return it;
                                });
                                return { ...o, items: newItems };
                            }
                            return o;
                        });
                    }
                });
                if (changed) {
                    localStorage.setItem('ristorante_users', JSON.stringify(users));
                    const currentUser = JSON.parse(localStorage.getItem('ristorante_current_user') || 'null');
                    if (currentUser) {
                        const updated = users.find(u => u.email === currentUser.email);
                        if (updated) localStorage.setItem('ristorante_current_user', JSON.stringify(updated));
                    }
                }
            } catch (e) {
                console.warn('Migration error:', e);
            }
        })();

        function getCurrentUser() {
            try {
                return JSON.parse(localStorage.getItem('ristorante_current_user')) || null;
            } catch {
                return null;
            }
        }

        function getCart() {
            const currentUser = getCurrentUser();
            if (!currentUser) return [];
            return currentUser.cart || [];
        }

        function setCart(cart) {
            const currentUser = getCurrentUser();
            if (!currentUser) return;

            try {
                // Update user's cart
                currentUser.cart = cart;
                localStorage.setItem('ristorante_current_user', JSON.stringify(currentUser));

                // Update user in registered users array
                const userIndex = registeredUsers.findIndex(u => u.email === currentUser.email);
                if (userIndex !== -1) {
                    registeredUsers[userIndex] = currentUser;
                    localStorage.setItem('ristorante_users', JSON.stringify(registeredUsers));
                }
            } catch (error) {
                console.warn('Error saving cart:', error);
            }
        }
        function updateCartUI() {
            const cart = getCart();
            let count = 0;
            let total = 0;
            cart.forEach(item => {
                const qty = item.qty || 0;
                const price = item.price || 0;
                count += qty;
                total += qty * price;
            });
            cartCount.textContent = count;
            cartTotal.textContent = total.toFixed(2);
            cartModalTotal.textContent = total.toFixed(2);
            checkoutBtn.disabled = cart.length === 0;
        }
        function changeCartQty(id, delta) {
            if (!id) return;

            let cart = getCart();
            const idx = cart.findIndex(item => item.id === id);
            if (idx > -1) {
                const currentQty = cart[idx].qty || 0;
                const newQty = currentQty + delta;

                if (newQty < 1) {
                    cart.splice(idx, 1);
                } else {
                    cart[idx].qty = newQty;
                }
                setCart(cart);
                updateCartUI();
                renderCartModal();
            }
        }
        function renderCartModal() {
            const cart = getCart();
            const checkoutBtn = document.getElementById('checkoutBtn');
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<p class="text-center text-muted">Your cart is empty.</p>';
                if (checkoutBtn) checkoutBtn.disabled = true;
                return;
            }
            if (checkoutBtn) {
                // Enable only if payment method is selected
                const paymentMethod = document.getElementById('cartPaymentMethod');
                checkoutBtn.disabled = !paymentMethod || !paymentMethod.value;
            }
            let html = '<table class="table table-bordered align-middle"><thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th><th></th></tr></thead><tbody>';
            cart.forEach(item => {
                const itemName = item.name || 'Unknown Item';
                const itemId = item.id || '';
                const itemQty = item.qty || 0;
                const itemPrice = item.price || 0;
                const subtotal = (itemQty * itemPrice).toFixed(2);
                html += `<tr>
                    <td>${itemName}</td>
                    <td>
                        <div class="input-group input-group-sm">
                            <button class="btn btn-outline-secondary btn-qty" data-id="${itemId}" data-delta="-1" aria-label="Decrease quantity"><i class="fa fa-minus"></i></button>
                            <input type="text" class="form-control text-center" value="${itemQty}" style="max-width:40px;" readonly>
                            <button class="btn btn-outline-secondary btn-qty" data-id="${itemId}" data-delta="1" aria-label="Increase quantity"><i class="fa fa-plus"></i></button>
                        </div>
                    </td>
                    <td>N${itemPrice.toFixed(2)}</td>
                    <td>N${subtotal}</td>
                    <td><button class="btn btn-sm btn-danger remove-cart-item" data-id="${itemId}" aria-label="Remove ${itemName}"><i class="fa fa-trash"></i></button></td>
                </tr>`;
            });
            html += '</tbody></table>';
            cartItemsDiv.innerHTML = html;
        }
        function addToCart(id) {
            if (!id) return;

            // Try to find item from database first, then fallback to hardcoded menu
            let item = null;
            if (window.menuItemsFromDB && Array.isArray(window.menuItemsFromDB)) {
                item = window.menuItemsFromDB.find(m => m.id == id || m.name === id);
            }
            if (!item && window.menuItems) {
                item = window.menuItems.find(m => m.id === id);
            }
            if (!item) {
                console.warn('Menu item not found:', id);
                return;
            }

            let cart = getCart();
            const idx = cart.findIndex(i => i.id == id || i.id == item.id);
            if (idx > -1) {
                const currentQty = cart[idx].qty || 0;
                cart[idx].qty = currentQty + 1;
            } else {
                // Store cart item with database fields: id, name, description, price
                cart.push({ 
                    id: item.id || item.name, 
                    name: item.name, 
                    price: parseFloat(item.price) || 0, 
                    description: item.description || item.desc || '', 
                    qty: 1 
                });
            }
            setCart(cart);
            updateCartUI();
            renderCartModal();
            cartModal.show();
        }
        function removeFromCart(id) {
            if (!id) return;

            let cart = getCart();
            cart = cart.filter(item => item.id !== id);
            setCart(cart);
            updateCartUI();
            renderCartModal();
        }
        // Attach event listeners to Add to Cart buttons
        document.querySelectorAll('#menu .btn-danger.btn-sm').forEach((btn, idx) => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                addToCart(menuItems[idx].id);
            });
        });
        // Cart button opens modal
        cartButton.addEventListener('click', function (e) {
            e.preventDefault();
            if (!isLoggedIn) {
                var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                loginModal.show();
                return;
            }
            renderCartModal();
            cartModal.show();
        });
        // Remove item from cart (event delegation)
        cartItemsDiv.addEventListener('click', function (e) {
            if (e.target.closest('.remove-cart-item')) {
                const id = e.target.closest('.remove-cart-item').dataset.id;
                removeFromCart(id);
            }
        });
        // Listen for quantity change buttons in cart modal
        cartItemsDiv.addEventListener('click', function (e) {
            if (e.target.closest('.btn-qty')) {
                const btn = e.target.closest('.btn-qty');
                const id = btn.dataset.id;
                const delta = parseInt(btn.dataset.delta);
                changeCartQty(id, delta);
            }
        });
        // Checkout button logic
        checkoutBtn.addEventListener('click', function () {
            const cart = getCart();
            if (cart.length === 0) return;
            const paymentMethod = document.getElementById('cartPaymentMethod');
            const cardNumber = document.getElementById('cartCardNumber');
            const cardName = document.getElementById('cartCardName');
            const cardExpiry = document.getElementById('cartCardExpiry');
            const cardCVV = document.getElementById('cartCardCVV');
            const upiID = document.getElementById('cartUPIID');
            let valid = true;
            let feedbackMsg = '';
            checkoutBtn.disabled = true;
            // Remove previous spinner if any
            let spinner = checkoutBtn.querySelector('.spinner-border');
            if (!spinner) {
                spinner = document.createElement('span');
                spinner.className = 'spinner-border spinner-border-sm ms-2 ';
                spinner.setAttribute('role', 'status');
                spinner.setAttribute('aria-hidden', 'true');
                checkoutBtn.appendChild(spinner);
            }
            if (!paymentMethod.value) {
                paymentMethod.classList.add('is-invalid');
                valid = false;
            } else {
                paymentMethod.classList.remove('is-invalid');
            }
            if (paymentMethod.value === 'card') {
                if (!cardNumber.value || cardNumber.value.length < 12) {
                    cardNumber.classList.add('is-invalid');
                    valid = false;
                } else {
                    cardNumber.classList.remove('is-invalid');
                }
                if (!cardName.value) {
                    cardName.classList.add('is-invalid');
                    valid = false;
                } else {
                    cardName.classList.remove('is-invalid');
                }
                if (!cardExpiry.value || !/^\d{2}\/\d{2}$/.test(cardExpiry.value)) {
                    cardExpiry.classList.add('is-invalid');
                    valid = false;
                } else {
                    cardExpiry.classList.remove('is-invalid');
                }
                if (!cardCVV.value || cardCVV.value.length < 3) {
                    cardCVV.classList.add('is-invalid');
                    valid = false;
                } else {
                    cardCVV.classList.remove('is-invalid');
                }
            } else if (paymentMethod.value === 'upi') {
                if (!upiID.value || !/^[\w.-]+@[\w.-]+$/.test(upiID.value)) {
                    upiID.classList.add('is-invalid');
                    valid = false;
                } else {
                    upiID.classList.remove('is-invalid');
                }
                // Record transfer time for validation
                if (valid) {
                    const now = new Date();
                    if (typeof window !== 'undefined') {
                        window.lastUPITransferTime = now.toISOString();
                    }
                }
            }
            if (!valid) {
                checkoutBtn.disabled = false;
                if (spinner) spinner.remove();
                return;
            }
            // Simulate payment processing (show spinner for 1s)
            setTimeout(() => {
                let paymentSuccess = true;
                if (paymentMethod.value === 'card' || paymentMethod.value === 'upi' || paymentMethod.value === 'cash') {
                    paymentSuccess = true;
                }
                if (!paymentSuccess) {
                    feedbackMsg = '<div class="alert alert-danger mt-2">Payment failed. Please try again.</div>';
                    checkoutBtn.insertAdjacentHTML('beforebegin', feedbackMsg);
                    checkoutBtn.disabled = false;
                    if (spinner) spinner.remove();
                    return;
                }
                            console.log('111')

                // Process checkout and save to database
                processCheckout(cart, paymentMethod.value, cardNumber, cardName, cardExpiry, cardCVV, upiID, spinner);
            }, 1000);
        });
//abhay
        // Process checkout and save to database
        async function processCheckout(cart, paymentMethod, cardNumber, cardName, cardExpiry, cardCVV, upiID, spinner) {
            const currentUser = getCurrentUser();
            const totalAmount = cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
            try {
                // First fetch menu items to get numeric IDs
                const menuResponse = await fetch('api.php?action=menu');
                 const menuData = await menuResponse.json();
                if (!menuData.menu_items || !Array.isArray(menuData.menu_items)) {
                    console.log("if")
                    throw new Error('Failed to fetch menu items');
                }
                // Build items array with proper numeric menu_item_ids and item names
                const items = cart.map(cartItem => {
                    const menuItem = menuData.menu_items.find(m => m.name === cartItem.name);
                    if (!menuItem) {
                        throw new Error('Menu item not found: ' + cartItem.name);
                    }
                    return {
                        menu_item_id: menuItem.id || menuItem.name, // Use ID or name if ID not available
                        name: cartItem.name, // Include item name
                        quantity: cartItem.qty,
                        price: cartItem.price
                    };
                });

                // Prepare order data
                const orderData = {
                    items: items,
                    total_amount: totalAmount,
                    payment_method: paymentMethod,
                    payment_details: {
                        method: paymentMethod,
                        timestamp: new Date().toISOString()
                    }
                };

                // Submit order to server
                const response = await fetch('orders.php?action=create', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(orderData)
                });
                // Check if response is actually JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    // Response is not JSON (likely an error page)
                    const text = await response.text();
                    console.error('Server returned non-JSON response:', text);
                    throw new Error('Server returned invalid response. Please check your connection and try again.');
                }

                const result = await response.json();

                if (result.success && result.order_id) {
                    // Show success message
                    showToast('Order placed successfully! Order ID: ' + result.order_id, 'success');
                    
                    // Create local order object for display
                    const order = {
                        id: result.order_id || Date.now(),
                        items: cart,
                        total: totalAmount,
                        payment: paymentMethod,
                        date: new Date().toISOString(),
                        status: 'pending'
                    };

                    // Update local storage
                    if (currentUser) {
                        if (!currentUser.orders) currentUser.orders = [];
                        currentUser.orders.push(order);
                        localStorage.setItem('ristorante_current_user', JSON.stringify(currentUser));
                    }

                    // Clear cart
                    setCart([]);
                    updateCartUI();
                    renderCartModal();
                    
                    // Close cart modal
                    const cartModal = bootstrap.Modal.getInstance(document.getElementById('cartModal'));
                    if (cartModal) cartModal.hide();

                    // Reset payment fields
                    if (paymentMethod === 'card') {
                        cardNumber.value = '';
                        cardName.value = '';
                        cardExpiry.value = '';
                        cardCVV.value = '';
                    } else if (paymentMethod === 'upi') {
                        upiID.value = '';
                    }
                    document.getElementById('cartPaymentMethod').value = '';

                    // Refresh activity dashboard if open
                    setTimeout(() => {
                        if (document.getElementById('activityModal').classList.contains('show')) {
                            loadActivityDashboard();
                        }
                    }, 500);
                } else {
                    const errorMsg = result.error || 'Failed to place order. Please try again.';
                    showToast(errorMsg, 'warning');
                }

                checkoutBtn.disabled = false;
                if (spinner) spinner.remove();
            } catch (error) {

                console.error('Checkout error:-------', error);
                showToast('Error processing order: ' + error.message, 'warning');
                checkoutBtn.disabled = false;
                if (spinner) spinner.remove();
            }
        }
        // Activity Dashboard Functions
        function updateAuthButtons() {
            const signupBtn = document.getElementById('signupButton');
            const loginBtn = document.getElementById('loginButton');
            const logoutBtn = document.getElementById('logoutButton');
            const activityBtn = document.getElementById('activityButton');
            if (isLoggedIn) {
                signupBtn.style.display = 'none';
                loginBtn.style.display = 'none';
                logoutBtn.style.display = '';
                activityBtn.style.display = '';
            } else {
                signupBtn.style.display = '';
                loginBtn.style.display = '';
                logoutBtn.style.display = 'none';
                activityBtn.style.display = 'none';
            }
        }

        // Activity Dashboard Modal
        document.getElementById('activityButton').addEventListener('click', function (e) {
            e.preventDefault();
            loadActivityDashboard();
            const activityModal = new bootstrap.Modal(document.getElementById('activityModal'));
            activityModal.show();
        });

        function loadActivityDashboard() {
            const currentUser = getCurrentUser();
            if (!currentUser) return;

            // Load Orders
            loadOrders(currentUser);

            // Load Reservations
            loadReservations(currentUser);

            // Load Feedback
            loadFeedback(currentUser);

            // Load Profile
            loadProfile(currentUser);
        }



        function loadOrders(user) {
            const ordersList = document.getElementById('ordersList');
            
            // Fetch orders from server
            fetch('orders.php?action=user', {
                method: 'GET',
                headers: { 'Content-Type': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                let ordersToDisplay = [];
                
                if (data.orders && Array.isArray(data.orders) && data.orders.length > 0) {
                    // Use server orders
                    ordersToDisplay = data.orders.map(order => ({
                        id: order.id,
                        items: order.items || [],
                        total: parseFloat(order.total_amount),
                        payment: order.payment_method,
                        date: order.created_at,
                        status: order.status || 'pending'
                    }));
                } else if (user.orders && user.orders.length > 0) {
                    // Fallback to local orders if server has none
                    ordersToDisplay = user.orders;
                }

                if (ordersToDisplay.length === 0) {
                    ordersList.innerHTML = `
                        <div class="empty-state">
                            <i class="fa fa-shopping-cart"></i>
                            <h6>No Orders Yet</h6>
                            <p class="text-muted">Start ordering from our menu to see your order history here.</p>
                            <button class="btn btn-primary" onclick="window.location.href='#menu'">
                                <i class="fa fa-utensils me-2"></i>Browse Menu
                            </button>
                        </div>
                    `;
                    return;
                }

                let html = '';
                ordersToDisplay.slice().reverse().forEach(order => {
                    const orderDate = new Date(order.date).toLocaleDateString();
                    const orderTime = new Date(order.date).toLocaleTimeString();
                    const canCancel = order.status && order.status.toLowerCase() !== 'cancelled' && order.status.toLowerCase() !== 'completed' && order.status.toLowerCase() !== 'delivered';
                    const cancelBtnId = canCancel ? `cancelOrderBtn_${order.id}` : '';
                    const removeBtnId = `removeOrderBtn_${order.id}`;
                    
                    // Format status badge
                    let statusBadgeClass = 'bg-secondary';
                    if (order.status && order.status.toLowerCase() === 'pending') statusBadgeClass = 'bg-warning';
                    else if (order.status && order.status.toLowerCase() === 'confirmed') statusBadgeClass = 'bg-info';
                    else if (order.status && order.status.toLowerCase() === 'preparing') statusBadgeClass = 'bg-info';
                    else if (order.status && order.status.toLowerCase() === 'ready') statusBadgeClass = 'bg-success';
                    else if (order.status && order.status.toLowerCase() === 'delivered') statusBadgeClass = 'bg-success';
                    else if (order.status && order.status.toLowerCase() === 'cancelled') statusBadgeClass = 'bg-danger';
                    
                    html += `
                        <div class="card activity-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Order #${order.id}</strong>
                                    <small class="text-muted ms-2">${orderDate} at ${orderTime}</small>
                                </div>
                                <span class="activity-badge ${statusBadgeClass}">${order.status || 'pending'}</span>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h6 class="mb-3">Items Ordered:</h6>
                                        <div class="row">
                                            ${(order.items && order.items.length > 0 ? order.items : []).map(item => `
                                                <div class="col-md-6 mb-2">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fa fa-check-circle text-success me-2"></i>
                                                        <div>
                                                            <div class="fw-semibold">${item.name || item.name || 'Unknown Item'}</div>
                                                            <small class="text-muted">Qty: ${item.quantity || item.qty} × N${(item.price || 0).toFixed(2)}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            `).join('')}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-end">
                                            <div class="h5 mb-2">N${(order.total || 0).toFixed(2)}</div>
                                            <small class="text-muted">Total Amount</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3 gap-2">
                                    <small class="text-muted">Status: ${order.status || 'pending'}</small>
                                    <div>
                                        ${canCancel ? `<button class="btn btn-sm btn-outline-danger me-2" id="${cancelBtnId}"><i class="fa fa-times me-1"></i>Cancel Order</button>` : ''}
                                        <button class="btn btn-sm btn-outline-secondary" id="${removeBtnId}"><i class="fa fa-trash me-1"></i>Remove</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                ordersList.innerHTML = html;
                
                // Add event listeners for cancel and remove buttons
                ordersToDisplay.slice().reverse().forEach(order => {
                    const canCancel = order.status && order.status.toLowerCase() !== 'cancelled' && order.status.toLowerCase() !== 'completed' && order.status.toLowerCase() !== 'delivered';
                    if (canCancel) {
                        const btn = document.getElementById(`cancelOrderBtn_${order.id}`);
                        if (btn) {
                            btn.addEventListener('click', function () {
                                if (confirm('Are you sure you want to cancel this order?')) {
                                    cancelOrder(order.id);
                                }
                            });
                        }
                    }
                    const removeBtn = document.getElementById(`removeOrderBtn_${order.id}`);
                    if (removeBtn) {
                        removeBtn.addEventListener('click', function () {
                            if (confirm('Are you sure you want to permanently remove this order?')) {
                                removeOrder(order.id);
                            }
                        });
                    }
                });
            })
            .catch(err => {
                console.warn('Failed to fetch orders from server, using local:', err);
                // Fallback to local orders
                if (!user.orders || user.orders.length === 0) {
                    ordersList.innerHTML = `
                        <div class="empty-state">
                            <i class="fa fa-shopping-cart"></i>
                            <h6>No Orders Yet</h6>
                            <p class="text-muted">Start ordering from our menu to see your order history here.</p>
                            <button class="btn btn-primary" onclick="window.location.href='#menu'">
                                <i class="fa fa-utensils me-2"></i>Browse Menu
                            </button>
                        </div>
                    `;
                    return;
                }

                let html = '';
                user.orders.slice().reverse().forEach(order => {
                    const orderDate = new Date(order.date).toLocaleDateString();
                    const orderTime = new Date(order.date).toLocaleTimeString();
                    const canCancel = order.status && order.status.toLowerCase() !== 'cancelled' && order.status.toLowerCase() !== 'completed';
                    const cancelBtnId = canCancel ? `cancelOrderBtn_${order.id}` : '';
                    const removeBtnId = `removeOrderBtn_${order.id}`;
                    html += `
                        <div class="card activity-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Order #${order.id}</strong>
                                    <small class="text-muted ms-2">${orderDate} at ${orderTime}</small>
                                </div>
                                <span class="activity-badge bg-success">${order.status}</span>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h6 class="mb-3">Items Ordered:</h6>
                                        <div class="row">
                                            ${order.items.map(item => `
                                                <div class="col-md-6 mb-2">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fa fa-check-circle text-success me-2"></i>
                                                        <div>
                                                            <div class="fw-semibold">${item.name}</div>
                                                            <small class="text-muted">Qty: ${item.qty} × N${item.price.toFixed(2)}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            `).join('')}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-end">
                                            <div class="h5 mb-2">N${order.total.toFixed(2)}</div>
                                            <small class="text-muted">Total Amount</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3 gap-2">
                                    <small class="text-muted">Status: ${order.status}</small>
                                    <div>
                                        ${canCancel ? `<button class="btn btn-sm btn-outline-danger me-2" id="${cancelBtnId}"><i class="fa fa-times me-1"></i>Cancel Order</button>` : ''}
                                        <button class="btn btn-sm btn-outline-secondary" id="${removeBtnId}"><i class="fa fa-trash me-1"></i>Remove</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                ordersList.innerHTML = html;
                // Add event listeners for cancel and remove buttons
                user.orders.slice().reverse().forEach(order => {
                    const canCancel = order.status && order.status.toLowerCase() !== 'cancelled' && order.status.toLowerCase() !== 'completed';
                    if (canCancel) {
                        const btn = document.getElementById(`cancelOrderBtn_${order.id}`);
                        if (btn) {
                            btn.addEventListener('click', function () {
                                if (confirm('Are you sure you want to cancel this order?')) {
                                    cancelOrder(order.id);
                                }
                            });
                        }
                    }
                    const removeBtn = document.getElementById(`removeOrderBtn_${order.id}`);
                    if (removeBtn) {
                        removeBtn.addEventListener('click', function () {
                            if (confirm('Are you sure you want to permanently remove this order?')) {
                                removeOrder(order.id);
                            }
                        });
                    }
                });
            });
            
            // Remove order logic
            function removeOrder(orderId) {
                const currentUser = getCurrentUser();
                if (!currentUser || !currentUser.orders) return;
                // Remove order by id
                currentUser.orders = currentUser.orders.filter(o => o.id !== orderId);
                // Update localStorage and registered users
                localStorage.setItem('ristorante_current_user', JSON.stringify(currentUser));
                if (window.registeredUsers) {
                    const userIndex = registeredUsers.findIndex(u => u.email === currentUser.email);
                    if (userIndex !== -1) {
                        registeredUsers[userIndex] = currentUser;
                        localStorage.setItem('ristorante_users', JSON.stringify(registeredUsers));
                    }
                }
                showToast('Order removed.', 'success');
                loadActivityDashboard();
            }
        }
        // Cancel order logic
        function cancelOrder(orderId) {
            const currentUser = getCurrentUser();
            if (!currentUser || !currentUser.orders) return;
            // Update order status to Cancelled
            currentUser.orders = currentUser.orders.map(o => o.id === orderId ? { ...o, status: 'Cancelled' } : o);
            // Update localStorage and registered users
            localStorage.setItem('ristorante_current_user', JSON.stringify(currentUser));
            if (window.registeredUsers) {
                const userIndex = registeredUsers.findIndex(u => u.email === currentUser.email);
                if (userIndex !== -1) {
                    registeredUsers[userIndex] = currentUser;
                    localStorage.setItem('ristorante_users', JSON.stringify(registeredUsers));
                }
            }
            showToast('Order cancelled.', 'success');
            loadActivityDashboard();
        }

        function loadReservations(user) {
            const reservationsList = document.getElementById('reservationsList');
            if (!user.reservations || user.reservations.length === 0) {
                reservationsList.innerHTML = `
                    <div class="empty-state">
                        <i class="fa fa-calendar"></i>
                        <h6>No Reservations Yet</h6>
                        <p class="text-muted">Book a table to see your reservation history here.</p>
                        <button class="btn btn-primary" onclick="showReservationModal()">
                            <i class="fa fa-calendar-plus me-2"></i>Book Table
                        </button>
                    </div>
                `;
                return;
            }

            let html = '';
            user.reservations.slice().reverse().forEach((reservation, idx) => {
                const reservationDate = new Date(reservation.createdAt).toLocaleDateString();
                const reservationTime = new Date(reservation.createdAt).toLocaleTimeString();
                const isUpcoming = new Date(reservation.date) > new Date();
                const cancelBtnId = isUpcoming ? `cancelReservationBtn_${reservation.id}` : '';
                let statusLabel = reservation.status;
                html += `
                    <div class="card activity-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Reservation #${reservation.id}</strong>
                                <small class="text-muted ms-2">Booked on ${reservationDate} at ${reservationTime}</small>
                            </div>
                            <span class="activity-badge ${isUpcoming ? 'bg-info' : 'bg-secondary'}">${isUpcoming ? 'Upcoming' : 'Past'}</span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <h6 class="text-muted mb-2">Reservation Details</h6>
                                        <p><i class="fa fa-calendar me-2 text-info"></i><strong>Date:</strong> ${reservation.date}</p>
                                        <p><i class="fa fa-clock me-2 text-info"></i><strong>Time:</strong> ${reservation.time}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <h6 class="text-muted mb-2">Guest Information</h6>
                                        <p><i class="fa fa-users me-2 text-info"></i><strong>Guests:</strong> ${reservation.guests}</p>
                                        <p><i class="fa fa-phone me-2 text-info"></i><strong>Contact:</strong> ${reservation.contactNumber || ''}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Status: ${statusLabel === 'Removed' ? 'Removed' : statusLabel}</small>
                                ${isUpcoming && statusLabel === 'Pending' ? `<button class="btn btn-sm btn-outline-danger" id="${cancelBtnId}"><i class="fa fa-times me-1"></i>Cancel</button>` : ''}
                            </div>
                        </div>
                    </div>
                `;
            });
            reservationsList.innerHTML = html;
            // Add event listeners for cancel buttons
            user.reservations.slice().reverse().forEach((reservation) => {
                const isUpcoming = new Date(reservation.date) > new Date();
                if (isUpcoming) {
                    const btn = document.getElementById(`cancelReservationBtn_${reservation.id}`);
                    if (btn) {
                        btn.addEventListener('click', function () {
                            if (confirm('Are you sure you want to cancel this reservation?')) {
                                cancelReservation(reservation.id);
                            }
                        });
                    }
                }
            });
            // Cancel reservation logic
            function cancelReservation(reservationId) {
                const currentUser = getCurrentUser();
                if (!currentUser || !currentUser.reservations) return;
                // Remove reservation by id
                currentUser.reservations = currentUser.reservations.filter(r => r.id !== reservationId);
                // Update localStorage and registered users
                localStorage.setItem('ristorante_current_user', JSON.stringify(currentUser));
                if (window.registeredUsers) {
                    const userIndex = registeredUsers.findIndex(u => u.email === currentUser.email);
                    if (userIndex !== -1) {
                        registeredUsers[userIndex] = currentUser;
                        localStorage.setItem('ristorante_users', JSON.stringify(registeredUsers));
                    }
                }
                showToast('Reservation cancelled.', 'success');
                loadActivityDashboard();
            }
        }

        function loadFeedback(user) {
            const feedbackList = document.getElementById('feedbackList');
            if (!user.feedback || user.feedback.length === 0) {
                feedbackList.innerHTML = `
                    <div class="empty-state">
                        <i class="fa fa-comment"></i>
                        <h6>No Feedback Yet</h6>
                        <p class="text-muted">Share your experience with us to see your feedback history here.</p>
                        <button class="btn btn-primary" onclick="showFeedbackForm()">
                            <i class="fa fa-comment-plus me-2"></i>Submit Feedback
                        </button>
                    </div>
                `;
                return;
            }

            let html = '';
            user.feedback.slice().reverse().forEach(feedback => {
                const feedbackDate = new Date(feedback.createdAt).toLocaleDateString();
                const feedbackTime = new Date(feedback.createdAt).toLocaleTimeString();

                html += `
                    <div class="card activity-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Feedback #${feedback.id}</strong>
                                <small class="text-muted ms-2">Submitted on ${feedbackDate} at ${feedbackTime}</small>
                            </div>
                            <span class="activity-badge bg-warning">Submitted</span>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p><i class="fa fa-user me-2 text-warning"></i><strong>From:</strong> ${feedback.firstName} ${feedback.lastName}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><i class="fa fa-envelope me-2 text-warning"></i><strong>Email:</strong> ${feedback.email}</p>
                                </div>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">Your Message:</h6>
                                <div class="bg-light p-3 rounded border-start border-warning border-4">
                                    <p class="mb-0 fst-italic">"${feedback.message}"</p>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Status: Received</small>
                                <button class="btn btn-sm btn-outline-primary"><i class="fa fa-reply me-1"></i>Reply</button>
                            </div>
                        </div>
                    </div>
                `;
            });
            feedbackList.innerHTML = html;
        }

        function loadProfile(user) {
            const profileInfo = document.getElementById('profileInfo');
            const joinDate = new Date(user.createdAt).toLocaleDateString();
            const daysSinceJoin = Math.floor((new Date() - new Date(user.createdAt)) / (1000 * 60 * 60 * 24));

            let html = `
                <div class="row">
                    <div class="col-md-8">
                        <div class="card activity-card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fa fa-user me-2"></i>Personal Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Full Name</label>
                                            <p class="fw-semibold">${user.name}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Email Address</label>
                                            <p class="fw-semibold">${user.email}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Phone Number</label>
                                            <p class="fw-semibold">${user.phone || 'Not provided'}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Member Since</label>
                                            <p class="fw-semibold">${joinDate} (${daysSinceJoin} days)</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Newsletter Subscription</label>
                                            <p class="fw-semibold">
                                                <span class="badge ${user.newsletter ? 'bg-success' : 'bg-secondary'}">
                                                    ${user.newsletter ? 'Subscribed' : 'Not Subscribed'}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label text-muted">Account Status</label>
                                            <p class="fw-semibold">
                                                <span class="badge bg-success">Active</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card activity-card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fa fa-chart-pie me-2"></i>Account Statistics</h6>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <div class="h2 text-primary">${user.orders ? user.orders.length : 0}</div>
                                    <small class="text-muted">Total Orders</small>
                                </div>
                                <div class="text-center mb-3">
                                    <div class="h2 text-info">${user.reservations ? user.reservations.length : 0}</div>
                                    <small class="text-muted">Reservations</small>
                                </div>
                                <div class="text-center mb-3">
                                    <div class="h2 text-warning">${user.feedback ? user.feedback.length : 0}</div>
                                    <small class="text-muted">Feedback Given</small>
                                </div>
                                <div class="text-center">
                                    <div class="h2 text-success">N${user.orders ? user.orders.reduce((sum, order) => sum + order.total, 0).toFixed(2) : '0.00'}</div>
                                    <small class="text-muted">Total Spent</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            profileInfo.innerHTML = html;
        }

        // Additional Dashboard Helper Functions
        function refreshDashboard() {
            const currentUser = getCurrentUser();
            if (currentUser) {
                loadActivityDashboard();
                showToast('Dashboard refreshed successfully!', 'success');
            }
        }

        function filterOrders(filter, event) {
            const buttons = document.querySelectorAll('#orders .btn-group .btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            if (event && event.target) {
                event.target.classList.add('active');
            }

            const currentUser = getCurrentUser();
            if (currentUser && currentUser.orders) {
                let filteredOrders = currentUser.orders;
                if (filter === 'recent') {
                    const thirtyDaysAgo = new Date();
                    thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
                    filteredOrders = currentUser.orders.filter(order => new Date(order.date) > thirtyDaysAgo);
                }
                loadOrders({ ...currentUser, orders: filteredOrders });
            }
        }

        function filterReservations(filter, event) {
            const buttons = document.querySelectorAll('#reservations .btn-group .btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            if (event && event.target) {
                event.target.classList.add('active');
            }
            const currentUser = getCurrentUser();
            if (currentUser && currentUser.reservations) {
                let filteredReservations = currentUser.reservations;
                if (filter === 'upcoming') {
                    filteredReservations = currentUser.reservations.filter(reservation => reservation.status === 'Pending' && new Date(reservation.date) > new Date());
                }
                loadReservations({ ...currentUser, reservations: filteredReservations });
            }
        }

        function showFeedbackForm() {
            // Close activity modal and show feedback form
            const activityModal = bootstrap.Modal.getInstance(document.getElementById('activityModal'));
            if (activityModal) activityModal.hide();
            // Scroll to feedback section
            setTimeout(() => {
                document.getElementById('contact').scrollIntoView({ behavior: 'smooth' });
                // Optionally, focus feedback form
                const feedbackInput = document.getElementById('feedbackMessage');
                if (feedbackInput) feedbackInput.focus();
            }, 300);
        }

        function showReservationModal() {
            // Close activity modal and show reservation modal
            const activityModal = bootstrap.Modal.getInstance(document.getElementById('activityModal'));
            if (activityModal) activityModal.hide();
            setTimeout(() => {
                const reserveModal = new bootstrap.Modal(document.getElementById('reserveModal'));
                reserveModal.show();
            }, 300);
        }

        function editProfile() {
            const currentUser = getCurrentUser();
            if (!currentUser) return;
            // Create and show edit profile modal
            showEditProfileModal(currentUser);
        }

        function showEditProfileModal(user) {
            // Create modal HTML
            const modalHTML = `
                <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-gradient-primary text-white">
                                <h5 class="modal-title" id="editProfileModalLabel">
                                    <i class="fa fa-user-edit me-2"></i>Edit Profile
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="editProfileForm" novalidate>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="editName" class="form-label fw-semibold">
                                                <i class="fa fa-user me-1"></i>Full Name
                                            </label>
                                            <input type="text" class="form-control" id="editName" value="${user.name}" required>
                                            <div class="invalid-feedback">Please enter your full name.</div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="editPhone" class="form-label fw-semibold">
                                                <i class="fa fa-phone me-1"></i>Phone Number
                                            </label>
                                            <input type="tel" class="form-control" id="editPhone" value="${user.phone || ''}" placeholder="+1 (555) 123-4567">
                                            <small class="form-text text-muted">Optional - for reservations</small>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editEmail" class="form-label fw-semibold">
                                            <i class="fa fa-envelope me-1"></i>Email Address
                                        </label>
                                        <input type="email" class="form-control" id="editEmail" value="${user.email}" required readonly>
                                        <small class="form-text text-muted">Email cannot be changed for security reasons</small>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="editPassword" class="form-label fw-semibold">
                                                <i class="fa fa-lock me-1"></i>New Password
                                            </label>
                                            <input type="password" class="form-control" id="editPassword" placeholder="Leave blank to keep current password">
                                            <small class="form-text text-muted">Minimum 6 characters</small>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="editConfirmPassword" class="form-label fw-semibold">
                                                <i class="fa fa-lock me-1"></i>Confirm New Password
                                            </label>
                                            <input type="password" class="form-control" id="editConfirmPassword" placeholder="Confirm new password">
                                            <div class="invalid-feedback">Passwords do not match.</div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="editNewsletter" ${user.newsletter ? 'checked' : ''}>
                                            <label class="form-check-label" for="editNewsletter">
                                                Subscribe to our newsletter for exclusive offers and updates
                                            </label>
                                        </div>
                                    </div>
                                    <div class="alert alert-info">
                                        <i class="fa fa-info-circle me-2"></i>
                                        <strong>Note:</strong> Changes will be saved immediately when you click "Save Changes".
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fa fa-times me-1"></i>Cancel
                                </button>
                                <button type="button" class="btn btn-primary" onclick="saveProfileChanges()">
                                    <i class="fa fa-save me-1"></i>Save Changes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remove existing modal if any
            const existingModal = document.getElementById('editProfileModal');
            if (existingModal) {
                existingModal.remove();
            }

            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHTML);

            // Show modal
            const editModal = new bootstrap.Modal(document.getElementById('editProfileModal'));
            editModal.show();

            // Add event listeners
            setupEditProfileValidation();
        }

        function setupEditProfileValidation() {
            const form = document.getElementById('editProfileForm');
            const password = document.getElementById('editPassword');
            const confirmPassword = document.getElementById('editConfirmPassword');

            // Password confirmation validation
            confirmPassword.addEventListener('input', function () {
                if (password.value && this.value !== password.value) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });

            password.addEventListener('input', function () {
                if (confirmPassword.value && this.value !== confirmPassword.value) {
                    confirmPassword.classList.add('is-invalid');
                } else {
                    confirmPassword.classList.remove('is-invalid');
                }
            });
        }

        function saveProfileChanges() {
            const currentUser = getCurrentUser();
            if (!currentUser) return;

            const form = document.getElementById('editProfileForm');
            const name = document.getElementById('editName');
            const phone = document.getElementById('editPhone');
            const email = document.getElementById('editEmail');
            const password = document.getElementById('editPassword');
            const confirmPassword = document.getElementById('editConfirmPassword');
            const newsletter = document.getElementById('editNewsletter');

            // Validate form
            let isValid = true;

            if (!name.value.trim()) {
                name.classList.add('is-invalid');
                isValid = false;
            } else {
                name.classList.remove('is-invalid');
            }

            if (password.value && password.value.length < 6) {
                password.classList.add('is-invalid');
                isValid = false;
            } else {
                password.classList.remove('is-invalid');
            }

            if (password.value && confirmPassword.value !== password.value) {
                confirmPassword.classList.add('is-invalid');
                isValid = false;
            } else {
                confirmPassword.classList.remove('is-invalid');
            }

            if (!isValid) {
                showToast('Please fix the errors in the form.', 'warning');
                return;
            }

            // Update user data
            const updatedUser = { ...currentUser };
            updatedUser.name = name.value.trim();
            updatedUser.phone = phone.value.trim() || null;
            updatedUser.newsletter = newsletter.checked;

            // Update password if provided
            if (password.value) {
                updatedUser.password = password.value;
            }

            try {
                // Update in localStorage
                localStorage.setItem('ristorante_current_user', JSON.stringify(updatedUser));

                // Update in registered users array
                const userIndex = registeredUsers.findIndex(u => u.email === currentUser.email);
                if (userIndex !== -1) {
                    registeredUsers[userIndex] = updatedUser;
                    localStorage.setItem('ristorante_users', JSON.stringify(registeredUsers));
                }
            } catch (error) {
                console.warn('Error saving profile changes:', error);
                showToast('Error saving changes. Please try again.', 'warning');
                return;
            }

            // Close modal
            const editModal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
            editModal.hide();

            // Show success message
            showToast('Profile updated successfully!', 'success');

            // Refresh dashboard to show updated information
            setTimeout(() => {
                loadActivityDashboard();
            }, 500);
        }

        function showToast(message, type = 'info') {
            // Create toast notification
            const toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '9999';

            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0`;
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.setAttribute('aria-atomic', 'true');

            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;

            toastContainer.appendChild(toast);
            document.body.appendChild(toastContainer);

            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();

            // Remove toast after it's hidden
            toast.addEventListener('hidden.bs.toast', () => {
                document.body.removeChild(toastContainer);
            });
        }

        // On page load
        updateCartUI();
        // Keyboard accessibility for modals
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('shown.bs.modal', function () {
                const focusable = this.querySelector('input, button, select, textarea');
                if (focusable) focusable.focus();
            });
        });
        // Tab switching for activity dashboard
        document.querySelectorAll('#activityTabs a[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function (e) {
                // Optionally, focus the tab content
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.focus();
            });
        });
        // Refresh button for dashboard
        const refreshBtn = document.getElementById('refreshDashboardBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function () {
                refreshDashboard();
            });
        }

        // Star rating logic for feedback form
        (function () {
            const starContainer = document.getElementById('starRating');
            if (starContainer) {
                const stars = starContainer.querySelectorAll('i');
                const ratingInput = document.getElementById('feedbackRating');
                let currentRating = 0;
                function setRating(rating) {
                    currentRating = rating;
                    ratingInput.value = rating;
                    stars.forEach((star, idx) => {
                        if (idx < rating) {
                            star.classList.remove('fa-star-o');
                            star.classList.add('fa-star');
                        } else {
                            star.classList.remove('fa-star');
                            star.classList.add('fa-star-o');
                        }
                    });
                }
                stars.forEach((star, idx) => {
                    star.addEventListener('mouseenter', function () {
                        setRating(idx + 1);
                    });
                    star.addEventListener('click', function () {
                        setRating(idx + 1);
                    });
                });
                starContainer.addEventListener('mouseleave', function () {
                    setRating(currentRating);
                });
            }
        })();
    </script>
</body>

</html>

<!-- Site UI JS (animations & micro-interactions) -->
<script src="assets/js/ui.js" defer></script>
    <script>
        // Load menu items from database API
        async function loadMenu() {
            try {
                const response = await fetch('api.php?action=menu');
                const data = await response.json();
                
                if (!data.menu_items || !Array.isArray(data.menu_items)) {
                    console.error('Invalid menu data from API:', data);
                    return;
                }

                const menuContainer = document.querySelector('#menu .row');
                if (!menuContainer) {
                    console.warn('Menu container not found in DOM');
                    return;
                }

                // Get existing menu section title and clear the rest
                const titleElement = menuContainer.querySelector('.col-12.text-center');
                
                // Build menu HTML from database items
                let menuHTML = '';
                if (titleElement) {
                    menuHTML = titleElement.outerHTML; // Keep the title
                }

                data.menu_items.forEach(item => {
                    const imageUrl = item.image_url || 'img/placeholder.jpg';
                    const price = parseFloat(item.price) || 0;
                    const itemId = item.id || item.name;
                    
                    menuHTML += `
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm" data-menu-id="${itemId}">
                                <img src="${imageUrl}" class="card-img-top" alt="${item.name}" loading="lazy">
                                <div class="card-body">
                                    <h5 class="card-title">${item.name} <span class="badge bg-danger"></span></h5>
                                    <p class="card-text">${item.description || ''}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold">${price}₹</span>
                                        <a class="btn btn-danger btn-sm protected-action" href="#" data-item-id="${itemId}" onclick="event.preventDefault(); addToCart('${itemId}');">Add to Cart</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });

                menuContainer.innerHTML = menuHTML;
                
                // Re-initialize the menu items array with fresh data
                window.menuItemsFromDB = data.menu_items;
                
                // Update protected action states based on login status
                if (!isLoggedIn) {
                    document.querySelectorAll('#menu .btn-danger.btn-sm').forEach(btn => {
                        btn.disabled = true;
                        btn.style.opacity = '0.5';
                        btn.style.cursor = 'not-allowed';
                        btn.setAttribute('data-disabled', 'true');
                    });
                } else {
                    document.querySelectorAll('#menu .btn-danger.btn-sm').forEach(btn => {
                        btn.disabled = false;
                        btn.style.opacity = '1';
                        btn.style.cursor = 'pointer';
                        btn.removeAttribute('data-disabled');
                    });
                }

            } catch (error) {
                console.error('Failed to load menu from API:', error);
                // Silently fail - fallback to hardcoded menu already in HTML
            }
        }

        // Call loadMenu on page load (after page is ready)
        document.addEventListener('DOMContentLoaded', function() {
            loadMenu();
        });

        // Listen for menu updates from admin (other tabs) and reload to reflect new items
        window.addEventListener('storage', function(e) {
            if (!e) return;
            if (e.key === 'menu_updated') {
                try {
                    // Reload menu from database
                    if (typeof loadMenu === 'function') {
                        loadMenu();
                    } else {
                        location.reload();
                    }
                } catch (err) {
                    location.reload();
                }
            }
        });
    </script>