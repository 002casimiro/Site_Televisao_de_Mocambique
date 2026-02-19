<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Televisão de Moçambique - TVM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Open+Sans:wght@300;400;500;600&display=swap">
      <style>
     :root {
    /* CORES PRINCIPAIS - Esquema Impactante */
    --primary-color: #0050C3;        /* Preto profundo para fundo */
    --primary-dark: #030263ff;         /* Preto mais escuro */
    --primary-light: #1E1E1E;        /* Cinza escuro para elementos */
    --secondary-color: #FFFFFF;      /* Laranja vibrante - cor principal da marca */
    --secondary-dark: #E55A00;       /* Laranja mais escuro para hover */
    --accent-color: #FF0000;         /* Vermelho para destaques e alertas */
    --accent-dark: #CC0000;          /* Vermelho escuro */
    --dark-color: #082a5aff;           /* Preto total */
    --darker-color: #082a5aff;         /* Preto escuro */
    --gray-dark: #333333;            /* Cinza escuro */
    --gray-medium: #555555;          /* Cinza médio */
    --gray-light: #888888;           /* Cinza claro */
    --light-color: #093068ff;          /* Fundo geral do site - MAIS ESCURO */
    --white: #FFFFFF;                /* Branco puro para textos e elementos */
    --pimp: #FF0000;                /* Vermelho para destaques */
   --card-bg: #FFFFFF;             /* Cards brancos */
    --card-hover: #F0F7FF;          /* Hover azul claro */
    --card-border: #E1E5EB;         /* Fundo dos cards ao passar mouse - CINZA CLARO */
    
    /* Novas cores adicionais */
    --gold: #FFD700;                 /* Dourado para destaques premium */
    --silver: #C0C0C0;               /* Prata para elementos secundários */
    --neon-orange: #FF5F1F;          /* Laranja neon para efeitos */
    --deep-blue: #003366;            /* Azul profundo para contrastes */
    
    /* Efeitos e sombras */
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
    --shadow-light: 0 5px 20px rgba(0, 0, 0, 0.3);
    --shadow-orange: 0 5px 20px rgba(255, 107, 0, 0.3);
    --glow-orange: 0 0 15px rgba(255, 107, 0, 0.5);
    --glow-red: 0 0 15px rgba(255, 0, 0, 0.5);
    --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    
    /* Gradientes */
    --gradient-primary: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    --gradient-secondary: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
    --gradient-accent: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-dark) 100%);
    --gradient-dark: linear-gradient(135deg, var(--dark-color) 0%, var(--darker-color) 100%);
    --gradient-card: linear-gradient(135deg, var(--card-bg) 0%, #F0F0F0 100%);
    --gradient-orange: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%);
    --gradient-gold: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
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
    color: var(--white);
    background-color: var(--light-color);
    line-height: 1.7;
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
    max-width: 1200px; /* REDUZIDO de 1320px */
    margin: 0 auto;
    padding: 0 20px;
}

/* REDUZIDO: Menos espaçamento entre seções */
.section-padding {
    padding: 40px 0;
}

.section-compact {
    padding: 20px 0 30px;
}

.section-title {
    margin-bottom: 25px;
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 15px;
    color: var(--pimp); 
}

.section-title h2 {
    font-size: 1.8rem;
    color: var(--white);
    position: relative;
    display: inline-block;
}

.section-title h2::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 50px;
    height: 3px;
    background: var(--gradient-secondary);
    border-radius: 2px;
}

/* YouTube Player Modal */
.youtube-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.98);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.4s, visibility 0.4s;
    padding: 20px;
}

.youtube-modal.active {
    opacity: 1;
    visibility: visible;
}

.modal-content {
    width: 100%;
    max-width: 1000px; /* REDUZIDO de 1100px */
    background: var(--gradient-dark);
    border-radius: 15px;
    overflow: hidden;
    transform: translateY(50px);
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.7), 0 0 30px rgba(255, 107, 0, 0.2);
    border: 1px solid var(--gray-dark);
}

.youtube-modal.active .modal-content {
    transform: translateY(0);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px;
    background: rgba(0, 0, 0, 0.8);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.modal-header h3 {
    color: var(--white);
    font-size: 1.4rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.close-modal {
    background: var(--gradient-accent);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 1.2rem;
    transition: var(--transition);
}

.close-modal:hover {
    transform: rotate(90deg);
    background: var(--accent-dark);
}

.video-container {
    position: relative;
    width: 100%;
    padding-bottom: 56.25%;
    height: 0;
    background: #000;
}

#youtubePlayer {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: none;
}

.video-info-panel {
    padding: 25px 30px;
    background: rgba(255, 255, 255, 0.05);
}

.video-info-panel h4 {
    color: var(--white);
    margin-bottom: 15px;
    font-size: 1.3rem;
}

.video-info-panel p {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
    margin-bottom: 20px;
}

.video-stats {
    display: flex;
    gap: 25px;
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

.video-stats span {
    display: flex;
    align-items: center;
    gap: 8px;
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
    width: 60px;
    height: 60px;
    border: 4px solid rgba(255, 255, 255, 0.1);
    border-top-color: var(--secondary-color);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* NAVBAR PERSONALIZADO */
/* NAVBAR EM AZUL - ÚNICA DEFINIÇÃO */
 

/* Para o menu mobile também */
@media (max-width: 768px) {
    .nav-menu {
        background-color: #003A8F; /* MESMO AZUL */
        /* ... resto do código ... */
    }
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
    transition: all 0.3s ease;
}

.logo-img {
    height: 45px;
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

.nav-link {
    display: flex;
    align-items: center;
    gap: 8px;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    padding: 10px 0;
    transition: all 0.3s ease;
    position: relative;
}

.nav-link i {
    font-size: 1.1rem;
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
    height: 2px;
    background: linear-gradient(90deg, #FF4500, #FFD700);
    border-radius: 2px;
    box-shadow: 0 0 10px rgba(255, 69, 0, 0.5);
}

.nav-live {
    flex: 0 0 auto;
    margin-left: auto;
    margin-right: 15px;
}

.live-badge {
    background: rgba(255, 69, 0, 0.15);
    border: 2px solid rgba(255, 69, 0, 0.5);
    border-radius: 30px;
    padding: 6px 15px;
    display: flex;
    align-items: center;
    gap: 8px;
    backdrop-filter: blur(10px);
    animation: live-pulse-glow 2s infinite;
    cursor: pointer;
    transition: all 0.3s ease;
}

.live-badge:hover {
    background: rgba(255, 69, 0, 0.25);
    border-color: #FF4500;
    transform: translateY(-2px);
}

.live-pulse {
    width: 8px;
    height: 8px;
    background: #FF0000;
    border-radius: 50%;
    animation: live-dot-pulse 1.5s infinite;
}

.live-label {
    color: white;
    font-weight: 700;
    font-size: 0.85rem;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.mobile-toggle {
    display: none;
    background: linear-gradient(135deg, #FF4500, #FF0000);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    align-items: center;
    justify-content: center;
}

@keyframes live-pulse-glow {
    0%, 100% { box-shadow: 0 0 15px rgba(255, 69, 0, 0.3); }
    50% { box-shadow: 0 0 25px rgba(255, 69, 0, 0.6); }
}

@keyframes live-dot-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

/* Hero Carousel - REDUZIDO */
.hero-section {
    margin-top: 90px;
    position: relative;
}

.carousel-container {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow);
    position: relative;
    max-width: 1100px; /* LARGURA REDUZIDA */
    margin: 0 auto;
}

.carousel {
    display: flex;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    height: 400px; /* REDUZIDO de 500px */
}

.carousel-slide {
    min-width: 100%;
    height: 100%;
    position: relative;
    background-size: cover;
    background-position: center;
}

.carousel-slide::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.4) 50%, rgba(0, 0, 0, 0.2) 100%);
}

.carousel-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 0 15px;
    z-index: 3;
}

.carousel-btn {
    background: rgba(255, 255, 255, 0.9);
    color: var(--dark-color);
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 1rem;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.carousel-btn:hover {
    background: var(--white);
    transform: scale(1.1);
}

.carousel-indicators {
    position: absolute;
    bottom: 15px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 10px;
    z-index: 3;
}

.carousel-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: var(--transition);
    border: 2px solid transparent;
}

.carousel-indicator.active {
    background: var(--secondary-color);
    transform: scale(1.2);
    border-color: var(--white);
}

/* Video Carousels */
.videos-section {
    background: var(--light-color);
}

.videos-carousel-container {
    position: relative;
    margin-bottom: 20px;
}

.videos-carousel {
    display: flex;
    gap: 15px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 10px 5px 20px;
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.videos-carousel::-webkit-scrollbar {
    display: none;
}

/* VIDEO CARDS EM BRANCO */
.video-card {
    flex: 0 0 250px; /* REDUZIDO de 280px */
    background: var(--card-bg); /* BRANCO */
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    transition: var(--transition);
    position: center;
    border: 1px solid rgba(0, 0, 0, 0.1);
     margin-right: 5px;
    
}

.video-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow);
    border-color: var(--secondary-color);
    background: var(--card-hover); /* CINZA CLARO NO HOVER */
}

.video-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(
        90deg,
        #ffffffff 0%,      /* Azul */
        #c0b9b9ff 60%,     /* Vermelho */
        #cec8c4ff 80%      /* Laranja */
    );
    z-index: 1;
}

.video-thumbnail {
    height: 140px; /* REDUZIDO de 160px */
    width: 100%;
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
}

.video-thumbnail::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(255, 107, 0, 0.1), rgba(255, 107, 0, 0.4));
    opacity: 0;
    transition: var(--transition);
}

.video-card:hover .video-thumbnail::after {
    opacity: 1;
}

.video-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 107, 0, 0.85);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition);
    z-index: 2;
}

.video-card:hover .video-overlay {
    opacity: 1;
}

.play-btn {
    background: var(--white);
    color: var(--secondary-color);
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    transition: var(--transition);
    transform: translateY(20px);
}

.video-card:hover .play-btn {
    transform: translateY(0);
}

@media (max-width: 768px) {
    .carousel-container {
        margin-left: 5%;
        width: 95%;
    }
    
    .videos-section .container {
        padding-left: 20px;
    }
}

.video-duration {
    position: absolute;
    bottom: 8px;
    right: 8px;
    background: rgba(0, 0, 0, 0.85);
    color: white;
    padding: 3px 8px;
    border-radius: 15px;
    font-size: 0.7rem;
    font-weight: 600;
    z-index: 2;
}

.video-info {
    padding: 12px;
    background: transparent;
}

/* TEXTO DOS CARDS EM PRETO PARA CONTRASTE COM FUNDO BRANCO */
.video-info h3 {
    font-size: 1rem;
    margin-bottom: 8px;
    line-height: 1.3;
    color: #333333; /* PRETO para contraste com fundo branco */
    transition: var(--transition);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 44px;
}

.video-card:hover .video-info h3 {
    color: var(--secondary-color);
}

.video-meta {
    display: flex;
    justify-content: space-between;
    color: #666666; /* CINZA ESCURO para contraste */
    font-size: 0.75rem;
    font-weight: 500;
}

.video-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.video-meta i {
    color: var(--secondary-color);
}

.carousel-controls {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 100%;
    display: flex;
    justify-content: space-between;
    pointer-events: none;
    z-index: 2;
}

.carousel-control-btn {
    background: var(--gradient-secondary);
    color: white;
    border: none;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow);
    pointer-events: all;
}

.carousel-control-btn:hover {
    background: var(--secondary-dark);
    transform: scale(1.1);
}

.carousel-control-btn.prev {
    margin-left: -17px;
}

.carousel-control-btn.next {
    margin-right: -17px;
}

.view-all-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--white);
    font-weight: 600;
    font-size: 0.85rem;
    padding: 8px 16px;
    border: 2px solid var(--secondary-color);
    border-radius: 6px;
    transition: var(--transition);
    background: rgba(255, 107, 0, 0.1);
}

.view-all-btn:hover {
    background: var(--gradient-secondary);
    color: white;
    transform: translateX(3px);
}

/* SECTION HEADER ALINHADO */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    flex-wrap: wrap;
    gap: 10px;
     padding-left: 10px;
}

.section-header h2 {
    margin: 0;
    font-size: 1.5rem;
    color: var(--white);
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-header h2 i {
    color: var(--secondary-color);
}

.section-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.playlist-link {
    color: var(--white);
    font-weight: 600;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    border-radius: 6px;
    background: rgba(255, 0, 0, 0.1);
    border: 1px solid rgba(255, 0, 0, 0.2);
    transition: var(--transition);
}

.playlist-link:hover {
    background: rgba(255, 0, 0, 0.2);
    color: white;
    transform: translateY(-2px);
}

.playlist-link i {
    color: #FF0000;
}

/* Loading State */
.loading-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 180px;
    width: 100%;
    gap: 15px;
}

.video-skeleton {
    flex: 0 0 250px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
    overflow: hidden;
    position: relative;
    border: 1px solid rgba(255, 255, 255, 0.1);
    min-height: 220px;
}

.skeleton-thumbnail {
    height: 140px;
    width: 100%;
    background: linear-gradient(90deg, rgba(255,255,255,0.05) 25%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.05) 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

.skeleton-info {
    padding: 12px;
}

.skeleton-line {
    height: 12px;
    background: linear-gradient(90deg, rgba(255,255,255,0.05) 25%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.05) 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
    border-radius: 4px;
    margin-bottom: 8px;
}

@keyframes loading {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

/* Footer */
footer {
    background: var(--gradient-dark);
    color: var(--white);
    position: relative;
    margin-top: 30px;
}

.footer-top {
    padding: 40px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.footer-logo {
    height: 50px;
    margin-bottom: 15px;
    filter: drop-shadow(0 2px 10px rgba(255, 69, 0, 0.3));
}

.footer-description {
    margin-bottom: 20px;
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
    font-size: 0.9rem;
}

.footer-title {
    font-size: 1.2rem;
    margin-bottom: 20px;
    color: var(--secondary-color);
    position: relative;
    padding-bottom: 10px;
}

.footer-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 3px;
    background: var(--gradient-secondary);
}

.footer-links {
    list-style: none;
}

.footer-links li {
    margin-bottom: 10px;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.7);
    display: flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
    font-size: 0.9rem;
}

.footer-links a:hover {
    color: var(--secondary-color);
    padding-left: 5px;
}

.footer-links a i {
    font-size: 0.8rem;
    width: 16px;
    color: var(--secondary-color);
}

.social-links {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.social-link {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.9rem;
    transition: var(--transition);
}

.social-link:hover {
    background: var(--secondary-color);
    transform: translateY(-3px);
}

.footer-bottom {
    padding: 20px 0;
    text-align: center;
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.8rem;
}

.footer-bottom p {
    margin-bottom: 5px;
}

/* Back to Top Button */
.back-to-top {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 40px;
    height: 40px;
    background: var(--gradient-secondary);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    cursor: pointer;
    transition: var(--transition);
    opacity: 0;
    visibility: hidden;
    z-index: 999;
    box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
}

.back-to-top.visible {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    background: var(--secondary-dark);
    transform: translateY(-3px);
}

/* Responsive Design */
@media (max-width: 1200px) {
    .container {
        max-width: 1000px;
    }
    
    .carousel-container {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow);
    position: relative;
    max-width: 1200px; /* AUMENTADO de 1100px */
    margin: 0 auto;
    width: 100%;
}
    
    .carousel {
        height: 350px;
    }
}

@media (max-width: 992px) {
    .hero-section {
        margin-top: 80px;
    }
    
    .carousel {
        height: 320px;
    }
    
    .nav-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    height: 70px;
    max-width: 1200px;
    margin: 0 auto;
    width: 100%;
}
    
    .nav-menu {
        gap: 20px;
    }
    
    .nav-link {
        font-size: 0.85rem;
        gap: 6px;
    }
    
    .nav-link i {
        font-size: 1rem;
    }
    
    .logo-img {
        height: 40px;
        
    }
    
    .live-badge {
        padding: 5px 12px;
    }
    
    .live-label {
        font-size: 0.8rem;
    }
    
    .video-card {
        flex: 0 0 220px;
    }
    
    .carousel-control-btn {
        width: 32px;
        height: 32px;
        font-size: 0.8rem;
    }
}

@media (max-width: 768px) {
    .mobile-toggle {
        display: flex;
    }
    
    .nav-menu {
        position: fixed;
        top: 60px;
        left: -100%;
        width: 100%;
        background: rgba(10, 10, 15, 0.98);
        backdrop-filter: blur(30px);
        flex-direction: column;
        gap: 0;
        padding: 15px 0;
        border-top: 2px solid rgba(255, 69, 0, 0.3);
        transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 999;
    }
    
    .nav-menu.active {
        left: 0;
    }
    
    .nav-item {
        width: 100%;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .nav-link {
        padding: 15px 20px;
        font-size: 1rem;
        justify-content: flex-start;
    }
    
    .nav-link i {
        font-size: 1.2rem;
        min-width: 30px;
    }
    
    .nav-link::after {
        display: none;
    }
    
    .nav-item.active::before {
        left: 0;
        transform: none;
        width: 4px;
        height: 100%;
        border-radius: 0;
    }
    
    .nav-live {
        position: fixed;
        top: 18px;
        right: 60px;
        margin: 0;
    }
    
    .carousel {
        height: 280px;
    }
    
    .carousel-container {
        max-width: 95%;
        
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    
    .section-actions {
        width: 100%;
        justify-content: flex-start;
    }
    
    .video-card {
        flex: 0 0 200px;
    }
    
    .video-thumbnail {
        height: 120px;
    }
    
    .footer-content {
        grid-template-columns: 1fr;
        gap: 25px;
    }
}

@media (max-width: 576px) {
    .carousel {
        height: 250px;
    }
    
    .carousel-btn {
        width: 35px;
        height: 35px;
    }
    
    .carousel-indicators {
        bottom: 10px;
    }
    
    .carousel-indicator {
        width: 8px;
        height: 8px;
    }
    
    .video-card {
        flex: 0 0 180px;
    }
    
    .video-thumbnail {
        height: 100px;
    }
    
    .video-info h3 {
        font-size: 0.9rem;
        min-height: 40px;
    }
    
    .nav-live {
        right: 50px;
    }
    
    .live-badge {
        padding: 4px 10px;
    }
    
    .live-label {
        font-size: 0.75rem;
    }
}

@media (max-width: 480px) {
    .carousel {
        height: 220px;
    }
    
    .video-card {
        flex: 0 0 160px;
    }
    
    .section-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .playlist-link, .view-all-btn {
        width: 100%;
        justify-content: center;
    }
    
    .logo-img {
        height: 35px;
    }
    
    .nav-live {
        right: 45px;
    }
    
    .live-badge {
        padding: 3px 8px;
    }
    
    .live-label {
        font-size: 0.7rem;
    }
}   
 





/* AJUSTES PARA OS CARROSSEIS DE VÍDEO */
.videos-section .container {
    position: relative;
}

.videos-carousel-container {
    position: relative;
    margin-bottom: 20px;
    padding: 0 40px; /* ADICIONE ESPAÇO PARA OS BOTÕES */
}

.videos-carousel {
    display: flex;
    gap: 15px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 10px 5px 20px;
    scrollbar-width: none;
    -ms-overflow-style: none;
    margin: 0; /* REMOVE QUALQUER MARGEM */
}

/* Ajuste para as cards - adiciona margem à esquerda */
.videos-carousel .video-card:first-child {
    margin-left: 5px; /* Pequena margem na primeira card */
}

/* Ajuste dos botões de controle */
.carousel-controls {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 100%;
    display: flex;
    justify-content: space-between;
    pointer-events: none;
    z-index: 2;
    left: 0; /* GARANTE QUE OCUPE TODA A LARGURA */
    right: 0;
}

.carousel-control-btn {
    background: var(--gradient-secondary);
    color: white;
    border: none;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow);
    pointer-events: all;
    position: relative;
}

/* POSICIONAMENTO CORRETO DOS BOTÕES */
.carousel-control-btn.prev {
    margin-left: 5px; /* AFASTA DO BORDO ESQUERDO */
}

.carousel-control-btn.next {
    margin-right: 5px; /* AFASTA DO BORDO DIREITO */
}

/* Ajuste para telas maiores - centraliza melhor */
@media (min-width: 769px) {
    .videos-carousel-container {
        padding: 0 50px; /* MAIS ESPAÇO EM TELAS MAIORES */
    }
    
    .videos-carousel {
        justify-content: flex-start; /* ALINHA À ESQUERDA */
        padding-left: 0;
    }
}

/* Ajuste para centralizar o conteúdo */
.videos-section .container {
    max-width: 1200px;
    margin: 0 auto;
}

/* Garantir que o loading também fique alinhado */
.loading-container {
    display: flex;
    justify-content: flex-start; /* ALTERADO DE CENTER PARA FLEX-START */
    align-items: center;
    min-height: 180px;
    width: 100%;
    gap: 15px;
    padding-left: 0;
}



/* ============================================
   MODAL DE PROGRAMAÇÃO - PAINEL LATERAL
   ============================================ */

/* ============================================
   MODAL DE PROGRAMAÇÃO - PAINEL LATERAL
   ============================================ */

/* MODAL PRINCIPAL - JÁ CORRETO */
.schedule-modal {
    position: fixed;
    top: 0;
    right: -650px;
    width: 650px;
    height: 100vh;
    background-color: #003A8F !important; /* AZUL SÓLIDO */
    z-index: 10000;
    transition: right 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: -15px 0 60px rgba(0, 58, 143, 0.9);
    border-left: 3px solid rgba(255, 107, 0, 0.4);
    overflow: hidden;
}

/* CONTEÚDO DO MODAL */
.schedule-modal-content {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background-color: #003A8F !important; /* Fundo azul sólido */
}

/* CABEÇALHO - ACRESCENTAR BACKGROUND COLOR */
.schedule-header {
    padding: 25px 30px;
    background-color: #002966 !important; /* Azul mais escuro */
    border-bottom: 2px solid rgba(255, 107, 0, 0.4);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
}

/* DATA E FILTROS - CORRIGIR */
.schedule-date {
    padding: 20px 30px;
    background-color: #003080 !important; /* Azul médio */
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    flex-shrink: 0;
}

/* TIMELINE - CORRIGIR */
.schedule-timeline {
    width: 85px;
    background-color: rgba(0, 58, 143, 0.7) !important;
    border-right: 1px solid rgba(255, 255, 255, 0.1);
    padding: 25px 0;
    overflow-y: auto;
    flex-shrink: 0;
}

/* LISTA DE PROGRAMAS - ADICIONAR FUNDO */
.schedule-programs {
    flex: 1;
    overflow-y: auto;
    padding: 25px 30px 25px 25px;
    background-color: #003A8F; /* Adicionar fundo azul aqui também */
}

/* PROGRAMA INDIVIDUAL - CORRIGIR */
.schedule-item {
    background-color: rgba(0, 58, 143, 0.5) !important; /* Azul semitransparente */
    border-left: 5px solid #FF6B00;
    border-radius: 12px;
    margin-bottom: 18px;
    padding: 22px;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.schedule-item:hover {
    background-color: rgba(0, 58, 143, 0.7) !important;
    transform: translateX(8px) translateY(-3px);
    border-color: #FF0000;
    box-shadow: 0 10px 25px rgba(255, 107, 0, 0.2);
}

/* TIPOS DE PROGRAMAS - CORRIGIR BACKGROUND */
.schedule-item.breaking-news {
    border-color: #FF0000;
    background-color: rgba(255, 0, 0, 0.1) !important;
}

.schedule-item.premium {
    border-color: #FFD700;
    background-color: rgba(255, 215, 0, 0.1) !important;
}

.schedule-item.sports {
    border-color: #00FF00;
    background-color: rgba(0, 255, 0, 0.1) !important;
}

.schedule-item.educational {
    border-color: #0066CC;
    background-color: rgba(0, 102, 204, 0.1) !important;
}

/* RODAPÉ - CORRIGIR BACKGROUND */
.schedule-footer {
    padding: 20px 30px;
    background-color: #002A5A !important; /* Azul escuro */
    border-top: 1px solid rgba(255, 255, 255, 0.15);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    flex-shrink: 0;
}

/* SKELETON LOADING - CORRIGIR */
.schedule-skeleton {
    background-color: rgba(0, 58, 143, 0.3) !important;
    border-radius: 12px;
    margin-bottom: 18px;
    padding: 22px;
    animation: skeletonPulse 1.5s infinite;
}

.skeleton-time {
    width: 100px;
    height: 16px;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
    margin-bottom: 15px;
}

.skeleton-icon {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.1);
    flex-shrink: 0;
}

.skeleton-details {
    flex: 1;
}

.skeleton-title {
    width: 70%;
    height: 20px;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
    margin-bottom: 10px;
}

.skeleton-category {
    width: 100px;
    height: 16px;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    margin-bottom: 12px;
}

.skeleton-description {
    width: 90%;
    height: 14px;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
}

@keyframes skeletonPulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
}

/* RODAPÉ */
.schedule-footer {
    padding: 20px 30px;
    background: #003A8F
    border-top: 1px solid rgba(255, 255, 255, 0.15);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    flex-shrink: 0;
    backdrop-filter: blur(10px);
}

.schedule-stats {
    display: flex;
    gap: 30px;
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    font-weight: 500;
}

.schedule-stats span {
    display: flex;
    align-items: center;
    gap: 10px;
}

.schedule-stats i {
    color: #FF6B00;
    font-size: 1rem;
}

.download-schedule {
    background: linear-gradient(135deg, #003366, #0066CC);
    color: white;
    border: none;
    padding: 11px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 6px 20px rgba(0, 102, 204, 0.3);
}

.download-schedule:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 102, 204, 0.5);
    background: linear-gradient(135deg, #0066CC, #004C99);
}

/* SCROLLBAR PERSONALIZADA */
.schedule-programs::-webkit-scrollbar,
.schedule-timeline::-webkit-scrollbar {
    width: 10px;
}

.schedule-programs::-webkit-scrollbar-track,
.schedule-timeline::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 5px;
}

.schedule-programs::-webkit-scrollbar-thumb,
.schedule-timeline::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #FF6B00, #FF0000);
    border-radius: 5px;
    border: 2px solid rgba(0, 0, 0, 0.2);
}

.schedule-programs::-webkit-scrollbar-thumb:hover,
.schedule-timeline::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #FF0000, #FF6B00);
}

/* BOTÃO FLUTUANTE PARA MOBILE */
.floating-schedule-btn {
    display: none;
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 65px;
    height: 65px;
    background: linear-gradient(135deg, #FF6B00, #FF0000);
    color: white;
    border-radius: 50%;
    font-size: 1.4rem;
    cursor: pointer;
    z-index: 9998;
    box-shadow: 0 10px 35px rgba(255, 107, 0, 0.5);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    align-items: center;
    justify-content: center;
    border: 3px solid rgba(255, 255, 255, 0.1);
}

.floating-schedule-btn:hover {
    transform: scale(1.15) rotate(15deg);
    box-shadow: 0 15px 45px rgba(255, 107, 0, 0.7);
}

/* RESPONSIVIDADE */
@media (max-width: 768px) {
    .schedule-modal {
        width: 100%;
        right: -100%;
    }
    
    .schedule-header {
        padding: 20px;
    }
    
    .schedule-header h2 {
        font-size: 1.4rem;
    }
    
    .schedule-date {
        padding: 15px 20px;
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .schedule-filters {
        width: 100%;
        justify-content: center;
    }
    
    .schedule-timeline {
        display: none;
    }
    
    .schedule-programs {
        padding: 20px;
    }
    
    .schedule-program {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .program-status {
        align-self: flex-start;
    }
    
    .schedule-footer {
        padding: 15px 20px;
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .schedule-stats {
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }
    
    .download-schedule {
        width: 100%;
        justify-content: center;
    }
    
    .floating-schedule-btn {
        display: flex;
    }
}

@media (max-width: 480px) {
    .schedule-item {
        padding: 18px;
    }
    
    .program-icon {
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
    }
    
    .program-details h3 {
        font-size: 1.15rem;
    }
    
    .filter-btn {
        padding: 7px 14px;
        font-size: 0.8rem;
    }
}

            /* BOTÃO DE PROGRAMAÇÃO NO HEADER */
.nav-schedule {
    margin-left: 15px;
}

.nav-schedule .schedule-btn {
    background: linear-gradient(135deg, #FF6B00, #FF4500);
    color: white;
    border: none;
    padding: 8px 18px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
    text-decoration: none;
}

.nav-schedule .schedule-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 0, 0.5);
    background: linear-gradient(135deg, #FF4500, #FF6B00);
}

.nav-schedule .schedule-btn i {
    font-size: 1rem;
}

@media (max-width: 768px) {
    .nav-schedule {
        display: none;
    }
}                    


/* Ajustes para a tabela de programação no modal */
.schedule-table-container {
    flex: 1;
    overflow-y: auto;
    padding: 0;
}

.schedule-table {
    width: 100%;
    border-collapse: collapse;
    color: white;
}

.schedule-table th {
    background: #003A8F 
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
    border-bottom: 2px solid rgba(255, 107, 0, 0.5);
}

.schedule-table td {
    padding: 15px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.schedule-table tr:last-child td {
    border-bottom: none;
}

/* Responsividade para a tabela */
@media (max-width: 768px) {
    .schedule-table-container {
        overflow-x: auto;
    }
    
    .schedule-table {
        min-width: 600px;
    }
    
    .schedule-table th,
    .schedule-table td {
        padding: 10px;
    }
}


/* estilos para carousel */
/* ============================================
   BOTÃO ASSISTA AGORA SOBRE O CARROSSEL
   ============================================ */

.assista-agora-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 10;
    border-radius: 10px;
}

.assista-agora-overlay.active {
    display: flex;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.assista-btn-container {
    position: absolute;
    bottom: 20px;
    right: 20px;
    z-index: 5;
}

.assista-btn {
    background: linear-gradient(135deg, #FF0000, #921515ff);
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 25px rgba(255, 69, 0, 0.4);
    animation: pulseGlow 2s infinite;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.assista-btn:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 35px rgba(255, 69, 0, 0.6);
    background: linear-gradient(135deg, #FF0000, #FF4500);
}

.assista-btn i {
    font-size: 1.2rem;
    animation: bounce 2s infinite;
}

@keyframes pulseGlow {
    0%, 100% {
        box-shadow: 0 8px 25px rgba(255, 69, 0, 0.4);
    }
    50% {
        box-shadow: 0 8px 30px rgba(255, 69, 0, 0.7);
    }
}

@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

/* MODAL DE ESCOLHA DE CANAL */
.channel-select-modal {
    background: linear-gradient(145deg, #003A8F, #08316E);
    border-radius: 15px;
    padding: 30px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 25px 60px #08316E;
    border: 1px solid rgba(255, 107, 0, 0.3);
    animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.channel-select-header {
    text-align: center;
    margin-bottom: 30px;
}

.channel-select-header h3 {
    color: white;
    font-size: 1.8rem;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.channel-select-header p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.95rem;
}

.channels-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 15px;
    margin-bottom: 25px;
}

.channel-option {
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 20px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    gap: 15px;
    position: relative;
    overflow: hidden;
}

.channel-option:hover {
    background: rgba(255, 107, 0, 0.1);
    border-color: rgba(255, 107, 0, 0.5);
    transform: translateX(5px);
}

.channel-option.active {
    background: linear-gradient(90deg, rgba(255, 107, 0, 0.2), rgba(255, 69, 0, 0.1));
    border-color: #FF6B00;
    box-shadow: 0 0 20px rgba(255, 107, 0, 0.2);
}

.channel-option::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    transition: left 0.6s ease;
}

.channel-option:hover::before {
    left: 100%;
}

.channel-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #FF6B00, #FF4500);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.channel-icon.international {
    background: linear-gradient(135deg, #0066CC, #004C99);
}

.channel-info {
    flex: 1;
}

.channel-info h4 {
    color: white;
    font-size: 1.2rem;
    margin-bottom: 5px;
}

.channel-info p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.85rem;
    margin: 0;
}

.channel-status {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-top: 8px;
}

.status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #00FF00;
    animation: statusPulse 2s infinite;
}

@keyframes statusPulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.channel-actions {
    display: flex;
    justify-content: space-between;
    gap: 15px;
}

.btn-cancel, .btn-watch {
    flex: 1;
    padding: 12px 20px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 2px solid transparent;
}

.btn-cancel {
    background: rgba(255, 255, 255, 0.1);
    color: rgba(255, 255, 255, 0.8);
    border-color: rgba(255, 255, 255, 0.2);
}

.btn-cancel:hover {
    background: rgba(255, 255, 255, 0.15);
    color: white;
}

.btn-watch {
    background: linear-gradient(135deg, #FF6B00, #FF4500);
    color: white;
    border-color: #FF6B00;
}

.btn-watch:hover {
    background: linear-gradient(135deg, #FF4500, #FF6B00);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 0, 0.4);
}

.btn-watch:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

/* PLAYER SOBRE O CARROSSEL */
.carousel-player {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #000;
    z-index: 10;
    border-radius: 10px;
    overflow: hidden;
    display: none;
}

.carousel-player.active {
    display: block;
    animation: fadeIn 0.3s ease;
}

.carousel-player-header {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    padding: 15px 20px;
    background: linear-gradient(to bottom, rgba(0,0,0,0.9), transparent);
    display: flex;
    justify-content: space-between;
    align-items: center;
    z-index: 11;
}

.carousel-player-header h4 {
    color: white;
    margin: 0;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.close-player {
    background: rgba(255, 0, 0, 0.8);
    color: white;
    border: none;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s ease;
}
/* ============================================
   NAVBAR AZUL - DEFINIÇÃO ÚNICA
   ============================================ */

/* NAVBAR PRINCIPAL EM AZUL */
.main-nav {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    background-color: #003A8F !important;
    border-bottom: 2px solid rgba(255, 255, 255, 0.15);
    box-shadow: 0 5px 30px rgba(0, 58, 143, 0.5);
    padding: 0;
    height: 80px;
    transition: all 0.4s ease;
}

.nav-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    height: 80px;
    max-width: 1200px;
    margin: 0 auto;
}

/* Menu desktop */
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

.nav-link {
    display: flex;
    align-items: center;
    gap: 8px;
    color: rgba(255, 255, 255, 0.9) !important;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 10px 0;
    transition: all 0.3s ease;
    position: relative;
}

.nav-link i {
    font-size: 1.1rem;
    color: white !important;
    transition: all 0.3s ease;
}

.nav-icon-custom {
    width: 22px;
    height: 22px;
    margin-right: 5px;
    filter: brightness(0) invert(1) !important; /* Faz o ícone ficar branco */
    transition: all 0.3s ease;
}

.nav-text {
    position: relative;
    z-index: 1;
    letter-spacing: 0.5px;
}

/* Efeitos hover */
.nav-link:hover {
    color: #FFD700 !important;
}

.nav-link:hover i {
    color: #FFD700 !important;
    transform: translateY(-2px);
}

.nav-link:hover .nav-icon-custom {
    filter: brightness(0) invert(0.8) sepia(1) saturate(5) hue-rotate(-10deg) !important;
    transform: translateY(-2px);
}

/* Item ativo */
.nav-item.active .nav-link {
    color: #FFD700 !important;
}

.nav-item.active .nav-link i {
    color: #FFD700 !important;
}

.nav-item.active .nav-icon-custom {
    filter: brightness(0) invert(0.8) sepia(1) saturate(5) hue-rotate(-10deg) !important;
}

/* Linha inferior ativa */
.nav-item.active::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60%;
    height: 3px;
    background: #FFD700;
    border-radius: 2px;
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
}

/* Menu mobile */
@media (max-width: 768px) {
    .nav-menu {
        position: fixed;
        top: 80px;
        left: -100%;
        width: 100%;
        background-color: #003A8F !important; /* MESMO AZUL */
        backdrop-filter: blur(20px);
        flex-direction: column;
        gap: 0;
        padding: 20px 0;
        border-top: 2px solid rgba(255, 255, 255, 0.1);
        transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 999;
    }
    
    .nav-menu.active {
        left: 0;
    }
    
    .nav-item {
        width: 100%;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .nav-link {
        padding: 18px 20px;
        font-size: 1rem;
        justify-content: flex-start;
    }
    
    .nav-item.active::before {
        left: 0;
        transform: none;
        width: 4px;
        height: 100%;
        border-radius: 0;
    }
}
.close-player:hover {
    background: #FF0000;
    transform: rotate(90deg);
}

.player-actions {
    position: absolute;
    bottom: 20px;
    right: 20px;
    display: flex;
    gap: 10px;
    z-index: 11;
}

.player-action-btn {
    background: rgba(0, 0, 0, 0.7);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.2);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.player-action-btn:hover {
    background: rgba(255, 107, 0, 0.8);
    transform: scale(1.1);
}

.fullscreen-mode .carousel-player {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    z-index: 9999;
    border-radius: 0;
}

/* Responsivo */
@media (max-width: 768px) {
    .assista-btn {
        padding: 10px 18px;
        font-size: 0.9rem;
    }
    
    .channel-select-modal {
        padding: 20px;
        width: 95%;
    }
    
    .channels-grid {
        grid-template-columns: 1fr;
    }
    
    .channel-option {
        padding: 15px;
    }
    
    .channel-icon {
        width: 40px;
        height: 40px;
        font-size: 1.1rem;
    }
    
    .channel-info h4 {
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .assista-btn {
        padding: 8px 15px;
        font-size: 0.85rem;
    }
    
    .assista-btn-container {
        bottom: 15px;
        right: 15px;
    }
    
    .channel-select-header h3 {
        font-size: 1.5rem;
    }
    
    .channel-actions {
        flex-direction: column;
    }
}

/* Estilos para os ícones personalizados nas redes sociais */
.social-links .custom-icon {
    width: 20px;
    height: 20px;
    object-fit: contain;
      /* Torna os ícones brancos */
    transition: all 0.3s ease;
}

.social-link:hover .custom-icon {
    filter: brightness(0) invert(0.8) sepia(1) saturate(5) hue-rotate(-10deg); /* Efeito laranja no hover */
    transform: scale(1.1);
}

/* Se quiser ícones maiores */
.social-links {
    display: flex;
    gap: 12px;
}

.social-link {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition);
}

.social-link:hover {
    background: var(--secondary-color);
    transform: translateY(-3px);
}


    </style>

</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="loader"></div>
    </div>
    
    <!-- YouTube Player Modal -->
    <div class="youtube-modal" id="youtubeModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fab fa-youtube"></i> TVM - Televisão de Moçambique</h3>
                <button class="close-modal" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="video-container">
                <iframe id="youtubePlayer" 
                        src="" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                </iframe>
            </div>
            <div class="video-info-panel" id="videoInfo">
                <h4 id="videoTitle">Carregando título...</h4>
                <p id="videoDescription">Carregando descrição...</p>
                <div class="video-stats">
                    <span id="videoViews"><i class="fas fa-eye"></i> Carregando...</span>
                    <span id="videoDate"><i class="far fa-calendar"></i> Carregando...</span>
                    <span id="videoLikes"><i class="far fa-thumbs-up"></i> Carregando...</span>
                </div>
            </div>
        </div>
    </div>
    <style>
        /* Para controlar pelo CSS da classe existente */
 
    </style>
    <!-- Header -->
   <header>
    <!-- Navigation Bar Único -->
    <nav class="main-nav">
        <div class="container nav-container">
            <!-- Logo à esquerda -->
           <div class="nav-logo">
    <a href="#" class="logo-link">
        <img src="assets\images\TVMPLAY-LG.png" alt="TVM Play Logo" 
             class="logo-img"
             style="width: 120px; height: auto;">
    </a>
</div>
            
            <!-- Menu de Navegação Centralizado -->
            <ul class="nav-menu">
                <li class="nav-item active">
                    <a href="index.php" class="nav-link">
                        <i class="fas fa-home" style="color: #FFFFFF;"></i>
                        <span class="nav-text">Início</span>
                    </a>
                </li>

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

}


</Style>
               <li class="nav-item">
    <a href="tvm_online.php" class="nav-link">
        <img src="assets/images/ico/tvm.png" alt="TVM" class="nav-icon-custom">
        <span class="nav-text">TVM</span>
    </a>
</li>

<li class="nav-item">
    <a href="tvm_internacional.php" class="nav-link">
        <img src="assets/images/ico/tvm.png" alt="TVM Internacional" class="nav-icon-custom">
        <span class="nav-text">TVM Internacional</span>
    </a>
</li>

<li class="nav-item">
    <a href="#" class="nav-link" id="programacaoLink">
        <i class="fas fa-tv" style="color: #FFFFFF;"></i>
        <span class="nav-text">Programação</span>
    </a>
    
    <!-- Sistema de Hover SIMPLIFICADO -->
    <div class="programacao-hover-container" id="programacaoHoverContainer">
        <!-- Menu de Categorias -->
        <div class="hover-categories-menu">
            <div class="hover-categories-header">
                <i class="fas fa-filter" style="color: #FF6B00;"></i>
                <h3>Programação TVM</h3>
            </div>
            
            <div class="hover-categories-list" id="hoverCategoriesList">
                <!-- Carregando... -->
                <div class="hover-no-programs">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Carregando...</p>
                </div>
            </div>
        </div>
        
        <!-- Menu de Programas -->
        <div class="hover-programs-menu" id="hoverProgramsMenu">
            <div class="hover-programs-header">
                <i class="fas fa-list" style="color: #FF6B00;"></i>
                <h3 id="hoverProgramsTitle">Selecione uma categoria</h3>
            </div>
            
            <div class="hover-programs-list" id="hoverProgramsList">
                <div class="hover-no-programs">
                    <i class="fas fa-tv"></i>
                    <p>Selecione uma categoria para ver os programas</p>
                </div>
            </div>
        </div>
    </div>
</li>

<script>
    // Antigo código (remova ou comente):
// const openScheduleBtn = document.getElementById('openSchedule');
// if (openScheduleBtn) {
//     openScheduleBtn.addEventListener('click', (e) => {
//         e.preventDefault();
//         openScheduleModal();
//     });
// }

// Novo código para o link do menu:
const programacaoLink = document.getElementById('programacaoLink');
if (programacaoLink) {
    programacaoLink.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        openScheduleModal();
    });
}

  const closeBtn = document.getElementById('closeSchedule');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeScheduleModal);
    }
</script>
                
                <li class="nav-item">
                    <a href="sobre.php" class="nav-link">
                        <i class="fas fa-info-circle" style="color: #FFFFFF;"></i>
                        <span class="nav-text">Sobre</span>
                    </a>
                </li>


            </ul>

            <!-- NO SEU HEADER, após o .nav-live e antes do .mobile-toggle -->
<div class="header-social">
    <a href="https://www.youtube.com/channel/UCP96oGcCyOlgLTMD07cmv6A" target="_blank" 
       class="social-icon" title="YouTube TVM">
        <img src="assets/images/ico/ytb.png" alt="YouTube">
    </a>
    <a href="https://www.facebook.com/mocambique.tvm/" target="_blank" 
       class="social-icon" title="Facebook TVM">
        <img src="assets/images/ico/faceb.png" alt="Facebook">
    </a>
    <a href="https://www.linkedin.com/company/televis%C3%A3o-de-mo%C3%A7ambiquetvm/" target="_blank" 
       class="social-icon" title="LinkedIn TVM">
        <img src="assets/images/ico/linkdin.png" alt="LinkedIn">
    </a>
    <a href="https://www.instagram.com/tvm.mocambique/" target="_blank" 
       class="social-icon" title="Instagram TVM">
        <img src="assets/images/ico/isnta.png" alt="Instagram">
    </a>
</div>

<style>
/* ============================================
   REDES SOCIAIS NO HEADER - DESIGN ELEGANTE
   ============================================ */

/* Container das redes sociais */
.header-social {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-left: 20px;
    position: relative;
    padding-left: 20px;
}

/* Linha vertical separadora */
.header-social::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    height: 20px;
    width: 1px;
    background: rgba(255, 255, 255, 0.3);
}

/* Ícones individuais */
.social-icon {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(255, 255, 255, 0.15);
    position: relative;
    overflow: hidden;
}

.social-icon::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.6s ease;
}

.social-icon:hover::before {
    left: 100%;
}

.social-icon img {
    width: 16px;
    height: 16px;
    filter: brightness(0) invert(1);
    transition: all 0.3s ease;
}

/* Efeitos hover específicos por rede */
.social-icon:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
}

.social-icon:hover img {
    transform: scale(1.1);
}

/* YouTube */
.social-icon[title*="YouTube"]:hover {
    background: #FF0000;
    border-color: #FF0000;
}

/* Facebook */
.social-icon[title*="Facebook"]:hover {
    background: #1877F2;
    border-color: #1877F2;
}

/* LinkedIn */
.social-icon[title*="LinkedIn"]:hover {
    background: #0077B5;
    border-color: #0077B5;
}

/* Instagram */
.social-icon[title*="Instagram"]:hover {
    background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D);
    border-color: #E1306C;
}

/* RESPONSIVIDADE */
@media (max-width: 1100px) {
    .header-social {
        gap: 8px;
        margin-left: 15px;
        padding-left: 15px;
    }
    
    .social-icon {
        width: 28px;
        height: 28px;
    }
    
    .social-icon img {
        width: 14px;
        height: 14px;
    }
}

@media (max-width: 992px) {
    .header-social {
        display: none; /* Esconde em telas médias */
    }
    
    /* Mostra no menu mobile */
    .nav-menu.active .header-social-mobile {
        display: flex;
        justify-content: center;
        padding: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: 10px;
    }
}

/* Versão para mobile no menu */
.header-social-mobile {
    display: none;
}

@media (max-width: 768px) {
    .header-social-mobile {
        display: flex;
        gap: 20px;
        padding: 25px 20px;
        justify-content: center;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: 15px;
    }
    
    .header-social-mobile .social-icon {
        width: 40px;
        height: 40px;
    }
    
    .header-social-mobile .social-icon img {
        width: 20px;
        height: 20px;
    }
}
</style>
            <style>
                /* ============================================
   BOTÃO DARK MODE
   ============================================ */
/* ============================================
   BOTÃO DARK MODE - ESTILO MODERNO
   ============================================ */
.nav-darkmode {
    margin-left: 15px;
    flex: 0 0 auto;
}

.darkmode-toggle {
    background: linear-gradient(135deg, #4B6CB7, #182848);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    border: 2px solid rgba(255, 107, 0, 0.3);
}

.darkmode-toggle:hover {
    transform: rotate(30deg) scale(1.1);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
    border-color: rgba(255, 107, 0, 0.5);
}

.darkmode-toggle i {
    position: absolute;
    transition: all 0.3s ease;
}

.darkmode-toggle .fa-moon {
    opacity: 1;
    transform: scale(1) rotate(0deg);
}

.darkmode-toggle .fa-sun {
    opacity: 0;
    transform: scale(0.5) rotate(90deg);
}

/* Quando estiver no modo escuro */
.dark-mode .darkmode-toggle .fa-moon {
    opacity: 0;
    transform: scale(0.5) rotate(-90deg);
}

.dark-mode .darkmode-toggle .fa-sun {
    opacity: 1;
    transform: scale(1) rotate(0deg);
}

/* ============================================
   VARIÁVEIS PARA O MODO CLARO (DEFAULT)
   ============================================ */
:root {
    /* CORES PRINCIPAIS - Esquema Impactante */
    --primary-color: #0050C3;        /* Preto profundo para fundo */
    --primary-dark: #030263ff;         /* Preto mais escuro */
    --primary-light: #1E1E1E;        /* Cinza escuro para elementos */
    --secondary-color: #FFFFFF;      /* Laranja vibrante - cor principal da marca */
    --secondary-dark: #E55A00;       /* Laranja mais escuro para hover */
    --accent-color: #FF0000;         /* Vermelho para destaques e alertas */
    --accent-dark: #CC0000;          /* Vermelho escuro */
    --dark-color: #082a5aff;           /* Preto total */
    --darker-color: #082a5aff;         /* Preto escuro */
    --gray-dark: #333333;            /* Cinza escuro */
    --gray-medium: #555555;          /* Cinza médio */
    --gray-light: #888888;           /* Cinza claro */
    --light-color: #093068ff;          /* Fundo geral do site - MAIS ESCURO */
    --white: #FFFFFF;                /* Branco puro para textos e elementos */
    --pimp: #FF0000;                /* Vermelho para destaques */
    --card-bg: #FFFFFF;             /* Cards brancos */
    --card-hover: #F0F7FF;          /* Hover azul claro */
    --card-border: #E1E5EB;         /* Fundo dos cards ao passar mouse - CINZA CLARO */
    
    /* Novas cores adicionais */
    --gold: #FFD700;                 /* Dourado para destaques premium */
    --silver: #C0C0C0;               /* Prata para elementos secundários */
    --neon-orange: #FF5F1F;          /* Laranja neon para efeitos */
    --deep-blue: #003366;            /* Azul profundo para contrastes */
    
    /* Efeitos e sombras */
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
    --shadow-light: 0 5px 20px rgba(0, 0, 0, 0.3);
    --shadow-orange: 0 5px 20px rgba(255, 107, 0, 0.3);
    --glow-orange: 0 0 15px rgba(255, 107, 0, 0.5);
    --glow-red: 0 0 15px rgba(255, 0, 0, 0.5);
    --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    
    /* Gradientes */
    --gradient-primary: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    --gradient-secondary: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
    --gradient-accent: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-dark) 100%);
    --gradient-dark: linear-gradient(135deg, var(--dark-color) 0%, var(--darker-color) 100%);
    --gradient-card: linear-gradient(135deg, var(--card-bg) 0%, #F0F0F0 100%);
    --gradient-orange: linear-gradient(135deg, #FF6B00 0%, #FF8C00 100%);
    --gradient-gold: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
}

/* ============================================
   VARIÁVEIS PARA O MODO ESCURO
   ============================================ */
/* ============================================
   VARIÁVEIS PARA O MODO ESCURO - CORRIGIDO
   ============================================ */
.dark-mode {
    /* CORES PRINCIPAIS - Esquema Escuro */
    --primary-color: #121212;        /* Preto profundo para fundo */
    --primary-dark: #0A0A0A;         /* Preto mais escuro */
    --primary-light: #1E1E1E;        /* Cinza escuro para elementos */
    --secondary-color: #FF6B00;      /* Laranja vibrante - cor principal da marca */
    --secondary-dark: #E55A00;       /* Laranja mais escuro para hover */
    --accent-color: #FF0000;         /* Vermelho para destaques e alertas */
    --accent-dark: #CC0000;          /* Vermelho escuro */
    --dark-color: #000000;           /* Preto total */
    --darker-color: #050505;         /* Preto escuro */
    --gray-dark: #333333;            /* Cinza escuro */
    --gray-medium: #555555;          /* Cinza médio */
    --gray-light: #888888;           /* Cinza claro */
    --light-color: #0A0A0A;          /* Fundo geral do site - MAIS ESCURO */
    --white: #FFFFFF;                /* Branco puro para textos e elementos */
    --pimp: #FF0000;                /* Vermelho para destaques */
    --card-bg: #FFFFFF;              /* Cards BRANCAS (como você quer) */
    --card-hover: #F5F5F5;           /* Hover cinza claro */
    --card-border: #E0E0E0;          /* Borda clara */
    
    /* Gradientes atualizados para modo escuro */
    --gradient-primary: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    --gradient-secondary: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
    --gradient-accent: linear-gradient(135deg, var(--accent-color) 0%, var(--accent-dark) 100%);
    --gradient-dark: linear-gradient(135deg, var(--dark-color) 0%, var(--darker-color) 100%);
    --gradient-card: linear-gradient(135deg, var(--card-bg) 0%, #F0F0F0 100%);
    
    /* Sombras mais escuras */
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
    --shadow-light: 0 5px 20px rgba(0, 0, 0, 0.5);
    --shadow-orange: 0 5px 20px rgba(255, 107, 0, 0.2);
}

/* ============================================
   ESTILOS PARA O MODO ESCURO - CORRIGIDO
   ============================================ */

/* Body e background geral - FUNDO ESCURO */
.dark-mode body {
    background-color: var(--light-color);
    color: var(--white);
}

/* NAVBAR NO MODO ESCURO - CORRIGIDO */
.dark-mode .main-nav {
    background: rgba(18, 18, 18, 0.95) !important; /* Preto profundo */
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 2px solid rgba(255, 69, 0, 0.3);
    box-shadow: 0 5px 30px rgba(0, 0, 0, 0.7);
}

/* Menu mobile no modo escuro */
.dark-mode .nav-menu {
    background: rgba(18, 18, 18, 0.98) !important; /* Preto profundo */
}

/* Links da navbar no modo escuro */
.dark-mode .nav-link {
    color: rgba(255, 255, 255, 0.8);
}

.dark-mode .nav-link:hover {
    color: var(--white);
}

.dark-mode .nav-link i {
    color: #FF4500;
}

/* Video Cards NOVAMENTE BRANCAS no modo escuro */
.dark-mode .video-card {
    background: var(--card-bg) !important; /* FORÇAR BRANCO */
    border: 1px solid var(--card-border) !important;
    box-shadow: var(--shadow-light) !important;
}

.dark-mode .video-card:hover {
    background: var(--card-hover) !important; /* Cinza claro no hover */
    border-color: var(--secondary-color) !important;
    box-shadow: var(--shadow) !important;
}

/* Texto das cards deve continuar PRETO (para contraste com fundo branco) */
.dark-mode .video-info h3 {
    color: #333333 !important; /* Preto para contraste */
}

.dark-mode .video-card:hover .video-info h3 {
    color: var(--secondary-color) !important; /* Laranja no hover */
}

.dark-mode .video-meta {
    color: #666666 !important; /* Cinza escuro */
}

.dark-mode .video-meta i {
    color: var(--secondary-color) !important;
}

/* Seções no modo escuro - FUNDO ESCURO */
.dark-mode .videos-section {
    background: var(--light-color) !important;
}

.dark-mode .section-header h2 {
    color: var(--white) !important;
}

.dark-mode .section-header h2 i {
    color: var(--secondary-color) !important;
}

/* Títulos das seções em branco */
.dark-mode .section-title h2 {
    color: var(--white) !important;
}

/* Links e botões no modo escuro */
.dark-mode .playlist-link {
    background: rgba(255, 0, 0, 0.15);
    border: 1px solid rgba(255, 0, 0, 0.3);
    color: var(--white);
}

.dark-mode .playlist-link:hover {
    background: rgba(255, 0, 0, 0.25);
}

.dark-mode .view-all-btn {
    background: rgba(255, 107, 0, 0.15);
    border: 2px solid var(--secondary-color);
    color: var(--white);
}

.dark-mode .view-all-btn:hover {
    background: var(--gradient-secondary);
    color: var(--white);
}

/* Carrossel no modo escuro */
.dark-mode .carousel-container {
    box-shadow: var(--shadow);
}

/* Loading skeleton no modo escuro */
.dark-mode .video-skeleton {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.dark-mode .skeleton-thumbnail {
    background: linear-gradient(90deg, rgba(255,255,255,0.05) 25%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.05) 75%);
}

.dark-mode .skeleton-line {
    background: linear-gradient(90deg, rgba(255,255,255,0.05) 25%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.05) 75%);
}

/* Footer no modo escuro - FUNDO ESCURO */
.dark-mode footer {
    background: var(--gradient-dark) !important;
}

.dark-mode .footer-top {
    background: linear-gradient(135deg, #121212, #0A0A0A);
}

.dark-mode .footer-bottom {
    background: linear-gradient(135deg, #0A0A0A, #050505);
}

.dark-mode .footer-title {
    color: var(--secondary-color);
}

.dark-mode .footer-description {
    color: rgba(255, 255, 255, 0.8);
}

.dark-mode .footer-links a {
    color: rgba(255, 255, 255, 0.7);
}

.dark-mode .footer-links a:hover {
    color: var(--secondary-color);
}

.dark-mode .footer-bottom {
    color: rgba(255, 255, 255, 0.6);
}

/* Social links no modo escuro */
.dark-mode .social-link {
    background: rgba(255, 255, 255, 0.1);
}

.dark-mode .social-link:hover {
    background: var(--secondary-color);
}

/* Back to top no modo escuro */
.dark-mode .back-to-top {
    background: var(--gradient-secondary);
    box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
}

/* Modal de programação no modo escuro - FUNDO ESCURO */
.dark-mode .schedule-modal {
    background: linear-gradient(145deg, #0A0A0A, #121212) !important;
}

.dark-mode .schedule-header {
    background: linear-gradient(90deg, rgba(255, 107, 0, 0.15), rgba(255, 69, 0, 0.1)) !important;
}

.dark-mode .schedule-item {
    background: rgba(255, 255, 255, 0.04) !important;
}

.dark-mode .schedule-item:hover {
    background: rgba(255, 107, 0, 0.1) !important;
}

.dark-mode .program-details h3 {
    color: var(--white) !important;
}

.dark-mode .program-description {
    color: rgba(255, 255, 255, 0.75) !important;
}

/* Hover de programação no modo escuro - FUNDO ESCURO */
.dark-mode .programacao-hover-container {
    background: #1A1A1A !important;
}

.dark-mode .hover-category-item {
    background: rgba(255, 255, 255, 0.05) !important;
}

.dark-mode .hover-category-item:hover {
    background: rgba(255, 107, 0, 0.1) !important;
}

.dark-mode .hover-program-item {
    background: rgba(255, 255, 255, 0.03) !important;
}

.dark-mode .hover-program-item:hover {
    background: rgba(255, 255, 255, 0.08) !important;
}

/* Hero section no modo escuro */
.dark-mode .hero-section {
    background: transparent;
}

/* Container geral no modo escuro */
.dark-mode .container {
    background: transparent;
}

/* Live badge no modo escuro */
.dark-mode .live-badge {
    background: rgba(255, 69, 0, 0.15);
    border: 2px solid rgba(255, 69, 0, 0.5);
}

.dark-mode .live-badge:hover {
    background: rgba(255, 69, 0, 0.25);
    border-color: #FF4500;
}

/* Preloader no modo escuro */
.dark-mode .preloader {
    background: var(--gradient-primary);
}

/* YouTube modal no modo escuro */
.dark-mode .youtube-modal {
    background: rgba(0, 0, 0, 0.98);
}

.dark-mode .modal-content {
    background: var(--gradient-dark);
}

/* Botão "Assista Agora" no modo escuro */
.dark-mode .assista-btn {
    background: linear-gradient(135deg, #FF0000, #921515ff);
}

.dark-mode .assista-btn:hover {
    background: linear-gradient(135deg, #FF0000, #FF4500);
}

/* Transição suave para todas as mudanças */
.dark-mode,
.dark-mode *:not(.video-card):not(.video-info h3):not(.video-meta) {
    transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}

/* Exceção: texto das cards deve manter cor preta sem transição de cor */
.dark-mode .video-info h3,
.dark-mode .video-meta {
    transition: none !important;
}

.dark-mode .video-card:hover .video-info h3 {
    color: var(--secondary-color);
}

.dark-mode .video-meta {
    color: var(--gray-light);
}

.dark-mode .video-meta i {
    color: var(--secondary-color);
}

/* Seções no modo escuro */
.dark-mode .videos-section {
    background: var(--light-color);
}

.dark-mode .section-header h2 {
    color: var(--white);
}

.dark-mode .section-header h2 i {
    color: var(--secondary-color);
}

/* Links e botões no modo escuro */
.dark-mode .playlist-link {
    background: rgba(255, 0, 0, 0.15);
    border: 1px solid rgba(255, 0, 0, 0.3);
    color: var(--white);
}

.dark-mode .playlist-link:hover {
    background: rgba(255, 0, 0, 0.25);
}

.dark-mode .view-all-btn {
    background: rgba(255, 107, 0, 0.15);
    border: 2px solid var(--secondary-color);
    color: var(--white);
}

.dark-mode .view-all-btn:hover {
    background: var(--gradient-secondary);
    color: var(--white);
}

/* Carrossel no modo escuro */
.dark-mode .carousel-container {
    box-shadow: var(--shadow);
}

/* Loading skeleton no modo escuro */
.dark-mode .video-skeleton {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.dark-mode .skeleton-thumbnail {
    background: linear-gradient(90deg, rgba(255,255,255,0.05) 25%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.05) 75%);
}

.dark-mode .skeleton-line {
    background: linear-gradient(90deg, rgba(255,255,255,0.05) 25%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.05) 75%);
}

/* Footer no modo escuro */
.dark-mode footer {
    background: var(--gradient-dark);
}

.dark-mode .footer-title {
    color: var(--secondary-color);
}

.dark-mode .footer-description {
    color: rgba(255, 255, 255, 0.8);
}

.dark-mode .footer-links a {
    color: rgba(255, 255, 255, 0.7);
}

.dark-mode .footer-links a:hover {
    color: var(--secondary-color);
}

.dark-mode .footer-bottom {
    color: rgba(255, 255, 255, 0.6);
}

/* Social links no modo escuro */
.dark-mode .social-link {
    background: rgba(255, 255, 255, 0.1);
}

.dark-mode .social-link:hover {
    background: var(--secondary-color);
}

/* Back to top no modo escuro */
.dark-mode .back-to-top {
    background: var(--gradient-secondary);
    box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
}

/* Modal de programação no modo escuro */
.dark-mode .schedule-modal {
    background: linear-gradient(145deg, #0A0A0A, #121212);
}

.dark-mode .schedule-header {
    background: linear-gradient(90deg, rgba(255, 107, 0, 0.15), rgba(255, 69, 0, 0.1));
}

.dark-mode .schedule-item {
    background: rgba(255, 255, 255, 0.04);
}

.dark-mode .schedule-item:hover {
    background: rgba(255, 107, 0, 0.1);
}

.dark-mode .program-details h3 {
    color: var(--white);
}

.dark-mode .program-description {
    color: rgba(255, 255, 255, 0.75);
}

/* Hover de programação no modo escuro */
.dark-mode .programacao-hover-container {
    background: #1A1A1A;
}

.dark-mode .hover-category-item {
    background: rgba(255, 255, 255, 0.05);
}

.dark-mode .hover-category-item:hover {
    background: rgba(255, 107, 0, 0.1);
}

.dark-mode .hover-program-item {
    background: rgba(255, 255, 255, 0.03);
}

.dark-mode .hover-program-item:hover {
    background: rgba(255, 255, 255, 0.08);
}

/* Transição suave para todas as mudanças */
.dark-mode,
.dark-mode * {
    transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}
/* REGRA ESPECÍFICA PARA GARANTIR CARDS BRANCAS NO DARK MODE */
.dark-mode .video-card,
.dark-mode .video-info {
    background: #FFFFFF !important;
}

/* Forçar texto preto nas cards */
.dark-mode .video-info h3 {
    color: #333333 !important;
}

.dark-mode .video-meta {
    color: #666666 !important;
}

/* Hover das cards */
.dark-mode .video-card:hover .video-info h3 {
    color: #FF6B00 !important; /* Laranja no hover */
}

/* ============================================
   RESPONSIVIDADE DO BOTÃO DARK MODE
   ============================================ */
@media (max-width: 992px) {
    .nav-darkmode {
        margin-left: 10px;
    }
}

@media (max-width: 768px) {
    .nav-darkmode {
        order: 3;
        margin-left: auto;
        margin-right: 10px;
    }
    
    /* Ajustar posição do botão live para acomodar dark mode */
    .nav-live {
        margin-right: 60px;
    }
}

@media (max-width: 576px) {
    .nav-darkmode {
        margin-right: 8px;
    }
    
    .nav-live {
        margin-right: 50px;
    }
    
    .darkmode-toggle {
        width: 35px;
        height: 35px;
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .darkmode-toggle {
        width: 32px;
        height: 32px;
        font-size: 0.8rem;
    }
}

            </style>
            <!-- Adicione este código logo após o nav-live e antes do mobile-toggle -->
            <div class="nav-darkmode">
                <button class="darkmode-toggle" id="darkmodeToggle" title="Alternar Modo Escuro">
                    <i class="fas fa-moon"></i>
                    <i class="fas fa-sun"></i>
                </button>
            </div>
            <script>
                // ============================================
// SISTEMA DE DARK MODE
// ============================================

// ============================================
// SISTEMA DE DARK MODE COMPLETO
// ============================================

const DarkModeSystem = {
    // Configuração
    config: {
        storageKey: 'tvm_dark_mode',
        transitionDuration: 300
    },
    
    // Inicializar
    init() {
        console.log('🎨 Inicializando sistema Dark Mode...');
        
        // Obter botão
        this.toggleBtn = document.getElementById('darkmodeToggle');
        
        if (!this.toggleBtn) {
            console.error('❌ Botão Dark Mode não encontrado');
            return;
        }
        
        // Verificar preferência salva
        this.loadPreference();
        
        // Configurar evento
        this.setupEventListeners();
        
        console.log('✅ Sistema Dark Mode inicializado');
    },
    
    // Configurar event listeners
    setupEventListeners() {
        // Clique no botão
        this.toggleBtn.addEventListener('click', () => this.toggle());
        
        // Tecla de atalho (Ctrl+D)
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.key === 'd') {
                e.preventDefault();
                this.toggle();
            }
        });
    },
    
    // Carregar preferência salva
    loadPreference() {
        const savedMode = localStorage.getItem(this.config.storageKey);
        
        if (savedMode !== null) {
            // Usar preferência salva
            if (savedMode === 'dark') {
                this.enable();
            } else {
                this.disable();
            }
        } else {
            // Se não houver preferência salva, usar preferência do sistema
            this.detectSystemPreference();
        }
    },
    
    // Detectar preferência do sistema
    detectSystemPreference() {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        // Se não houver preferência salva, usar preferência do sistema
        if (!localStorage.getItem(this.config.storageKey)) {
            if (prefersDark) {
                this.enable();
            } else {
                this.disable();
            }
        }
        
        // Ouvir mudanças na preferência do sistema
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            // Só aplicar se o usuário não tiver uma preferência salva
            if (!localStorage.getItem(this.config.storageKey)) {
                if (e.matches) {
                    this.enable();
                } else {
                    this.disable();
                }
            }
        });
    },
    
    // Alternar modo
    toggle() {
        if (document.body.classList.contains('dark-mode')) {
            this.disable();
        } else {
            this.enable();
        }
        
        // Efeito de clique
        this.animateButton();
    },
    
    // Ativar modo escuro
    enable() {
        // Adicionar classe para transição suave
        document.body.style.transition = `all ${this.config.transitionDuration}ms ease`;
        
        // Adicionar classe dark-mode
        document.body.classList.add('dark-mode');
        
        // Salvar preferência
        localStorage.setItem(this.config.storageKey, 'dark');
        
        console.log('🌙 Modo escuro ativado');
        
        // Remover transição após aplicar
        setTimeout(() => {
            document.body.style.transition = '';
        }, this.config.transitionDuration);
    },
    
    // Desativar modo escuro
    disable() {
        // Adicionar classe para transição suave
        document.body.style.transition = `all ${this.config.transitionDuration}ms ease`;
        
        // Remover classe dark-mode
        document.body.classList.remove('dark-mode');
        
        // Salvar preferência
        localStorage.setItem(this.config.storageKey, 'light');
        
        console.log('☀️ Modo claro ativado');
        
        // Remover transição após aplicar
        setTimeout(() => {
            document.body.style.transition = '';
        }, this.config.transitionDuration);
    },
    
    // Animar botão
    animateButton() {
        const btn = this.toggleBtn;
        btn.style.transform = 'scale(0.9)';
        
        setTimeout(() => {
            btn.style.transform = 'scale(1)';
        }, 150);
    },
    
    // Verificar se está no modo escuro
    isDarkMode() {
        return document.body.classList.contains('dark-mode');
    },
    
    // Forçar modo específico (útil para debugging)
    setMode(mode) {
        if (mode === 'dark') {
            this.enable();
        } else if (mode === 'light') {
            this.disable();
        } else if (mode === 'auto') {
            localStorage.removeItem(this.config.storageKey);
            this.detectSystemPreference();
        }
    }
};

// Inicializar quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    DarkModeSystem.init();
});

// Expor para uso global
window.DarkModeSystem = DarkModeSystem;

// ============================================
// FUNÇÃO DE DEBUG PARA TESTAR O DARK MODE
// ============================================
function debugDarkMode() {
    console.log('🔍 Debug Dark Mode:');
    console.log('📱 Está no modo escuro?', DarkModeSystem.isDarkMode());
    console.log('💾 Preferência salva:', localStorage.getItem('tvm_dark_mode'));
    console.log('🌐 Preferência do sistema:', window.matchMedia('(prefers-color-scheme: dark)').matches);
    
    // Testar mudança rápida
    console.log('🔄 Testando toggle...');
    DarkModeSystem.toggle();
    
    setTimeout(() => {
        console.log('✅ Toggle completo');
        console.log('📱 Novo estado:', DarkModeSystem.isDarkMode());
    }, 350);
}

// Para testar no console, digite: debugDarkMode()
            </script>

            <style>
                /* ============================================
   MENU MOBILE - CORRIGIDO
   ============================================ */

/* Botão toggle mobile */
.mobile-toggle {
    display: none;
    background: linear-gradient(135deg, #FF4500, #FF0000);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    align-items: center;
    justify-content: center;
    z-index: 1001;
    box-shadow: 0 4px 15px rgba(255, 69, 0, 0.4);
    position: relative;
}

.mobile-toggle:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(255, 69, 0, 0.6);
}

.mobile-toggle:active {
    transform: scale(0.95);
}

/* Mostrar apenas em mobile */
@media (max-width: 768px) {
    .mobile-toggle {
        display: flex !important;
    }
    
    /* Menu mobile */
    .nav-menu {
        position: fixed;
        top: 80px;
        left: -100%;
        width: 100%;
        background: #003A8F !important;
        backdrop-filter: blur(20px);
        flex-direction: column;
        gap: 0;
        padding: 0;
        border-top: 2px solid rgba(255, 255, 255, 0.1);
        transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 999;
        max-height: calc(100vh - 80px);
        overflow-y: auto;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    
    .nav-menu.active {
        left: 0;
    }
    
    .nav-item {
        width: 100%;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .nav-link {
        padding: 18px 20px;
        font-size: 1rem;
        justify-content: flex-start;
        background: rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
    }
    
    .nav-link:hover {
        background: rgba(255, 107, 0, 0.2);
        padding-left: 25px;
    }
    
    .nav-link i {
        font-size: 1.2rem;
        min-width: 30px;
        text-align: center;
    }
    
    .nav-text {
        font-weight: 600;
    }
    
    /* Indicador de item ativo no mobile */
    .nav-item.active .nav-link {
        background: rgba(255, 107, 0, 0.2);
        border-left: 4px solid #FF6B00;
    }
    
    /* Ajustar live badge para mobile */
    .nav-live {
        position: absolute;
        top: 18px;
        right: 60px;
        margin: 0;
    }
    
    /* Quando o menu está aberto, impedir scroll no body */
    body.menu-open {
        overflow: hidden;
    }
}

/* Animações para o botão mobile */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsividade adicional */
@media (max-width: 576px) {
    .mobile-toggle {
        width: 36px;
        height: 36px;
        font-size: 1rem;
    }
    
    .nav-live {
        right: 50px;
    }
    
    .live-badge {
        padding: 4px 12px;
    }
}

@media (max-width: 480px) {
    .mobile-toggle {
        width: 34px;
        height: 34px;
        font-size: 0.9rem;
    }
    
    .nav-live {
        right: 45px;
    }
    
    .live-badge {
        padding: 3px 10px;
    }
    
    .nav-link {
        padding: 15px 20px;
        font-size: 0.95rem;
    }
}
            </style>
            <!-- Botão Mobile -->
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>
    <script>
        // ============================================
// MENU MOBILE TOGGLE - CORRIGIDO
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Obter elementos
    const mobileToggle = document.getElementById('mobileToggle');
    const navMenu = document.querySelector('.nav-menu');
    const body = document.body;
    
    if (!mobileToggle || !navMenu) {
        console.error('❌ Elementos do menu mobile não encontrados');
        return;
    }
    
    console.log('📱 Botão mobile toggle encontrado');
    
    // Configurar clique no botão mobile
    mobileToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('📱 Menu mobile clicado');
        
        // Alternar menu
        navMenu.classList.toggle('active');
        body.classList.toggle('menu-open');
        
        // Alternar ícone
        const icon = this.querySelector('i');
        if (navMenu.classList.contains('active')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
            console.log('📱 Menu aberto');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
            console.log('📱 Menu fechado');
        }
    });
    
    // Fechar menu ao clicar em um link
    navMenu.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                navMenu.classList.remove('active');
                body.classList.remove('menu-open');
                mobileToggle.querySelector('i').classList.remove('fa-times');
                mobileToggle.querySelector('i').classList.add('fa-bars');
            }
        });
    });
    
    // Fechar menu ao clicar fora
    document.addEventListener('click', function(e) {
        if (navMenu.classList.contains('active') && 
            !navMenu.contains(e.target) && 
            !mobileToggle.contains(e.target)) {
            navMenu.classList.remove('active');
            body.classList.remove('menu-open');
            mobileToggle.querySelector('i').classList.remove('fa-times');
            mobileToggle.querySelector('i').classList.add('fa-bars');
        }
    });
    
    // Fechar menu com tecla ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && navMenu.classList.contains('active')) {
            navMenu.classList.remove('active');
            body.classList.remove('menu-open');
            mobileToggle.querySelector('i').classList.remove('fa-times');
            mobileToggle.querySelector('i').classList.add('fa-bars');
        }
    });
    
    // Fechar menu ao redimensionar para desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && navMenu.classList.contains('active')) {
            navMenu.classList.remove('active');
            body.classList.remove('menu-open');
            mobileToggle.querySelector('i').classList.remove('fa-times');
            mobileToggle.querySelector('i').classList.add('fa-bars');
        }
    });
});
    </script>

    
</header>
    
    <!-- Hero Carousel -->

    <div class="youtube-modal" id="youtubeModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fab fa-youtube"></i> TVM - Televisão de Moçambique</h3>
                <button class="close-modal" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="video-container">
                <iframe id="youtubePlayer" 
                        src="" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                </iframe>
            </div>
            <div class="video-info-panel" id="videoInfo">
                <h4 id="videoTitle">Carregando título...</h4>
                <p id="videoDescription">Carregando descrição...</p>
                <div class="video-stats">
                    <span id="videoViews"><i class="fas fa-eye"></i> Carregando...</span>
                    <span id="videoDate"><i class="far fa-calendar"></i> Carregando...</span>
                    <span id="videoLikes"><i class="far fa-thumbs-up"></i> Carregando...</span>
                </div>
            </div>
        </div>
    </div>
    
 
    <!-- Hero Carousel -->
   <section class="hero-section">
        <div class="container">
            <div class="carousel-container">


             <!-- Botão Assista Agora -->
                <div class="assista-btn-container">
                    <button class="assista-btn" id="assistaAgoraBtn">
                        <i class="fas fa-play-circle"></i>
                        Veja AGORA
                    </button>
                </div>


                <!-- Overlay para escolha de canal -->
                <div class="assista-agora-overlay" id="channelSelectOverlay">
                    <div class="channel-select-modal">
                        <div class="channel-select-header">
                            <h3><i class="fas fa-tv"></i> Selecione o Canal</h3>
                            <p>Selecione qual transmissão ao vivo você deseja assistir</p>
                        </div>
                        
                        <div class="channels-grid">
                            <div class="channel-option" data-channel="national">
                                <div class="channel-icon">
                                    <i class="fas fa-satellite"></i>
                                </div>
                                <div class="channel-info">
                                    <h4>TVM</h4>
                                     
                                    <div class="channel-status">
                                        <span class="status-indicator"></span>
                                        <span>AO VIVO AGORA</span>
                                    </div>
                                </div>
                                <i class="fas fa-check" style="color: #FF6B00; opacity: 0;"></i>
                            </div>
                            
                            <div class="channel-option" data-channel="international">
                                <div class="channel-icon international">
                                    <i class="fas fa-globe-americas"></i>
                                </div>
                                <div class="channel-info">
                                    <h4>TVM Internacional</h4>
                                     
                                    <div class="channel-status">
                                        <span class="status-indicator"></span>
                                        <span>AO VIVO AGORA</span>
                                    </div>
                                </div>
                                <i class="fas fa-check" style="color: #FF6B00; opacity: 0;"></i>
                            </div>
                        </div>
                        
                        <div class="channel-actions">
                            <button class="btn-cancel" id="cancelChannelSelect">
                                <i class="fas fa-times"></i>
                                Cancelar
                            </button>
                            <button class="btn-watch" id="confirmChannel" disabled>
                                <i class="fas fa-play"></i>
                                Assistir Canal
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Player que aparece sobre o carrossel -->
                <!-- Player que aparece sobre o carrossel -->
<div class="carousel-player" id="carouselPlayer">
    <div class="carousel-player-header">
        <h4><i class="fas fa-broadcast-tower"></i> <span id="currentChannelName">TVM</span></h4>
        <button class="close-player" id="closePlayer">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <video id="carouselVideoPlayer" autoplay playsinline muted preload="auto" style="width: 100%; height: 100%; object-fit: cover;"></video>
    
    <!-- ADICIONE ESTES CONTROLES -->
    <div class="player-controls-overlay" style="
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
        z-index: 11;
        background: rgba(0,0,0,0.7);
        padding: 10px 20px;
        border-radius: 25px;
        backdrop-filter: blur(10px);
    ">
        <button id="playPauseBtn" style="
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 5px 10px;
        ">
            <i class="fas fa-pause"></i>
        </button>
        
        <button id="muteBtn" style="
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 5px 10px;
        ">
            <i class="fas fa-volume-up"></i>
        </button>
        
        <button id="fullscreenBtn" style="
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 5px 10px;
        ">
            <i class="fas fa-expand"></i>
        </button>
    </div>
</div>

                <div class="carousel" id="carousel">
                    <!-- Slide 1: Telejornal -->
                    <div class="carousel-slide" style="background-image: url('assets/images/carousel/img/telejornal_b.jpg');">
                        
                    </div>
                    
                    <!-- Slide 2: Bom dia Moçambique -->
                    <div class="carousel-slide" style="background-image: url('assets/images/carousel/img/bomdia.jpg');">
                      
                    </div>
                    
                    <!-- Slide 3: Jornal da Tarde -->
                    <div class="carousel-slide" style="background-image: url('assets/images/carousel/img/jornal_tarde.jpg');">
                        
                    </div>
                    
                    <!-- Slide 4: Primeira Página -->
                    <div class="carousel-slide" style="background-image: url('assets/images/carousel/img/primeira_pagina.jpg');">
                         
                    </div>
                    
               
                          <!-- Slide 5: Adrenalina Total -->
                    <div class="carousel-slide" style="background-image: url('assets/images/carousel/adrenalina_total.jpg');">
                         
                    </div>
                    
                    <!-- Slide 6: Análise Global -->
                    <div class="carousel-slide" style="background-image: url('assets/images/carousel/analise_blobal.jpg');">
                         
                    </div>
                
                </div>
                
                <div class="carousel-nav">
                    <button class="carousel-btn" id="prevBtn">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="carousel-btn" id="nextBtn">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                
                <div class="carousel-indicators">
                    <!-- Os indicadores serão gerados dinamicamente pelo JavaScript -->
                </div>
            </div>
        </div>
    </section>
 



<!-- Adicione antes do fechamento do body -->
<!--<div class="ad-sidebar" id="adSidebar">
    <div class="ad-header">
        <i class="fas fa-ad"></i>
        <span>Patrocínios</span>
        <button class="ad-toggle" id="toggleAds">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>
    
    <div class="ad-container">
         Anúncios serão carregados dinamicamente 
        <div class="ad-placeholder" data-ad-type="sidebar" data-ad-size="300x600">
            O gestor gerencia via painel 
        </div>
        
        <div class="ad-disclaimer">
            <small>Anúncios ajudam a manter a TVM gratuita</small>
        </div>
    </div>
</div>-->



<style>/* ============================================
   SISTEMA DE PUBLICIDADE ELEGANTE
   ============================================ */

/* Spots de publicidade nativos */
.advertising-system {
    margin: 20px auto;
    max-width: 1100px;
}

.ad-spot {
    background: linear-gradient(135deg, rgba(255,107,0,0.1), rgba(0,58,143,0.1));
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 20px;
    border: 1px solid rgba(255,107,0,0.2);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

.ad-spot:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    border-color: #FF6B00;
}

.ad-content {
    display: flex;
    align-items: center;
    padding: 15px;
    gap: 20px;
}

.ad-banner {
    width: 120px;
    height: 90px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
}

.ad-info {
    flex: 1;
}

.ad-badge {
    background: linear-gradient(135deg, #FF6B00, #FF4500);
    color: white;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    display: inline-block;
    margin-bottom: 8px;
}

.ad-info h4 {
    color: white;
    margin-bottom: 5px;
    font-size: 1rem;
}

.ad-info p {
    color: rgba(255,255,255,0.7);
    font-size: 0.85rem;
    margin: 0;
}

.ad-close {
    background: rgba(255,255,255,0.1);
    border: none;
    color: rgba(255,255,255,0.6);
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
    flex-shrink: 0;
}

.ad-close:hover {
    background: rgba(255,107,0,0.3);
    color: white;
}

/* Barra lateral de anúncios */
.ad-sidebar {
    position: fixed;
    top: 80px;
    right: 0;
    width: 300px;
    height: calc(100vh - 80px);
    background: rgba(0,58,143,0.95);
    backdrop-filter: blur(20px);
    z-index: 999;
    border-left: 1px solid rgba(255,107,0,0.3);
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: -5px 0 30px rgba(0,0,0,0.3);
}

.ad-sidebar.collapsed {
    transform: translateX(280px);
}

.ad-header {
    padding: 15px 20px;
    background: rgba(0,0,0,0.2);
    border-bottom: 1px solid rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
}

.ad-header i {
    color: #FF6B00;
}

.ad-toggle {
    margin-left: auto;
    background: none;
    border: none;
    color: rgba(255,255,255,0.7);
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.ad-toggle:hover {
    background: rgba(255,255,255,0.1);
    color: white;
}

.ad-container {
    padding: 20px;
    height: calc(100% - 60px);
    overflow-y: auto;
}

.ad-placeholder {
    background: rgba(255,255,255,0.05);
    border: 2px dashed rgba(255,107,0,0.3);
    border-radius: 10px;
    min-height: 600px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: rgba(255,255,255,0.5);
    transition: all 0.3s;
}

.ad-placeholder:hover {
    border-color: #FF6B00;
    background: rgba(255,107,0,0.05);
}

.ad-disclaimer {
    margin-top: 20px;
    text-align: center;
    color: rgba(255,255,255,0.4);
    font-size: 0.75rem;
    padding: 10px;
    border-top: 1px solid rgba(255,255,255,0.1);
}

/* Anúncios entre seções */
.ad-between-sections {
    margin: 30px auto;
    max-width: 728px;
    background: rgba(255,255,255,0.05);
    border-radius: 10px;
    overflow: hidden;
    position: relative;
}

.ad-label {
    position: absolute;
    top: 10px;
    left: 10px;
    background: rgba(0,0,0,0.7);
    color: white;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 0.7rem;
    z-index: 2;
}

/* Anúncios nos cards de vídeo (sutil) */
.video-card.with-ad {
    position: relative;
}

.video-card.with-ad::before {
    content: 'PATROCINADO';
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(255,107,0,0.9);
    color: white;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.65rem;
    font-weight: 700;
    z-index: 2;
}

/* Responsividade */
@media (max-width: 1200px) {
    .ad-sidebar {
        width: 280px;
    }
}

@media (max-width: 992px) {
    .ad-sidebar {
        display: none; /* Esconder em tablets */
    }
    
    .ad-between-sections {
        max-width: 90%;
    }
}

@media (max-width: 768px) {
    .ad-content {
        flex-direction: column;
        text-align: center;
        padding: 20px;
    }
    
    .ad-banner {
        width: 100%;
        height: 150px;
    }
    
    .ad-spot {
        margin: 15px;
    }
}
</style>

<script>// Sistema de gerenciamento de anúncios
const AdManagementSystem = {
    ads: [],
    adminPanelVisible: false,
    
    init() {
        // Carregar anúncios do localStorage ou API
        this.loadAds();
        
        // Configurar painel admin (apenas para gestor)
        this.setupAdminPanel();
        
        // Renderizar anúncios
        this.renderAds();
    },
    
    loadAds() {
        // Tentar carregar do localStorage
        const savedAds = localStorage.getItem('tvm_ads');
        if (savedAds) {
            this.ads = JSON.parse(savedAds);
            this.filterExpiredAds();
        }
        
        // Alternativa: carregar de uma API/JSON
        /*
        fetch('api/ads.json')
            .then(response => response.json())
            .then(data => {
                this.ads = data;
                this.saveAds();
                this.renderAds();
            });
        */
    },
    
    filterExpiredAds() {
        const now = Date.now();
        this.ads = this.ads.filter(ad => {
            return ad.expiresAt > now;
        });
        this.saveAds();
    },
    
    saveAds() {
        localStorage.setItem('tvm_ads', JSON.stringify(this.ads));
    },
    
    addAd(adData) {
        const newAd = {
            id: Date.now(),
            title: adData.title,
            image: adData.image, // Base64 ou URL
            url: adData.url,
            position: adData.position,
            createdAt: Date.now(),
            expiresAt: Date.now() + (adData.duration * 24 * 60 * 60 * 1000),
            impressions: 0,
            clicks: 0
        };
        
        this.ads.push(newAd);
        this.saveAds();
        this.renderAds();
        this.hideAdminPanel();
    },
    
    renderAds() {
        // Renderizar anúncios no hero
        this.renderHeroAds();
        
        // Renderizar anúncios na sidebar
        this.renderSidebarAds();
        
        // Renderizar anúncios entre seções
        this.renderBetweenSectionAds();
    },
    
    renderHeroAds() {
        const heroAds = this.ads.filter(ad => ad.position === 'hero');
        const adContainer = document.querySelector('.advertising-system');
        
        if (adContainer && heroAds.length > 0) {
            adContainer.innerHTML = heroAds.map(ad => `
                <div class="ad-spot premium" data-ad-id="${ad.id}">
                    <div class="ad-content">
                        <img src="${ad.image}" alt="${ad.title}" class="ad-banner">
                        <div class="ad-info">
                            <span class="ad-badge">PATROCINADOR</span>
                            <h4>${ad.title}</h4>
                            <p>Apoie quem apoia a TVM</p>
                        </div>
                        <button class="ad-close" onclick="AdManagementSystem.closeAd(${ad.id})">&times;</button>
                    </div>
                </div>
            `).join('');
        }
    },
    
    closeAd(adId) {
        this.ads = this.ads.filter(ad => ad.id !== adId);
        this.saveAds();
        this.renderAds();
    },
    
    setupAdminPanel() {
        // Botão secreto para gestor (Ctrl+Alt+A)
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.altKey && e.key === 'a') {
                this.toggleAdminPanel();
            }
        });
        
        // Configurar botões do painel
        const saveBtn = document.getElementById('saveAd');
        const cancelBtn = document.getElementById('cancelAd');
        
        if (saveBtn) {
            saveBtn.addEventListener('click', () => this.saveNewAd());
        }
        
        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => this.hideAdminPanel());
        }
    },
    
    toggleAdminPanel() {
        const panel = document.getElementById('adminAdPanel');
        this.adminPanelVisible = !this.adminPanelVisible;
        panel.style.display = this.adminPanelVisible ? 'block' : 'none';
    },
    
    hideAdminPanel() {
        const panel = document.getElementById('adminAdPanel');
        panel.style.display = 'none';
        this.adminPanelVisible = false;
    },
    
    saveNewAd() {
        const title = document.getElementById('adTitle').value;
        const imageInput = document.getElementById('adImage');
        const url = document.getElementById('adUrl').value;
        const position = document.getElementById('adPosition').value;
        const duration = parseInt(document.getElementById('adDuration').value);
        
        if (!title || !url) {
            alert('Preencha título e URL');
            return;
        }
        
        // Processar imagem
        if (imageInput.files && imageInput.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                this.addAd({
                    title,
                    image: e.target.result,
                    url,
                    position,
                    duration
                });
            };
            reader.readAsDataURL(imageInput.files[0]);
        } else {
            this.addAd({
                title,
                image: 'assets/images/ad-placeholder.jpg',
                url,
                position,
                duration
            });
        }
    }
};

// Inicializar quando DOM carregar
document.addEventListener('DOMContentLoaded', () => {
    AdManagementSystem.init();
    
    // Sidebar toggle
    const toggleBtn = document.getElementById('toggleAds');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            const sidebar = document.getElementById('adSidebar');
            sidebar.classList.toggle('collapsed');
            
            const icon = toggleBtn.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.classList.remove('fa-chevron-left');
                icon.classList.add('fa-chevron-right');
            } else {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-chevron-left');
            }
        });
    }
});
// Sistema de Anúncios Atualizado para usar API
const AdSystem = {
    async loadAds() {
        try {
            const response = await fetch('api/get_ads.php');
            const data = await response.json();
            
            if (data.success) {
                this.renderAds(data.ads);
            } else {
                console.error('Erro ao carregar anúncios:', data.message);
                this.loadFallbackAds();
            }
        } catch (error) {
            console.error('Erro de conexão:', error);
            this.loadFallbackAds();
        }
    },
    
    renderAds(ads) {
        // Renderizar anúncios no hero
        this.renderHeroAds(ads.filter(ad => ad.position === 'hero'));
        
        // Renderizar na sidebar
        this.renderSidebarAds(ads.filter(ad => ad.position === 'sidebar'));
        
        // Renderizar entre seções
        this.renderBetweenAds(ads.filter(ad => ad.position === 'between-news'));
    },
    
    renderHeroAds(ads) {
        const container = document.querySelector('.advertising-system');
        if (!container || ads.length === 0) return;
        
        container.innerHTML = ads.map(ad => `
            <div class="ad-spot" data-ad-id="${ad.id}">
                <div class="ad-content">
                    <img src="${ad.image}" alt="${ad.title}" class="ad-banner">
                    <div class="ad-info">
                        <span class="ad-badge">PATROCINADOR</span>
                        <h4>${ad.title}</h4>
                        <p>${ad.description || 'Apoie quem apoia a TVM'}</p>
                    </div>
                    <a href="${ad.url}" target="_blank" class="ad-link" onclick="AdSystem.trackClick(${ad.id})">
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                </div>
            </div>
        `).join('');
    },
    
    async trackClick(adId) {
        try {
            await fetch(`api/track_click.php?id=${adId}`);
        } catch (error) {
            console.error('Erro ao rastrear clique:', error);
        }
    },
    
    loadFallbackAds() {
        // Anúncios padrão se a API falhar
        const defaultAds = [
            {
                id: 1,
                title: "TVM - Sua Televisão",
                image: "assets/images/default-ad.jpg",
                url: "#",
                position: "hero",
                description: "Conteúdo de qualidade para todos"
            }
        ];
        this.renderAds(defaultAds);
    }
};

// Inicializar quando a página carregar
document.addEventListener('DOMContentLoaded', () => {
    AdSystem.loadAds();
});
</script>
<!-- ============================================ -->
<!-- SEÇÃO DE NOTÍCIAS - DESIGN APERFEIÇOADO -->
<!-- ============================================ -->
<?php
// Função para carregar notícias do JSON
function carregarNoticiasSite() {
    $jsonFile = 'db/noticias.json';
    
    if (!file_exists($jsonFile)) {
        return [];
    }
    
    $conteudo = file_get_contents($jsonFile);
    $noticias = json_decode($conteudo, true);
    
    if (!$noticias || !is_array($noticias)) {
        return [];
    }
    
    // Filtrar apenas ativas
    $ativas = array_filter($noticias, function($n) {
        return isset($n['status']) ? $n['status'] === 'ativo' : true;
    });
    
    // Ordenar por data (mais recentes primeiro)
    usort($ativas, function($a, $b) {
        return strtotime($b['data']) - strtotime($a['data']);
    });
    
    // Limitar a 4
    return array_slice($ativas, 0, 4);
}

// Carregar notícias
$noticias = carregarNoticiasSite();
$totalNoticias = count($noticias);

// Função para calcular tempo decorrido
function tempoDecorrido($dataString) {
    $data = strtotime($dataString);
    $agora = time();
    $diferenca = $agora - $data;
    
    if ($diferenca < 60) {
        return 'Agora mesmo';
    } elseif ($diferenca < 3600) {
        $minutos = floor($diferenca / 60);
        return "$minutos min atrás";
    } elseif ($diferenca < 86400) {
        $horas = floor($diferenca / 3600);
        return "$horas h atrás";
    } elseif ($diferenca < 604800) {
        $dias = floor($diferenca / 86400);
        return "$dias dias atrás";
    } else {
        return date('d/m/Y', $data);
    }
}

// Função para corrigir caminho da imagem
function corrigirImagem($caminho) {
    if (empty($caminho)) {
        return 'assets/images/placeholder.jpg';
    }
    
    // Remover barras invertidas
    $caminho = str_replace('\\/', '/', $caminho);
    
    return $caminho;
}
?>

<style>
/* ============================================
   ESTILOS DAS NOTÍCIAS - ALINHADO COM O SITE
   ============================================ */

/* CONTAINER PRINCIPAL - MESMO ESPAÇAMENTO DO CARROSSEL */
.noticias-section {
    padding: 40px 0 60px 0;
    background: var(--light-color);
    position: relative;
}

/* TÍTULO ALINHADO COM OUTRAS SEÇÕES */
.section-title-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 25px;
    padding: 0 10px;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0;
}

.section-title i {
    color: #FF6B00;
    font-size: 1.8rem;
}

.section-title h2 {
    font-size: 1.8rem;
    color: var(--white);
    margin: 0;
    position: relative;
    display: inline-block;
}

.section-title h2::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 50px;
    height: 3px;
    background: linear-gradient(90deg, #FF6B00, #FF0000);
    border-radius: 2px;
}

.badge-count {
    background: rgba(255, 107, 0, 0.2);
    color: #FF6B00;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
    margin-left: 15px;
    border: 1px solid rgba(255, 107, 0, 0.3);
}

/* GRID ALINHADA COM OS VÍDEOS */
.noticias-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    padding: 0 5px;
}

/* CARD IDÊNTICO AOS CARDS DE VÍDEO */
.noticia-card {
    background: var(--card-bg);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid var(--card-border);
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
}

.noticia-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    border-color: #FF6B00;
}

/* LINHA COLORIDA NO TOPO (IGUAL AOS VÍDEOS) */
.noticia-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(
        90deg,
        #FF6B00 0%,
        #FF0000 50%,
        #FF6B00 100%
    );
    z-index: 1;
}

/* IMAGEM - PROPORÇÕES IGUAIS AOS VÍDEOS */
.noticia-imagem {
    height: 160px;
    width: 100%;
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
}

.noticia-card:hover .noticia-imagem::after {
    opacity: 1;
}

.noticia-imagem::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(255, 107, 0, 0.2), rgba(255, 107, 0, 0.4));
    opacity: 0;
    transition: opacity 0.4s ease;
}

/* BADGE DA FONTE */
.fonte-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(255, 255, 255, 0.95);
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.7rem;
    display: flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(10px);
    z-index: 2;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* BADGE DE DESTAQUE */
.destaque-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: linear-gradient(135deg, #FF6B00, #FF0000);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.7rem;
    box-shadow: 0 4px 12px rgba(255, 107, 0, 0.4);
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* CONTEÚDO DA NOTÍCIA */
.noticia-conteudo {
    padding: 18px;
    flex: 1;
    display: flex;
    flex-direction: column;
    background: transparent;
}

.noticia-titulo {
    font-size: 1.05rem;
    font-weight: 700;
    color: #333333;
    margin-bottom: 10px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 44px;
}

.noticia-card:hover .noticia-titulo {
    color: #FF6B00;
}

.noticia-descricao {
    color: #666666;
    line-height: 1.5;
    font-size: 0.9rem;
    margin-bottom: 15px;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* METADADOS - IGUAL AOS VÍDEOS */
.noticia-metadata {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #888888;
    font-size: 0.8rem;
    font-weight: 500;
    padding-top: 12px;
    border-top: 1px solid rgba(0, 0, 0, 0.08);
    margin-top: auto;
}

.noticia-tempo {
    display: flex;
    align-items: center;
    gap: 6px;
}

.noticia-tempo i {
    color: #FF6B00;
    font-size: 0.9rem;
}

/* LINK DA FONTE (DISCRETO) */
.fonte-link {
    color: #0066CC;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s;
    padding: 6px 12px;
    border-radius: 6px;
    background: rgba(0, 102, 204, 0.08);
}

.fonte-link:hover {
    color: #FF6B00;
    background: rgba(255, 107, 0, 0.1);
    transform: translateX(3px);
}

/* CORES ESPECÍFICAS PARA FONTES */
.fonte-linkedin { color: #0077B5; border-left: 3px solid #0077B5; }
.fonte-facebook { color: #1877F2; border-left: 3px solid #1877F2; }
.fonte-instagram { 
    color: #E1306C; 
    border-left: 3px solid #E1306C;
    background: linear-gradient(45deg, #405DE6, #E1306C);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.fonte-site { color: #28a745; border-left: 3px solid #28a745; }
.fonte-outro { color: #666; border-left: 3px solid #666; }

/* ESTADO SEM NOTÍCIAS */
.sem-noticias {
    grid-column: 1 / -1;
    text-align: center;
    padding: 50px 20px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    border: 2px dashed rgba(255, 255, 255, 0.15);
}

.sem-noticias i {
    font-size: 3rem;
    color: rgba(255, 255, 255, 0.3);
    margin-bottom: 15px;
    display: block;
}

.sem-noticias h3 {
    color: var(--white);
    font-size: 1.3rem;
    margin-bottom: 10px;
    font-weight: 600;
}

.sem-noticias p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.95rem;
    line-height: 1.5;
}

/* RESPONSIVIDADE */
@media (max-width: 1200px) {
    .noticias-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 992px) {
    .noticias-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .section-title-wrapper {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
}

@media (max-width: 768px) {
    .noticias-section {
        padding: 30px 0 50px 0;
    }
    
    .noticias-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .noticia-imagem {
        height: 180px;
    }
    
    .section-title h2 {
        font-size: 1.6rem;
    }
}

@media (max-width: 480px) {
    .noticia-conteudo {
        padding: 15px;
    }
    
    .noticia-titulo {
        font-size: 1rem;
    }
    
    .noticia-metadata {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .fonte-link {
        align-self: flex-start;
    }
}
</style>

<!-- ============================================ -->
<!-- HTML - PERFEITAMENTE ALINHADO -->
<!-- ============================================ -->
<section class="noticias-section">
    <div class="container">
        <!-- Cabeçalho alinhado com outras seções -->
        <div class="section-title-wrapper">
            <div class="section-title">
                <i class="fas fa-newspaper"></i>
                <h2>Notícias de Destaque</h2>
                <?php if ($totalNoticias > 0): ?>
                <span class="badge-count"><?php echo $totalNoticias; ?></span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Grid de notícias com mesmo espaçamento dos vídeos -->
        <div class="noticias-grid">
            <?php if ($totalNoticias === 0): ?>
                <!-- Estado sem notícias -->
                <div class="sem-noticias">
                    <i class="fas fa-newspaper"></i>
                    <h3>Sem notícias no momento</h3>
                    <p>As últimas notícias da TVM aparecerão aqui</p>
                </div>
                
            <?php else: ?>
                <!-- Cards de notícias -->
                <?php foreach ($noticias as $noticia): ?>
                    <?php
                    // Preparar dados
                    $imagem = corrigirImagem($noticia['imagem'] ?? '');
                    $titulo = htmlspecialchars($noticia['titulo'] ?? 'Sem título');
                    $descricao = htmlspecialchars($noticia['descricao'] ?? '');
                    $fonte = $noticia['fonte'] ?? 'site';
                    $url = htmlspecialchars($noticia['url'] ?? '#');
                    $data = $noticia['data'] ?? date('Y-m-d H:i:s');
                    $destaque = $noticia['destaque'] ?? false;
                    $tempo = tempoDecorrido($data);
                    
                    // Configurações por fonte
                    $configFonte = [
                        'linkedin' => ['icon' => 'fab fa-linkedin', 'color' => '#0077B5', 'nome' => 'LINKEDIN'],
                        'facebook' => ['icon' => 'fab fa-facebook', 'color' => '#1877F2', 'nome' => 'FACEBOOK'],
                        'instagram' => ['icon' => 'fab fa-instagram', 'color' => '#E1306C', 'nome' => 'INSTAGRAM'],
                        'site' => ['icon' => 'fas fa-globe', 'color' => '#28a745', 'nome' => 'SITE'],
                        'outro' => ['icon' => 'fas fa-share-alt', 'color' => '#666', 'nome' => 'FONTE']
                    ];
                    
                    $fonteConfig = $configFonte[$fonte] ?? $configFonte['outro'];
                    ?>
                    
                    <div class="noticia-card">
                        <!-- Imagem -->
                        <div class="noticia-imagem" style="background-image: url('<?php echo $imagem; ?>');">
                            <!-- Badge da fonte -->
                            <div class="fonte-badge fonte-<?php echo $fonte; ?>">
                                <i class="<?php echo $fonteConfig['icon']; ?>"></i>
                                <span><?php echo $fonteConfig['nome']; ?></span>
                            </div>
                            
                            <!-- Badge de destaque -->
                            <?php if ($destaque): ?>
                            <div class="destaque-badge">
                                <i class="fas fa-star"></i>
                                <span>DESTAQUE</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Conteúdo -->
                        <div class="noticia-conteudo">
                            <h3 class="noticia-titulo">
                                <?php echo $titulo; ?>
                            </h3>
                            
                            <p class="noticia-descricao">
                                <?php echo $descricao; ?>
                            </p>
                            
                            <!-- Metadados -->
                            <div class="noticia-metadata">
                                <div class="noticia-tempo">
                                    <i class="far fa-clock"></i>
                                    <span><?php echo $tempo; ?></span>
                                </div>
                                
                                <!-- Link para fonte original (opcional e discreto) -->
                                <?php if (!empty($url) && $url !== '#'): ?>
                                <a href="<?php echo $url; ?>" target="_blank" class="fonte-link" title="Ver fonte original">
                                    <i class="fas fa-external-link-alt"></i>
                                    <span>Ver fonte</span>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Separador sutil -->
        <div style="
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            margin: 40px auto 0;
            width: 80%;
            max-width: 400px;
        "></div>
    </div>
</section>

<!-- Script para efeitos visuais -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Efeito de entrada suave
    const cards = document.querySelectorAll('.noticia-card');
    
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Efeito hover melhorado
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const titulo = this.querySelector('.noticia-titulo');
            if (titulo) {
                titulo.style.color = '#FF6B00';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            const titulo = this.querySelector('.noticia-titulo');
            if (titulo) {
                titulo.style.color = '#333333';
            }
        });
    });
    
    // Atualização automática (a cada 5 minutos)
    setTimeout(() => {
        window.location.reload();
    }, 5 * 60 * 1000);
});
</script>
    
 



    
    <!-- Bom dia Moçambique -->
    <section class="videos-section section-compact" id="bomDia">
        <div class="container">
            <div class="section-header">
                
    <h2>
        <img src="assets\images\ico\J-tarde.png" alt="Jornal da Tarde" class="section-icon-custom">
       Bom dia Moçambique
    </h2>
   
 
                <div class="section-actions">
                    <a href="https://www.youtube.com/playlist?list=PLBwORlaEFKTczVtlEJMM2mBvZ0FU7ShYZ" target="_blank" class="playlist-link" style="color: #FFFF">
                        <i class="fab fa-youtube"></i> Ver playlist completa
                    </a>
                   
                </div>
            </div>
            
            <div class="videos-carousel-container">
                <div class="videos-carousel" id="bomDiaCarousel">
                    <!-- Loading Skeleton -->
                    <div class="loading-container">
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-controls">
                   
                </div>
            </div>
        </div>
    </section>
    
    
    <!-- Jornal da Tarde -->
    <section class="videos-section section-compact" id="jornalTarde">
        <div class="container">
            <div class="section-header">
        <h2>
        <img src="assets/images/ico/jornalt.png" alt="Jornal da Tarde" class="section-icon-custom">
        Jornal da Tarde
     </h2>
 
                <div class="section-actions">
                    <a href="https://www.youtube.com/playlist?list=PLBwORlaEFKTce--cQpmDb6mgvi5GZIbEF" target="_blank" class="playlist-link" class="playlist-link" style="color: #FFFF">
                        <i class="fab fa-youtube"></i> Ver playlist completa
                    </a>
                   
                </div>
            </div>
            <style>
                /* ÍCONE PERSONALIZADO NO TÍTULO DA SEÇÃO */
        .section-icon-custom {
            width: 24px;
            height: 24px;
            margin-right: 12px;
            vertical-align: middle;
            /* Para manter as cores originais do seu ícone */
            filter: none;
            transition: all 0.3s ease;
        }

        .section-header h2 {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            font-size: 1.8rem;
            color: var(--white);
        }

        /* Efeito hover no ícone */
        .section-header h2:hover .section-icon-custom {
            transform: translateY(-2px);
            filter: drop-shadow(0 3px 8px rgba(255, 69, 0, 0.4));
        }
            </style>
            <div class="videos-carousel-container">
                <div class="videos-carousel" id="jornalTardeCarousel">
                    <!-- Loading Skeleton -->
                    <div class="loading-container">
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-controls">
                   
                </div>
            </div>
        </div>
    </section>
    
    <!-- Telejornal -->
    <section class="videos-section section-compact" id="telejornal">
        <div class="container">
            <div class="section-header">    
                <h2>
                    <img src="assets\images\ico\jbomdia.png" alt="Jornal da Tarde" class="section-icon-custom">
                   Telejornal
                </h2>
                <div class="section-actions"  style="color: #190aa5ff">
                    <a href="https://www.youtube.com/playlist?list=PLBwORlaEFKTe0g1DWtnxK7hPPxx1u5unp" target="_blank" class="playlist-link" style = "color: #FFFF">
                        <i class="fab fa-youtube"></i> Ver playlist completa
                    </a>
                   
                </div>
            </div>
            
            <div class="videos-carousel-container">
                <div class="videos-carousel" id="telejornalCarousel">
                    <!-- Loading Skeleton -->
                    <div class="loading-container">
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                        <div class="video-skeleton">
                            <div class="skeleton-thumbnail"></div>
                            <div class="skeleton-info">
                                <div class="skeleton-line"></div>
                                <div class="skeleton-line"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-controls">
                  
                </div>
            </div>
        </div>
    </section>












    
    <!-- Footer -->
    <footer>
        <div class="footer-top">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-column">
                        
                        <img src="assets/images/TVMPLAY-LG.png" alt="TVM Logo" class="footer-logo" style="color: #FF4500">
                        <p class="footer-description">A TVM é o canal de televisão público de Moçambique. Com 44 anos de existência, o seu surgimento marcou o início da actividade televisiva em Moçambique, sendo por isso o canal mais antigo do país.</p>
                        <div class="social-links">
                        <a href="https://www.youtube.com/channel/UCP96oGcCyOlgLTMD07cmv6A" target="_blank" class="social-link">
                            <img src="assets/images/ico/ytb.png" alt="YouTube"  class="custom-icon">
                        </a>
                        <a href="https://www.facebook.com/mocambique.tvm/" class="social-link">
                            <img src="assets/images/ico/faceb.png" alt="Facebook"  style="color: #ffffffff" class="custom-icon">
                        </a>
                        <a href="https://www.linkedin.com/company/televis%C3%A3o-de-mo%C3%A7ambiquetvm/" class="social-link">
                            <img src="assets/images/ico/linkdin.png" alt="LinkedIn" class="custom-icon">
                        </a>
                        
                        <a href="https://www.instagram.com/tvm.mocambique/" class="social-link">
                            <img src="assets/images/ico/isnta.png" alt="Instagram" class="custom-icon">
                        </a>
                    </div>
                    </div>
                    
                    <div class="footer-column">
                        <h3 class="footer-title">Links Rápidos</h3>
                        <ul class="footer-links">
                             
                         
                         
                            <li><a href="sobre.php"><i class="fas fa-chevron-right"></i> Sobre a TVM</a></li>
                          <!--  <li><a href="#"><i class="fas fa-chevron-right"></i> Trabalhe Conosco</a></li>-->
                        </ul>
                    </div>
                    
                    <div class="footer-column">
                        <h3 class="footer-title">Canais TVM</h3>
                        <ul class="footer-links">
                            <li><a href="tvm_online.php"><i class="fas fa-tv"></i> TVM </a></li>
                            <li><a href="tvm_internacional.php"><i class="fas fa-satellite-dish"></i> TVM Internacional</a></li>
                            <!-- <li><a href="#"><i class="fas fa-mobile-alt"></i> App TVM</a></li> -->
                        </ul>
                    </div>
                    
                    <div class="footer-column">
                        <h3 class="footer-title">Contactos</h3>
                        <ul class="footer-links">
                            <li><a href="#"><i class="fas fa-map-marker-alt"></i> Av 25 de Setembro, Nº 154, Caixa Postal 2675 - Maputo</a></li>
                            <li><a href="#"><i class="fas fa-phone"></i>Tel: +258-21-308117| Fax: +258-21-308122 | Maputo</a></li>
                            <li><a href="#"><i class="fas fa-envelope"></i>tvm@tvm.co.mz</a></li>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; 2025 Televisão de Moçambique TVM. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
    
    <!-- Back to Top Button -->
     <div class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </div>
    

  
 
 
 

 

<style>
    /* BOTÃO FLUTUANTE DE PROGRAMAÇÃO */
 

/* Para telas menores, ocultar o texto */
@media (max-width: 768px) {
    .floating-schedule-btn {
        padding: 15px;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        justify-content: center;
    }
    
    .floating-btn-text {
        display: none;
    }
    
    .floating-schedule-btn i {
        font-size: 1.4rem;
        margin: 0;
    }
}

/* Para telas muito pequenas */
@media (max-width: 480px) {
    .floating-schedule-btn {
        bottom: 20px;
        right: 20px;
        width: 55px;
        height: 55px;
    }
}
</style>


<!-- Sistema de Hover para Programação -->
<div class="programacao-hover-container" id="programacaoHoverContainer">
    <!-- Menu de Categorias -->
    <div class="hover-categories-menu">
        <div class="hover-categories-header">
            <i class="fas fa-filter" style="color: #FF6B00;"></i>
            <h3>Programação por Categoria</h3>
        </div>
        
        <div class="hover-categories-list" id="hoverCategoriesList">
            <!-- Carregando... -->
            <div class="hover-no-programs">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Carregando categorias...</p>
            </div>
        </div>
    </div>
    
    <!-- Menu de Programas -->
    <div class="hover-programs-menu" id="hoverProgramsMenu">
        <div class="hover-programs-header">
            <i class="fas fa-list" style="color: #FF6B00;"></i>
            <h3 id="hoverProgramsTitle">Selecione uma categoria</h3>
        </div>
        
        <div class="hover-programs-list" id="hoverProgramsList">
            <div class="hover-no-programs">
                <i class="fas fa-tv"></i>
                <p>Selecione uma categoria para ver os programas</p>
            </div>
        </div>
    </div>
</div>


 <style>
   /* ============================================
   SISTEMA SIMPLIFICADO DE HOVER PARA PROGRAMAÇÃO
   ============================================ */

/* Container do menu */
.programacao-hover-container {
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10000;
    display: none;
    animation: fadeInDown 0.3s ease;
    margin-top: 10px;
}

.programacao-hover-container.active {
    display: flex;
    gap: 10px;
}

/* Menu de Categorias - FUNDO AZUL */
.hover-categories-menu {
    background-color: #003A8F !important; /* AZUL PRINCIPAL */
    border-radius: 10px;
    padding: 15px;
    width: 280px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 107, 0, 0.3);
}

.hover-categories-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.hover-categories-header h3 {
    color: white;
    font-size: 1.1rem;
    margin: 0;
}

.hover-categories-list {
    display: flex;
    flex-direction: column;
    gap: 5px;
    max-height: 350px;
    overflow-y: auto;
}

/* Itens de Categoria - FUNDO AZUL */
.hover-category-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
    color: rgba(255, 255, 255, 0.9);
    background-color: rgba(0, 58, 143, 0.3); /* AZUL SEMITRANSPARENTE */
}

.hover-category-item:hover {
    background-color: rgba(0, 58, 143, 0.5) !important; /* AZUL MAIS FORTE NO HOVER */
    color: white;
    transform: translateX(3px);
}

.hover-category-item.active {
    background-color: rgba(255, 107, 0, 0.25) !important; /* LARANJA PARA ATIVO */
    color: white;
    border-left: 3px solid #FF6B00;
}

.hover-category-icon {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.hover-category-info {
    flex: 1;
}

.hover-category-name {
    font-weight: 600;
    font-size: 0.9rem;
}

.hover-category-subtitle {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.6);
    display: none; /* Ocultado para simplificar */
}

.hover-category-count {
    background-color: rgba(255, 255, 255, 0.15) !important; /* FUNDO BRANCO TRANSPARENTE */
    color: white;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 0.75rem;
    font-weight: 600;
    min-width: 25px;
    text-align: center;
}

/* Menu de Programas - FUNDO AZUL */
.hover-programs-menu {
    background-color: #003A8F !important; /* AZUL PRINCIPAL */
    border-radius: 10px;
    padding: 15px;
    width: 350px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 107, 0, 0.3);
    display: none;
}

.hover-programs-menu.active {
    display: block;
}

.hover-programs-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.hover-programs-header h3 {
    color: white;
    font-size: 1.1rem;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.hover-programs-list {
    max-height: 400px;
    overflow-y: auto;
    counter-reset: program-counter; /* Resetar contador para lista numerada */
    list-style: none;
    padding-left: 0;
    margin: 0;
}

/* ITENS DE PROGRAMA EM LISTA NUMERADA */
.hover-program-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 10px;
    margin-bottom: 6px;
    border-radius: 6px;
    background-color: rgba(0, 58, 143, 0.2) !important; /* AZUL MUITO CLARO */
    transition: all 0.2s ease;
    position: relative;
    border-left: none; /* Remover borda lateral */
}

/* NÚMERO DA LISTA */
.hover-program-item::before {
    counter-increment: program-counter;
    content: counter(program-counter) ".";
    color: #FF6B00; /* Números em laranja */
    font-weight: 700;
    font-size: 0.9rem;
    min-width: 20px;
    text-align: center;
    margin-top: 2px;
}

/* HORA DO PROGRAMA - estilo simplificado */
.hover-program-time {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.85rem;
    color: #FF6B00;
    font-weight: 600;
    margin-bottom: 4px;
}

.hover-program-time strong {
    color: #FF6B00;
    min-width: 45px;
    background: rgba(255, 107, 0, 0.1);
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 0.8rem;
}

.hover-program-time .hover-program-status {
    font-size: 0.7rem;
    padding: 1px 6px;
    border-radius: 10px;
    font-weight: 600;
    margin-left: auto;
}

/* NOME DO PROGRAMA */
.hover-program-title {
    font-size: 0.95rem;
    font-weight: 500;
    color: white;
    line-height: 1.4;
    display: flex;
    align-items: flex-start;
    flex: 1;
}

/* Container principal do programa */
.program-info-container {
    display: flex;
    flex-direction: column;
    flex: 1;
    gap: 4px;
}

/* Remover meta informação (duração, número) */
.hover-program-meta {
    display: none; /* OCULTAR informações adicionais */
}

/* Status dos programas */
.hover-program-status {
    padding: 1px 6px;
    border-radius: 10px;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-left: 8px;
}

.status-live {
    background-color: rgba(255, 0, 0, 0.2) !important;
    color: #FF0000;
    border: 1px solid rgba(255, 0, 0, 0.3);
}

.status-recorded {
    background-color: rgba(0, 255, 0, 0.15) !important;
    color: #00CC00;
    border: 1px solid rgba(0, 255, 0, 0.2);
}

.status-upcoming {
    background-color: rgba(255, 255, 0, 0.15) !important;
    color: #FFCC00;
    border: 1px solid rgba(255, 255, 0, 0.2);
}

/* Efeito hover para lista */
.hover-program-item:hover {
    background-color: rgba(0, 58, 143, 0.4) !important; /* AZUL UM POUCO MAIS FORTE */
    transform: translateX(3px);
}

/* REMOVER ícones dentro dos itens da lista */
.hover-program-item i.far.fa-clock,
.hover-program-item i[class*="fa-"]:not(.hover-program-status i) {
    display: none; /* Esconder ícones dentro dos itens */
}

/* Sem programas */
.hover-no-programs {
    text-align: center;
    padding: 30px 15px;
    color: rgba(255, 255, 255, 0.7);
    background-color: rgba(0, 58, 143, 0.3) !important; /* FUNDO AZUL CLARO */
    border-radius: 8px;
    margin: 10px 0;
}

.hover-no-programs i {
    font-size: 2rem;
    margin-bottom: 10px;
    display: block;
    color: #FF6B00;
}

/* Animações */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateX(-50%) translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
}

/* Scrollbar - CORES AZUIS */
.hover-categories-list::-webkit-scrollbar,
.hover-programs-list::-webkit-scrollbar {
    width: 5px;
}

.hover-categories-list::-webkit-scrollbar-track,
.hover-programs-list::-webkit-scrollbar-track {
    background-color: rgba(0, 58, 143, 0.3) !important;
    border-radius: 3px;
}

.hover-categories-list::-webkit-scrollbar-thumb,
.hover-programs-list::-webkit-scrollbar-thumb {
    background-color: #FF6B00 !important; /* LARANJA PARA DESTAQUE */
    border-radius: 3px;
}

.hover-categories-list::-webkit-scrollbar-thumb:hover,
.hover-programs-list::-webkit-scrollbar-thumb:hover {
    background-color: #FF4500 !important; /* LARANJA MAIS FORTE NO HOVER */
}

/* Responsividade */
@media (max-width: 992px) {
    .programacao-hover-container.active {
        flex-direction: column;
    }
    
    .hover-programs-menu {
        width: 280px;
        margin-top: 8px;
    }
    
    .hover-program-item {
        padding: 10px 8px;
    }
    
    .hover-program-time {
        font-size: 0.8rem;
    }
    
    .hover-program-title {
        font-size: 0.9rem;
    }
}

@media (max-width: 768px) {
    .programacao-hover-container {
        left: 10px;
        right: 10px;
        transform: none;
        width: auto;
        max-width: 500px;
    }
    
    .hover-categories-menu,
    .hover-programs-menu {
        width: 100%;
    }
    
    .hover-program-item {
        flex-wrap: wrap;
    }
    
    .program-info-container {
        width: 100%;
    }
}

/* ============================================
   ESTILOS ADICIONAIS PARA LISTA NUMERADA
   ============================================ */

/* Linha divisória sutil entre itens */
.hover-program-item:not(:last-child)::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 30px;
    right: 10px;
    height: 1px;
    background: rgba(255, 255, 255, 0.05);
}

/* Destaque para o programa atual (se houver) */
.hover-program-item.current {
    background-color: rgba(255, 107, 0, 0.15) !important;
    border-left: 3px solid #FF6B00;
}

.hover-program-item.current::before {
    color: #FF0000;
    font-weight: 800;
}

/* Alinhamento vertical melhorado */
.hover-program-item {
    align-items: center;
    min-height: 45px;
}

/* Espaçamento melhor para conteúdo */
.program-info-container {
    padding-right: 5px;
}

/* Status posicionado à direita */
.hover-program-time {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

/* Título em linha única com ellipsis */
.hover-program-title {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
}

/* Para telas muito pequenas */
@media (max-width: 480px) {
    .hover-program-item::before {
        font-size: 0.8rem;
        min-width: 18px;
    }
    
    .hover-program-time {
        font-size: 0.75rem;
    }
    
    .hover-program-title {
        font-size: 0.85rem;
    }
}

/* Efeito de foco para acessibilidade */
.hover-program-item:focus-within {
    outline: 2px solid #FF6B00;
    outline-offset: 2px;
}

/* Estilo para quando não há número (primeiro item não começa em 1) */
.hover-programs-list.no-counter .hover-program-item::before {
    content: "•";
    color: #FF6B00;
    font-size: 1.2rem;
}
</style>

    <script>
        // Configurações da API do YouTube SIMPLIFICADA
        const YOUTUBE_CONFIG = {
            API_KEY: 'AIzaSyCyfKryJozBmPH-RcSYfRHL7oTEjcbY7jU',
            PLAYLISTS: {
                BOM_DIA: 'PLBwORlaEFKTczVtlEJMM2mBvZ0FU7ShYZ',
                JORNAL_TARDE: 'PLBwORlaEFKTce--cQpmDb6mgvi5GZIbEF',
                TELEJORNAL: 'PLBwORlaEFKTe0g1DWtnxK7hPPxx1u5unp'
            },
            MAX_RESULTS: 4  // Apenas 4 vídeos por playlist
        };

        // Cache para melhor performance
        const videoCache = {
            bomDia: null,
            jornalTarde: null,
            telejornal: null,
            timestamp: null
        };

        // Preloader otimizado
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.querySelector('.preloader').classList.add('hidden');
                // Carregar vídeos após o preloader
                loadAllVideos();
            }, 300);
        });

        // Função para formatar números
        function formatNumber(num) {
            if (num >= 1000000) {
                return (num / 1000000).toFixed(1) + 'M';
            }
            if (num >= 1000) {
                return (num / 1000).toFixed(1) + 'K';
            }
            return num.toString();
        }

        // Função para formatar data
        function formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffTime = Math.abs(now - date);
            const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays === 0) return 'Hoje';
            if (diffDays === 1) return 'Ontem';
            if (diffDays < 7) return `${diffDays} dias atrás`;
            if (diffDays < 30) return `${Math.floor(diffDays / 7)} semanas atrás`;
            if (diffDays < 365) return `${Math.floor(diffDays / 30)} meses atrás`;
            return `${Math.floor(diffDays / 365)} anos atrás`;
        }

        // Função para formatar duração
        function formatDuration(duration) {
            const match = duration.match(/PT(\d+H)?(\d+M)?(\d+S)?/);
            const hours = (match[1] || '').replace('H', '');
            const minutes = (match[2] || '').replace('M', '');
            const seconds = (match[3] || '').replace('S', '');
            
            let result = '';
            if (hours) result += hours.padStart(2, '0') + ':';
            result += (hours ? minutes.padStart(2, '0') : minutes) + ':';
            result += seconds.padStart(2, '0');
            
            return result;
        }

        // Função para buscar vídeos da playlist
        async function fetchPlaylistVideos(playlistId) {
            try {
                const response = await fetch(
                    `https://www.googleapis.com/youtube/v3/playlistItems?part=snippet,contentDetails&maxResults=${YOUTUBE_CONFIG.MAX_RESULTS}&playlistId=${playlistId}&key=${YOUTUBE_CONFIG.API_KEY}`
                );
                
                if (!response.ok) throw new Error('Erro na requisição da API');
                
                const data = await response.json();
                if (!data.items) return [];
                
                // Buscar estatísticas dos vídeos
                const videoIds = data.items.map(item => item.contentDetails.videoId).join(',');
                const statsResponse = await fetch(
                    `https://www.googleapis.com/youtube/v3/videos?part=statistics,contentDetails&id=${videoIds}&key=${YOUTUBE_CONFIG.API_KEY}`
                );
                
                if (!statsResponse.ok) throw new Error('Erro ao buscar estatísticas');
                
                const statsData = await statsResponse.json();
                
                // Combinar dados
                return data.items.map((item, index) => ({
                    id: item.contentDetails.videoId,
                    title: item.snippet.title,
                    description: item.snippet.description,
                    thumbnail: item.snippet.thumbnails.high?.url || item.snippet.thumbnails.medium?.url,
                    publishedAt: item.snippet.publishedAt,
                    channelTitle: item.snippet.channelTitle,
                    viewCount: statsData.items[index]?.statistics.viewCount || '0',
                    likeCount: statsData.items[index]?.statistics.likeCount || '0',
                    duration: formatDuration(statsData.items[index]?.contentDetails.duration || 'PT0M0S')
                }));
            } catch (error) {
                console.error('Erro ao buscar vídeos:', error);
                return [];
            }
        }

        // Função para criar card de vídeo
        function createVideoCard(video) {
            return `
                <div class="video-card" data-video-id="${video.id}">
                    <div class="video-thumbnail" style="background-image: url('${video.thumbnail}');">
                        <div class="video-overlay">
                            <div class="play-btn">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <div class="video-duration">${video.duration}</div>
                    </div>
                    <div class="video-info">
                        <h3>${video.title}</h3>
                        <div class="video-meta">
                            <span><i class="far fa-calendar"></i> ${formatDate(video.publishedAt)}</span>
                            <span><i class="far fa-eye"></i> ${formatNumber(video.viewCount)}</span>
                        </div>
                    </div>
                </div>
            `;
        }

        // Função para exibir vídeos no carrossel
        function displayVideos(carouselId, videos) {
            const carousel = document.getElementById(carouselId);
            carousel.innerHTML = '';
            
            if (videos.length === 0) {
                carousel.innerHTML = `
                    <div style="width: 100%; text-align: center; padding: 30px; color: var(--gray-light);">
                        <i class="fas fa-video-slash" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
                        <h3 style="font-size: 1.2rem;">Nenhum vídeo disponível</h3>
                        <p>Tente novamente mais tarde</p>
                    </div>
                `;
                return;
            }
            
            videos.forEach(video => {
                carousel.innerHTML += createVideoCard(video);
            });
            
            // Adicionar event listeners aos novos cards
            addVideoCardListeners();
        }

        // Função para carregar todos os vídeos
        async function loadAllVideos() {
            try {
                // Verificar cache (1 hora de validade)
                const now = Date.now();
                const cacheValid = videoCache.timestamp && (now - videoCache.timestamp < 60 * 60 * 1000);
                
                if (cacheValid && videoCache.bomDia) {
                    // Usar cache
                    displayVideos('bomDiaCarousel', videoCache.bomDia);
                    displayVideos('jornalTardeCarousel', videoCache.jornalTarde);
                    displayVideos('telejornalCarousel', videoCache.telejornal);
                } else {
                    // Buscar novos dados
                    const [
                        bomDiaVideos,
                        jornalTardeVideos,
                        telejornalVideos
                    ] = await Promise.all([
                        fetchPlaylistVideos(YOUTUBE_CONFIG.PLAYLISTS.BOM_DIA),
                        fetchPlaylistVideos(YOUTUBE_CONFIG.PLAYLISTS.JORNAL_TARDE),
                        fetchPlaylistVideos(YOUTUBE_CONFIG.PLAYLISTS.TELEJORNAL)
                    ]);
                    
                    // Atualizar cache
                    videoCache.bomDia = bomDiaVideos;
                    videoCache.jornalTarde = jornalTardeVideos;
                    videoCache.telejornal = telejornalVideos;
                    videoCache.timestamp = now;
                    
                    // Exibir vídeos
                    displayVideos('bomDiaCarousel', bomDiaVideos);
                    displayVideos('jornalTardeCarousel', jornalTardeVideos);
                    displayVideos('telejornalCarousel', telejornalVideos);
                }
            } catch (error) {
                console.error('Erro ao carregar vídeos:', error);
                showErrorMessages();
            }
        }

        // Funções para carregar playlists individuais (para os botões de atualizar)
        async function loadBomDiaVideos() {
            try {
                const videos = await fetchPlaylistVideos(YOUTUBE_CONFIG.PLAYLISTS.BOM_DIA);
                videoCache.bomDia = videos;
                displayVideos('bomDiaCarousel', videos);
            } catch (error) {
                console.error('Erro ao carregar Bom dia Moçambique:', error);
            }
        }
        
        async function loadJornalTardeVideos() {
            try {
                const videos = await fetchPlaylistVideos(YOUTUBE_CONFIG.PLAYLISTS.JORNAL_TARDE);
                videoCache.jornalTarde = videos;
                displayVideos('jornalTardeCarousel', videos);
            } catch (error) {
                console.error('Erro ao carregar Jornal da Tarde:', error);
            }
        }
        
        async function loadTelejornalVideos() {
            try {
                const videos = await fetchPlaylistVideos(YOUTUBE_CONFIG.PLAYLISTS.TELEJORNAL);
                videoCache.telejornal = videos;
                displayVideos('telejornalCarousel', videos);
            } catch (error) {
                console.error('Erro ao carregar Telejornal:', error);
            }
        }

        // Função para mostrar mensagens de erro
        function showErrorMessages() {
            const errorHtml = `
                <div style="width: 100%; text-align: center; padding: 30px; color: var(--accent-color);">
                    <i class="fas fa-exclamation-triangle" style="font-size: 2.5rem; margin-bottom: 15px;"></i>
                    <h3 style="font-size: 1.2rem;">Erro ao carregar vídeos</h3>
                    <p>Por favor, verifique sua conexão com a internet</p>
                    <button class="watch-btn" onclick="loadAllVideos()" style="margin-top: 15px; padding: 10px 20px; font-size: 0.9rem;">
                        <i class="fas fa-redo"></i> Tentar Novamente
                    </button>
                </div>
            `;
            
            ['bomDiaCarousel', 'jornalTardeCarousel', 'telejornalCarousel'].forEach(id => {
                document.getElementById(id).innerHTML = errorHtml;
            });
        }

        // Sistema de Modal do YouTube
        const youtubeModal = document.getElementById('youtubeModal');
        const closeModalBtn = document.getElementById('closeModal');
        const youtubePlayer = document.getElementById('youtubePlayer');
        const videoTitle = document.getElementById('videoTitle');
        const videoDescription = document.getElementById('videoDescription');
        const videoViews = document.getElementById('videoViews');
        const videoDate = document.getElementById('videoDate');
        const videoLikes = document.getElementById('videoLikes');

        // Função para abrir modal com vídeo
        function openYouTubeModal(videoId, videoData) {
            // Atualizar informações do vídeo
            videoTitle.textContent = videoData.title;
            videoDescription.textContent = videoData.description.length > 300 
                ? videoData.description.substring(0, 300) + '...' 
                : videoData.description;
            videoViews.innerHTML = `<i class="fas fa-eye"></i> ${formatNumber(videoData.viewCount)} visualizações`;
            videoDate.innerHTML = `<i class="far fa-calendar"></i> ${formatDate(videoData.publishedAt)}`;
            videoLikes.innerHTML = `<i class="far fa-thumbs-up"></i> ${formatNumber(videoData.likeCount)}`;
            
            // Atualizar player
            youtubePlayer.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1`;
            
            // Mostrar modal
            youtubeModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Função para fechar modal
        function closeYouTubeModal() {
            youtubeModal.classList.remove('active');
            document.body.style.overflow = 'auto';
            
            // Parar vídeo
            youtubePlayer.src = '';
        }

        // Event listeners para o modal
        closeModalBtn.addEventListener('click', closeYouTubeModal);
        
        // Fechar modal ao clicar fora
        youtubeModal.addEventListener('click', (e) => {
            if (e.target === youtubeModal) {
                closeYouTubeModal();
            }
        });
        
        // Fechar modal com ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && youtubeModal.classList.contains('active')) {
                closeYouTubeModal();
            }
        });

        // Adicionar event listeners aos cards de vídeo
        function addVideoCardListeners() {
            document.querySelectorAll('.video-card').forEach(card => {
                card.addEventListener('click', async function() {
                    const videoId = this.dataset.videoId;
                    
                    // Buscar dados do vídeo específico
                    try {
                        const response = await fetch(
                            `https://www.googleapis.com/youtube/v3/videos?part=snippet,statistics,contentDetails&id=${videoId}&key=${YOUTUBE_CONFIG.API_KEY}`
                        );
                        
                        if (!response.ok) throw new Error('Erro ao buscar dados do vídeo');
                        
                        const data = await response.json();
                        if (data.items && data.items.length > 0) {
                            const video = data.items[0];
                            const videoData = {
                                title: video.snippet.title,
                                description: video.snippet.description,
                                viewCount: video.statistics.viewCount || '0',
                                likeCount: video.statistics.likeCount || '0',
                                publishedAt: video.snippet.publishedAt
                            };
                            
                            openYouTubeModal(videoId, videoData);
                        }
                    } catch (error) {
                        console.error('Erro ao abrir vídeo:', error);
                        // Fallback: abrir com informações básicas
                        openYouTubeModal(videoId, {
                            title: 'Vídeo TVM',
                            description: 'Assistindo conteúdo da Televisão de Moçambique',
                            viewCount: '0',
                            likeCount: '0',
                            publishedAt: new Date().toISOString()
                        });
                    }
                });
            });
        }

        // Configuração dos controles dos carrosséis
        function setupCarouselControls(carouselId, prevBtnId, nextBtnId) {
            const carousel = document.getElementById(carouselId);
            const prevBtn = document.getElementById(prevBtnId);
            const nextBtn = document.getElementById(nextBtnId);
            
            if (prevBtn && nextBtn && carousel) {
                prevBtn.addEventListener('click', () => {
                    carousel.scrollBy({ left: -300, behavior: 'smooth' });
                });
                
                nextBtn.addEventListener('click', () => {
                    carousel.scrollBy({ left: 300, behavior: 'smooth' });
                });
            }
        }

        // Header Scroll Effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            const logo = document.querySelector('.logo');
            const backToTop = document.getElementById('backToTop');
            
            if (window.scrollY > 80) {
                header.classList.add('scrolled');
                logo.style.height = '55px';
            } else {
                header.classList.remove('scrolled');
                logo.style.height = '60px';
            }
            
            backToTop.classList.toggle('visible', window.scrollY > 300);
        });

        // Carousel Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('carousel');
            const slides = document.querySelectorAll('.carousel-slide');
            const indicators = document.querySelectorAll('.carousel-indicator');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            
            let currentSlide = 0;
            const totalSlides = slides.length;
            let autoSlideInterval;

            function updateCarousel() {
                carousel.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                indicators.forEach((indicator, index) => {
                    indicator.classList.toggle('active', index === currentSlide);
                });
            }
            
            function nextSlide() {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateCarousel();
            }
            
            function prevSlide() {
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                updateCarousel();
            }
            
            nextBtn.addEventListener('click', nextSlide);
            prevBtn.addEventListener('click', prevSlide);
            
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    currentSlide = index;
                    updateCarousel();
                    resetAutoSlide();
                });
            });
            
            function startAutoSlide() {
                autoSlideInterval = setInterval(nextSlide, 8000);
            }
            
            function resetAutoSlide() {
                clearInterval(autoSlideInterval);
                startAutoSlide();
            }
            
            startAutoSlide();
            
            carousel.addEventListener('mouseenter', () => clearInterval(autoSlideInterval));
            carousel.addEventListener('mouseleave', startAutoSlide);

            // Configurar controles dos carrosséis
            setupCarouselControls('bomDiaCarousel', 'prevBomDiaBtn', 'nextBomDiaBtn');
            setupCarouselControls('jornalTardeCarousel', 'prevJornalTardeBtn', 'nextJornalTardeBtn');
            setupCarouselControls('telejornalCarousel', 'prevTelejornalBtn', 'nextTelejornalBtn');

            // Mobile Menu Toggle
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const navLinks = document.querySelector('.nav-links');
            
            mobileMenuToggle.addEventListener('click', function() {
                navLinks.classList.toggle('active');
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            });

            // Fechar menu mobile
            document.querySelectorAll('.nav-links a').forEach(link => {
                link.addEventListener('click', () => {
                    navLinks.classList.remove('active');
                    mobileMenuToggle.querySelector('i').classList.remove('fa-times');
                    mobileMenuToggle.querySelector('i').classList.add('fa-bars');
                });
            });

            // Back to Top
            document.getElementById('backToTop').addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // Smooth scrolling
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') return;
                    
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Botões de assistir
            document.querySelectorAll('.watch-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const slideTitle = this.parentElement.querySelector('h2').textContent;
                    alert(`Redirecionando para: "${slideTitle}"`);
                });
            });

            // Botões de atualizar das playlists
            document.getElementById('refreshBomDia').addEventListener('click', loadBomDiaVideos);
            document.getElementById('refreshJornalTarde').addEventListener('click', loadJornalTardeVideos);
            document.getElementById('refreshTelejornal').addEventListener('click', loadTelejornalVideos);
        });

        // ============================================
 



// ============================================
// SISTEMA "ASSISTA AGORA" - MESMO CÓDIGO DAS PÁGINAS INDIVIDUAIS
// ============================================

// SOLUÇÃO SIMPLIFICADA - ESCOLHA DIRETA SEM CONFIRMAÇÃO
document.addEventListener('DOMContentLoaded', function() {
    console.log('🎬 Sistema Assista Agora carregado');
    
    const assistaBtn = document.getElementById('assistaAgoraBtn');
    
    if (!assistaBtn) {
        console.error('❌ Botão Assista Agora não encontrado');
        return;
    }
    
    // Quando clicar no botão "ASSISTA AGORA"
    assistaBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Criar overlay com as duas opções lado a lado
        createDirectChoiceOverlay();
    });
    
    function createDirectChoiceOverlay() {
        // Remover overlay anterior se existir
        const existingOverlay = document.getElementById('directChoiceOverlay');
        if (existingOverlay) existingOverlay.remove();
        
        // Criar overlay
        const overlay = document.createElement('div');
        overlay.id = 'directChoiceOverlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #082A5A;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        `;
        
        // Criar conteúdo
        overlay.innerHTML = `
            <div style="
                background: #003A8F;
                border-radius: 20px;
                padding: 40px;
                width: 90%;
                max-width: 800px;
                border: 2px solid rgba(255, 107, 0, 0.3);
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
                text-align: center;
            ">
                <h2 style="color: white; margin-bottom: 30px; font-size: 2rem;">
                    <i class="fas fa-tv" style="color: #FF6B00;"></i>
                    Escolha o Canal
                </h2>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <!-- Canal Nacional -->
                    <div class="channel-card" data-channel="national" style="
                        background: rgba(255, 255, 255, 0.05);
                        border: 2px solid rgba(255, 107, 0, 0.3);
                        border-radius: 15px;
                        padding: 30px;
                        cursor: pointer;
                        transition: all 0.3s;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        gap: 20px;
                    ">
                        <div style="
                            width: 80px;
                            height: 80px;
                            background: linear-gradient(135deg, #FF6B00, #FF1800);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 2rem;
                            color: white;
                        ">
                     <img src="assets/images/ico/tvm.png" alt="TVM Logo" 
         style="width: 100%; height: auto; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
                        </div>
                        
                        <div>
                            <h3 style="color: white; margin-bottom: 10px; font-size: 1.5rem;">
                                TVM
                            </h3>
                            <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.9rem;">
                                
                            </p>
                        </div>
                        
                        <div style="
                            background: rgba(0, 255, 0, 0.1);
                            color: #00FF00;
                            padding: 8px 15px;
                            border-radius: 20px;
                            font-size: 0.8rem;
                            font-weight: bold;
                            display: flex;
                            align-items: center;
                            gap: 8px;
                        ">
                            <div style="
                                width: 8px;
                                height: 8px;
                                background: #00FF00;
                                border-radius: 50%;
                                animation: pulse 1.5s infinite;
                            "></div>
                            AO VIVO AGORA
                        </div>
                    </div>
                    
                    <!-- Canal Internacional -->
                    <div class="channel-card" data-channel="international" style="
                        background: rgba(255, 255, 255, 0.05);
                        border: 2px solid rgba(0, 102, 204, 0.3);
                        border-radius: 15px;
                        padding: 30px;
                        cursor: pointer;
                        transition: all 0.3s;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        gap: 20px;
                    ">
                        <div style="
                            width: 80px;
                            height: 80px;
                            background: linear-gradient(135deg, #FF6B00, #FF1800);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 2rem;
                            color: white;
                        ">
                                  <img src="assets/images/ico/tvm.png" alt="TVM Logo" 
         style="width: 100%; height: auto; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));">
                        </div>
                        
                        <div>
                            <h3 style="color: white; margin-bottom: 10px; font-size: 1.5rem;">
                                TVM Internacional
                            </h3>
                            <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.9rem;">
                                
                            </p>
                        </div>
                        
                        <div style="
                            background: rgba(0, 255, 0, 0.1);
                            color: #00FF00;
                            padding: 8px 15px;
                            border-radius: 20px;
                            font-size: 0.8rem;
                            font-weight: bold;
                            display: flex;
                            align-items: center;
                            gap: 8px;
                        ">
                            <div style="
                                width: 8px;
                                height: 8px;
                                background: #00FF00;
                                border-radius: 50%;
                                animation: pulse 1.5s infinite;
                            "></div>
                            AO VIVO AGORA
                        </div>
                    </div>
                </div>
                
                <button id="closeChoice" style="
                    background: rgba(255, 255, 255, 0.1);
                    color: rgba(255, 255, 255, 0.8);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    padding: 12px 30px;
                    border-radius: 10px;
                    font-size: 1rem;
                    cursor: pointer;
                    transition: all 0.3s;
                ">
                    <i class="fas fa-times"></i> Cancelar
                </button>
            </div>
        `;
        
        document.body.appendChild(overlay);
        
        // Adicionar animações
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.5; }
            }
            
            .channel-card:hover {
                transform: translateY(-10px);
                background: rgba(255, 255, 255, 0.1) !important;
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            }
            
            .channel-card[data-channel="national"]:hover {
                border-color: #FF6B00 !important;
                box-shadow: 0 15px 30px rgba(255, 107, 0, 0.3);
            }
            
            .channel-card[data-channel="international"]:hover {
                border-color: #0066CC !important;
                box-shadow: 0 15px 30px rgba(0, 102, 204, 0.3);
            }
        `;
        document.head.appendChild(style);
        
        // Evento para fechar ao clicar fora
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closeOverlay();
            }
        });
        
        // Botão cancelar
        overlay.querySelector('#closeChoice').addEventListener('click', function(e) {
            e.preventDefault();
            closeOverlay();
        });
        
        // Escolha dos canais
        overlay.querySelectorAll('.channel-card').forEach(card => {
            card.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const channel = this.dataset.channel;
                closeOverlay();
                startChannel(channel);
            });
        });
        
        function closeOverlay() {
            overlay.remove();
            style.remove();
        }
    }
    
    function startChannel(channel) {
        console.log('🎬 Iniciando canal:', channel);
        
        // URLs dos streams
        const streamUrls = {
            national: 'http://172.16.0.25:1935/live/Channel1_650.sdp/playlist.m3u8',
            international: 'http://172.16.0.25:1935/live/Channel2_650.sdp/playlist.m3u8'
        };
        
        // Elementos do player
        const player = document.getElementById('carouselPlayer');
        const video = document.getElementById('carouselVideoPlayer');
        
        if (!player || !video) {
            console.error('❌ Player não encontrado, redirecionando...');
            // Fallback: redirecionar para páginas individuais
            if (channel === 'national') {
                window.location.href = 'tvm_online.php';
            } else {
                window.location.href = 'tvm_internacional.php';
            }
            return;
        }
        
        // Mostrar player
        player.classList.add('active');
        
        // Atualizar nome do canal
        const channelName = document.getElementById('currentChannelName');
        if (channelName) {
            channelName.textContent = channel === 'national' ? 'TVM' : 'TVM Internacional';
        }
        
        // Configurar controles
        setupPlayerControls();
        
        // Iniciar stream
        loadStream(video, streamUrls[channel]);
    }
    
    function setupPlayerControls() {
        const video = document.getElementById('carouselVideoPlayer');
        const playPauseBtn = document.getElementById('playPauseBtn');
        const muteBtn = document.getElementById('muteBtn');
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        const closeBtn = document.getElementById('closePlayer');
        
        // Play/Pause
        if (playPauseBtn) {
            playPauseBtn.addEventListener('click', function() {
                if (!video.paused && !video.ended) {
                    video.pause();
                    this.innerHTML = '<i class="fas fa-play"></i>';
                } else {
                    video.play();
                    this.innerHTML = '<i class="fas fa-pause"></i>';
                }
            });
        }
        
        // Mute/Unmute
        if (muteBtn) {
            muteBtn.addEventListener('click', function() {
                video.muted = !video.muted;
                this.innerHTML = video.muted 
                    ? '<i class="fas fa-volume-mute"></i>' 
                    : '<i class="fas fa-volume-up"></i>';
            });
        }
        
        // Fullscreen
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', function() {
                const player = document.getElementById('carouselPlayer');
                
                if (!document.fullscreenElement) {
                    // Entrar em tela cheia
                    if (player.requestFullscreen) {
                        player.requestFullscreen();
                    } else if (player.webkitRequestFullscreen) {
                        player.webkitRequestFullscreen();
                    }
                    this.innerHTML = '<i class="fas fa-compress"></i>';
                } else {
                    // Sair da tela cheia
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    }
                    this.innerHTML = '<i class="fas fa-expand"></i>';
                }
            });
        }
        
        // Fechar player
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                const player = document.getElementById('carouselPlayer');
                const video = document.getElementById('carouselVideoPlayer');
                
                if (player) player.classList.remove('active');
                if (video) {
                    video.pause();
                    video.src = '';
                    video.load();
                }
                
                // Limpar HLS se existir
                if (window.currentHls) {
                    window.currentHls.destroy();
                    window.currentHls = null;
                }
            });
        }
    }
    
    async function loadStream(videoElement, streamUrl) {
        try {
            console.log('🎬 Carregando stream:', streamUrl);
            
            // Mostrar loading
            showLoading('Conectando ao servidor...');
            
            // Limpar fonte anterior
            videoElement.src = '';
            
            // Tentar com HLS.js primeiro
            if (!window.Hls) {
                await loadHlsLibrary();
            }
            
            // Se HLS.js está disponível e suportado
            if (window.Hls && Hls.isSupported()) {
                await playWithHls(videoElement, streamUrl);
            } 
            // Se o navegador suporta HLS nativo (Safari)
            else if (videoElement.canPlayType('application/vnd.apple.mpegurl')) {
                await playNative(videoElement, streamUrl);
            } 
            // Fallback
            else {
                throw new Error('Navegador não suporta transmissão ao vivo');
            }
            
        } catch (error) {
            console.error('❌ Erro ao carregar stream:', error);
            hideLoading();
            showError('Não foi possível carregar a transmissão. Tente novamente.');
        }
    }
    
    function loadHlsLibrary() {
        return new Promise((resolve, reject) => {
            if (window.Hls) {
                resolve();
                return;
            }
            
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/hls.js@1.1.0/dist/hls.min.js';
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }
    
    function playWithHls(videoElement, streamUrl) {
        return new Promise((resolve, reject) => {
            // Limpar HLS anterior
            if (window.currentHls) {
                window.currentHls.destroy();
            }
            
            // Criar nova instância HLS
            window.currentHls = new Hls({
                enableWorker: false,
                lowLatencyMode: true,
                debug: false
            });
            
            window.currentHls.on(Hls.Events.MANIFEST_PARSED, () => {
                console.log('✅ Stream HLS carregado');
                hideLoading();
                
                // Tentar reproduzir
                videoElement.play().then(() => {
                    console.log('✅ Vídeo reproduzindo');
                    videoElement.controls = true;
                    resolve();
                }).catch(err => {
                    console.log('⚠️ Auto-play falhou, mostrando controles:', err);
                    videoElement.controls = true;
                    showPlayPrompt();
                    resolve();
                });
            });
            
            window.currentHls.on(Hls.Events.ERROR, (event, data) => {
                console.error('❌ Erro HLS:', data);
                if (data.fatal) {
                    reject(new Error('Erro no stream HLS'));
                }
            });
            
            // Carregar stream
            window.currentHls.loadSource(streamUrl);
            window.currentHls.attachMedia(videoElement);
        });
    }
    
    function playNative(videoElement, streamUrl) {
        return new Promise((resolve, reject) => {
            videoElement.src = streamUrl;
            videoElement.preload = 'auto';
            
            videoElement.addEventListener('loadedmetadata', () => {
                console.log('✅ Stream nativo carregado');
                hideLoading();
                
                videoElement.play().then(() => {
                    console.log('✅ Vídeo reproduzindo');
                    videoElement.controls = true;
                    resolve();
                }).catch(err => {
                    console.log('⚠️ Auto-play falhou:', err);
                    videoElement.controls = true;
                    showPlayPrompt();
                    resolve();
                });
            }, { once: true });
            
            videoElement.addEventListener('error', (e) => {
                console.error('❌ Erro no vídeo:', e);
                reject(new Error('Erro ao carregar stream'));
            }, { once: true });
        });
    }
    
    function showPlayPrompt() {
        const player = document.getElementById('carouselPlayer');
        if (!player) return;
        
        const prompt = document.createElement('div');
        prompt.innerHTML = `
            <div style="
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: rgba(0, 0, 0, 0.9);
                padding: 20px;
                border-radius: 10px;
                text-align: center;
                border: 2px solid #FF6B00;
                z-index: 100;
            ">
                <p style="color: white; margin-bottom: 15px;">Clique no botão play para iniciar</p>
                <button style="
                    background: #FF6B00;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 5px;
                    cursor: pointer;
                ">
                    <i class="fas fa-play"></i> Reproduzir
                </button>
            </div>
        `;
        
        prompt.querySelector('button').addEventListener('click', () => {
            const video = document.getElementById('carouselVideoPlayer');
            if (video) video.play();
            prompt.remove();
        });
        
        player.appendChild(prompt);
    }
    
    function showLoading(message) {
        hideLoading();
        
        const player = document.getElementById('carouselPlayer');
        if (!player) return;
        
        const loading = document.createElement('div');
        loading.id = 'streamLoading';
        loading.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 99;
        `;
        
        loading.innerHTML = `
            <div style="
                width: 50px;
                height: 50px;
                border: 3px solid rgba(255, 255, 255, 0.1);
                border-top: 3px solid #FF6B00;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin-bottom: 20px;
            "></div>
            <p style="color: white;">${message}</p>
            <style>
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
            </style>
        `;
        
        player.appendChild(loading);
    }
    
    function hideLoading() {
        const loading = document.getElementById('streamLoading');
        if (loading) loading.remove();
    }
    
    function showError(message) {
        const player = document.getElementById('carouselPlayer');
        if (!player) return;
        
        const errorDiv = document.createElement('div');
        errorDiv.id = 'streamError';
        errorDiv.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 100;
            text-align: center;
            padding: 20px;
        `;
        
        errorDiv.innerHTML = `
            <div style="font-size: 3rem; color: #FF0000; margin-bottom: 15px;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 style="color: #FF6B00; margin-bottom: 10px;">Erro na Transmissão</h3>
            <p style="color: rgba(255, 255, 255, 0.8); margin-bottom: 20px;">${message}</p>
            <div style="display: flex; gap: 10px;">
                <button onclick="retryStream()" style="
                    background: #FF6B00;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 5px;
                    cursor: pointer;
                    font-weight: bold;
                ">
                    <i class="fas fa-redo"></i> Tentar Novamente
                </button>
                <button onclick="closeStream()" style="
                    background: #333;
                    color: white;
                    border: 1px solid #666;
                    padding: 10px 20px;
                    border-radius: 5px;
                    cursor: pointer;
                    font-weight: bold;
                ">
                    <i class="fas fa-times"></i> Fechar
                </button>
            </div>
        `;
        
        player.appendChild(errorDiv);
    }
    
    // Funções globais para botões de erro
    window.retryStream = function() {
        const errorDiv = document.getElementById('streamError');
        if (errorDiv) errorDiv.remove();
        
        // Recarregar a página
        window.location.reload();
    };
    
    window.closeStream = function() {
        const player = document.getElementById('carouselPlayer');
        const errorDiv = document.getElementById('streamError');
        
        if (errorDiv) errorDiv.remove();
        if (player) player.classList.remove('active');
        
        const video = document.getElementById('carouselVideoPlayer');
        if (video) {
            video.pause();
            video.src = '';
        }
        
        if (window.currentHls) {
            window.currentHls.destroy();
            window.currentHls = null;
        }
    };
});


// ============================================
// FUNÇÕES ATUALIZADAS PARA O MODAL
// ============================================

 
    
         
    // ============================================
// SISTEMA SIMPLIFICADO DE HOVER PARA PROGRAMAÇÃO
// ============================================

// URL da API
// ============================================
// SISTEMA SIMPLIFICADO DE HOVER PARA PROGRAMAÇÃO
// ============================================

// URL da API
const SCHEDULE_API = 'api_programacao.php';

// Sistema principal
const ProgramacaoHoverSystem = {
    // Elementos do DOM
    elements: {
        programacaoLink: null,
        hoverContainer: null,
        categoriesList: null,
        programsMenu: null,
        programsList: null,
        programsTitle: null
    },
    
    // Dados
    data: null,
    
    // Controle
    isVisible: false,
    hideTimer: null,
    currentCategory: 'all',
    
    // Inicializar
    init() {
        console.log('🎬 Inicializando sistema de hover para programação...');
        
        // Obter elementos
        this.elements.programacaoLink = document.getElementById('programacaoLink');
        this.elements.hoverContainer = document.getElementById('programacaoHoverContainer');
        this.elements.categoriesList = document.getElementById('hoverCategoriesList');
        this.elements.programsMenu = document.getElementById('hoverProgramsMenu');
        this.elements.programsList = document.getElementById('hoverProgramsList');
        this.elements.programsTitle = document.getElementById('hoverProgramsTitle');
        
        if (!this.elements.programacaoLink || !this.elements.hoverContainer) {
            console.error('❌ Elementos não encontrados');
            return;
        }
        
        // Configurar eventos
        this.setupEventListeners();
        
        // Carregar dados
        this.loadData();
        
        console.log('✅ Sistema de hover inicializado');
    },
    
    // Configurar eventos
    setupEventListeners() {
        const { programacaoLink, hoverContainer } = this.elements;
        
        // Mostrar menu ao passar mouse
        programacaoLink.addEventListener('mouseenter', (e) => {
            this.showMenu();
        });
        
        programacaoLink.addEventListener('mouseleave', (e) => {
            // Só esconder se não estiver sobre o menu
            if (!hoverContainer.contains(e.relatedTarget)) {
                this.startHideTimer();
            }
        });
        
        // Manter menu visível quando sobre ele
        hoverContainer.addEventListener('mouseenter', () => {
            this.clearHideTimer();
        });
        
        hoverContainer.addEventListener('mouseleave', (e) => {
            // Só esconder se não estiver sobre o link
            if (!programacaoLink.contains(e.relatedTarget)) {
                this.startHideTimer();
            }
        });
        
        // Fechar ao clicar fora (opcional)
        document.addEventListener('click', (e) => {
            if (!programacaoLink.contains(e.target) && !hoverContainer.contains(e.target)) {
                this.hideMenu();
            }
        });
    },
    
    // Mostrar menu
    showMenu() {
        if (this.isVisible) return;
        
        this.elements.hoverContainer.classList.add('active');
        this.isVisible = true;
        this.clearHideTimer();
        
        // Se não tem dados, carregar
        if (!this.data) {
            this.loadData();
        }
    },
    
    // Esconder menu
    hideMenu() {
        this.elements.hoverContainer.classList.remove('active');
        this.elements.programsMenu.classList.remove('active');
        this.isVisible = false;
        this.clearHideTimer();
    },
    
    // Timer para esconder
    startHideTimer() {
        this.clearHideTimer();
        this.hideTimer = setTimeout(() => {
            this.hideMenu();
        }, 300);
    },
    
    clearHideTimer() {
        if (this.hideTimer) {
            clearTimeout(this.hideTimer);
            this.hideTimer = null;
        }
    },
    
    // Carregar dados da API
    async loadData() {
        try {
            this.showLoading();
            
            const response = await fetch(`${SCHEDULE_API}?t=${Date.now()}`);
            const data = await response.json();
            
            if (data.success) {
                this.data = data;
                this.renderCategories();
                this.showAllPrograms(); // Mostrar todos por padrão
            } else {
                throw new Error(data.message || 'Erro ao carregar dados');
            }
        } catch (error) {
            console.error('❌ Erro ao carregar programação:', error);
            this.showError('Erro ao carregar programação');
        }
    },
    
    // Mostrar loading
    showLoading() {
        this.elements.categoriesList.innerHTML = `
            <div class="hover-no-programs">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Carregando programação...</p>
            </div>
        `;
    },
    
    // Mostrar erro
    showError(message) {
        this.elements.categoriesList.innerHTML = `
            <div class="hover-no-programs" style="color: #FF0000;">
                <i class="fas fa-exclamation-triangle"></i>
                <p>${message}</p>
                <button onclick="ProgramacaoHoverSystem.loadData()" style="
                    margin-top: 10px;
                    background: #FF6B00;
                    color: white;
                    border: none;
                    padding: 8px 15px;
                    border-radius: 5px;
                    cursor: pointer;
                ">
                    <i class="fas fa-redo"></i> Tentar Novamente
                </button>
            </div>
        `;
    },
    
    // Renderizar categorias
    renderCategories() {
        if (!this.data?.categorias) return;
        
        let html = '';
        const categorias = this.data.categorias;
        
        // Item "Todos"
        html += `
            <div class="hover-category-item active" 
                 data-category="all"
                 onmouseenter="ProgramacaoHoverSystem.showCategoryPrograms('all')">
                <div class="hover-category-icon" style="background: rgba(255, 255, 255, 0.2);">
                    <i class="fas fa-list" style="color: white;"></i>
                </div>
                <div class="hover-category-info">
                    <div class="hover-category-name">Todos os Programas</div>
                    <div class="hover-category-subtitle">Programação completa do dia</div>
                </div>
                <div class="hover-category-count">
                    ${this.data.total_programs || 0}
                </div>
            </div>
        `;
        
        // Renderizar cada categoria
        Object.entries(categorias).forEach(([catNome, catInfo]) => {
            if (catInfo.tem_programas) {
                const color = catInfo.color || '#666666';
                const icon = catInfo.icon || 'fas fa-tv';
                
                html += `
                    <div class="hover-category-item" 
                         data-category="${catNome}"
                         onmouseenter="ProgramacaoHoverSystem.showCategoryPrograms('${catNome}')"
                         style="border-left-color: ${color};">
                        <div class="hover-category-icon" style="background: ${color}40;">
                            <i class="${icon}" style="color: ${color};"></i>
                        </div>
                        <div class="hover-category-info">
                            <div class="hover-category-name">${catNome}</div>
                            <div class="hover-category-subtitle">${catInfo.subtitle || ''}</div>
                        </div>
                        <div class="hover-category-count">
                            ${catInfo.quantidade || 0}
                        </div>
                    </div>
                `;
            }
        });
        
        this.elements.categoriesList.innerHTML = html;
    },
    
    // Mostrar programas de uma categoria
    showCategoryPrograms(category) {
        this.currentCategory = category;
        
        // Ativar item da categoria
        const items = this.elements.categoriesList.querySelectorAll('.hover-category-item');
        items.forEach(item => {
            item.classList.remove('active');
            if (item.dataset.category === category) {
                item.classList.add('active');
            }
        });
        
        // Mostrar menu de programas
        this.elements.programsMenu.classList.add('active');
        
        // Renderizar programas
        if (category === 'all') {
            this.showAllPrograms();
        } else {
            this.showSpecificCategoryPrograms(category);
        }
    },
    
    // Mostrar todos os programas
    showAllPrograms() {
        if (!this.data?.all_programs) return;
        
        const programs = this.data.all_programs;
        this.elements.programsTitle.innerHTML = `
            <i class="fas fa-list"></i>
            Todos os Programas - Hoje (${programs.length})
        `;
        
        this.renderProgramsList(programs, '#FF6B00');
    },
    
    // Mostrar programas de uma categoria específica
    showSpecificCategoryPrograms(category) {
        if (!this.data?.programas_por_categoria?.[category]) {
            this.showNoPrograms(category);
            return;
        }
        
        const programs = this.data.programas_por_categoria[category];
        const catInfo = this.data.categorias[category];
        const color = catInfo?.color || '#FF6B00';
        const icon = catInfo?.icon || 'fas fa-tv';
        
        this.elements.programsTitle.innerHTML = `
            <i class="${icon}" style="color: ${color};"></i>
            ${category} - ${programs.length} programas
        `;
        
        this.renderProgramsList(programs, color);
    },
    
    // Renderizar lista de programas SIMPLIFICADA
    // Renderizar lista de programas SIMPLIFICADA - APENAS NOME E HORA
renderProgramsList(programs, borderColor = '#FF6B00') {
    if (!programs || programs.length === 0) {
        this.showNoPrograms();
        return;
    }
    
    let html = '';
    
    programs.forEach((program, index) => {
        const statusClass = `status-${program.status}`;
        const statusText = this.getStatusText(program.status);
        
        html += `
            <div class="hover-program-item">
                <div class="program-info-container">
                    <div class="hover-program-time">
                        <strong>${program.time}</strong>
                        <span class="hover-program-status ${statusClass}">
                            ${statusText}
                        </span>
                    </div>
                    <div class="hover-program-title">
                        ${program.title}
                    </div>
                </div>
            </div>
        `;
    });
    
    this.elements.programsList.innerHTML = html;
},
    
    // Texto do status
    getStatusText(status) {
        const statusMap = {
            'live': '🔴 AO VIVO',
            'recorded': '✅ EXIBIDO',
            'upcoming': '⏰ EM BREVE'
        };
        return statusMap[status] || '⏰ EM BREVE';
    },
    
    // Mostrar "sem programas"
    showNoPrograms(category = null) {
        const message = category 
            ? `Nenhum programa encontrado na categoria "${category}" para hoje.`
            : 'Nenhum programa encontrado para hoje.';
        
        this.elements.programsList.innerHTML = `
            <div class="hover-no-programs">
                <i class="fas fa-tv"></i>
                <p>${message}</p>
            </div>
        `;
    }
};

// Inicializar quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    ProgramacaoHoverSystem.init();
});

// Expor para uso global
window.ProgramacaoHoverSystem = ProgramacaoHoverSystem;

// ============================================
// SISTEMA DE CARREGAMENTO DE PROGRAMAÇÃO (API)
// ============================================

const PROGRAMA_API = 'api_programacao.php';

async function loadData() {
    try {
        console.log('Iniciando carregamento de dados...');
        
        // Limpar dados antigos
        if (window.ProgramacaoHoverSystem?.elements?.categoriesList) {
            window.ProgramacaoHoverSystem.showLoading();
        }
        
        // Adicionar timeout para a requisição
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 segundos
        
        // Fazer requisição
        const response = await fetch(PROGRAMA_API, {
            signal: controller.signal,
            headers: {
                'Accept': 'application/json',
                'Cache-Control': 'no-cache'
            }
        });
        
        clearTimeout(timeoutId);
        
        // Verificar se a resposta está OK
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        // Verificar conteúdo da resposta
        const responseText = await response.text();
        console.log('Resposta bruta da API:', responseText.substring(0, 200)); // Log dos primeiros 200 chars
        
        // Verificar se a resposta não está vazia
        if (!responseText || responseText.trim() === '') {
            throw new Error('Resposta vazia do servidor');
        }
        
        // Tentar parsear JSON
        let data;
        try {
            data = JSON.parse(responseText);
        } catch (jsonError) {
            console.error('Erro ao parsear JSON:', jsonError);
            console.error('Resposta completa:', responseText);
            throw new Error('Resposta inválida do servidor - formato JSON incorreto');
        }
        
        // Verificar se há dados
        if (!data.success) {
            throw new Error(data.message || 'Erro ao carregar dados');
        }
        
        console.log('Dados carregados com sucesso:', {
            total: data.total_programs,
            categorias: Object.keys(data.categorias).length,
            programs: data.all_programs.length
        });
        
        // Atualizar o sistema de hover
        if (window.ProgramacaoHoverSystem && data) {
            window.ProgramacaoHoverSystem.data = data;
            window.ProgramacaoHoverSystem.renderCategories();
            window.ProgramacaoHoverSystem.showAllPrograms();
        }
        
        // Opcional: Atualizar contador no header
        updateHeaderStats(data);
        
        return data;
        
    } catch (error) {
        console.error('Erro detalhado ao carregar programação:', error);
        
        // Mensagem de erro amigável
        let errorMessage = 'Erro ao carregar programação';
        
        if (error.name === 'AbortError') {
            errorMessage = 'Tempo limite excedido ao carregar programação';
        } else if (error.message.includes('fetch')) {
            errorMessage = 'Não foi possível conectar ao servidor';
        } else if (error.message.includes('JSON')) {
            errorMessage = 'Erro no formato dos dados recebidos';
        }
        
        // Atualizar interface com erro
        showProgrammingError(errorMessage);
        
        return null;
    }
}

function updateHeaderStats(data) {
    // Atualizar contador de programas se houver elemento
    const programCountElement = document.getElementById('programCount');
    if (programCountElement && data.total_programs) {
        programCountElement.textContent = data.total_programs;
    }
    
    // Atualizar data atual
    const dateElement = document.querySelector('.current-date');
    if (dateElement && data.date_formatted) {
        dateElement.textContent = data.date_formatted;
    }
}

function showProgrammingError(message) {
    const hoverCategoriesList = document.getElementById('hoverCategoriesList');
    if (hoverCategoriesList) {
        hoverCategoriesList.innerHTML = `
            <div class="hover-no-programs" style="color: #FF0000; padding: 20px;">
                <i class="fas fa-exclamation-triangle"></i>
                <p style="margin: 10px 0;">${message}</p>
                <button onclick="retryLoadData()" style="
                    margin-top: 15px;
                    background: #FF6B00;
                    color: white;
                    border: none;
                    padding: 8px 16px;
                    border-radius: 5px;
                    cursor: pointer;
                    font-weight: 600;
                ">
                    <i class="fas fa-redo"></i> Tentar Novamente
                </button>
            </div>
        `;
    }
}

function retryLoadData() {
    loadData();
}

// ============================================
// INICIALIZAÇÃO AUTOMÁTICA
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM carregado, inicializando sistema de programação...');
    
    // Carregar dados inicialmente
    loadData();
    
    // Atualizar a cada 5 minutos (300000 ms)
    setInterval(loadData, 300000);
    
    // Também atualizar quando a página voltar ao foco
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            loadData();
        }
    });
});

// Expor para uso global
window.loadData = loadData;
window.retryLoadData = retryLoadData;
// ============================================
// LÓGICA PARA REORDENAR CARDS CONFORME HORÁRIO
// (VERSÃO CORRIGIDA - MANTÉM FOOTER NO LUGAR)
// ============================================

function reordenarCardsPorHorario() {
    // Obter a hora atual
    const agora = new Date();
    const horaAtual = agora.getHours();
    
    // Identificar as seções dos programas
    const bomDiaSection = document.getElementById('bomDia');
    const jornalTardeSection = document.getElementById('jornalTarde');
    const telejornalSection = document.getElementById('telejornal');
    
    // Encontrar o elemento ANTES do footer
    const footer = document.querySelector('footer');
    const mainContainer = document.querySelector('main') || document.body;
    
    if (!footer) {
        console.error('Footer não encontrado!');
        return;
    }
    
    // Remover todas as seções temporariamente
    const secoes = [bomDiaSection, jornalTardeSection, telejornalSection];
    secoes.forEach(secao => {
        if (secao && secao.parentNode) {
            secao.parentNode.removeChild(secao);
        }
    });
    
    // Determinar a ordem com base no horário
    let ordemCorreta;
    
    if (horaAtual >= 0 && horaAtual < 12) {
        // 00:00 às 12:00 - Bom dia Moçambique primeiro
        ordemCorreta = [bomDiaSection, jornalTardeSection, telejornalSection];
        console.log('🕐 Horário: Manhã (00:00-12:00) - Bom dia Moçambique primeiro');
    } else if (horaAtual >= 12 && horaAtual < 18) {
        // 12:00 às 18:00 - Jornal da Tarde primeiro
        ordemCorreta = [jornalTardeSection, telejornalSection, bomDiaSection];
        console.log('🕐 Horário: Tarde (12:00-18:00) - Jornal da Tarde primeiro');
    } else {
        // 18:00 em diante - Telejornal primeiro
        ordemCorreta = [telejornalSection, bomDiaSection, jornalTardeSection];
        console.log('🕐 Horário: Noite (18:00+) - Telejornal primeiro');
    }
    
    // Inserir as seções na ordem correta ANTES do footer
    ordemCorreta.forEach(secao => {
        if (secao) {
            footer.parentNode.insertBefore(secao, footer);
        }
    });
    
    // Adicionar indicador visual (opcional)
    adicionarIndicadorHorario(horaAtual);
}

// Função para adicionar um badge indicando o horário (opcional)
function adicionarIndicadorHorario(hora) {
    // Remover indicador anterior se existir
    const indicadorAntigo = document.querySelector('.horario-indicator');
    if (indicadorAntigo) indicadorAntigo.remove();
    
    // Criar novo indicador
    const indicador = document.createElement('div');
    indicador.className = 'horario-indicator';
    indicador.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: linear-gradient(135deg, #FF6B00, #FF0000);
        color: white;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        z-index: 999;
        box-shadow: 0 4px 15px rgba(255, 107, 0, 0.4);
        display: flex;
        align-items: center;
        gap: 8px;
        animation: slideIn 0.5s ease;
    `;
    
    let periodo;
    if (hora < 12) periodo = '🌅 Manhã';
    else if (hora < 18) periodo = '☀️ Tarde';
    else periodo = '🌙 Noite';
    
    indicador.innerHTML = `
        <i class="fas fa-clock"></i>
        <span>${periodo} - Ordem ajustada</span>
    `;
    
    document.body.appendChild(indicador);
    
    // Remover após 5 segundos
    setTimeout(() => {
        indicador.style.opacity = '0';
        indicador.style.transition = 'opacity 0.5s';
        setTimeout(() => indicador.remove(), 500);
    }, 5000);
}

// ============================================
// VERSÃO ALTERNATIVA MAIS SIMPLES
// (Se a anterior não funcionar)
// ============================================

function reordenarCardsSimples() {
    const horaAtual = new Date().getHours();
    
    // Encontrar o container das seções de vídeo
    const videoSections = document.querySelectorAll('.videos-section');
    const container = document.querySelector('.container');
    
    // Verificar se estamos no container principal
    let parentContainer;
    if (videoSections.length > 0) {
        parentContainer = videoSections[0].parentElement;
    } else {
        parentContainer = container || document.body;
    }
    
    // Encontrar todas as seções de vídeo
    const sections = Array.from(parentContainer.querySelectorAll('.videos-section[id]'))
        .filter(section => 
            section.id === 'bomDia' || 
            section.id === 'jornalTarde' || 
            section.id === 'telejornal'
        );
    
    if (sections.length !== 3) {
        console.error('Não encontrei as 3 seções necessárias');
        return;
    }
    
    // Criar um mapa das seções
    const sectionsMap = {};
    sections.forEach(section => {
        sectionsMap[section.id] = section;
    });
    
    // Determinar ordem
    let ordemIds;
    if (horaAtual >= 0 && horaAtual < 12) {
        ordemIds = ['bomDia', 'jornalTarde', 'telejornal'];
    } else if (horaAtual >= 12 && horaAtual < 18) {
        ordemIds = ['jornalTarde', 'telejornal', 'bomDia'];
    } else {
        ordemIds = ['telejornal', 'bomDia', 'jornalTarde'];
    }
    
    // Remover e re-adicionar na ordem correta
    const tempDiv = document.createElement('div');
    sections.forEach(section => tempDiv.appendChild(section));
    
    ordemIds.forEach(id => {
        if (sectionsMap[id]) {
            parentContainer.appendChild(sectionsMap[id]);
        }
    });
    
    console.log(`✅ Seções reorganizadas para o horário: ${horaAtual}:00`);
}

// ============================================
// EXECUTAR AO CARREGAR A PÁGINA
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('Iniciando reordenação por horário...');
    
    // Aguardar um pouco para garantir que tudo carregou
    setTimeout(() => {
        // Tentar a primeira versão
        reordenarCardsPorHorario();
        
        // Se não funcionar, tentar a versão simples
        setTimeout(() => {
            const sections = document.querySelectorAll('.videos-section');
            const footer = document.querySelector('footer');
            
            // Verificar se o footer está no lugar certo
            if (footer && sections.length > 0) {
                const lastSection = sections[sections.length - 1];
                if (lastSection.nextElementSibling !== footer) {
                    console.log('Reaplicando correção...');
                    reordenarCardsSimples();
                }
            }
        }, 500);
        
        // Atualizar a cada hora (opcional)
        setInterval(reordenarCardsPorHorario, 60 * 60 * 1000);
    }, 1000);
});

// ============================================
// ESTILO PARA A ANIMAÇÃO DO INDICADOR
// ============================================

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .horario-indicator {
        animation: slideIn 0.5s ease;
    }
`;
document.head.appendChild(style);
    </script>

</body>
</html>