<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBite - Food Delivery in Minutes</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        /* ===== CSS Variables ===== */
        :root {
            --primary-color: #ff6b35;
            --primary-dark: #e55a2b;
            --primary-light: #ffe8e0;
            --secondary-color: #2d3436;
            --accent-color: #00b894;
            --light-color: #f8f9fa;
            --dark-color: #2c3e50;
            --text-color: #333333;
            --text-light: #666666;
            --border-color: #e0e0e0;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s ease;
            --border-radius: 16px;
            --border-radius-sm: 8px;
        }

        /* ===== Base Styles ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            line-height: 1.6;
            overflow-x: hidden;
            padding-top: 80px; /* For fixed navbar */
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            line-height: 1.2;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .btn {
            padding: 12px 30px;
            border-radius: var(--border-radius-sm);
            font-weight: 500;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            border: 2px solid var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-lg {
            padding: 15px 40px;
            font-size: 1.1rem;
        }

        .btn-light {
            background-color: white;
            color: var(--primary-color);
            border: 2px solid white;
        }

        .btn-light:hover {
            background-color: var(--light-color);
            border-color: var(--light-color);
            color: var(--primary-dark);
        }

        .section {
            padding: 100px 0;
        }

        @media (max-width: 768px) {
            .section {
                padding: 60px 0;
            }
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-subtitle {
            color: var(--primary-color);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: inline-block;
            background: var(--primary-light);
            padding: 6px 20px;
            border-radius: 50px;
        }

        .section-title {
            font-size: 2.8rem;
            margin-bottom: 20px;
            color: var(--dark-color);
        }

        @media (max-width: 768px) {
            .section-title {
                font-size: 2rem;
            }
        }

        .section-text {
            color: var(--text-light);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .highlight {
            color: var(--primary-color);
            position: relative;
            display: inline-block;
        }

        .highlight::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background-color: rgba(255, 107, 53, 0.2);
            z-index: -1;
        }

        /* ===== Navigation ===== */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            padding: 20px 0;
            transition: var(--transition);
            z-index: 1000;
        }

        .navbar.scrolled {
            padding: 15px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--dark-color) !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand i {
            font-size: 2rem;
            color: var(--primary-color);
        }

        .brand-name {
            font-family: 'Montserrat', sans-serif;
            font-weight: 900;
        }

        .brand-highlight {
            color: var(--primary-color);
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            margin: 0 15px;
            color: var(--dark-color);
            position: relative;
            padding: 8px 0 !important;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary-color);
        }

        .navbar-nav .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 3px;
        }

        .btn-order {
            background-color: var(--primary-color);
            color: white !important;
            padding: 10px 25px !important;
            border-radius: 50px;
            margin-left: 10px;
            transition: var(--transition);
        }

        .btn-order:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        /* ===== Hero Section ===== */
        .hero-section {
            padding: 100px 0 60px;
            background: linear-gradient(135deg, #fdfcfb 0%, #f5f7fa 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(255, 107, 53, 0.1) 0%, rgba(255, 107, 53, 0) 70%);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-subtitle {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hero-title {
            font-size: 3.5rem;
            margin-bottom: 25px;
            line-height: 1.1;
        }

        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.3rem;
            }
        }

        .hero-text {
            font-size: 1.2rem;
            color: var(--text-light);
            margin-bottom: 40px;
            max-width: 500px;
        }

        .search-bar {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
        }

        .input-group {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--border-color);
        }

        .input-group-text {
            background: white;
            border: none;
            color: var(--primary-color);
            font-size: 1.2rem;
            padding-left: 20px;
        }

        .form-control {
            border: none;
            padding: 15px;
            font-size: 1rem;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: var(--primary-color);
        }

        .popular-locations {
            margin-top: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .popular-locations span {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .location-tag {
            background: var(--primary-light);
            color: var(--primary-color);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .location-tag:hover {
            background: var(--primary-color);
            color: white;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .stat-item p {
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .hero-image {
            position: relative;
            text-align: center;
        }

        .hero-image img {
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            transform: perspective(1000px) rotateY(-10deg) rotateX(5deg);
            transition: var(--transition);
        }

        .hero-image img:hover {
            transform: perspective(1000px) rotateY(0deg) rotateX(0deg);
        }

        .delivery-card {
            position: absolute;
            top: 20%;
            left: -30px;
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 15px;
            animation: float 3s ease-in-out infinite;
            z-index: 2;
        }

        .delivery-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .discount-card {
            position: absolute;
            bottom: 20%;
            right: -20px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 25px;
            border-radius: var(--border-radius);
            text-align: center;
            box-shadow: var(--shadow);
            animation: float 3s ease-in-out infinite;
            animation-delay: 1s;
            z-index: 2;
        }

        .discount-card h4 {
            font-size: 2.5rem;
            margin-bottom: 5px;
        }

        .discount-card p {
            margin-bottom: 5px;
            opacity: 0.9;
        }

        .discount-card small {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        /* ===== How It Works ===== */
        .how-it-works {
            background-color: var(--light-color);
        }

        .step-card {
            text-align: center;
            padding: 40px 30px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .step-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .step-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        }

        .step-icon {
            position: relative;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 2rem;
        }

        .step-number {
            position: absolute;
            top: -10px;
            right: -10px;
            background: white;
            color: var(--primary-color);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            border: 3px solid var(--primary-color);
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
        }

        .step-card h4 {
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .step-card p {
            color: var(--text-light);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* ===== Restaurants ===== */
        .restaurants {
            background-color: white;
        }

        .restaurant-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            margin-bottom: 30px;
            height: 100%;
            border: 1px solid var(--border-color);
        }

        .restaurant-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .restaurant-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .restaurant-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .restaurant-card:hover .restaurant-image img {
            transform: scale(1.1);
        }

        .restaurant-rating {
            position: absolute;
            top: 15px;
            right: 15px;
            background: white;
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .restaurant-content {
            padding: 25px;
        }

        .restaurant-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .restaurant-header h4 {
            font-size: 1.2rem;
            margin: 0;
            color: var(--dark-color);
        }

        .restaurant-category {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: block;
        }

        .restaurant-info {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .restaurant-delivery,
        .restaurant-time {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .restaurant-delivery i,
        .restaurant-time i {
            color: var(--primary-color);
        }

        .restaurant-actions {
            display: flex;
            gap: 10px;
        }

        .restaurant-actions .btn {
            flex: 1;
            padding: 10px 15px;
            font-size: 0.9rem;
            border-radius: 8px;
        }

        /* ===== Popular Dishes ===== */
        .popular-dishes {
            background-color: var(--light-color);
        }

        .dish-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            margin-bottom: 30px;
            height: 100%;
        }

        .dish-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .dish-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .dish-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .dish-card:hover .dish-image img {
            transform: scale(1.1);
        }

        .dish-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--primary-color);
            color: white;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .dish-content {
            padding: 25px;
        }

        .dish-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .dish-header h4 {
            font-size: 1.2rem;
            margin: 0;
            color: var(--dark-color);
        }

        .dish-price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.3rem;
        }

        .dish-category {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: block;
        }

        .dish-rating {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .rating-stars {
            color: #ffc107;
            margin-right: 10px;
        }

        .rating-count {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .dish-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .add-to-cart {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .add-to-cart:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* ===== Promo Banner ===== */
        .promo-banner {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 60px 0;
            margin: 100px 0;
        }

        .banner-content h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .banner-content h2 {
                font-size: 2rem;
            }
        }

        .banner-content p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin: 0;
        }

        /* ===== Testimonials ===== */
        .testimonials {
            background-color: white;
        }

        .testimonial-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 40px 30px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            height: 100%;
            transition: var(--transition);
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .testimonial-rating {
            color: #ffc107;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 30px;
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-color);
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-image {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid var(--primary-light);
        }

        .author-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .author-info h5 {
            margin: 0;
            font-size: 1.1rem;
            color: var(--dark-color);
        }

        .author-info p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin: 5px 0 0;
        }

        /* ===== Download App ===== */
        .download-app {
            background-color: var(--light-color);
        }

        .download-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--dark-color);
        }

        @media (max-width: 768px) {
            .download-content h2 {
                font-size: 2rem;
            }
        }

        .download-content p {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 30px;
            line-height: 1.7;
        }

        .app-features {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1rem;
            color: var(--dark-color);
        }

        .feature i {
            color: var(--primary-color);
            font-size: 1.2rem;
        }

        .app-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .app-store-btn,
        .play-store-btn {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 25px;
            background: var(--dark-color);
            color: white;
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
            text-decoration: none;
            border: 2px solid var(--dark-color);
        }

        .app-store-btn:hover,
        .play-store-btn:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .app-store-btn i,
        .play-store-btn i {
            font-size: 2rem;
        }

        .app-store-btn div,
        .play-store-btn div {
            display: flex;
            flex-direction: column;
        }

        .app-store-btn span,
        .play-store-btn span {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        .app-store-btn strong,
        .play-store-btn strong {
            font-size: 1.1rem;
        }

        .play-store-btn {
            background: white;
            color: var(--dark-color);
        }

        .play-store-btn:hover {
            background: var(--light-color);
            color: var(--dark-color);
        }

        .download-image img {
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            transform: perspective(1000px) rotateY(10deg);
            transition: var(--transition);
        }

        .download-image img:hover {
            transform: perspective(1000px) rotateY(0deg);
        }

        /* ===== Order Now CTA ===== */
        .order-now-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }

        .order-now-content h2 {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .order-now-content h2 {
                font-size: 2.2rem;
            }
        }

        .order-now-content p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .order-form {
            max-width: 500px;
            margin: 0 auto 40px;
        }

        .order-form .input-group {
            border-radius: 12px;
            overflow: hidden;
            border: none;
        }

        .order-form .form-control {
            padding: 18px 20px;
            font-size: 1rem;
        }

        .order-form .btn {
            padding: 18px 30px;
            font-size: 1rem;
        }

        .order-badges {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .order-badges .badge {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 12px 20px;
            border-radius: 50px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .order-badges .badge i {
            font-size: 1.1rem;
        }

        /* ===== Footer ===== */
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 80px 0 30px;
        }

        .footer-brand p {
            opacity: 0.8;
            margin: 20px 0;
            font-size: 1rem;
            line-height: 1.7;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }

        .footer h5 {
            font-size: 1.2rem;
            margin-bottom: 25px;
            color: white;
            font-weight: 600;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            opacity: 0.8;
            transition: var(--transition);
            font-size: 0.95rem;
        }

        .footer-links a:hover {
            opacity: 1;
            color: var(--primary-color);
            padding-left: 5px;
        }

        .contact-info li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
            opacity: 0.8;
            font-size: 0.95rem;
        }

        .contact-info i {
            margin-right: 10px;
            color: var(--primary-color);
            font-size: 1.1rem;
            margin-top: 3px;
            flex-shrink: 0;
        }

        .newsletter {
            margin-top: 20px;
        }

        .newsletter h6 {
            font-size: 1rem;
            margin-bottom: 15px;
            color: white;
            font-weight: 500;
        }

        .newsletter .input-group {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .newsletter .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            padding: 10px 15px;
        }

        .newsletter .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .newsletter .btn {
            padding: 10px 20px;
            background: var(--primary-color);
            border: none;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            margin-top: 50px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.7;
            font-size: 0.9rem;
        }

        /* ===== Back to Top ===== */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 100;
            box-shadow: var(--shadow);
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
        }

        /* ===== Responsive Design ===== */
        @media (max-width: 992px) {
            .delivery-card,
            .discount-card {
                position: relative;
                top: auto;
                left: auto;
                right: auto;
                margin: 20px auto;
                max-width: 300px;
            }
            
            .hero-image {
                margin-top: 60px;
            }
        }

        @media (max-width: 768px) {
            .hero-stats {
                gap: 20px;
            }
            
            .stat-item h3 {
                font-size: 2rem;
            }
            
            .app-buttons {
                justify-content: center;
            }
            
            .app-store-btn,
            .play-store-btn {
                width: 100%;
                justify-content: center;
            }
            
            .search-bar {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .navbar-nav .btn-order {
                margin: 10px 0 0;
                width: 100%;
                text-align: center;
            }
            
            .popular-locations {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .hero-stats {
                flex-direction: column;
                gap: 20px;
            }
            
            .order-badges {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>