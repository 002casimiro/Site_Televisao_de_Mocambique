<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre a TVM - Televisão de Moçambique</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #093067;
            --primary-dark: #093067;
            --primary-light: #0050C3;
            --secondary-color: #FF6B00;
            --secondary-dark: #E55A00;
            --accent-color: #FF0000;
            --white: #FFFFFF;
            --gray-light: #888888;
            --card-bg: #FFFFFF;
            --gradient-primary: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
            --gradient-dark: linear-gradient(135deg, var(--dark-color) 0%, var(--darker-color) 100%);
            --shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            --shadow-light: #0050C3;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            color: ##093067;
            background-color: #093067;
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            line-height: 1.3;
            color: var(--white);
        }

        a {
            text-decoration: none;
            color: var(--white);
            transition: var(--transition);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            
        }

        /* NAVBAR (igual ao index.php) */
        .main-nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            backdrop-filter: blur(20px);
            padding: 0;
            background-color: #003A8F !important;
            border-bottom: 2px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 5px 30px rgba(0, 58, 143, 0.5);
          }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            height: 70px;
            max-width: 1200px;
            margin: 0 auto;
          
        }

        .nav-logo {
            flex: 0 0 auto;
        }

        .logo-link {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .logo-img {
            height: 40px;
            width: auto;
            filter: drop-shadow(0 2px 8px rgba(0, 51, 102));
            transition: all 0.3s ease;
        }

        .logo-img:hover {
            filter: drop-shadow(0 3px 12px rgba(255, 69, 0, 0.6));
            transform: scale(1.05);
        }

        .nav-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 25px;
            flex: 1;
            justify-content: center;
            align-items: center;
            
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 6px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 8px 0;
            transition: all 0.3s ease;
        }

        .nav-link i {
            font-size: 1rem;
            color: #FF4500;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white;
        }

        .nav-link:hover i {
            color: #FFD700;
            transform: translateY(-2px);
        }

        .mobile-toggle {
            display: none;
            background: linear-gradient(135deg, #FF4500, #FF0000);
            color: white;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            align-items: center;
            justify-content: center;
        }

        /* HEADER HERO - REDUZIDO */
        .about-hero {
            margin-top: 70px;
            padding: 40px 0 30px;
            background: var(--gradient-primary);
            position: relative;
            overflow: hidden;
        }

        .about-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 107, 0, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 0, 0, 0.08) 0%, transparent 50%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-title {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(90deg, #FF6B00, #FFD700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.8);
            max-width: 700px;
            margin: 0 auto 20px;
        }

        /* EDIFÍCIO SECTION - REDUZIDO */
        .building-section {
            padding: 80px 0;
            background: var(--primary-dark);
        }

        .building-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 70px;
        }

        .building-image {
            width: 93%;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
        }

        .building-image:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
        }

        .building-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
            transition: var(--transition);
        }

        .building-image:hover img {
            transform: scale(1.02);
        }

        .image-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.85));
            padding: 20px 25px 15px;
            color: white;
        }

        .image-caption h3 {
            font-size: 1.2rem;
            margin-bottom: 5px;
            color: #FF6B00;
        }

        .image-caption p {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        /* QUEM SOMOS SECTION - REDUZIDO */
        .about-section {
            padding: 60px 0;
            background: var(--primary-color);
            position: relative;
        }

        .about-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #FF6B00, #FF0000);
        }

        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 12px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--gradient-secondary);
            border-radius: 2px;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: start;
        }

        .about-text {
            background: rgba(255, 255, 255, 0.05);
            padding: 25px;
            border-radius: 12px;
            border-left: 4px solid #FF6B00;
            backdrop-filter: blur(10px);
            transition: var(--transition);
        }

        .about-text:hover {
            background: rgba(255, 107, 0, 0.08);
            transform: translateX(5px);
        }

        .about-text h2 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #FF6B00;
        }

        .about-text p {
            font-size: 0.95rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 15px;
        }

        .years-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 107, 0, 0.15);
            padding: 8px 16px;
            border-radius: 40px;
            margin-top: 15px;
            border: 1px solid rgba(255, 107, 0, 0.3);
            font-size: 0.9rem;
        }

        .years-badge i {
            color: #FFD700;
            font-size: 1rem;
        }

        /* MISSÃO, VISÃO, VALORES - REDUZIDO */
        .values-section {
            padding: 60px 0;
            background: var(--primary-dark);
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .value-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            overflow: hidden;
            min-height: 250px;
            display: flex;
            flex-direction: column;
        }

        .value-card:hover {
            background: rgba(255, 107, 0, 0.08);
            transform: translateY(-5px);
            border-color: rgba(255, 107, 0, 0.25);
            box-shadow: var(--shadow-light);
        }

        .value-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #FF6B00, #FF0000);
        }

        .value-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient-secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.5rem;
            color: white;
            box-shadow: 0 6px 15px rgba(255, 107, 0, 0.25);
            flex-shrink: 0;
        }

        .value-card.missao .value-icon {
            background: linear-gradient(135deg, #0066CC, #004C99);
        }

        .value-card.visao .value-icon {
            background: linear-gradient(135deg, #00CC66, #00994C);
        }

        .value-card.valores .value-icon {
            background: linear-gradient(135deg, #CC0066, #99004C);
        }

        .value-card.lema .value-icon {
            background: linear-gradient(135deg, #FFD700, #FFA500);
        }

        .value-title {
            font-size: 1.3rem;
            margin-bottom: 12px;
            color: #FF6B00;
            flex-shrink: 0;
        }

        .value-text {
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.6;
            font-size: 0.95rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .value-list {
            text-align: left;
            margin-top: 12px;
            flex-grow: 1;
        }

        .value-list li {
            margin-bottom: 8px;
            padding-left: 20px;
            position: relative;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
        }

        .value-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #FF6B00;
            font-weight: bold;
        }

        /* ESTRUTURA SECTION - REDUZIDO */
        .structure-section {
            padding: 60px 0;
            background: var(--primary-color);
        }

        .structure-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .structure-image {
            width: 100%;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .structure-image img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            display: block;
        }

        .structure-info {
            text-align: center;
            padding: 20px;
        }

        .structure-info h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: #FF6B00;
        }

        .structure-info p {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* TIMELINE - REDUZIDO */
        .timeline-section {
            padding: 60px 0;
            background: var(--primary-dark);
        }

        .timeline {
            position: relative;
            max-width: 900px;
            margin: 0 auto;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, #FF6B00, #FF0000);
            transform: translateX(-50%);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 35px;
            width: 50%;
            padding: 0 30px;
        }

        .timeline-item:nth-child(odd) {
            left: 0;
        }

        .timeline-item:nth-child(even) {
            left: 50%;
        }

        .timeline-content {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid rgba(255, 107, 0, 0.15);
            position: relative;
            transition: var(--transition);
        }

        .timeline-content:hover {
            background: rgba(255, 107, 0, 0.08);
            transform: translateY(-3px);
        }

        .timeline-content::before {
            content: '';
            position: absolute;
            top: 25px;
            width: 16px;
            height: 16px;
            background: #FF6B00;
            border-radius: 50%;
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.2);
        }

        .timeline-item:nth-child(odd) .timeline-content::before {
            right: -38px;
        }

        .timeline-item:nth-child(even) .timeline-content::before {
            left: -38px;
        }

        .timeline-year {
            display: inline-block;
            background: var(--gradient-secondary);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }

        .timeline-title {
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: #FF6B00;
        }

        .timeline-content p {
            font-size: 0.9rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
        }

        /* FOOTER - REDUZIDO */
        footer {
            background: var(--gradient-dark);
            color: var(--white);
            padding: 40px 0 20px;
            border-top: 1px solid rgba(255, 107, 0, 0.2);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-logo {
            height: 40px;
            margin-bottom: 15px;
            filter: drop-shadow(0 2px 8px rgba(255, 69, 0, 0.25));
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .social-links {
            display: flex;
            gap: 8px;
        }

        .social-link {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .social-link:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .footer-title {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: var(--secondary-color);
            position: relative;
            padding-bottom: 8px;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 30px;
            height: 2px;
            background: var(--gradient-secondary);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 8px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .footer-links a:hover {
            color: var(--secondary-color);
            padding-left: 3px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .container {
                max-width: 1000px;
            }
            
            .hero-title {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 992px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .about-content {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .timeline::before {
                left: 25px;
            }
            
            .timeline-item {
                width: 100%;
                left: 0 !important;
                padding-left: 55px;
                padding-right: 15px;
                margin-bottom: 25px;
            }
            
            .timeline-content::before {
                left: -32px !important;
            }
            
            .building-image img {
                height: 350px;
            }
        }

        @media (max-width: 768px) {
            .mobile-toggle {
                display: flex;
            }
            
            .nav-menu {
                position: fixed;
                top: 70px;
                left: -100%;
                width: 100%;
                background: #0050C3;
                backdrop-filter: blur(30px);
                flex-direction: column;
                gap: 0;
                padding: 12px 0;
                border-top: #0050C3;;
                transition: left 0.4s;
            }
            
            .nav-menu.active {
                left: 0;
            }
            
            .nav-item {
                width: 100%;
                border-bottom:   #0050C3;;
            }
            
            .nav-link {
                padding: 12px 20px;
                font-size: 0.95rem;
                justify-content: flex-start;
            }
            
            .hero-title {
                font-size: 1.8rem;
                margin-bottom: 10px;
            }
            
            .hero-subtitle {
                font-size: 0.95rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .value-card {
                padding: 20px;
                min-height: auto;
            }
            
            .values-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .about-hero {
                margin-top: 70px;
                padding: 30px 0 20px;
            }
            
            .building-section,
            .about-section,
            .values-section,
            .structure-section,
            .timeline-section {
                padding: 40px 0;
            }
            
            .building-image img {
                height: 280px;
            }
            
            .structure-image img {
                height: 250px;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.6rem;
            }
            
            .about-text {
                padding: 20px;
            }
            
            .about-text h2 {
                font-size: 1.3rem;
            }
            
            .value-icon {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
                margin-bottom: 15px;
            }
            
            .value-title {
                font-size: 1.2rem;
            }
            
            .structure-info h3 {
                font-size: 1.5rem;
            }
            
            .container {
                padding: 0 15px;
            }
        }

        @media (max-width: 480px) {
            .nav-container {
                padding: 0 15px;
            }
            
            .logo-img {
                height: 35px;
            }
            
            .hero-title {
                font-size: 1.4rem;
            }
            
            .section-title {
                font-size: 1.6rem;
            }
            
            .about-content {
                gap: 15px;
            }
            
            .years-badge {
                font-size: 0.85rem;
                padding: 6px 12px;
            }
        }

        /* Preloader */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.3s, visibility 0.3s;
        }

        .preloader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-top-color: var(--secondary-color);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <!-- Navigation -->
    <nav class="main-nav">
        <div class="container nav-container">
            <div class="nav-logo">
                <a href="index.php" class="logo-link">
                    <img src="assets/images/TVMPLAY-LG.png" alt="TVM Play Logo" class="logo-img">
                </a>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item active">
                    <a href="index.php" class="nav-link">
                        <i class="fas fa-home" style="color: #FFFFFF"></i>
                        <span class="nav-text">Início</span>
                    </a>
                </li>

                 <li class="nav-item">
                    <a href="tvm_online.php" class="nav-link">
                     <img src="assets/images/ico/tvm.png" alt="TVM" class="nav-icon-custom">
                        <span class="nav-text">TVM </span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="tvm_internacional.php" class="nav-link">
                           <img src="assets/images/ico/tvm.png" alt="TVM" class="nav-icon-custom">
                        <span class="nav-text">TVM Internacional</span>
                    </a>
                </li>
                
           
                
                <li class="nav-item">
                    <a href="sobre.php" class="nav-link">
                        <i class="fas fa-info-circle" style="color: #FFFFFF"></i>
                        <span class="nav-text">Sobre</span>
                    </a>
                </li>

              
            </ul>
            
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

 <Style>/* Efeito de brilho nos ícones ao passar o mouse */
/* NAVBAR PERSONALIZADO - VERSÃO AUMENTADA */
 

.nav-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    height: 80px; /* ALTURA AUMENTADA */
    max-width: 1200px;
    margin: 0 auto;
}

.nav-logo {
    flex: 0 0 auto;
}

.logo-link {
    display: flex;
    align-items: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.logo-img {
    height: 55px; /* LOGO AUMENTADA */
    width: auto;
    filter: drop-shadow(0 2px 10px rgba(0, 51, 102));
    transition: all 0.3s ease;
}

.logo-img:hover {
    filter: drop-shadow(0 4px 15px rgba(255, 69, 0, 0.6));
    transform: scale(1.05);
}

.nav-menu {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 30px;
    flex: 1;
    justify-content: center;
    align-items: center;
}

.nav-item {
    position: relative;
}

/* ÍCONES PERSONALIZADOS DO MENU - CORES NORMAIS */
.nav-icon-custom {
    width: 22px; /* Aumentado para combinar com navbar maior */
    height: 22px;
    margin-right: 10px;
    /* Ícones com cores normais (removido filtro laranja) */
    transition: all 0.3s ease;
    flex-shrink: 0;
    opacity: 0.9;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 12px; /* Aumentado o espaçamento */
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 15px 0; /* Aumentado padding */
    transition: all 0.3s ease;
    position: relative;
}

.nav-link i {
    font-size: 1.2rem;
    color: #FF4500;
    transition: all 0.3s ease;
}

.nav-text {
    position: relative;
    z-index: 1;
    letter-spacing: 0.5px;
}

.nav-link:hover {
    color: white;
}

.nav-link:hover .nav-icon-custom {
    transform: translateY(-2px);
    opacity: 1;
}

.nav-link:hover i {
    color: #FFD700;
    transform: translateY(-2px);
}

.nav-link:hover .nav-text {
    background: linear-gradient(90deg, #FF4500, #FFD700);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #FF4500, #FFD700);
    border-radius: 2px;
    transition: width 0.3s ease;
}

.nav-link:hover::after {
    width: 80%;
}

.nav-item.active .nav-link {
    color: white;
}

.nav-item.active .nav-link i {
    color: #FFD700;
}

.nav-item.active .nav-text {
    background: linear-gradient(90deg, #FF4500, #FFD700);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.nav-item.active::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60%;
    height: 3px; /* Aumentado de 2px */
    background: linear-gradient(90deg, #FF4500, #FFD700);
    border-radius: 2px;
    box-shadow: 0 0 10px rgba(255, 69, 0, 0.5);
}

/* Ajuste do botão de programação */
.nav-schedule .schedule-btn {
    background: linear-gradient(135deg, #FF6B00, #FF4500);
    color: white;
    border: none;
    padding: 10px 20px; /* Aumentado padding */
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.9rem; /* Aumentado tamanho da fonte */
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
    text-decoration: none;
}

/* Ajuste do botão live */
.live-badge {
    background: rgba(255, 69, 0, 0.15);
    border: 2px solid rgba(255, 69, 0, 0.5);
    border-radius: 30px;
    padding: 8px 18px; /* Aumentado padding */
    display: flex;
    align-items: center;
    gap: 10px; /* Aumentado espaçamento */
    backdrop-filter: blur(10px);
    animation: live-pulse-glow 2s infinite;
    cursor: pointer;
    transition: all 0.3s ease;
}

.live-label {
    color: white;
    font-weight: 700;
    font-size: 0.9rem; /* Aumentado tamanho da fonte */
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* Ajuste do toggle mobile */
.mobile-toggle {
    display: none;
    background: linear-gradient(135deg, #FF4500, #FF0000);
    color: white;
    border: none;
    width: 75px; /* Aumentado */
    height: 75px; /* Aumentado */
    border-radius: 50%;
    font-size: 1.3rem; /* Aumentado */
    cursor: pointer;
    transition: all 0.3s ease;
    align-items: center;
    justify-content: center;
}

/* Ajuste do hero-section para compensar navbar maior */
.hero-section {
    margin-top: 100px; /* Aumentado de 90px */
    position: relative;
}

/* RESPONSIVIDADE - Ajustes para navbar maior */
@media (max-width: 992px) {
    .hero-section {
        margin-top: 90px; /* Ajuste para tablets */
    }
    
    .nav-link {
        font-size: 0.9rem;
        gap: 10px;
    }
    
    .nav-icon-custom {
        width: 20px;
        height: 20px;
    }
    
    .logo-img {
        height: 50px;
    }
}

@media (max-width: 768px) {
    .mobile-toggle {
        display: flex;
    }
    
    .nav-menu {
        position: fixed;
        top: 80px; /* Ajustado para altura da navbar */
        left: -100%;
        width: 100%;
        background: rgba(10, 10, 15, 0.98);
        backdrop-filter: blur(30px);
        flex-direction: column;
        gap: 0;
        padding: 20px 0; /* Aumentado padding */
        border-top: 2px solid rgba(255, 69, 0, 0.3);
        transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 999;
    }
    
    .nav-item {
        width: 100%;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .nav-link {
        padding: 18px 20px; /* Aumentado padding */
        font-size: 1rem;
        justify-content: flex-start;
    }
    
    .nav-icon-custom {
        width: 22px;
        height: 22px;
        min-width: 22px;
    }
    
    .hero-section {
        margin-top: 90px;
    }
}

@media (max-width: 576px) {
    .hero-section {
        margin-top: 85px;
    }
    
    .logo-img {
        height: 45px;
    }

}</Style>

    <!-- Edifício TVM -->
    <section class="building-section">
        <div class="container building-container">
            <div class="building-image">
                <img src="assets\images\banners\edificio.png" alt="Edifício da TVM">
                <div class="image-caption">
                    <h3>Sede da TVM</h3>
                    <p>Avenida 25 de Setembro, Maputo - Moçambique</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Quem Somos -->
    <section class="about-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Quem Somos</h2>
            </div>
            
            <div class="about-content">
                <div class="about-text">
                    <h2>A Nossa História</h2>
                    <p>A TVM é o canal de televisão público de Moçambique. Com 40 anos de existência, o seu surgimento marcou o início da actividade televisiva em Moçambique, sendo por isso o canal mais antigo do país.</p>
                    
                    <p>Desde a sua fundação, a TVM tem sido um pilar fundamental na informação, educação e entretenimento do povo moçambicano, acompanhando o desenvolvimento nacional e contando as histórias que moldam a identidade moçambicana.</p>
                    
                    <div class="years-badge">
                        <i class="fas fa-trophy"></i>
                        <span>40+ Anos de Excelência Televisiva</span>
                    </div>
                </div>
                
                <div class="about-text">
                    <h2>O Nosso Legado</h2>
                    <p>Ao longo de quatro décadas, a TVM tem sido testemunha e narradora da história moçambicana, desde a independência até aos dias de hoje, sempre com compromisso com a verdade, qualidade e serviço público.</p>
                    
                    <p>A nossa programação reflete a diversidade cultural de Moçambique, com conteúdo em Português e línguas moçambicanas, levando informação relevante a todos os cantos do país e da diáspora moçambicana no mundo.</p>
                    
                    <div class="years-badge">
                        <i class="fas fa-broadcast-tower"></i>
                        <span>Cobertura Nacional e Internacional</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Missão, Visão, Valores -->
    <section class="values-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Nossa Identidade</h2>
            </div>
            
            <div class="values-grid">
                <!-- Lema -->
                <div class="value-card lema">
                    <div class="value-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 class="value-title">Lema</h3>
                    <p class="value-text">"Levar a Televisão ao País e trazer o País à Televisão."</p>
                </div>
                
                <!-- Missão -->
                <div class="value-card missao">
                    <div class="value-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="value-title">Missão</h3>
                    <div class="value-text">
                        <p>Prestar um serviço público televisivo de alto nível, elevando a qualidade da informação nacional e internacional, com programação multidisciplinar alinhada com os valores identitários dos Moçambicanos.</p>
                    </div>
                </div>
                
                <!-- Visão -->
                <div class="value-card visao">
                    <div class="value-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="value-title">Visão</h3>
                    <div class="value-text">
                        <p>Ser um canal público por excelência dos Moçambicanos, reconhecido pela qualidade, credibilidade e inovação na produção e difusão de conteúdos televisivos.</p>
                    </div>
                </div>
                
                <!-- Valores -->
                <div class="value-card valores">
                    <div class="value-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="value-title">Valores</h3>
                    <div class="value-text">
                        <ul class="value-list">
                            <li>Ética e Integridade</li>
                            <li>Isenção e Objectividade</li>
                            <li>Inovação Contínua</li>
                            <li>Responsabilidade Social</li>
                            <li>Transparência Total</li>
                            <li>Profissionalismo</li>
                            <li>Valorização dos Trabalhadores</li>
                            <li>Foco em Resultados</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <style>
            /* ONDE CHEGAMOS - COBERTURA SECTION */
        .        /* ONDE CHEGAMOS - COBERTURA SECTION COM TABELA */
        .coverage-section {
            padding: 60px 0;
            background: var(--primary-dark);
        }
        
        .section-subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 40px;
            font-size: 1.1rem;
        }
        
        .coverage-content {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 40px;
            align-items: start;
        }
        
        .coverage-text h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #FF6B00;
        }
        
        .intro-text {
            margin-bottom: 30px;
        }
        
        .intro-text p {
            margin-bottom: 15px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.9);
        }
        
        .transmission-info {
            background: rgba(255, 107, 0, 0.1);
            border-radius: 12px;
            padding: 20px;
            border-left: 4px solid #FF6B00;
            margin-bottom: 30px;
        }
        
        .transmission-info h4 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: #FFD700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .satellite-details {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .satellite-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .satellite-item:last-child {
            border-bottom: none;
        }
        
        .satellite-item i {
            color: #FF6B00;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }
        
        .satellite-item div {
            color: rgba(255, 255, 255, 0.9);
        }
        
        /* Tabela de Distribuição */
        .coverage-table {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid rgba(255, 107, 0, 0.2);
        }
        
        .table-title {
            font-size: 1.4rem;
            margin-bottom: 20px;
            color: #FF6B00;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .distribution-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(10, 10, 15, 0.8);
        }
        
        .distribution-table thead {
            background: linear-gradient(135deg, #FF6B00, #E55A00);
        }
        
        .distribution-table th {
            padding: 15px;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .distribution-table tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .distribution-table tbody tr:hover {
            background: rgba(255, 107, 0, 0.1);
        }
        
        .distribution-table td {
            padding: 12px 15px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            vertical-align: middle;
        }
        
        .distribution-table td:first-child {
            font-weight: 500;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .distribution-table td i {
            color: #FF6B00;
            font-size: 1rem;
        }
        
        /* Linha especial para redes sociais */
        .social-media-row {
            background: rgba(255, 107, 0, 0.08);
        }
        
        .social-media-header {
            text-align: center;
            font-weight: 600;
            font-size: 1rem;
            color: #FFD700;
            padding: 15px;
        }
        
        .social-media-icons td {
            padding: 20px 15px;
        }
        
        .social-platforms {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        
        .social-platform {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .social-platform.youtube {
            background: rgba(255, 0, 0, 0.1);
            color: #FF0000;
            border: 1px solid rgba(255, 0, 0, 0.3);
        }
        
        .social-platform.facebook {
            background: rgba(24, 119, 242, 0.1);
            color: #1877F2;
            border: 1px solid rgba(24, 119, 242, 0.3);
        }
        
        .social-platform.instagram {
            background: rgba(225, 48, 108, 0.1);
            color: #E1306C;
            border: 1px solid rgba(225, 48, 108, 0.3);
        }
        
        .social-platform.linkedin {
            background: rgba(0, 119, 181, 0.1);
            color: #0077B5;
            border: 1px solid rgba(0, 119, 181, 0.3);
        }
        
        .social-platform:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        /* Estatísticas resumidas */
        .stats-summary {
            display: flex;
            justify-content: space-around;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px;
            margin-top: 25px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #FF6B00;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.8);
        }
        
        /* Nota de conclusão */
        .conclusion-note {
            margin-top: 40px;
            background: linear-gradient(135deg, rgba(255, 107, 0, 0.1), rgba(10, 10, 15, 0.8));
            border-radius: 12px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid rgba(255, 107, 0, 0.2);
        }
        
        .note-icon {
            flex-shrink: 0;
            width: 60px;
            height: 60px;
            background: var(--gradient-secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        
        .note-text {
            flex: 1;
        }
        
        .note-text p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            line-height: 1.7;
            margin: 0;
        }
        
        /* Responsividade */
        @media (max-width: 992px) {
            .coverage-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .social-platforms {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .stats-summary {
                padding: 15px;
            }
            
            .stat-number {
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 768px) {
            .coverage-section {
                padding: 40px 0;
            }
            
            .coverage-table {
                padding: 20px;
            }
            
            .distribution-table th,
            .distribution-table td {
                padding: 10px 12px;
                font-size: 0.9rem;
            }
            
            .social-platforms {
                grid-template-columns: 1fr;
            }
            
            .stats-summary {
                flex-direction: column;
                gap: 20px;
            }
            
            .stat-item {
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            
            .conclusion-note {
                flex-direction: column;
                text-align: center;
                gap: 15px;
                padding: 20px;
            }
        }
        
        @media (max-width: 576px) {
            .coverage-table {
                padding: 15px;
            }
            
            .table-container {
                margin-bottom: 20px;
            }
            
            .distribution-table {
                font-size: 0.85rem;
            }
            
            .distribution-table th,
            .distribution-table td {
                padding: 8px 10px;
            }
            
            .stat-number {
                font-size: 1.6rem;
            }
            
            .note-icon {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
            }
        }

        /* Estilos simplificados para a nova tabela */
/* Estilos para a tabela com rowspan */
.platform-name {
    font-weight: 600;
    color: white;
    background: rgba(255, 255, 255, 0.03);
    vertical-align: middle;
}

.platform-name-with-icon {
    display: flex;
    align-items: center;
    gap: 10px;
}

.platform-name-with-icon i {
    color: #FF6B00;
    font-size: 1rem;
    width: 20px;
}

.distribution-table tbody tr {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.distribution-table tbody tr:hover {
    background: rgba(255, 107, 0, 0.05);
}

/* Estilização para linhas que são continuação da mesma plataforma */
.distribution-table tbody tr:nth-child(odd) {
    background: rgba(255, 255, 255, 0.01);
}

.distribution-table tbody tr:nth-child(even) {
    background: rgba(255, 255, 255, 0.02);
}

/* Redes Sociais - versão simplificada */
.social-media-section {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    padding: 25px;
    margin-top: 30px;
    border: 1px solid rgba(255, 107, 0, 0.1);
}

.social-title {
    font-size: 1.3rem;
    margin-bottom: 20px;
    color: #FF6B00;
    display: flex;
    align-items: center;
    gap: 12px;
}

.social-title i {
    color: #FF6B00;
}

.social-platforms {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
}

.social-platform {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px 15px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.05);
    color: rgba(255, 255, 255, 0.9);
    text-align: center;
}

.social-platform:hover {
    background: rgba(255, 107, 0, 0.1);
    transform: translateY(-2px);
}

.social-platform i {
    font-size: 1.5rem;
    margin-bottom: 10px;
}

.social-platform span {
    font-weight: 500;
    font-size: 0.95rem;
}

.social-platform.youtube i {
    color: #FF0000;
}

.social-platform.facebook i {
    color: #1877F2;
}

.social-platform.instagram i {
    color: #E1306C;
}

.social-platform.linkedin i {
    color: #0077B5;
}

/* Responsividade */
@media (max-width: 768px) {
    .social-platforms {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .social-platform {
        padding: 15px 10px;
    }
    
    .social-platform i {
        font-size: 1.3rem;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    .distribution-table {
        min-width: 600px;
    }
}

@media (max-width: 576px) {
    .social-platforms {
        grid-template-columns: 1fr;
    }
    
    .platform-name-with-icon span {
        font-size: 0.9rem;
    }
}

</style>
     <!-- Onde Chegamos - Alcance em Moçambique -->
        <!-- Onde Chegamos - Alcance em Moçambique -->
        <!-- Onde Chegamos - Alcance em Moçambique -->
       <!-- Onde Chegamos - Alcance em Moçambique -->
    <section class="coverage-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Onde Chegamos</h2>
                <p class="section-subtitle">A cobertura nacional e internacional da TVM</p>
            </div>
            
            <div class="coverage-content">
                <div class="coverage-text">
                    <div class="intro-text">
                        <h3>Nossa Presença Nacional e Internacional</h3>
                        <p>A Televisão de Moçambique (TVM) é uma referência importante em Moçambique, destacando-se pela sua contribuição à informação, educação e à preservação da identidade cultural moçambicana.</p>
                        <p>Através de uma estratégia multiplataforma, garantimos que a TVM seja acessível a uma vasta audiência, promovendo nossa missão de informar e conectar os cidadãos de Moçambique e da diáspora.</p>
                    </div>
                    
                    <div class="transmission-info">
                        <h4><i class="fas fa-satellite"></i> Transmissão via Satélite</h4>
                        <div class="satellite-details">
                            <div class="satellite-item">
                                <i class="fas fa-satellite-dish"></i>
                                <div>
                                    <strong>Satélite:</strong> Eutelsat 3B a 3.1°E, banda C
                                </div>
                            </div>
                            <div class="satellite-item">
                                <i class="fas fa-antenna"></i>
                                <div>
                                    <strong>Antena necessária:</strong> 3.75 metros
                                </div>
                            </div>
                            <div class="satellite-item">
                                <i class="fas fa-broadcast-tower"></i>
                                <div>
                                    <strong>Receptor:</strong> Digital MPEG-2
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="coverage-table">
                    <h3 class="table-title"><i class="fas fa-tv"></i> Plataformas de Distribuição</h3>
                    
                    <div class="table-container">
                        <table class="distribution-table">
                            <thead>
                                <tr>
                                    <th>Nome da Plataforma</th>
                                    <th>Canal</th>
                                    <th>Posição</th>
                                    <th>Disponibilidade</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- ZAP -->
                                <tr>
                                    <td rowspan="2" class="platform-name">
                                        <div class="platform-name-with-icon">
                                            <i class="fas fa-satellite-dish"></i>
                                            <span>ZAP</span>
                                        </div>
                                    </td>
                                    <td>TVM <br> Internacional</td>
                                    <td>01 <br> 161</td>
                                    <td>Moçambique <br> Moçambique, Angola</td>
                                </tr>
                              
                                
                                <!-- DSTV -->
                                <tr>
                                    <td rowspan="2" class="platform-name">
                                        <div class="platform-name-with-icon">
                                            <i class="fas fa-satellite-dish"></i>
                                            <span>DSTV</span>
                                        </div>
                                    </td>
                                    <td>TVM <br> Internacional</td>
                                    <td>500 <br> 560</td>
                                    <td>Moçambique <br> Moz, Angola, Africa do Sul</td>
                                </tr>
     
                                <!-- TMT -->
                                <tr>
                                    <td rowspan="2" class="platform-name">
                                        <div class="platform-name-with-icon">
                                            <i class="fas fa-broadcast-tower"></i>
                                            <span>TMT</span>
                                        </div>
                                    </td>
                                    <td>TVM <br> Internacional</td>
                                    <td>02 <br> 07 </td>
                                    <td>Moçambique</td>
                                </tr>
                           
                                
                                <!-- STARTIMES -->
                                <tr>
                                    <td rowspan="3" class="platform-name">
                                        <div class="platform-name-with-icon">
                                            <i class="fas fa-broadcast-tower"></i>
                                            <span>STARTIMES</span>
                                        </div>
                                    </td>
                                    <td>TVM <br> Internacional</td>
                                    <td>101 <br> 102</td>
                                    <td>Moçambique</td>
                                </tr>
                            
                              
                                
                                <!-- GOTV -->
                                <tr>
                                    <td class="platform-name">
                                        <div class="platform-name-with-icon">
                                            <i class="fas fa-broadcast-tower"></i>
                                            <span>GOTV</span>
                                        </div>
                                    </td>
                                    <td>TVM</td>
                                    <td>02</td>
                                    <td>Moçambique</td>
                                </tr>
                                
                                <!-- TVCABO -->
                                <tr>
                                    <td rowspan="2" class="platform-name">
                                        <div class="platform-name-with-icon">
                                            <i class="fas fa-broadcast-tower"></i>
                                            <span>TVCABO</span>
                                        </div>
                                    </td>
                                    <td>TVM <br> Internacional</td>
                                    <td>01 <br>43 </td>
                                    <td>Moçambique</td>
                                </tr>
                            
                                
                                <!-- NOS -->
                                <tr>
                                    <td class="platform-name">
                                        <div class="platform-name-with-icon">
                                            <i class="fas fa-plug"></i>
                                            <span>NOS</span>
                                        </div>
                                    </td>
                                    <td>TVM INT</td>
                                    <td>196</td>
                                    <td>Portugal</td>
                                </tr>
                                
                                <!-- TVM PLAY ONLINE -->
                                <tr>
                                    <td class="platform-name">
                                        <div class="platform-name-with-icon">
                                            <i class="fas fa-wifi"></i>
                                            <span>TVM PLAY ONLINE</span>
                                        </div>
                                    </td>
                                    <td>Streaming</td>
                                    <td>-</td>
                                    <td>Internet</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Redes Sociais -->
                    <div class="social-media-section">
                        <h4 class="social-title"><i class="fas fa-share-alt"></i> Redes Sociais</h4>
                        <div class="social-platforms">
                            <a href="https://www.youtube.com/channel/UCP96oGcCyOlgLTMD07cmv6A" class="social-platform youtube" target="_blank">
                                <i class="fab fa-youtube"></i>
                                <span>YouTube</span>
                            </a>
                            <a href="https://www.facebook.com/mocambique.tvm/" class="social-platform facebook" target="_blank">
                                <i class="fab fa-facebook"></i>
                                <span>Facebook</span>
                            </a>
                            <a href="https://www.instagram.com/tvm.mocambique/" class="social-platform instagram" target="_blank">
                                <i class="fab fa-instagram"></i>
                                <span>Instagram</span>
                            </a>
                            <a href="#" class="social-platform linkedin" target="_blank">
                                <i class="fab fa-linkedin"></i>
                                <span>LinkedIn</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="conclusion-note">
                <div class="note-icon">
                    <i class="fas fa-globe-africa"></i>
                </div>
                <div class="note-text">
                    <p>Este esforço de distribuição multiplataforma garante que a TVM seja acessível a uma vasta audiência, promovendo sua missão de informar e conectar os cidadãos de Moçambique e da diáspora.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Estrutura Organizacional -->
   <section class="structure-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Estrutura Organizacional</h2>
        </div>
        
        <div class="org-chart">
            <!-- Nível 1: Conselho de Administração -->
            <div class="org-level level-1">
                <h3 class="level-title">Conselho de Administração</h3>
                <div class="level-members">
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets/images/ico/pca.png" alt="Victor Nhatitima">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Victor Nhatitima</h4>
                            <p class="member-position">Presidente do Conselho de Administração</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Linha de conexão -->
            <div class="connector-line vertical"></div>
            <div class="connector-line horizontal"></div>
            
            <!-- Nível 2: Administradores Executivos -->
            <div class="org-level level-2">
                <h3 class="level-title">Administradores Executivos</h3>
                <div class="level-members">
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\AntónioMugabe.png" alt="António Mugabe">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">António Mugabe</h4>
                            <p class="member-position">Administrador Executivo</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\CláudioJone.png" alt="Cláudio Jone">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Cláudio Jone</h4>
                            <p class="member-position">Administrador Executivo</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\MAFALDA.png" alt="Mafalda Mussengue">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Mafalda Mussengue</h4>
                            <p class="member-position">Administradora Executiva</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\sergio.png" alt="Sérgio Marcos">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Sérgio Marcos</h4>
                            <p class="member-position">Administrador Executivo</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Linha de conexão -->
            <div class="connector-line vertical"></div>
            <div class="connector-line horizontal"></div>
            
            <!-- Nível 3: Conselho Directivo -->
            <div class="org-level level-3">
                <h3 class="level-title">Conselho Directivo</h3>
                <div class="level-members">
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\silvestre.png" alt="Silvestre Macuvel">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Silvestre Macuvel</h4>
                            <p class="member-position">Director de Informação</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\Floriberto.png" alt="Floriberto Fernandes">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Floriberto Fernandes</h4>
                            <p class="member-position">Director de Programas</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\herminio.png" alt="Hermínio Vutane">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Hermínio Vutane</h4>
                            <p class="member-position">Director Financeiro</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\joao.png" alt="João Chivale">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">João Chivale</h4>
                            <p class="member-position">Director de Produção</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\gilberto.png" alt="Gilberto Nhantumbo">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Gilberto Nhantumbo</h4>
                            <p class="member-position">Director de Desporto</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\danilo.png" alt="Danilo Langa">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Danilo Langa</h4>
                            <p class="member-position">Director Técnico e Projectos</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\elisa.png" alt="Elisa Martins">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Elisa Martins</h4>
                            <p class="member-position">Directora Comercial</p>
                        </div>
                    </div>
                    
                    <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\anastacio.png" alt="Anastâncio Machava">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Anastâncio Machava</h4>
                            <p class="member-position">Director de Planificação</p>
                        </div>
                    </div>

                       <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\alice.png" alt="Anastâncio Machava">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name"> Alice  Gwezela</h4>
                            <p class="member-position">Directora de R. Humanos</p>
                        </div>
                    </div>

                       <div class="org-member">
                        <div class="member-photo">
                            <img src="assets\images\ico\elidio.png" alt="Ilídio Cucu">
                        </div>
                        <div class="member-info">
                            <h4 class="member-name">Ilídio Cucu</h4>
                            <p class="member-position">Director de Administração</p>
                        </div>
                    </div>

                    
                </div>
            </div>
        </div>
    </div>
</section>




<style>
/* ESTILOS PARA A ÁRVORE ORGANIZACIONAL */
.structure-section {
    padding: 60px 0;
    background: var(--primary-color);
}

.org-chart {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 50px;
    margin-top: 40px;
}

.org-level {
    text-align: center;
    width: 100%;
}

.level-title {
    font-size: 1.5rem;
    margin-bottom: 25px;
    color: #FF6B00;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(255, 107, 0, 0.3);
    display: inline-block;
}

.level-members {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 25px;
}

/* Membros individuais */
.org-member {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    padding: 20px;
    width: 200px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
}

.org-member:hover {
    background: rgba(255, 107, 0, 0.1);
    transform: translateY(-5px);
    border-color: rgba(255, 107, 0, 0.3);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

.member-photo {
    width: 100%;
    margin-bottom: 15px;
}

.member-photo img {
    width: 100%;
    height: auto;
    border-radius: 50%;
    border: 3px solid;
    aspect-ratio: 1/1;
    object-fit: cover;
}

/* Cores diferentes para cada nível */
.level-1 .member-photo img {
    border-color: #FF6B00;
}

.level-2 .member-photo img {
    border-color: #0066CC;
}

.level-3 .member-photo img {
    border-color: #00994C;
}

.member-info {
    padding: 0 5px;
}

.member-name {
    font-size: 1.1rem;
    margin-bottom: 5px;
    color: white;
    font-weight: 600;
}

.member-position {
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.4;
}

/* Linhas de conexão */
.connector-line {
    position: absolute;
    background: linear-gradient(90deg, #FF6B00, #0066CC);
}

.connector-line.vertical {
    width: 3px;
    height: 50px;
    z-index: -1;
}

.connector-line.horizontal {
    height: 3px;
    z-index: -1;
}

/* Posicionamento das linhas entre níveis */
.org-chart > .connector-line:nth-of-type(1) {
    /* Linha do nível 1 para 2 */
    top: 180px;
}

.org-chart > .connector-line:nth-of-type(2) {
    /* Linha horizontal para distribuir */
    top: 205px;
    width: 80%;
    left: 10%;
}

.org-chart > .connector-line:nth-of-type(3) {
    /* Linha do nível 2 para 3 */
    top: 430px;
}

.org-chart > .connector-line:nth-of-type(4) {
    /* Linha horizontal para distribuir nível 3 */
    top: 455px;
    width: 90%;
    left: 5%;
}

/* Responsividade */
@media (max-width: 1200px) {
    .org-member {
        width: 180px;
        padding: 15px;
    }
}

@media (max-width: 992px) {
    .org-chart {
        gap: 40px;
    }
    
    .level-members {
        gap: 20px;
    }
    
    .org-member {
        width: 160px;
        padding: 12px;
    }
    
    .member-name {
        font-size: 1rem;
    }
    
    .member-position {
        font-size: 0.8rem;
    }
    
    /* Esconder linhas em mobile/tablet */
    .connector-line {
        display: none;
    }
}

@media (max-width: 768px) {
    .structure-section {
        padding: 40px 0;
    }
    
    .level-title {
        font-size: 1.3rem;
        margin-bottom: 20px;
    }
    
    .org-chart {
        gap: 30px;
        margin-top: 30px;
    }
    
    .level-members {
        gap: 15px;
    }
    
    .org-member {
        width: 140px;
    }
    
    .member-name {
        font-size: 0.95rem;
    }
    
    .member-position {
        font-size: 0.75rem;
    }
}

@media (max-width: 576px) {
    .level-members {
        gap: 12px;
    }
    
    .org-member {
        width: 120px;
        padding: 10px;
    }
    
    .member-name {
        font-size: 0.9rem;
    }
    
    .member-position {
        font-size: 0.7rem;
    }
}

@media (max-width: 480px) {
    .level-members {
        gap: 10px;
    }
    
    .org-member {
        width: 110px;
    }
    
    .member-name {
        font-size: 0.85rem;
    }
}
</style>

    <!-- Timeline -->
    <section class="timeline-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Linha do Tempo</h2>
            </div>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year">1981</span>
                        <h3 class="timeline-title">Fundação da TVM</h3>
                        <p>Início das transmissões da Televisão de Moçambique, marcando o início da televisão no país.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year">1990</span>
                        <h3 class="timeline-title">Expansão Nacional</h3>
                        <p>A TVM expande sua cobertura para todas as províncias de Moçambique.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year">2000</span>
                        <h3 class="timeline-title">Modernização Técnica</h3>
                        <p>Implementação de novas tecnologias e equipamentos de transmissão digital.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year">2010</span>
                        <h3 class="timeline-title">TVM Internacional</h3>
                        <p>Lançamento do canal internacional, levando a programação moçambicana para todo o mundo.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year">2020</span>
                        <h3 class="timeline-title">Digitalização Total</h3>
                        <p>Completa transição para transmissão digital e lançamento de plataformas online.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <span class="timeline-year">2023</span>
                        <h3 class="timeline-title">40 Anos de História</h3>
                        <p>Celebração de quatro décadas de serviço público televisivo em Moçambique.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <img src="assets/images/TVMPLAY-LG.png" alt="TVM Logo" class="footer-logo">
                    <p class="footer-description">A TVM é o canal de televisão público de Moçambique, com 40 anos de existência dedicados a informar, educar e entreter o povo moçambicano.</p>
                    <div class="social-links">
                        <a href="https://www.youtube.com/channel/UCP96oGcCyOlgLTMD07cmv6A" class="social-link"><i class="fab fa-youtube" style="color: #f76605ff;"></i></a>
                        <a href="https://www.facebook.com/mocambique.tvm/" class="social-link"><i class="fab fa-facebook-f" style="color: #ee5a05ff;"></i></a>
                        <a href="https://www.linkedin.com/company/televis%C3%A3o-de-mo%C3%A7ambiquetvm/" class="social-link"><i class="fab fa-linkedin" style="color: #ee5a05ff;"></i></a>
                        <a href="https://www.instagram.com/tvm.mocambique/" class="social-link"><i class="fab fa-instagram" style="color: #ee5a05ff;"></i></a>
                        
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3 class="footer-title">Links Rápidos</h3>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Página Inicial</a></li>
                        <li><a href="sobre.php"><i class="fas fa-chevron-right"></i> Sobre a TVM</a></li>
                                         
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3 class="footer-title">Canais TVM</h3>
                    <ul class="footer-links">
                        <li><a href="tvm_online.php"><i class="fas fa-tv"></i> TVM</a></li>
                        <li><a href="tvm_internacional.php"><i class="fas fa-satellite-dish"></i> TVM Internacional</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3 class="footer-title">Contactos</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> Av. 25 de Setembro, Maputo</a></li>
                        <li><a href="#"><i class="fas fa-phone"></i> +258 21 308117/9</a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i> tvm@tvm.co.mz</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Televisão de Moçambique - TVM. Todos os direitos reservados.</p>
              
            </div>
        </div>
    </footer>

    <script>
        // Preloader
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.querySelector('.preloader').classList.add('hidden');
            }, 300);
        });

        // Mobile Menu Toggle
        document.getElementById('mobileToggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });

        // Close mobile menu when clicking a link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                document.querySelector('.nav-menu').classList.remove('active');
                const toggleBtn = document.getElementById('mobileToggle');
                const icon = toggleBtn.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                if(this.getAttribute('href') === '#') return;
                
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 70,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Timeline animation
        const timelineItems = document.querySelectorAll('.timeline-item');
        
        function checkTimeline() {
            const triggerBottom = window.innerHeight * 0.8;
            
            timelineItems.forEach(item => {
                const itemTop = item.getBoundingClientRect().top;
                
                if(itemTop < triggerBottom) {
                    item.style.opacity = '1';
                    item.style.transform = 'translateX(0)';
                }
            });
        }

        // Set initial state
        timelineItems.forEach(item => {
            item.style.opacity = '0';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            if(item.classList.contains('timeline-item:nth-child(odd)')) {
                item.style.transform = 'translateX(-20px)';
            } else {
                item.style.transform = 'translateX(20px)';
            }
        });

        window.addEventListener('scroll', checkTimeline);
        window.addEventListener('load', checkTimeline);
    </script>
</body>
</html>