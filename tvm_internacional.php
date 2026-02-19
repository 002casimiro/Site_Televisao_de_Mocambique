<script>
// Redirecionamento direto de HTTPS para HTTP
if (window.location.protocol === 'https:') {
    window.location.href = window.location.href.replace('https://', 'http://');
}
</script>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVM Internacional - Transmissão ao Vivo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* ============================================
   DESIGN COMPACTO E FOCADO
   ============================================ */

:root {
    --primary: #FF6B00;
    --danger: #FF0000;
    --dark: #093067;
    --darker: #050505;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: var(--darker);
    color: white;
    min-height: 100vh;
    overflow-x: hidden;
    overflow-y: auto;
}

/* Layout Principal Compacto */
.main-layout {
    position: relative;
    min-height: 100vh;
    background: #093067;
    padding: 0 15px;
}

/* ============================================
   HEADER COMPACTO
   ============================================ */
.minimal-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    padding: 8px 15px;
    background-color: #003A8F !important;
    border-bottom: 2px solid rgba(255, 255, 255, 0.15);
    box-shadow: 0 3px 15px rgba(0, 58, 143, 0.4);
    backdrop-filter: blur(10px);
    z-index: 1000;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 60px;
}

/* Logo compacta */
.nav-logo {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
}

.logo-link {
    display: block;
    text-decoration: none;
}

.logo-img {
    width: 100px;
    height: auto;
    max-height: 35px;
    object-fit: contain;
}

/* Menu compacto */
.header-nav {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}

.nav-menu {
    display: flex;
    gap: 15px;
    list-style: none;
    padding: 0;
    margin: 0;
    justify-content: center;
    align-items: center;
     margin-left: -60px;
}

.nav-item-custom {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.nav-link-custom {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    padding: 6px 10px;
    border-radius: 8px;
    transition: all 0.2s ease;
    min-width: 70px;
    background: transparent;
}

.nav-link-custom:hover {
    background: rgba(255, 107, 0, 0.1);
    transform: translateY(-2px);
}

.nav-link-custom.active {
    background: rgba(255, 107, 0, 0.2);
    border: 1px solid rgba(255, 107, 0, 0.3);
}

.nav-icon-custom {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 3px;
    color: white;
    font-size: 18px;
}

.nav-text-custom {
    font-size: 0.75rem;
    color: white;
    text-align: center;
    font-weight: 500;
    line-height: 1.2;
    white-space: nowrap;
}

/* ============================================
   PLAYER COMPACTO
   ============================================ */
.player-section {
    padding-top: 70px;
    padding-bottom: 15px;
    max-width: 800px;
    margin: 0 auto;
    position: relative;
}

.main-video-player {
    background: #000;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
    position: relative;
    margin-bottom: 15px;
    border: 2px solid rgba(255, 107, 0, 0.3);
    height: 450px; /* Aumente de 400px para 450px */
    display: flex;
    align-items: center;
    justify-content: center;
}

#videoPlayer {
    width: 110%;
    height: 110%;
    object-fit: contain; /* Mantém isso para não cortar */
    background: #000;
}

/* Ajuste para telas menores */
@media (max-width: 768px) {
    .main-video-player {
        height: 350px; /* Aumente proporcionalmente */
    }
}

@media (max-width: 576px) {
    .main-video-player {
        height: 280px; /* Aumente proporcionalmente */
    }
}

/* Controles compactos */
.player-controls {
    position: absolute;
    bottom: 15px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    background: rgba(0, 0, 0, 0.8);
    padding: 8px 15px;
    border-radius: 20px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.main-video-player:hover .player-controls {
    opacity: 1;
}

.control-btn {
    background: none;
    border: none;
    color: white;
    font-size: 1rem;
    cursor: pointer;
    padding: 6px;
    border-radius: 50%;
    transition: all 0.3s ease;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.control-btn:hover {
    background: rgba(255, 107, 0, 0.8);
    transform: scale(1.05);
}

/* Status Bar compacta */
.status-bar {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background: rgba(0, 0, 0, 0.7);
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 11px;
    color: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* ============================================
   SEÇÃO DE PROGRAMAS COMPACTA
   ============================================ */
.programs-section {
    padding: 20px 15px;
    position: relative;
    max-width: 1000px;
    margin: 0 auto;
}

.section-title {
    text-align: center;
    font-size: 1.5rem;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #FF6B00, #FFD166);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 600;
}

.section-subtitle {
    text-align: center;
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
    margin-bottom: 20px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.4;
}

/* Grade compacta */
.programs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

/* Cartão compacto */
.program-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.program-card:hover {
    transform: translateY(-5px);
    border-color: var(--primary);
    box-shadow: 
        0 10px 20px rgba(0, 0, 0, 0.3),
        0 0 0 1px rgba(255, 107, 0, 0.3);
}

.program-image {
    width: 100%;
    height: 130px;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.program-card:hover .program-image {
    transform: scale(1.05);
}

.program-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: linear-gradient(135deg, #FF0000, #FF6B6B);
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.65rem;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 4px;
    z-index: 2;
}

.program-content {
    padding: 12px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.program-category {
    display: inline-block;
    background: rgba(255, 107, 0, 0.2);
    color: var(--primary);
    padding: 4px 8px;
    border-radius: 10px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-bottom: 8px;
    align-self: flex-start;
}

.program-title {
    color: white;
    font-size: 1rem;
    margin-bottom: 6px;
    font-weight: 600;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 40px;
}

.program-description {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.8rem;
    line-height: 1.3;
    margin-bottom: 10px;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.program-meta {
    display: flex;
    justify-content: space-between;
    color: rgba(255, 255, 255, 0.5);
    font-size: 0.7rem;
    margin-bottom: 10px;
    padding-top: 8px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.program-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.program-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    background: linear-gradient(135deg, var(--primary), #ff8533);
    color: white;
    padding: 8px 12px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.8rem;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    text-align: center;
}

.program-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(255, 107, 0, 0.3);
}

/* ============================================
   ELEMENTOS DE CARREGAMENTO/ERRO COMPACTOS
   ============================================ */
.loading-overlay {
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
    z-index: 2;
}

.spinner {
    width: 50px;
    height: 50px;
    border: 3px solid rgba(255, 255, 255, 0.1);
    border-top: 3px solid var(--primary);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 15px;
}

.loading-text {
    font-size: 14px;
    color: rgba(255, 255, 255, 0.8);
    text-align: center;
    max-width: 250px;
    line-height: 1.4;
}

.error-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 3000;
    text-align: center;
    padding: 15px;
}

.error-icon {
    font-size: 50px;
    color: var(--danger);
    margin-bottom: 15px;
}

.error-title {
    font-size: 20px;
    color: white;
    margin-bottom: 8px;
}

.error-message {
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 15px;
    max-width: 350px;
    line-height: 1.4;
}

.retry-btn {
    background: var(--primary);
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.retry-btn:hover {
    background: #ff8533;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(255, 107, 0, 0.4);
}

/* ============================================
   RESPONSIVIDADE PARA DESIGN COMPACTO
   ============================================ */

@media (max-width: 992px) {
    .main-layout {
        padding: 0 10px;
    }
    
    .minimal-header {
        padding: 6px 12px;
        height: 55px;
    }
    
    .logo-img {
        width: 90px;
        max-height: 30px;
    }
    
    .nav-menu {
        gap: 12px;
    }
    
    .nav-link-custom {
        padding: 5px 8px;
        min-width: 65px;
    }
    
    .nav-icon-custom {
        width: 18px;
        height: 18px;
        font-size: 16px;
    }
    
    .nav-text-custom {
        font-size: 0.7rem;
    }
    
    .player-section {
        padding-top: 65px;
        max-width: 95%;
    }
    
    .main-video-player {
        height: 350px;
        border-radius: 10px;
    }
    
    .programs-section {
        padding: 15px 10px;
        max-width: 95%;
    }
    
    .section-title {
        font-size: 1.3rem;
    }
    
    .programs-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 12px;
    }
    
    .program-image {
        height: 120px;
    }
}

@media (max-width: 768px) {
    .minimal-header {
        height: 50px;
        padding: 5px 10px;
    }
    
    .logo-img {
        width: 80px;
        max-height: 25px;
    }
    
    .nav-menu {
        gap: 10px;
    }
    
    .nav-link-custom {
        padding: 4px 6px;
        min-width: 60px;
    }
    
    .nav-icon-custom {
        width: 16px;
        height: 16px;
        font-size: 14px;
        margin-bottom: 2px;
    }
    
    .nav-text-custom {
        font-size: 0.65rem;
    }
    
    .player-section {
        padding-top: 60px;
    }
    
    .main-video-player {
        height: 280px;
        border-radius: 8px;
    }
    
    .player-controls {
        bottom: 10px;
        padding: 6px 12px;
        gap: 6px;
    }
    
    .control-btn {
        width: 30px;
        height: 30px;
        font-size: 0.9rem;
    }
    
    .programs-grid {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    }
    
    .program-image {
        height: 110px;
    }
    
    .program-content {
        padding: 10px;
    }
    
    .program-title {
        font-size: 0.95rem;
        min-height: 38px;
    }
}

@media (max-width: 576px) {
    .minimal-header {
        height: 45px;
    }
    
    .logo-img {
        width: 70px;
    }
    
    .nav-menu {
        gap: 8px;
    }
    
    .nav-link-custom {
        padding: 3px 5px;
        min-width: 55px;
    }
    
    .nav-text-custom {
        display: none;
    }
    
    .nav-icon-custom {
        margin-bottom: 0;
        font-size: 16px;
    }
    
    .main-video-player {
        height: 220px;
    }
    
    .player-controls {
        opacity: 1;
        width: 90%;
    }
    
    .section-title {
        font-size: 1.2rem;
    }
    
    .programs-grid {
        grid-template-columns: 1fr;
        gap: 12px;
        max-width: 320px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .program-image {
        height: 140px;
    }
}

@media (max-width: 480px) {
    .main-layout {
        padding: 0 8px;
    }
    
    .minimal-header {
        padding: 4px 8px;
        height: 42px;
    }
    
    .logo-img {
        width: 65px;
    }
    
    .nav-menu {
        gap: 6px;
    }
    
    .nav-link-custom {
        padding: 3px 4px;
        min-width: 50px;
    }
    
    .main-video-player {
        height: 200px;
    }
    
    .programs-grid {
        max-width: 280px;
    }
    
    .program-image {
        height: 130px;
    }
}

/* Animações suaves */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes cardFadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.program-card {
    animation: cardFadeIn 0.5s ease forwards;
    opacity: 0;
}

.program-card:nth-child(1) { animation-delay: 0.1s; }
.program-card:nth-child(2) { animation-delay: 0.2s; }
.program-card:nth-child(3) { animation-delay: 0.3s; }
.program-card:nth-child(4) { animation-delay: 0.4s; }

/* Efeito de luz nos cards */
.program-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at var(--x, 50%) var(--y, 50%), 
                rgba(255, 107, 0, 0.1), transparent 50%);
    opacity: 0;
    transition: opacity 0.3s ease;
    pointer-events: none;
    border-radius: 12px;
    z-index: -1;
}

.program-card:hover::before {
    opacity: 1;
}


    </style>
</head>
<body>
    <div class="main-layout">
        <!-- Header Minimalista -->
        <!-- Opção: Logo à esquerda + Menu Centralizado -->
<div class="minimal-header">
    <!-- Logo à esquerda -->
    <div class="nav-logo">
    <a href="#" class="logo-link">
        <img src="assets\images\TVMPLAY-LG.png" alt="TVM Play Logo" 
             class="logo-img"
             style="width: 120px; height: auto;">
    </a>
</div>
    
    <!-- Menu Centralizado -->
    <nav class="header-nav">
        <ul class="nav-menu">
            <!-- Início -->
            <li class="nav-item-custom">
                <a href="index.php" class="nav-link-custom">
                   <i class="fa-solid fa-house nav-icon-custom" style="color: #FFFF;"></i>
                    <span class="nav-text-custom">Início</span>
                </a>
            </li>
            
            <!-- TVM Internacional -->
            <li class="nav-item-custom">
                <a href="tvm_online.php" class="nav-link-custom">
                    
                    <img src="assets/images/ico/tvm.png" alt="TVM Internacional" class="nav-icon-custom">
                    <span class="nav-text-custom">TVM Online</span>
                </a>
            </li>
            
            <!-- TVM Online (Ativo) -->
            <li class="nav-item-custom">
                <a href="tvm_online.php" class="nav-link-custom active">
                    <img src="assets/images/ico/tvm.png" alt="TVM Online" class="nav-icon-custom">
                    <span class="nav-text-custom">TVM Internacional</span>
                </a>
            </li>
            
            <!-- Programação -->
           
        </ul>
    </nav>
</div>
        
        <!-- Badge AO VIVO -->
       
        
        <!-- Seção do Player -->
        <section class="player-section">
            <div class="main-video-player">
                <video id="videoPlayer" autoplay playsinline muted preload="auto">
                    Seu navegador não suporta a reprodução de vídeo ao vivo.
                </video>
                
                <!-- Controles -->
                <div class="player-controls">
                    <button class="control-btn" id="playBtn">
                        <i class="fas fa-play"></i>
                        <span></span>
                    </button>
                    <button class="control-btn" id="pauseBtn">
                        <i class="fas fa-pause"></i>
                        <span></span>
                    </button>
                    <button class="control-btn" id="muteBtn">
                        <i class="fas fa-volume-up"></i>
                        <span></span>
                    </button>
                    <button class="control-btn" id="fullscreenBtn">
                        <i class="fas fa-expand"></i>
                        <span></span>
                    </button>
                </div>
                
                <!-- Status Bar -->
                <div class="status-bar" id="statusBar">
                    <span id="statusText">Conectando...</span>
                </div>
                
                <!-- Loading Overlay -->
                <div class="loading-overlay" id="loadingOverlay">
                    <div class="spinner"></div>
                    <p class="loading-text" id="loadingText">Carregando transmissão ao vivo...</p>
                </div>
            </div>
        </section>
        
        <!-- Seção de Programas em Destaque -->
       <section class="programs-section">
    <div class="programs-bg-overlay"></div>
    
    <h2 class="section-title">
        <i class="fas fa-fire" style="margin-right: 10px;"></i>
        Programas em Destaque
    </h2>
    <p class="section-subtitle">
       
    </p>
    
    <div class="programs-grid" id="internacionalVideosGrid">
       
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
</section>
        
        <!-- Error Overlay -->
        <div class="error-overlay" id="errorOverlay">
            <div class="error-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2 class="error-title" id="errorTitle">Erro na Transmissão</h2>
            <p class="error-message" id="errorMessage">Não foi possível conectar ao stream.</p>
            <button class="retry-btn" id="retryBtn">
                <i class="fas fa-redo"></i>
                Tentar Novamente
            </button>
        </div>
    </div>
    
 
    
    
    <script>
    // ============================================
    // CONFIGURAÇÃO DO STREAM QUE FUNCIONA
    // ============================================
    
    // URL do stream PRINCIPAL (igual ao layout antigo da Internacional)
    const MAIN_STREAM_URL = 'http://196.28.226.68/hls/tvmi/playlist.m3u8';
    
    // URLs alternativas
    const ALTERNATIVE_URLS = [
        'http://196.28.226.68/hls/tvmi/playlist.m3u8',
        'http://196.28.226.68/hls/tvmi/playlist.m3u8'
    ];
    
    // ============================================
    // ELEMENTOS DO DOM
    // ============================================
    
    const videoPlayer = document.getElementById('videoPlayer');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const loadingText = document.getElementById('loadingText');
    const statusText = document.getElementById('statusText');
    const errorOverlay = document.getElementById('errorOverlay');
    const errorMessage = document.getElementById('errorMessage');
    
    // ============================================
    // VARIÁVEIS DE ESTADO
    // ============================================
    
    let hls = null;
    let retryCount = 0;
    const MAX_RETRIES = 3;
    let hasUserInteracted = false;
    
    // ============================================
    // FUNÇÕES DE TRANSMISSÃO (DO LAYOUT ANTIGO QUE FUNCIONA)
    // ============================================
    
    // Função para forçar auto-play
    async function forceAutoPlay() {
        console.log('🎬 Tentando auto-play...');
        
        // Primeiro, tenta play com áudio mudo (sempre permitido)
        videoPlayer.muted = true;
        
        try {
            await videoPlayer.play();
            console.log('✅ Auto-play com áudio mudo bem-sucedido');
            hasUserInteracted = true;
            return true;
        } catch (error) {
            console.log('⚠️ Auto-play mudo falhou:', error.message);
            
            // Se falhar, tenta com interação do usuário
            const playPromise = videoPlayer.play();
            
            if (playPromise !== undefined) {
                playPromise.catch(() => {
                    console.log('❌ Auto-play bloqueado pelo navegador');
                    
                    // Mostrar mensagem para o usuário clicar
                    showUserInteractionPrompt();
                });
            }
        }
        
        return false;
    }
    
    // Mostrar prompt para interação do usuário
    function showUserInteractionPrompt() {
        const promptDiv = document.createElement('div');
        promptDiv.className = 'interaction-prompt';
        promptDiv.innerHTML = `
            <div style="position: fixed; bottom: 100px; left: 50%; transform: translateX(-50%); 
                       background: rgba(0,0,0,0.9); padding: 20px; border-radius: 10px; 
                       text-align: center; border: 2px solid #FF6B00; z-index: 3000;">
                <p style="margin-bottom: 15px; font-size: 16px;">Clique no vídeo para iniciar a reprodução</p>
                <button onclick="startPlayback()" style="background: #FF6B00; color: white; 
                       border: none; padding: 10px 30px; border-radius: 5px; cursor: pointer;">
                    Reproduzir Agora
                </button>
            </div>
        `;
        document.body.appendChild(promptDiv);
    }
    
    // Iniciar reprodução após interação do usuário
    function startPlayback() {
        videoPlayer.play().then(() => {
            console.log('✅ Reprodução iniciada após interação do usuário');
            hasUserInteracted = true;
            
            // Remover prompt
            const prompt = document.querySelector('.interaction-prompt');
            if (prompt) prompt.remove();
            
            // Ativar som se o usuário quiser
            videoPlayer.muted = false;
            
        }).catch(error => {
            console.error('❌ Erro ao iniciar reprodução:', error);
        });
    }
    
    // Função para buscar e corrigir playlist
    async function fetchAndFixPlaylist(url) {
        try {
            console.log('📥 Buscando playlist:', url);
            updateStatus('Conectando...');
            
            // Adicionar timestamp para evitar cache
            const cacheBuster = '?_=' + Date.now();
            const response = await fetch(url + cacheBuster);
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            
            const playlistContent = await response.text();
            
            // Processar playlist para corrigir URLs
            const fixedPlaylist = processPlaylist(playlistContent, url);
            
            // Criar Blob URL para a playlist corrigida
            const blob = new Blob([fixedPlaylist], { type: 'application/vnd.apple.mpegurl' });
            const blobUrl = URL.createObjectURL(blob);
            
            console.log('✅ Playlist processada');
            return blobUrl;
            
        } catch (error) {
            console.error('❌ Erro ao buscar playlist:', error);
            throw error;
        }
    }
    
    // Processar playlist e corrigir URLs
    // Processar playlist e corrigir URLs
function processPlaylist(content, baseUrl) {
    const lines = content.split('\n');
    const fixedLines = [];
    const basePath = getBasePath(baseUrl);
    
    // IPs para substituir - corrigir TODOS os IPs errados
    const wrongIPs = [
        '196.28.226.121',
        '196.28.226.67', 
        '196.28.226.66',
        '172.16.0.25',
        'localhost',
        '127.0.0.1'
    ];
    const correctIP = '196.28.226.68';
    
    for (let line of lines) {
        line = line.trim();
        
        if (!line || line.startsWith('#')) {
            fixedLines.push(line);
            continue;
        }
        
        let correctedLine = line;
        
        // Se for URL absoluta
        if (line.startsWith('http://') || line.startsWith('https://')) {
            // Corrigir QUALQUER IP errado para o IP correto
            for (const wrongIP of wrongIPs) {
                if (line.includes(wrongIP)) {
                    console.log(`🔄 Corrigindo IP: ${wrongIP} → ${correctIP}`);
                    correctedLine = line.replace(new RegExp(wrongIP, 'g'), correctIP);
                    break;
                }
            }
            
            // Também garantir que o domínio seja o correto
            try {
                const url = new URL(correctedLine);
                if (!url.hostname.includes(correctIP)) {
                    // Substituir qualquer hostname pelo IP correto
                    correctedLine = correctedLine.replace(
                        url.hostname, 
                        correctIP
                    );
                }
            } catch (e) {
                // Ignorar erros de parsing
            }
            
        } 
        // Se for URL relativa (arquivo .ts ou .m3u8)
        else if (line.includes('.ts') || line.includes('.m3u8')) {
            // Converter para URL absoluta usando o IP correto
            if (line.startsWith('/')) {
                correctedLine = `http://${correctIP}${line}`;
            } else {
                correctedLine = `http://${correctIP}/hls/tvmi/${line}`;
            }
        }
        
        fixedLines.push(correctedLine);
        
        // Log para debug (opcional)
        if (line !== correctedLine) {
            console.log(`🔀 Corrigido: ${line} → ${correctedLine}`);
        }
    }
    
    // Adicionar cabeçalhos CORS na playlist gerada
    fixedLines.unshift('#EXT-X-PLAYLIST-TYPE:EVENT');
    fixedLines.unshift('#EXT-X-ALLOW-CACHE:NO');
    fixedLines.unshift('#EXT-X-VERSION:3');
    fixedLines.unshift('#EXTM3U');
    
    return fixedLines.join('\n');
}

// Função auxiliar - garantir que extrai o caminho correto
function getBasePath(url) {
    try {
        const urlObj = new URL(url);
        const path = urlObj.pathname;
        const lastSlash = path.lastIndexOf('/');
        
        if (lastSlash !== -1) {
            return `http://196.28.226.68${path.substring(0, lastSlash + 1)}`;
        }
        
        return 'http://196.28.226.68/hls/tvmi/';
    } catch {
        return 'http://196.28.226.68/hls/tvmi/';
    }
}
     
  
    // Função principal para inicializar o player
    async function initializePlayer() {
        try {
            showLoading('Carregando transmissão...');
            hideError();
            
            // Carregar HLS.js
            await loadHlsLibrary();
            
            // Encontrar URL funcionando
            const workingUrl = await findWorkingStream();
            
            // Processar playlist
            const playlistUrl = await fetchAndFixPlaylist(workingUrl);
            
            // Configurar HLS
            if (Hls.isSupported()) {
                await setupHls(playlistUrl);
            } else if (videoPlayer.canPlayType('application/vnd.apple.mpegurl')) {
                await setupNative(playlistUrl);
            } else {
                throw new Error('Navegador não suporta HLS');
            }
            
        } catch (error) {
            console.error('Erro na inicialização:', error);
            handleError(error.message);
        }
    }
    


    // ============================================
// NOVAS FUNÇÕES PARA LIDAR COM CORS
// ============================================

// URLs de proxy CORS
const CORS_PROXIES = [
    'https://corsproxy.io/?',
    'https://api.allorigins.win/raw?url=',
    'https://cors-anywhere.herokuapp.com/',
    ''
];

// Função para obter URL com proxy
function getStreamUrlWithProxy(originalUrl, proxyIndex = 0) {
    if (proxyIndex >= CORS_PROXIES.length) return originalUrl;
    
    const proxy = CORS_PROXIES[proxyIndex];
    if (!proxy) return originalUrl;
    
    return proxy + encodeURIComponent(originalUrl);
}

// Função para tentar stream direto
async function tryDirectStream(url) {
    return new Promise(async (resolve, reject) => {
        try {
            updateStatus(`Conectando a: ${url}`);
            
            // Testar primeiro se a URL está acessível
            const isAccessible = await testUrlAccess(url);
            if (!isAccessible) {
                throw new Error('URL não acessível');
            }
            
            // Configurar HLS
            if (Hls.isSupported()) {
                await setupHls(url);
            } else if (videoPlayer.canPlayType('application/vnd.apple.mpegurl')) {
                await setupNative(url);
            } else {
                throw new Error('Navegador não suporta HLS');
            }
            resolve();
        } catch (error) {
            reject(error);
        }
    });
}

// Função para testar acesso à URL
async function testUrlAccess(url) {
    return new Promise((resolve) => {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', url);
        xhr.timeout = 5000;
        
        xhr.onload = () => {
            resolve(xhr.status >= 200 && xhr.status < 300);
        };
        
        xhr.onerror = () => resolve(false);
        xhr.ontimeout = () => resolve(false);
        
        try {
            xhr.send();
        } catch {
            resolve(false);
        }
    });
}
    // Configurar HLS.js
    // ============================================
// MODIFIQUE A FUNÇÃO setupHls
// ============================================

// ============================================
// MODIFIQUE A FUNÇÃO setupHls
// ============================================

async function setupHls(playlistUrl) {
    return new Promise((resolve, reject) => {
        if (hls) {
            hls.destroy();
        }
        
        console.log('🎯 Configurando HLS com proxy CORS...');
        
        // Configuração SIMPLES e FUNCIONAL
        const hlsConfig = {
            enableWorker: false,
            lowLatencyMode: true,
            backBufferLength: 60,
            maxBufferLength: 30,
            debug: false,
            
            // Apenas esta configuração é essencial
            xhrSetup: function(xhr, url) {
                // Para TODOS os requests (playlist e segmentos)
                const proxyUrl = applyCorsProxy(url);
                
                // Sobrescrever a URL que será usada
                const originalOpen = xhr.open;
                xhr.open = function() {
                    arguments[1] = proxyUrl; // Substituir a URL
                    return originalOpen.apply(this, arguments);
                };
                
                // Headers básicos
                xhr.withCredentials = false;
                xhr.setRequestHeader('Accept', '*/*');
            }
        };
        
        hls = new Hls(hlsConfig);
        
        // Eventos principais
        hls.on(Hls.Events.MANIFEST_PARSED, () => {
            console.log('✅ Manifesto carregado com sucesso!');
            hideLoading();
            updateStatus('TVM Internacional - Ao vivo');
            
            // Tentar reproduzir
            setTimeout(() => {
                videoPlayer.play().then(() => {
                    console.log('▶️ Reprodução iniciada automaticamente');
                }).catch(err => {
                    console.log('⏸️ Aguardando interação para áudio');
                    videoPlayer.muted = true;
                    videoPlayer.play().catch(e => {
                        console.log('🔇 Reproduzindo sem áudio inicialmente');
                    });
                });
            }, 500);
            
            resolve();
        });
        
        hls.on(Hls.Events.ERROR, (event, data) => {
            console.log(`⚠️ [${data.details}] ${data.type}`);
            
            // Tratamento de erros não-fatais
            if (!data.fatal) {
                return;
            }
            
            switch(data.type) {
                case Hls.ErrorTypes.NETWORK_ERROR:
                    console.log('🔄 Reconectando em 2s...');
                    setTimeout(() => {
                        if (hls) hls.startLoad();
                    }, 2000);
                    break;
                    
                case Hls.ErrorTypes.MEDIA_ERROR:
                    console.log('🔄 Recuperando erro de mídia...');
                    hls.recoverMediaError();
                    break;
                    
                default:
                    console.error('❌ Erro fatal, tentando recarregar...');
                    setTimeout(() => {
                        location.reload();
                    }, 3000);
                    break;
            }
        });
        
        // Monitoramento
        hls.on(Hls.Events.FRAG_LOADING, (event, data) => {
            const fragNum = data.frag.sn;
            console.log(`📥 Segmento ${fragNum} carregando...`);
        });
        
        hls.on(Hls.Events.FRAG_LOADED, (event, data) => {
            console.log(`✅ Segmento ${data.frag.sn} OK`);
        });
        
        // Iniciar carregamento
        try {
            hls.loadSource(playlistUrl);
            hls.attachMedia(videoPlayer);
        } catch (error) {
            console.error('❌ Falha ao iniciar HLS:', error);
            reject(error);
        }
    });
}

// Função auxiliar para aplicar proxy CORS
function applyCorsProxy(url) {
    // Se já for blob URL (playlist processada) ou já tem proxy, não modificar
    if (url.startsWith('blob:') || 
        url.includes('proxy?quest=') || 
        url.includes('corsproxy')) {
        return url;
    }
    
    // Se for arquivo .ts, SEMPRE usar proxy
    if (url.includes('.ts')) {
        // Proxy mais confiável atualmente
        const proxy = 'https://api.codetabs.com/v1/proxy?quest=';
        return proxy + encodeURIComponent(url);
    }
    
    // Para outros arquivos, usar proxy alternativo
    if (url.includes('.m3u8')) {
        const proxy = 'https://corsproxy.io/?';
        return proxy + encodeURIComponent(url);
    }
    
    return url;
}
    
    // Configurar player nativo (Safari)
    async function setupNative(playlistUrl) {
        videoPlayer.src = playlistUrl;
        
        return new Promise((resolve, reject) => {
            videoPlayer.addEventListener('loadedmetadata', () => {
                hideLoading();
                updateStatus('TVM Internacional - Transmissão ao vivo');
                
                setTimeout(() => {
                    forceAutoPlay();
                }, 500);
                
                resolve();
            }, { once: true });
            
            videoPlayer.addEventListener('error', () => {
                reject(new Error('Erro ao carregar stream'));
            }, { once: true });
        });
    }
    
    // Encontrar stream funcionando
    async function findWorkingStream() {
        const urlsToTest = [MAIN_STREAM_URL, ...ALTERNATIVE_URLS];
        
        for (const url of urlsToTest) {
            try {
                const response = await fetch(url, { method: 'HEAD', mode: 'no-cors' });
                console.log(`✅ URL acessível: ${url}`);
                return url;
            } catch {
                // Tentar com timeout
                const isWorking = await testUrlWithTimeout(url);
                if (isWorking) {
                    console.log(`✅ URL funcionando: ${url}`);
                    return url;
                }
            }
        }
        
        throw new Error('Nenhum servidor disponível');
    }
    
    // Testar URL com timeout
    async function testUrlWithTimeout(url) {
        return new Promise((resolve) => {
            const xhr = new XMLHttpRequest();
            xhr.open('HEAD', url, true);
            xhr.timeout = 3000;
            
            xhr.onload = () => resolve(xhr.status >= 200 && xhr.status < 300);
            xhr.onerror = () => resolve(false);
            xhr.ontimeout = () => resolve(false);
            
            xhr.send();
        });
    }
    
    // ============================================
    // FUNÇÕES AUXILIARES
    // ============================================
    
    function updateStatus(text) {
        statusText.textContent = text;
    }
    
    function showLoading(text) {
        loadingText.textContent = text;
        loadingOverlay.style.display = 'flex';
    }
    
    function hideLoading() {
        loadingOverlay.style.display = 'none';
    }
    
    function showError(message) {
        errorMessage.textContent = message;
        errorOverlay.style.display = 'flex';
    }
    
    function hideError() {
        errorOverlay.style.display = 'none';
    }
    
    function handleError(message) {
        retryCount++;
        
        if (retryCount <= MAX_RETRIES) {
            const delay = 3000 * retryCount;
            showError(`${message}. Tentando novamente em ${delay/1000}s...`);
            
            setTimeout(() => {
                hideError();
                initializePlayer();
            }, delay);
        } else {
            showError(`${message}. Recarregue a página.`);
        }
    }
    
    // Carregar HLS.js
    function loadHlsLibrary() {
        return new Promise((resolve) => {
            if (window.Hls) {
                resolve();
                return;
            }
            
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/hls.js@1.1.0/dist/hls.min.js';
            script.onload = resolve;
            document.head.appendChild(script);
        });
    }
    
    // ============================================
    // CONFIGURAR CONTROLES
    // ============================================
    
    function setupControls() {
        document.getElementById('playBtn').addEventListener('click', () => {
            videoPlayer.play();
        });
        
        document.getElementById('pauseBtn').addEventListener('click', () => {
            videoPlayer.pause();
        });
        
        document.getElementById('muteBtn').addEventListener('click', () => {
            videoPlayer.muted = !videoPlayer.muted;
            const icon = videoPlayer.muted ? 'fa-volume-mute' : 'fa-volume-up';
            document.getElementById('muteBtn').innerHTML = `<i class="fas ${icon}"></i>`;
        });
        
        document.getElementById('fullscreenBtn').addEventListener('click', () => {
            const player = document.querySelector('.main-video-player');
            if (!document.fullscreenElement) {
                if (player.requestFullscreen) {
                    player.requestFullscreen();
                } else if (player.webkitRequestFullscreen) {
                    player.webkitRequestFullscreen();
                }
            } else {
                document.exitFullscreen();
            }
        });
        
        document.getElementById('retryBtn').addEventListener('click', () => {
            retryCount = 0;
            hideError();
            initializePlayer();
        });
        
        // Permitir que o usuário clique no vídeo para dar foco
        videoPlayer.addEventListener('click', () => {
            if (!hasUserInteracted) {
                hasUserInteracted = true;
                videoPlayer.muted = false;
            }
        });
    }
    
    // ============================================
    // ANIMAÇÕES DOS CARDS
    // ============================================
    
    function setupProgramCards() {
        const programCards = document.querySelectorAll('.program-card');
        const programBtns = document.querySelectorAll('.program-btn');
        
        programCards.forEach(card => {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                this.style.setProperty('--x', x + '%');
                this.style.setProperty('--y', y + '%');
            });
            
            card.addEventListener('click', function(e) {
                if (!e.target.closest('.program-btn')) {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                }
            });
        });
        
        // Animar cards quando visíveis
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.animation = 'cardFadeIn 0.6s ease forwards';
                    }, index * 100);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        programCards.forEach(card => observer.observe(card));
    }
    
    // ============================================
    // INICIALIZAÇÃO
    // ============================================
    
    // ============================================
// MODIFICAR FUNÇÃO initializePage
// ============================================

async function initializePage() {
    console.log('🚀 Iniciando TVM Internacional Player...');
    
    // Configurar controles
    setupControls();
    
    // Configurar efeitos dos cards
    setupProgramCards();
    
    // Permitir interação do usuário com a página
    document.addEventListener('click', () => {
        hasUserInteracted = true;
    }, { once: true });
    
    // Tentar inicializar
    try {
        await initializePlayer();
        console.log('✅ Player inicializado com sucesso');
    } catch (error) {
        console.error('❌ Player principal falhou:', error);
        
        // Tentar método alternativo
        console.log('🔄 Tentando método alternativo...');
        await tryAlternativeStreamMethod();
    }
}
    
    // Iniciar quando a página carregar
    document.addEventListener('DOMContentLoaded', initializePage);
    
    // Limpeza
    window.addEventListener('beforeunload', () => {
        if (hls) {
            hls.destroy();
        }
    });
    
    // Detectar se o usuário está offline
    window.addEventListener('offline', () => {
        showError('Você está offline. Verifique sua conexão com a internet.');
    });
    
    window.addEventListener('online', () => {
        hideError();
        initializePlayer();
    });
    
    // Exportar função para o botão de reprodução
    window.startPlayback = startPlayback;


    const YOUTUBE_CONFIG = {
    API_KEY: 'AIzaSyCyfKryJozBmPH-RcSYfRHL7oTEjcbY7jU',
    MAX_RESULTS: 4
};

// Funções auxiliares
function formatNumber(num) {
    if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
    if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
    return num.toString();
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffDays = Math.floor((now - date) / (1000 * 60 * 60 * 24));
    
    if (diffDays === 0) return 'Hoje';
    if (diffDays === 1) return 'Ontem';
    if (diffDays < 7) return `${diffDays} dias atrás`;
    if (diffDays < 30) return `${Math.floor(diffDays / 7)} semanas atrás`;
    if (diffDays < 365) return `${Math.floor(diffDays / 30)} meses atrás`;
    return `${Math.floor(diffDays / 365)} anos atrás`;
}

function showNoVideosMessage() {
    const grid = document.getElementById('internacionalVideosGrid');
    if (!grid) return;
    grid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: rgba(255,255,255,0.7);"><i class="fas fa-video-slash" style="font-size: 3rem; margin-bottom: 15px;"></i><h3 style="font-size: 1.3rem; margin-bottom: 10px; color: white;">Nenhum vídeo disponível</h3><p>Nenhum vídeo encontrado na playlist da TVM Internacional.</p></div>';
}

function showErrorLoadingVideos() {
    const grid = document.getElementById('internacionalVideosGrid');
    if (!grid) return;
    grid.innerHTML = '<div style="grid-column: 1 / -1; text-align: center; padding: 40px;"><i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: #FF6B00; margin-bottom: 15px;"></i><h3 style="font-size: 1.3rem; margin-bottom: 10px; color: white;">Erro ao carregar vídeos</h3><p style="color: rgba(255,255,255,0.7); margin-bottom: 20px;">Não foi possível carregar os vídeos da TVM Internacional.</p><button class="program-btn" onclick="loadInternacionalVideos()"><i class="fas fa-redo"></i> Tentar Novamente</button></div>';
}

function openYouTubeModal(videoId, videoData) {
    window.open(`https://www.youtube.com/watch?v=${videoId}`, '_blank');
}

const PLAYLIST_INTERNACIONAL = 'PLBwORlaEFKTeRu9efWiQiEZipNQNWuQYl'; // ID da playlist da Internacional

async function loadInternacionalVideos() {
    try {
        console.log('📥 Carregando vídeos da TVM online...');
        
        const videos = await fetchPlaylistVideos(PLAYLIST_INTERNACIONAL);
        
        if (videos.length === 0) {
            showNoVideosMessage();
            return;
        }
        
        // Pegar os 4 vídeos mais recentes
        const recentVideos = videos.slice(0, 4);
        displayInternacionalVideos(recentVideos);
        
    } catch (error) {
        console.error('❌ Erro ao carregar vídeos:', error);
        showErrorLoadingVideos();
    }
}

function displayInternacionalVideos(videos) {
    const grid = document.getElementById('internacionalVideosGrid');
    
    if (!grid) return;
    
    grid.innerHTML = '';
    
    videos.forEach(video => {
        // Limitar descrição para caber na card
        const shortDescription = video.description.length > 120 
            ? video.description.substring(0, 120) + '...' 
            : video.description;
        
        // Extrair nome do programa do título (opcional - pode remover se quiser título completo)
        const programName = extractProgramName(video.title);
        
        const cardHtml = `
            <div class="program-card">
                <div style="position: relative; overflow: hidden;">
                    <img src="${video.thumbnail}" 
                         alt="${programName || video.title}" 
                         class="program-image"
                         style="object-fit: cover; width: 100%; height: 150px;">
                    <div class="program-badge">
                        <i class="fas fa-play-circle"></i>
                        NOVO
                    </div>
                    <div class="video-duration" style="
                        position: absolute;
                        bottom: 8px;
                        right: 8px;
                        background: rgba(0,0,0,0.85);
                        color: white;
                        padding: 3px 8px;
                        border-radius: 15px;
                        font-size: 0.7rem;
                        font-weight: 600;
                        z-index: 2;
                    ">
                        ${video.duration}
                    </div>
                </div>
                <div class="program-content">
                    <span class="program-category">TVM Online</span>
                    <h3 class="program-title">${programName || video.title}</h3>
                    <p class="program-description">
                        ${shortDescription}
                    </p>
                    <div class="program-meta">
                        <span><i class="far fa-calendar-alt"></i> ${formatDate(video.publishedAt)}</span>
                        <span><i class="far fa-eye"></i> ${formatNumber(video.viewCount)} visualizações</span>
                    </div>
                    <button class="program-btn watch-internacional-video" data-video-id="${video.id}">
                        <i class="fas fa-play-circle"></i>
                        Assistir Agora
                    </button>
                </div>
            </div>
        `;
        
        grid.innerHTML += cardHtml;
    });
    
    // Adicionar event listeners aos botões
    addInternacionalVideoListeners();
}

// Função auxiliar para extrair nome do programa do título (opcional)
function extractProgramName(title) {
    // Você pode adicionar lógica aqui para limpar o título
    // Exemplo: remover "TVM Internacional - " do início
    if (title.includes('TVM Internacional - ')) {
        return title.replace('TVM Internacional - ', '');
    }
    if (title.includes(' | ')) {
        return title.split(' | ')[0];
    }
    // Limitar tamanho do título se for muito longo
    if (title.length > 50) {
        return title.substring(0, 50) + '...';
    }
    return title;
}

function addInternacionalVideoListeners() {
    document.querySelectorAll('.watch-internacional-video').forEach(button => {
        button.addEventListener('click', async function() {
            const videoId = this.dataset.videoId;
            
            try {
                // Buscar dados completos do vídeo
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
                    
                    // Abrir modal do YouTube
                    openYouTubeModal(videoId, videoData);
                }
            } catch (error) {
                console.error('Erro ao abrir vídeo:', error);
                // Fallback: abrir diretamente no YouTube
                window.open(`https://www.youtube.com/watch?v=${videoId}`, '_blank');
            }
        });
    });
}

// Funções auxiliares que já devem existir no seu código
// Se não existirem, adicione estas versões básicas:

// Função para buscar vídeos da playlist
async function fetchPlaylistVideos(playlistId) {
    try {
        const response = await fetch(
            `https://www.googleapis.com/youtube/v3/playlistItems?part=snippet,contentDetails&maxResults=4&playlistId=${playlistId}&key=${YOUTUBE_CONFIG.API_KEY}`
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

// Função para formatar duração
function formatDuration(duration) {
    const match = duration.match(/PT(\d+H)?(\d+M)?(\d+S)?/);
    const hours = (match[1] || '').replace('H', '');
    const minutes = (match[2] || '').replace('M', '');
    const seconds = (match[3] || '').replace('S', '');
    
    let result = '';
    if (hours) result += hours.padStart(2, '0') + ':';
    result += (hours ? minutes.padStart(2, '0') : (minutes || '0')) + ':';
    result += seconds.padStart(2, '0');
    
    return result;
}

// Carregar vídeos quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    // Esperar um pouco para carregar o player primeiro
    setTimeout(() => {
        loadInternacionalVideos();
    }, 1500);
});

// ============================================
// MÉTODO ALTERNATIVO DE STREAM
// ============================================

async function tryAlternativeStreamMethod() {
    console.log('🎯 Tentando método alternativo...');
    
    showLoading('Tentando conexão alternativa...');
    
    // Método 1: Usar MediaSource API diretamente
    try {
        await tryMediaSourceDirect();
        return;
    } catch (error) {
        console.log('❌ MediaSource falhou:', error);
    }
    
    // Método 2: Usar fetch e blob
    try {
        await tryFetchAndBlob();
        return;
    } catch (error) {
        console.log('❌ Fetch e Blob falharam:', error);
    }
    
    // Método 3: Criar iframe como último recurso
    createIframeFallback();
}

async function tryMediaSourceDirect() {
    return new Promise((resolve, reject) => {
        if (!window.MediaSource) {
            reject(new Error('MediaSource não suportado'));
            return;
        }
        
        const mediaSource = new MediaSource();
        videoPlayer.src = URL.createObjectURL(mediaSource);
        
        mediaSource.addEventListener('sourceopen', () => {
            console.log('✅ MediaSource aberto');
            hideLoading();
            resolve();
        }, { once: true });
        
        setTimeout(() => reject(new Error('Timeout MediaSource')), 10000);
    });
}

async function tryFetchAndBlob() {
    // Simplesmente definir a URL diretamente
    videoPlayer.src = MAIN_STREAM_URL;
    videoPlayer.controls = true;
    
    return new Promise((resolve, reject) => {
        videoPlayer.addEventListener('loadeddata', () => {
            console.log('✅ Vídeo carregado via URL direta');
            hideLoading();
            updateStatus('TVM Internacional - Modo direto');
            resolve();
        }, { once: true });
        
        videoPlayer.addEventListener('error', () => {
            reject(new Error('Erro ao carregar vídeo'));
        }, { once: true });
        
        setTimeout(() => reject(new Error('Timeout')), 10000);
    });
}

function createIframeFallback() {
    console.log('🔄 Criando iframe como fallback...');
    
    const playerContainer = document.querySelector('.main-video-player');
    playerContainer.innerHTML = `
        <div style="width:100%; height:100%; position:relative;">
            <iframe 
                src="${MAIN_STREAM_URL}"
                style="width:100%; height:100%; border:none;"
                allow="autoplay; fullscreen"
                sandbox="allow-scripts allow-same-origin"
            ></iframe>
            <div style="position:absolute; top:10px; left:10px; background:rgba(0,0,0,0.7); color:white; padding:5px 10px; border-radius:5px;">
                Modo alternativo ativo
            </div>
        </div>
    `;
    
    hideLoading();
    updateStatus('TVM Internacional - Modo alternativo');
}
    </script>
</body>
</html>