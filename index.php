<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GinairTech - EarlyBird ICT Solutions in Mombasa, Kenya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #FF6B35;
            --primary-dark: #E55A2B;
            --secondary: #00A8CC;
            --accent: #FFD166;
            --light: #F8F9FA;
            --dark: #212529;
            --gray: #6C757D;
            --light-gray: #E9ECEF;
            --success: #06D6A0;
            --warning: #FFD166;
            --danger: #EF476F;
            --gradient: linear-gradient(135deg, #FF6B35 0%, #00A8CC 100%);
            --gradient-light: linear-gradient(135deg, rgba(255,107,53,0.1) 0%, rgba(0,168,204,0.1) 100%);
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: white;
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 16px;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary {
            background: var(--gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
        }

        .btn-secondary {
            background-color: var(--dark);
            color: white;
        }

        .btn-secondary:hover {
            background-color: #0f172a;
            transform: translateY(-3px);
        }

        .btn-outline {
            background-color: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background-color: var(--primary);
            color: white;
        }

        .btn-whatsapp {
            background-color: #25D366;
            color: white;
        }

        .btn-whatsapp:hover {
            background-color: #128C7E;
            transform: translateY(-3px);
        }

        /* Header Styles */
        header {
            background-color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        header.scrolled {
            padding: 5px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 80px;
            transition: all 0.3s ease;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-icon {
            font-size: 28px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 800;
            color: var(--dark);
            font-family: 'Montserrat', sans-serif;
        }

        .logo-text span {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .earlybird-tag {
            background: var(--accent);
            color: var(--dark);
            font-size: 10px;
            padding: 3px 8px;
            border-radius: 12px;
            margin-left: 5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: var(--gradient);
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .contact-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--dark);
            font-weight: 500;
        }

        .contact-info i {
            color: var(--primary);
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--dark);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            padding: 120px 0 100px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" opacity="0.05"><path fill="white" d="M500,100C723,100,900,277,900,500S723,900,500,900S100,723,100,500S277,100,500,100z M500,800c165,0,300-135,300-300S665,200,500,200S200,335,200,500S335,800,500,800z"/></svg>') center/cover;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 52px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
            font-family: 'Montserrat', sans-serif;
        }

        .hero-text p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 40px;
        }

        .hero-features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature i {
            font-size: 24px;
            color: var(--accent);
            margin-bottom: 10px;
        }

        .feature p {
            font-size: 14px;
            font-weight: 600;
            margin: 0;
        }

        .hero-visual {
            position: relative;
        }

        .tech-showcase {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 30px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transform: perspective(1000px) rotateY(-5deg);
            transition: transform 0.5s;
            position: relative;
            overflow: hidden;
        }

        .tech-showcase::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient);
        }

        .tech-showcase:hover {
            transform: perspective(1000px) rotateY(0deg);
        }

        .tech-image {
            height: 300px;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), rgba(255,255,255,0.1));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .tech-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: var(--accent);
            color: var(--dark);
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
        }

        .floating-tag {
            position: absolute;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 700;
            color: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .tag-new {
            top: -10px;
            left: -10px;
            background: var(--gradient);
        }

        .tag-bestseller {
            bottom: -10px;
            right: -10px;
            background-color: var(--secondary);
        }

        /* EarlyBird Section */
        .earlybird-section {
            padding: 80px 0;
            background: var(--gradient-light);
        }

        .earlybird-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .earlybird-text h2 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--dark);
            font-family: 'Montserrat', sans-serif;
        }

        .earlybird-text p {
            font-size: 16px;
            color: var(--gray);
            margin-bottom: 20px;
        }

        .earlybird-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }

        .earlybird-feature {
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }

        .earlybird-feature i {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 24px;
            margin-top: 5px;
        }

        .earlybird-feature h4 {
            margin-bottom: 5px;
        }

        .earlybird-image {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .earlybird-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradient);
            opacity: 0.1;
            z-index: 1;
        }

        .earlybird-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s;
        }

        .earlybird-image:hover img {
            transform: scale(1.05);
        }

        /* Services Section */
        .services-section {
            padding: 80px 0;
            background-color: var(--light);
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header h2 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 15px;
            color: var(--dark);
            font-family: 'Montserrat', sans-serif;
        }

        .section-header p {
            font-size: 18px;
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .service-card {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            text-align: center;
            border: 1px solid var(--light-gray);
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .service-icon {
            width: 70px;
            height: 70px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 28px;
        }

        .service-card h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .service-card p {
            color: var(--gray);
            margin-bottom: 20px;
        }

        .service-features {
            list-style: none;
            text-align: left;
            margin-top: 20px;
        }

        .service-features li {
            padding: 8px 0;
            color: var(--gray);
            position: relative;
            padding-left: 25px;
        }

        .service-features li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--success);
            font-weight: bold;
        }

        /* About Section */
        .about-section {
            padding: 80px 0;
            background-color: white;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about-text h2 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--dark);
            font-family: 'Montserrat', sans-serif;
        }

        .about-text p {
            font-size: 16px;
            color: var(--gray);
            margin-bottom: 20px;
        }

        .mission-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }

        .mission, .vision {
            padding: 20px;
            background-color: var(--light);
            border-radius: 10px;
            border-left: 4px solid var(--primary);
        }

        .mission h3, .vision h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .about-image {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Portfolio Section */
        .portfolio-section {
            padding: 80px 0;
            background-color: var(--light);
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .portfolio-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .portfolio-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .portfolio-image {
            height: 200px;
            background-color: #f1f5f9;
            position: relative;
            overflow: hidden;
        }

        .portfolio-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .portfolio-card:hover .portfolio-image img {
            transform: scale(1.05);
        }

        .portfolio-info {
            padding: 20px;
        }

        .portfolio-info h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .portfolio-info p {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 15px;
        }

        .portfolio-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .portfolio-tag {
            background-color: var(--light);
            color: var(--dark);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Training Section */
        .training-section {
            padding: 80px 0;
            background-color: white;
        }

        .training-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .training-card {
            background-color: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid var(--light-gray);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .training-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient);
        }

        .training-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .training-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 24px;
        }

        .training-card h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .training-card p {
            color: var(--gray);
            margin-bottom: 20px;
        }

        .training-duration {
            display: inline-block;
            background-color: var(--light);
            color: var(--dark);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 80px 0;
            background-color: var(--light);
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .testimonial-card {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .testimonial-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--gradient);
            border-radius: 15px 15px 0 0;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            color: var(--gray);
            position: relative;
        }

        .testimonial-text::before {
            content: '"';
            font-size: 60px;
            color: var(--light-gray);
            position: absolute;
            top: -20px;
            left: -10px;
            line-height: 1;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .author-info h4 {
            margin-bottom: 5px;
        }

        .author-info p {
            color: var(--gray);
            font-size: 14px;
        }

        /* Blog Section */
        .blog-section {
            padding: 80px 0;
            background-color: white;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .blog-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .blog-image {
            height: 180px;
            background-color: #f1f5f9;
            position: relative;
            overflow: hidden;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .blog-card:hover .blog-image img {
            transform: scale(1.05);
        }

        .blog-info {
            padding: 20px;
        }

        .blog-date {
            font-size: 12px;
            color: var(--gray);
            margin-bottom: 10px;
        }

        .blog-info h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .blog-info p {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 15px;
        }

        .read-more {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .read-more:hover {
            text-decoration: underline;
        }

        /* Contact Section */
        .contact-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .contact-text h2 {
            font-size: 36px;
            margin-bottom: 20px;
            font-family: 'Montserrat', sans-serif;
        }

        .contact-text p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .contact-item i {
            font-size: 24px;
            width: 30px;
            color: var(--accent);
        }

        .contact-form {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: white;
            font-family: 'Montserrat', sans-serif;
        }

        .footer-column h4 {
            font-size: 18px;
            margin-bottom: 20px;
            color: white;
            font-family: 'Montserrat', sans-serif;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #D1D5DB;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            color: #D1D5DB;
            font-size: 18px;
            transition: color 0.3s;
        }

        .social-links a:hover {
            color: white;
        }

        .newsletter p {
            color: #D1D5DB;
            margin-bottom: 15px;
        }

        .newsletter-form {
            display: flex;
        }

        .newsletter-form input {
            flex: 1;
            padding: 10px 15px;
            border: none;
            border-radius: 5px 0 0 5px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
        }

        .newsletter-form button {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 0 15px;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #374151;
            color: #9CA3AF;
            font-size: 14px;
        }

        /* WhatsApp Float Button */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background-color: #25D366;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            z-index: 99;
            text-decoration: none;
            font-size: 28px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(37, 211, 102, 0); }
            100% { box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
        }

        .whatsapp-float:hover {
            background-color: #128C7E;
            transform: scale(1.1);
            animation: none;
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--gradient);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            z-index: 99;
            opacity: 0;
            visibility: hidden;
        }

        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            transform: translateY(-3px);
        }

        
        @media (max-width: 1024px) {
            .hero-content, .about-content, .contact-content, .earlybird-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .nav-links, .header-actions .contact-info {
                display: none;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .hero-text h1 {
                font-size: 36px;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .hero-features {
                grid-template-columns: 1fr;
            }

            .mission-vision, .earlybird-features {
                grid-template-columns: 1fr;
            }

            .services-grid, .portfolio-grid, .training-grid, .testimonials-grid, .blog-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
    <a href="https://wa.me/254743711317" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </div>

    
    <header id="header">
        <div class="container">
            <div class="header-content">
                <a href="#" class="logo">
                    <i class="fas fa-feather-alt logo-icon"></i>
                    <div class="logo-text">Ginair<span>Tech</span> <span class="earlybird-tag">EarlyBird</span></div>
                </a>
                
                <nav class="nav-links">
                    <a href="#home">Home</a>
                    <a href="#earlybird">EarlyBird</a>
                    <a href="#services">Services</a>
                    <a href="#about">About</a>
                    <a href="#portfolio">Portfolio</a>
                    <a href="#training">Training</a>
                    <a href="#contact">Contact</a>
                </nav>
                
                <div class="header-actions">
                    <div class="contact-info">
                        <i class="fas fa-phone"></i>
                        <span>+254 743 711 317</span>
                    </div>
                    
                    <button class="mobile-menu-btn">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Catch the Digital Dawn with GinairTech EarlyBird</h1>
                    <p>Be the first to embrace tomorrow's technology today. Our EarlyBird approach ensures you get cutting-edge ICT solutions before anyone else in Mombasa and across Kenya.</p>
                    
                    <div class="hero-buttons">
                        <a href="#contact" class="btn btn-primary">Become an EarlyBird</a>
                        <a href="#services" class="btn btn-outline">Our Services</a>
                    </div>
                    
                    <div class="hero-features">
                        <div class="feature">
                            <i class="fas fa-bolt"></i>
                            <p>Early Access</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-gem"></i>
                            <p>Premium Solutions</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-headset"></i>
                            <p>Priority Support</p>
                        </div>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="tech-showcase">
                        <div class="tech-image">
                            <div class="tech-badge">EarlyBird Exclusive</div>
                            <div class="sale-content">
                                <h3 style="font-size: 28px; margin-bottom: 10px; color: white;">Digital Transformation</h3>
                                <p style="color: rgba(255,255,255,0.8);">Future-Ready Technology Solutions</p>
                            </div>
                        </div>
                    </div>
                    <div class="floating-tag tag-new">Limited Slots</div>
                    <div class="floating-tag tag-bestseller">Mombasa's First</div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="earlybird-section" id="earlybird">
        <div class="container">
            <div class="earlybird-content">
                <div class="earlybird-text">
                    <h2>What is EarlyBird?</h2>
                    <p>Our EarlyBird program gives you exclusive access to the latest technology solutions before they become mainstream. Be among the first in Mombasa to leverage cutting-edge ICT services tailored for forward-thinking businesses.</p>
                    <p>As an EarlyBird client, you'll receive priority implementation, dedicated support, and special pricing on innovative solutions that will set your business apart from competitors.</p>
                    
                    <div class="earlybird-features">
                        <div class="earlybird-feature">
                            <i class="fas fa-rocket"></i>
                            <div>
                                <h4>First Mover Advantage</h4>
                                <p>Get ahead of competitors with early access to new technologies</p>
                            </div>
                        </div>
                        <div class="earlybird-feature">
                            <i class="fas fa-crown"></i>
                            <div>
                                <h4>Priority Treatment</h4>
                                <p>Jump the queue with dedicated resources and faster response times</p>
                            </div>
                        </div>
                        <div class="earlybird-feature">
                            <i class="fas fa-coins"></i>
                            <div>
                                <h4>Special Pricing</h4>
                                <p>Enjoy exclusive rates as one of our first clients for new services</p>
                            </div>
                        </div>
                        <div class="earlybird-feature">
                            <i class="fas fa-lightbulb"></i>
                            <div>
                                <h4>Influence Development</h4>
                                <p>Help shape future services with your feedback and requirements</p>
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <a href="#contact" class="btn btn-primary">Join EarlyBird Today</a>
                    </div>
                </div>
                
                <div class="earlybird-image">
                    <img src="https://via.placeholder.com/600x400/FF6B35/ffffff?text=EarlyBird+Advantage" alt="EarlyBird Advantage">
                </div>
            </div>
        </div>
    </section>

  
    <section class="services-section" id="services">
        <div class="container">
            <div class="section-header">
                <h2>Our ICT Services</h2>
                <p>Comprehensive technology solutions tailored to your business needs</p>
            </div>
            
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>IT Support & Maintenance</h3>
                    <p>Professional IT support, maintenance, and installation services for businesses of all sizes.</p>
                    <ul class="service-features">
                        <li>Hardware troubleshooting & repair</li>
                        <li>Software installation & updates</li>
                        <li>Virus removal & protection</li>
                        <li>Regular maintenance plans</li>
                    </ul>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h3>Network Infrastructure</h3>
                    <p>Complete networking solutions including setup, configuration, and optimization.</p>
                    <ul class="service-features">
                        <li>LAN/WAN setup & configuration</li>
                        <li>Wireless network installation</li>
                        <li>Network security implementation</li>
                        <li>Internet connectivity solutions</li>
                    </ul>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Web & Software Development</h3>
                    <p>Custom website and software development tailored to your business requirements.</p>
                    <ul class="service-features">
                        <li>Responsive website design</li>
                        <li>E-commerce solutions</li>
                        <li>Custom software development</li>
                        <li>Website maintenance & updates</li>
                    </ul>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Cybersecurity Solutions</h3>
                    <p>Protect your business from cyber threats with our comprehensive security solutions.</p>
                    <ul class="service-features">
                        <li>Security assessment & audit</li>
                        <li>Firewall configuration</li>
                        <li>Data protection strategies</li>
                        <li>Security awareness training</li>
                    </ul>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-cloud"></i>
                    </div>
                    <h3>Cloud Services</h3>
                    <p>Migrate to the cloud for improved efficiency, scalability, and cost savings.</p>
                    <ul class="service-features">
                        <li>Cloud migration services</li>
                        <li>Data backup solutions</li>
                        <li>Cloud storage setup</li>
                        <li>Disaster recovery planning</li>
                    </ul>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Mobile App Development</h3>
                    <p>Custom mobile applications for iOS and Android to engage your customers.</p>
                    <ul class="service-features">
                        <li>Native iOS & Android apps</li>
                        <li>Cross-platform development</li>
                        <li>UI/UX design</li>
                        <li>App store deployment</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    
    <section class="about-section" id="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>About GinairTech</h2>
                    <p>Founded in Mombasa, Kenya, GinairTech is a dynamic ICT company dedicated to providing innovative technology solutions that drive business growth and digital transformation.</p>
                    <p>Our EarlyBird program represents our commitment to staying ahead of the technology curve and bringing the latest advancements to our clients before anyone else in the region.</p>
                    
                    <div class="mission-vision">
                        <div class="mission">
                            <h3>Our Mission</h3>
                            <p>To empower businesses with innovative, reliable, and scalable technology solutions that drive growth and digital transformation.</p>
                        </div>
                        <div class="vision">
                            <h3>Our Vision</h3>
                            <p>To be the leading provider of transformative technology solutions in East Africa, recognized for innovation and excellence.</p>
                        </div>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <a href="#contact" class="btn btn-primary">Get In Touch</a>
                    </div>
                </div>
                
                <div class="about-image">
                    <img src="https://via.placeholder.com/600x400/00A8CC/ffffff?text=GinairTech+Team" alt="GinairTech Team">
                </div>
            </div>
        </div>
    </section>

 
    <section class="portfolio-section" id="portfolio">
        <div class="container">
            <div class="section-header">
                <h2>Our Portfolio</h2>
                <p>See some of our recent projects and success stories</p>
            </div>
            
            <div class="portfolio-grid">
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="https://via.placeholder.com/400x300/FF6B35/ffffff?text=School+Management+System" alt="School Management System">
                    </div>
                    <div class="portfolio-info">
                        <h3>School Management System</h3>
                        <p>Custom web application for a local secondary school to manage students, staff, and academic records.</p>
                        <div class="portfolio-tags">
                            <span class="portfolio-tag">Web Development</span>
                            <span class="portfolio-tag">Database</span>
                            <span class="portfolio-tag">UI/UX</span>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="https://via.placeholder.com/400x300/00A8CC/ffffff?text=Business+Network+Setup" alt="Business Network Setup">
                    </div>
                    <div class="portfolio-info">
                        <h3>Corporate Network Infrastructure</h3>
                        <p>Complete network setup for a growing business with 50+ employees, including security and wireless access.</p>
                        <div class="portfolio-tags">
                            <span class="portfolio-tag">Networking</span>
                            <span class="portfolio-tag">Security</span>
                            <span class="portfolio-tag">Infrastructure</span>
                        </div>
                    </div>
                </div>
                
                <div class="portfolio-card">
                    <div class="portfolio-image">
                        <img src="https://via.placeholder.com/400x300/FFD166/000000?text=E-commerce+Website" alt="E-commerce Website">
                    </div>
                    <div class="portfolio-info">
                        <h3>E-commerce Platform</h3>
                        <p>Online store development for a local retailer with inventory management and payment integration.</p>
                        <div class="portfolio-tags">
                            <span class="portfolio-tag">E-commerce</span>
                            <span class="portfolio-tag">Payment Gateway</span>
                            <span class="portfolio-tag">Responsive Design</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="training-section" id="training">
        <div class="container">
            <div class="section-header">
                <h2>ICT Training Programs</h2>
                <p>Empowering the next generation with digital skills and knowledge</p>
            </div>
            
            <div class="training-grid">
                <div class="training-card">
                    <div class="training-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3>Digital Literacy</h3>
                    <p>Introduction to computers, operating systems, and essential software applications.</p>
                    <div class="training-duration">4 Weeks</div>
                    <a href="#contact" class="btn btn-outline">Enroll Now</a>
                </div>
                
                <div class="training-card">
                    <div class="training-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Web Development</h3>
                    <p>Learn HTML, CSS, JavaScript and build responsive websites from scratch.</p>
                    <div class="training-duration">8 Weeks</div>
                    <a href="#contact" class="btn btn-outline">Enroll Now</a>
                </div>
                
                <div class="training-card">
                    <div class="training-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Cybersecurity Fundamentals</h3>
                    <p>Understand online threats and learn how to protect personal and business data.</p>
                    <div class="training-duration">6 Weeks</div>
                    <a href="#contact" class="btn btn-outline">Enroll Now</a>
                </div>
                
                <div class="training-card">
                    <div class="training-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h3>Network Administration</h3>
                    <p>Learn to set up, manage, and troubleshoot computer networks.</p>
                    <div class="training-duration">10 Weeks</div>
                    <a href="#contact" class="btn btn-outline">Enroll Now</a>
                </div>
            </div>
        </div>
    </section>

  
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2>What Our Clients Say</h2>
                <p>Don't just take our word for it - hear from our satisfied clients</p>
            </div>
            
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "GinairTech transformed our school's administrative system. The custom management software has saved us countless hours and reduced errors significantly."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">SM</div>
                        <div class="author-info">
                            <h4>Samuel M.</h4>
                            <p>School Principal, Mombasa</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The network setup for our office was flawless. We've had zero downtime since installation, and their support team is always available when we need help."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">AK</div>
                        <div class="author-info">
                            <h4>Alice K.</h4>
                            <p>Business Owner, Mombasa</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "I took the web development course and now I'm building websites for clients. The training was practical and the instructors were knowledgeable."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">JO</div>
                        <div class="author-info">
                            <h4>James O.</h4>
                            <p>Freelance Developer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="blog-section" id="blog">
        <div class="container">
            <div class="section-header">
                <h2>Latest from Our Blog</h2>
                <p>Stay updated with the latest technology trends and tips</p>
            </div>
            
            <div class="blog-grid">
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="https://via.placeholder.com/400x300/FF6B35/ffffff?text=Cybersecurity+Tips" alt="Cybersecurity Tips">
                    </div>
                    <div class="blog-info">
                        <div class="blog-date">June 15, 2023</div>
                        <h3>5 Essential Cybersecurity Practices for Small Businesses</h3>
                        <p>Protect your business from cyber threats with these simple but effective security measures.</p>
                        <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="https://via.placeholder.com/400x300/00A8CC/ffffff?text=Cloud+Computing" alt="Cloud Computing">
                    </div>
                    <div class="blog-info">
                        <div class="blog-date">May 28, 2023</div>
                        <h3>Why Your Business Should Migrate to the Cloud</h3>
                        <p>Discover the benefits of cloud computing and how it can transform your business operations.</p>
                        <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                
                <div class="blog-card">
                    <div class="blog-image">
                        <img src="https://via.placeholder.com/400x300/FFD166/000000?text=Web+Development" alt="Web Development">
                    </div>
                    <div class="blog-info">
                        <div class="blog-date">May 10, 2023</div>
                        <h3>Top Web Development Trends in 2023</h3>
                        <p>Stay ahead of the curve with the latest web development technologies and methodologies.</p>
                        <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="contact-section" id="contact">
        <div class="container">
            <div class="contact-content">
                <div class="contact-text">
                    <h2>Get In Touch</h2>
                    <p>Ready to transform your business with technology? Contact us today for a free consultation!</p>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h3>Call Us</h3>
                                <p>+254 743 711 317</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h3>Email Us</h3>
                                <p>info@ginairtech.co.ke</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h3>Visit Us</h3>
                                <p>Mombasa, Kenya</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h3>Business Hours</h3>
                                <p>Mon - Fri: 8:00 AM - 6:00 PM</p>
                                <p>Sat: 9:00 AM - 2:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form">
    <form id="inquiryForm" action="process_contact.php" method="POST">
        <h3 style="color: var(--dark); margin-bottom: 20px;">Send us a Message</h3>
        <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="service">Service Interested In</label>
            <select id="service" name="service" required>
                <option value="">Select a service</option>
                <option value="IT Support & Maintenance">IT Support & Maintenance</option>
                <option value="Network Infrastructure">Network Infrastructure</option>
                <option value="Web & Software Development">Web & Software Development</option>
                <option value="Cybersecurity Solutions">Cybersecurity Solutions</option>
                <option value="Cloud Services">Cloud Services</option>
                <option value="Mobile App Development">Mobile App Development</option>
                <option value="ICT Training">ICT Training</option>
                <option value="EarlyBird Program">EarlyBird Program</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4" placeholder="Tell us about your project or inquiry..." required></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
    </form>
</div>
            </div>
        </div>  

    
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>GinairTech <span style="font-size: 14px; background: var(--accent); color: var(--dark); padding: 2px 8px; border-radius: 10px; margin-left: 5px;">EarlyBird</span></h3>
                    <p>Your trusted partner for innovative ICT solutions in Mombasa and across Kenya. We deliver reliable, scalable, and future-ready technology services.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="https://wa.me/254743711317"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h4>Our Services</h4>
                    <ul class="footer-links">
                        <li><a href="#">IT Support & Maintenance</a></li>
                        <li><a href="#">Network Infrastructure</a></li>
                        <li><a href="#">Web & Software Development</a></li>
                        <li><a href="#">Cybersecurity Solutions</a></li>
                        <li><a href="#">Cloud Services</a></li>
                        <li><a href="#">Mobile App Development</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#earlybird">EarlyBird</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#portfolio">Portfolio</a></li>
                        <li><a href="#training">Training</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Newsletter</h4>
                    <div class="newsletter">
                        <p>Subscribe to our newsletter for updates on technology trends and special offers.</p>
                        <form class="newsletter-form" id="newsletterForm" action="process_newsletter.php" method="POST">
    <input type="email" name="email" placeholder="Enter your email" required>
    <button type="submit"><i class="fas fa-paper-plane"></i></button>
</form>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 GinairTech. All rights reserved. | Mombasa, Kenya | Phone: +254 743 711 317</p>
            </div>
        </div>
    </footer>
    <script>
    
    document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
        const navLinks = document.querySelector('.nav-links');
        const headerActions = document.querySelector('.header-actions .contact-info');
        
        if (navLinks.style.display === 'flex') {
            navLinks.style.display = 'none';
            headerActions.style.display = 'none';
        } else {
            navLinks.style.display = 'flex';
            headerActions.style.display = 'flex';
            navLinks.style.flexDirection = 'column';
            navLinks.style.position = 'absolute';
            navLinks.style.top = '80px';
            navLinks.style.left = '0';
            navLinks.style.right = '0';
            navLinks.style.backgroundColor = 'white';
            navLinks.style.padding = '20px';
            navLinks.style.gap = '15px';
            navLinks.style.boxShadow = '0 5px 10px rgba(0,0,0,0.1)';
            
            headerActions.style.position = 'absolute';
            headerActions.style.top = '250px';
            headerActions.style.left = '0';
            headerActions.style.right = '0';
            headerActions.style.backgroundColor = 'white';
            headerActions.style.padding = '20px';
            headerActions.style.gap = '15px';
            headerActions.style.justifyContent = 'center';
        }
    });

   
    window.addEventListener('scroll', function() {
        const header = document.getElementById('header');
        if (window.pageYOffset > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    
    const backToTop = document.getElementById('backToTop');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTop.classList.add('active');
        } else {
            backToTop.classList.remove('active');
        }
    });
    
    backToTop.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

   
    document.getElementById('inquiryForm').addEventListener('submit', function(e) {
 
    });

   
    document.getElementById('newsletterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('process_newsletter.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data === 'success') {
                alert('Thank you for subscribing to our newsletter!');
                this.reset();
            } else if (data === 'already_subscribed') {
                alert('This email is already subscribed to our newsletter!');
            } else {
                alert('There was an error. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('There was an error. Please try again.');
        });
    });

    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
                
                
                const navLinks = document.querySelector('.nav-links');
                const headerActions = document.querySelector('.header-actions .contact-info');
                if (window.innerWidth <= 768) {
                    navLinks.style.display = 'none';
                    headerActions.style.display = 'none';
                }
            }
        });
    });
</script>
</body>
</html>