<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Anúncios TVM</title>
    
    <!-- ESSENCIAL: Font Awesome para os ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Fonte Open Sans (usada no seu CSS) -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
    /* ============================================
       RESET E ESTILOS BÁSICOS
       ============================================ */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Open Sans', sans-serif;
        background: #0a1931;
        color: white;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    
    /* Botão para testar o painel (só para demonstração) */
    .test-button {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(135deg, #FF6B00, #FF4500);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        z-index: 100;
        box-shadow: 0 5px 15px rgba(255, 107, 0, 0.4);
        transition: all 0.3s;
    }
    
    .test-button:hover {
        transform: translateX(-50%) translateY(-2px);
        box-shadow: 0 8px 20px rgba(255, 107, 0, 0.6);
    }
    
    /* ============================================
       PAINEL ADMIN DE ANÚNCIOS - DESIGN PROFISSIONAL
       ============================================ */

    /* Overlay do painel */
    .admin-ad-panel {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        font-family: 'Open Sans', sans-serif;
    }

    .admin-panel-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
    }

    /* Conteúdo principal */
    .admin-panel-content {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 95%;
        max-width: 1200px;
        max-height: 90vh;
        background: linear-gradient(145deg, #0a1931, #1a2c4b);
        border-radius: 15px;
        border: 1px solid rgba(255, 107, 0, 0.3);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: panelSlideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes panelSlideIn {
        from {
            opacity: 0;
            transform: translate(-50%, -60%);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%);
        }
    }

    /* Header */
    .admin-panel-header {
        padding: 20px 30px;
        background: linear-gradient(90deg, #003A8F, #0050C3);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-shrink: 0;
    }

    .admin-panel-header h3 {
        color: white;
        margin: 0;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .admin-panel-close {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: rgba(255, 255, 255, 0.8);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .admin-panel-close:hover {
        background: rgba(255, 107, 0, 0.8);
        color: white;
        transform: rotate(90deg);
    }

    /* Body */
    .admin-panel-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px 30px;
    }

    /* Tabs */
    .admin-tabs {
        display: flex;
        gap: 5px;
        margin-bottom: 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding-bottom: 10px;
    }

    .admin-tab {
        background: rgba(255, 255, 255, 0.05);
        border: none;
        color: rgba(255, 255, 255, 0.7);
        padding: 12px 24px;
        border-radius: 8px 8px 0 0;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s;
        position: relative;
    }

    .admin-tab:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }

    .admin-tab.active {
        background: rgba(255, 107, 0, 0.2);
        color: white;
        border-bottom: 3px solid #FF6B00;
    }

    .tab-pane {
        display: none;
    }

    .tab-pane.active {
        display: block;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Formulário */
    .ad-form {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        padding: 25px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .form-group .sub-label {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.6);
        margin-top: 10px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: white;
        font-family: 'Open Sans', sans-serif;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #FF6B00;
        background: rgba(255, 107, 0, 0.05);
        box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .char-count {
        display: block;
        text-align: right;
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.8rem;
        margin-top: 5px;
    }

    .dimension-info {
        display: block;
        color: #FF6B00 !important;
        font-weight: 600;
    }

    /* Área de upload de imagem */
    .file-upload-area {
        border: 2px dashed rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }

    .file-upload-area:hover {
        border-color: #FF6B00;
        background: rgba(255, 107, 0, 0.03);
    }

    .file-upload-area i {
        font-size: 3rem;
        color: rgba(255, 255, 255, 0.3);
        margin-bottom: 15px;
        display: block;
    }

    .file-upload-area p {
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 10px;
        font-weight: 600;
    }

    .file-upload-area small {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.8rem;
    }

    /* Pré-visualização da imagem */
    .image-preview {
        margin-top: 15px;
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .image-preview img {
        width: 100%;
        max-height: 200px;
        object-fit: contain;
        display: block;
    }

    .remove-image {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(220, 53, 69, 0.9);
        color: white;
        border: none;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .remove-image:hover {
        background: #dc3545;
        transform: scale(1.1);
    }

    /* Checkboxes */
    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        margin-bottom: 10px;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
    }

    .checkbox-label input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    /* Botões do formulário */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-preview,
    .btn-cancel,
    .btn-save {
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
        border: none;
    }

    .btn-preview {
        background: rgba(0, 123, 255, 0.2);
        color: #007bff;
        border: 1px solid rgba(0, 123, 255, 0.3);
    }

    .btn-preview:hover {
        background: rgba(0, 123, 255, 0.3);
        color: white;
        transform: translateY(-2px);
    }

    .btn-cancel {
        background: rgba(108, 117, 125, 0.2);
        color: rgba(255, 255, 255, 0.7);
        border: 1px solid rgba(108, 117, 125, 0.3);
    }

    .btn-cancel:hover {
        background: rgba(108, 117, 125, 0.3);
        color: white;
    }

    .btn-save {
        background: linear-gradient(135deg, #FF6B00, #FF4500);
        color: white;
        border: none;
        box-shadow: 0 4px 15px rgba(255, 107, 0, 0.3);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 107, 0, 0.4);
        background: linear-gradient(135deg, #FF4500, #FF6B00);
    }

    /* Lista de anúncios (Aba 2) */
    .manage-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .search-box {
        flex: 1;
        min-width: 300px;
        position: relative;
    }

    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.5);
    }

    .search-box input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: white;
    }

    .filter-actions {
        display: flex;
        gap: 10px;
    }

    .filter-actions select {
        padding: 10px 15px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: white;
        min-width: 150px;
    }

    .btn-refresh {
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.7);
        width: 44px;
        height: 44px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .btn-refresh:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        transform: rotate(180deg);
    }

    /* Tabela de anúncios */
    .ads-list-container {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .ads-list-header {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr;
        padding: 15px 20px;
        background: rgba(0, 0, 0, 0.2);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        font-weight: 600;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
    }

    .ads-list {
        max-height: 400px;
        overflow-y: auto;
    }

    .ad-item {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr;
        padding: 15px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        align-items: center;
        transition: all 0.3s;
    }

    .ad-item:hover {
        background: rgba(255, 255, 255, 0.03);
    }

    .ad-item:last-child {
        border-bottom: none;
    }

    .ad-item-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .ad-item-image {
        width: 60px;
        height: 40px;
        object-fit: cover;
        border-radius: 4px;
    }

    .ad-item-details h5 {
        color: white;
        margin: 0 0 5px 0;
        font-size: 0.95rem;
    }

    .ad-item-details small {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.8rem;
    }

    /* Status badges */
    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        text-align: center;
        min-width: 80px;
    }

    .status-active {
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.3);
    }

    .status-inactive {
        background: rgba(108, 117, 125, 0.2);
        color: #6c757d;
        border: 1px solid rgba(108, 117, 125, 0.3);
    }

    .status-expired {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.3);
    }

    /* Botões de ação */
    .ad-actions {
        display: flex;
        gap: 8px;
    }

    .btn-action {
        background: none;
        border: none;
        color: rgba(255, 255, 255, 0.6);
        cursor: pointer;
        padding: 6px;
        border-radius: 4px;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-action:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }

    .btn-edit:hover {
        color: #007bff;
    }

    .btn-toggle:hover {
        color: #28a745;
    }

    .btn-delete:hover {
        color: #dc3545;
    }

    .btn-stats:hover {
        color: #17a2b8;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: rgba(255, 255, 255, 0.5);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        display: block;
        opacity: 0.5;
    }

    .empty-state p {
        font-size: 1.1rem;
    }

    /* Bulk actions */
    .bulk-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn-bulk {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.05);
        color: rgba(255, 255, 255, 0.8);
    }

    .btn-bulk:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        transform: translateY(-2px);
    }

    .btn-bulk.danger {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border-color: rgba(220, 53, 69, 0.3);
    }

    .btn-bulk.danger:hover {
        background: rgba(220, 53, 69, 0.3);
        color: white;
    }

    /* Estatísticas (Aba 3) */
    .stats-overview {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-info h4 {
        color: white;
        margin: 0;
        font-size: 1.8rem;
        font-weight: 700;
    }

    .stat-info p {
        color: rgba(255, 255, 255, 0.6);
        margin: 5px 0 0 0;
        font-size: 0.9rem;
    }

    /* Gráficos */
    .charts-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .chart-box {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .chart-box h5 {
        color: white;
        margin: 0 0 20px 0;
        font-size: 1rem;
    }

    /* Atividade recente */
    .recent-activity {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .recent-activity h5 {
        color: white;
        margin: 0 0 15px 0;
        font-size: 1rem;
    }

    .activity-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-item i {
        color: #FF6B00;
        font-size: 0.9rem;
    }

    .activity-item span {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
    }

    /* Footer do painel */
    .admin-panel-footer {
        padding: 15px 30px;
        background: rgba(0, 0, 0, 0.2);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        text-align: center;
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    /* Modal de preview */
    .preview-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .preview-modal::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(5px);
    }

    .preview-modal-content {
        position: relative;
        background: #0a1931;
        border-radius: 15px;
        width: 90%;
        max-width: 800px;
        max-height: 90vh;
        overflow: hidden;
        border: 1px solid rgba(255, 107, 0, 0.3);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8);
        animation: modalSlideIn 0.3s ease;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .preview-modal-header {
        padding: 20px 30px;
        background: linear-gradient(90deg, #003A8F, #0050C3);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .preview-modal-header h4 {
        color: white;
        margin: 0;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .preview-close {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: rgba(255, 255, 255, 0.8);
        width: 35px;
        height: 35px;
        border-radius: 50%;
        font-size: 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .preview-close:hover {
        background: rgba(255, 107, 0, 0.8);
        color: white;
        transform: rotate(90deg);
    }

    .preview-modal-body {
        padding: 30px;
        overflow-y: auto;
        max-height: calc(90vh - 75px);
    }

    /* Responsividade */
    @media (max-width: 992px) {
        .admin-panel-content {
            width: 98%;
            height: 95vh;
            max-height: 95vh;
        }
        
        .ads-list-header,
        .ad-item {
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
        }
        
        .ads-list-header .list-col:nth-child(6),
        .ad-item .list-col:nth-child(6) {
            display: none;
        }
        
        .charts-container {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .admin-panel-header {
            padding: 15px 20px;
        }
        
        .admin-panel-body {
            padding: 15px 20px;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .ads-list-header,
        .ad-item {
            grid-template-columns: 2fr 1fr 1fr 1fr;
        }
        
        .ads-list-header .list-col:nth-child(5),
        .ad-item .list-col:nth-child(5) {
            display: none;
        }
        
        .manage-header {
            flex-direction: column;
            align-items: stretch;
        }
        
        .search-box {
            min-width: auto;
        }
    }

    @media (max-width: 576px) {
        .admin-tabs {
            flex-direction: column;
        }
        
        .admin-tab {
            border-radius: 8px;
            margin-bottom: 5px;
        }
        
        .ads-list-header,
        .ad-item {
            grid-template-columns: 2fr 1fr 1fr;
        }
        
        .ads-list-header .list-col:nth-child(4),
        .ad-item .list-col:nth-child(4) {
            display: none;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-preview,
        .btn-cancel,
        .btn-save {
            width: 100%;
            justify-content: center;
        }
    }
    </style>
</head>
<body>
    <!-- Botão para testar o painel -->
    <button class="test-button" onclick="AdManagementSystem.toggleAdminPanel()">
        <i class="fas fa-ad"></i> Abrir Painel de Anúncios (Ctrl+Alt+A)
    </button>

    <!-- Painel de Anúncios -->
    <div class="admin-ad-panel" id="adminAdPanel" style="display: none;">
        <div class="admin-panel-overlay" id="adminPanelOverlay"></div>
        
        <div class="admin-panel-content">
            <div class="admin-panel-header">
                <h3><i class="fas fa-ad"></i> Gerenciador de Anúncios TVM</h3>
                <button class="admin-panel-close" id="closeAdminPanel">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="admin-panel-body">
                <!-- Abas -->
                <div class="admin-tabs">
                    <button class="admin-tab active" data-tab="create">Criar Anúncio</button>
                    <button class="admin-tab" data-tab="manage">Gerenciar Anúncios</button>
                    <button class="admin-tab" data-tab="stats">Estatísticas</button>
                </div>
                
                <!-- Conteúdo das abas -->
                <div class="admin-tab-content">
                    <!-- Aba 1: Criar Anúncio -->
                    <div class="tab-pane active" id="tab-create">
                        <div class="ad-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="adTitle">Título do Anúncio *</label>
                                    <input type="text" id="adTitle" placeholder="Ex: Parceiro Premium TVM" maxlength="50">
                                    <small class="char-count" id="titleCount">0/50</small>
                                </div>
                                
                                <div class="form-group">
                                    <label for="adCampaign">Campanha / Empresa</label>
                                    <input type="text" id="adCampaign" placeholder="Nome da empresa">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="adDescription">Descrição (opcional)</label>
                                <textarea id="adDescription" placeholder="Breve descrição do anúncio..." rows="2" maxlength="150"></textarea>
                                <small class="char-count" id="descCount">0/150</small>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="adImage">Imagem do Anúncio *</label>
                                    <div class="file-upload-area" id="imageUploadArea">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p>Arraste uma imagem ou clique para selecionar</p>
                                        <small>Formatos: JPG, PNG, GIF (Tamanho máximo: 2MB)</small>
                                        <input type="file" id="adImage" accept="image/*" style="display: none;">
                                    </div>
                                    <div class="image-preview" id="imagePreview" style="display: none;">
                                        <img id="previewImage" src="" alt="Pré-visualização">
                                        <button type="button" class="remove-image" id="removeImage">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="adUrl">URL de Destino *</label>
                                    <input type="url" id="adUrl" placeholder="https://exemplo.com/promocao">
                                    
                                    <label for="adUrlText" class="sub-label">Texto do Link</label>
                                    <input type="text" id="adUrlText" placeholder="Saiba mais" value="Saiba mais">
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="adPosition">Posição no Site *</label>
                                    <select id="adPosition">
                                        <option value="hero">Após o Carrossel (728x90)</option>
                                        <option value="sidebar">Barra Lateral (300x600)</option>
                                        <option value="between-news">Entre Notícias (728x90)</option>
                                        <option value="between-videos">Entre Vídeos (300x250)</option>
                                        <option value="footer">Rodapé (970x90)</option>
                                    </select>
                                    <small class="dimension-info" id="dimensionInfo">Recomendado: 728x90 pixels</small>
                                </div>
                                
                                <div class="form-group">
                                    <label for="adDuration">Duração (dias) *</label>
                                    <input type="number" id="adDuration" min="1" max="365" value="30">
                                    <small>Máximo 1 ano (365 dias)</small>
                                </div>
                                
                                <div class="form-group">
                                    <label for="adPriority">Prioridade</label>
                                    <select id="adPriority">
                                        <option value="low">Baixa</option>
                                        <option value="normal" selected>Normal</option>
                                        <option value="high">Alta</option>
                                        <option value="premium">Premium</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" id="adActive" checked>
                                    <span>Ativar anúncio imediatamente</span>
                                </label>
                                
                                <label class="checkbox-label">
                                    <input type="checkbox" id="adOpenNewTab">
                                    <span>Abrir link em nova aba</span>
                                </label>
                            </div>
                            
                            <div class="form-actions">
                                <button class="btn-preview" id="previewAd">
                                    <i class="fas fa-eye"></i> Pré-visualizar
                                </button>
                                <button class="btn-cancel" id="cancelAd">
                                    <i class="fas fa-times"></i> Cancelar
                                </button>
                                <button class="btn-save" id="saveAd">
                                    <i class="fas fa-save"></i> Salvar Anúncio
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Aba 2: Gerenciar Anúncios -->
                    <div class="tab-pane" id="tab-manage">
                        <div class="manage-header">
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchAds" placeholder="Buscar anúncios...">
                            </div>
                            
                            <div class="filter-actions">
                                <select id="filterStatus">
                                    <option value="all">Todos os status</option>
                                    <option value="active">Ativos</option>
                                    <option value="inactive">Inativos</option>
                                    <option value="expired">Expirados</option>
                                </select>
                                
                                <button class="btn-refresh" id="refreshAds">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="ads-list-container">
                            <div class="ads-list-header">
                                <div class="list-col">Anúncio</div>
                                <div class="list-col">Posição</div>
                                <div class="list-col">Status</div>
                                <div class="list-col">Visualizações</div>
                                <div class="list-col">Cliques</div>
                                <div class="list-col">Ações</div>
                            </div>
                            
                            <div class="ads-list" id="adsList">
                                <!-- Anúncios serão carregados aqui -->
                                <div class="empty-state">
                                    <i class="fas fa-ad"></i>
                                    <p>Nenhum anúncio cadastrado</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bulk-actions">
                            <button class="btn-bulk" id="exportAds">
                                <i class="fas fa-download"></i> Exportar
                            </button>
                            <button class="btn-bulk danger" id="deleteExpired">
                                <i class="fas fa-trash"></i> Limpar Expirados
                            </button>
                        </div>
                    </div>
                    
                    <!-- Aba 3: Estatísticas -->
                    <div class="tab-pane" id="tab-stats">
                        <div class="stats-overview">
                            <div class="stat-card">
                                <div class="stat-icon" style="background: rgba(0, 123, 255, 0.1);">
                                    <i class="fas fa-ad" style="color: #007bff;"></i>
                                </div>
                                <div class="stat-info">
                                    <h4 id="totalAds">0</h4>
                                    <p>Anúncios Ativos</p>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon" style="background: rgba(40, 167, 69, 0.1);">
                                    <i class="fas fa-eye" style="color: #28a745;"></i>
                                </div>
                                <div class="stat-info">
                                    <h4 id="totalImpressions">0</h4>
                                    <p>Total de Impressões</p>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1);">
                                    <i class="fas fa-mouse-pointer" style="color: #ffc107;"></i>
                                </div>
                                <div class="stat-info">
                                    <h4 id="totalClicks">0</h4>
                                    <p>Total de Cliques</p>
                                </div>
                            </div>
                            
                            <div class="stat-card">
                                <div class="stat-icon" style="background: rgba(220, 53, 69, 0.1);">
                                    <i class="fas fa-chart-line" style="color: #dc3545;"></i>
                                </div>
                                <div class="stat-info">
                                    <h4 id="ctrRate">0%</h4>
                                    <p>Taxa de Cliques (CTR)</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="charts-container">
                            <div class="chart-box">
                                <h5>Impressões por Dia (7 dias)</h5>
                                <canvas id="impressionsChart"></canvas>
                            </div>
                            
                            <div class="chart-box">
                                <h5>Cliques por Posição</h5>
                                <canvas id="clicksChart"></canvas>
                            </div>
                        </div>
                        
                        <div class="recent-activity">
                            <h5>Atividade Recente</h5>
                            <div id="recentActivity">
                                <div class="activity-item">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Carregando atividades...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="admin-panel-footer">
                <small>Sistema de Anúncios TVM • Última atualização: <span id="lastUpdate">--:--</span></small>
            </div>
        </div>
    </div>
    
    <!-- Modal de Pré-visualização -->
    <div class="preview-modal" id="previewModal" style="display: none;">
        <div class="preview-modal-content">
            <div class="preview-modal-header">
                <h4><i class="fas fa-eye"></i> Pré-visualização do Anúncio</h4>
                <button class="preview-close" id="closePreview">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="preview-modal-body" id="previewContent">
                <!-- Conteúdo do preview será injetado aqui -->
            </div>
        </div>
    </div>

    <script>
        // ============================================
        // SISTEMA COMPLETO DE GERENCIAMENTO DE ANÚNCIOS
        // ============================================

        const AdManagementSystem = {
            // Configuração
            config: {
                storageKey: 'tvm_ads_v2',
                maxFileSize: 2 * 1024 * 1024, // 2MB
                supportedFormats: ['image/jpeg', 'image/png', 'image/gif', 'image/webp']
            },
            
            // Estado
            state: {
                ads: [],
                currentAd: null,
                filteredAds: [],
                searchTerm: '',
                filterStatus: 'all'
            },
            
            // Inicialização
            init() {
                console.log('🚀 Inicializando sistema de anúncios...');
                
                this.loadAds();
                this.setupEventListeners();
                this.setupTabs();
                this.setupFileUpload();
                this.updateStats();
                
                // Atualizar timestamp
                document.getElementById('lastUpdate').textContent = 
                    new Date().toLocaleTimeString('pt-PT', { hour: '2-digit', minute: '2-digit' });
                
                console.log('✅ Sistema de anúncios inicializado');
            },
            
            // Carregar anúncios
            loadAds() {
                const saved = localStorage.getItem(this.config.storageKey);
                if (saved) {
                    try {
                        this.state.ads = JSON.parse(saved);
                        this.filterExpiredAds();
                        this.renderAdsList();
                    } catch (e) {
                        console.error('❌ Erro ao carregar anúncios:', e);
                        this.state.ads = [];
                    }
                }
            },
            
            // Salvar anúncios
            saveAds() {
                localStorage.setItem(this.config.storageKey, JSON.stringify(this.state.ads));
            },
            
            // Filtrar anúncios expirados
            filterExpiredAds() {
                const now = Date.now();
                this.state.ads = this.state.ads.filter(ad => {
                    if (ad.status === 'expired') return true;
                    if (ad.expiresAt < now) {
                        ad.status = 'expired';
                        return true;
                    }
                    return ad.status !== 'expired';
                });
                this.saveAds();
            },
            
            // Configurar abas
            setupTabs() {
                const tabs = document.querySelectorAll('.admin-tab');
                const panes = document.querySelectorAll('.tab-pane');
                
                tabs.forEach(tab => {
                    tab.addEventListener('click', () => {
                        // Remover classe active de todas as abas
                        tabs.forEach(t => t.classList.remove('active'));
                        panes.forEach(p => p.classList.remove('active'));
                        
                        // Adicionar classe active à aba clicada
                        tab.classList.add('active');
                        const tabId = tab.dataset.tab;
                        document.getElementById(`tab-${tabId}`).classList.add('active');
                        
                        // Atualizar conteúdo conforme a aba
                        if (tabId === 'manage') {
                            this.renderAdsList();
                        } else if (tabId === 'stats') {
                            this.updateStats();
                        }
                    });
                });
            },
            
            // Configurar upload de arquivo
            setupFileUpload() {
                const uploadArea = document.getElementById('imageUploadArea');
                const fileInput = document.getElementById('adImage');
                const preview = document.getElementById('imagePreview');
                const previewImage = document.getElementById('previewImage');
                const removeBtn = document.getElementById('removeImage');
                
                if (!uploadArea) return;
                
                // Clique na área de upload
                uploadArea.addEventListener('click', () => fileInput.click());
                
                // Drag and drop
                uploadArea.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadArea.style.borderColor = '#FF6B00';
                    uploadArea.style.background = 'rgba(255, 107, 0, 0.05)';
                });
                
                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.style.borderColor = '';
                    uploadArea.style.background = '';
                });
                
                uploadArea.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadArea.style.borderColor = '';
                    uploadArea.style.background = '';
                    
                    const file = e.dataTransfer.files[0];
                    if (file && this.validateImage(file)) {
                        this.previewImageFile(file, previewImage, preview);
                    }
                });
                
                // Mudança no input de arquivo
                fileInput.addEventListener('change', (e) => {
                    const file = e.target.files[0];
                    if (file && this.validateImage(file)) {
                        this.previewImageFile(file, previewImage, preview);
                    }
                });
                
                // Remover imagem
                removeBtn.addEventListener('click', () => {
                    preview.style.display = 'none';
                    fileInput.value = '';
                    uploadArea.style.display = 'block';
                });
            },
            
            // Validar imagem
            validateImage(file) {
                // Verificar formato
                if (!this.config.supportedFormats.includes(file.type)) {
                    alert('❌ Formato não suportado. Use JPG, PNG, GIF ou WebP.');
                    return false;
                }
                
                // Verificar tamanho
                if (file.size > this.config.maxFileSize) {
                    alert('❌ Imagem muito grande. Tamanho máximo: 2MB.');
                    return false;
                }
                
                return true;
            },
            
            // Pré-visualizar imagem
            previewImageFile(file, previewImage, previewContainer) {
                const reader = new FileReader();
                
                reader.onload = (e) => {
                    previewImage.src = e.target.result;
                    previewContainer.style.display = 'block';
                    document.getElementById('imageUploadArea').style.display = 'none';
                };
                
                reader.readAsDataURL(file);
            },
            
            // Configurar event listeners
            setupEventListeners() {
                // Abrir/fechar painel
                document.addEventListener('keydown', (e) => {
                    if (e.ctrlKey && e.altKey && e.key === 'a') {
                        this.toggleAdminPanel();
                    }
                });
                
                // Fechar painel
                document.getElementById('closeAdminPanel').addEventListener('click', () => {
                    this.hideAdminPanel();
                });
                
                document.getElementById('adminPanelOverlay').addEventListener('click', () => {
                    this.hideAdminPanel();
                });
                
                // Contadores de caracteres
                const titleInput = document.getElementById('adTitle');
                const descInput = document.getElementById('adDescription');
                
                if (titleInput) {
                    titleInput.addEventListener('input', () => {
                        document.getElementById('titleCount').textContent = 
                            `${titleInput.value.length}/50`;
                    });
                }
                
                if (descInput) {
                    descInput.addEventListener('input', () => {
                        document.getElementById('descCount').textContent = 
                            `${descInput.value.length}/150`;
                    });
                }
                
                // Mudança de posição
                const positionSelect = document.getElementById('adPosition');
                if (positionSelect) {
                    positionSelect.addEventListener('change', () => {
                        const dimensions = {
                            'hero': '728x90 pixels',
                            'sidebar': '300x600 pixels',
                            'between-news': '728x90 pixels',
                            'between-videos': '300x250 pixels',
                            'footer': '970x90 pixels'
                        };
                        document.getElementById('dimensionInfo').textContent = 
                            `Recomendado: ${dimensions[positionSelect.value]}`;
                    });
                }
                
                // Salvar anúncio
                document.getElementById('saveAd').addEventListener('click', () => {
                    this.saveNewAd();
                });
                
                // Pré-visualizar
                document.getElementById('previewAd').addEventListener('click', () => {
                    this.showPreview();
                });
                
                // Fechar preview
                document.getElementById('closePreview').addEventListener('click', () => {
                    this.hidePreview();
                });
                
                // Cancelar
                document.getElementById('cancelAd').addEventListener('click', () => {
                    this.resetForm();
                });
                
                // Busca
                const searchInput = document.getElementById('searchAds');
                if (searchInput) {
                    searchInput.addEventListener('input', (e) => {
                        this.state.searchTerm = e.target.value.toLowerCase();
                        this.filterAds();
                        this.renderAdsList();
                    });
                }
                
                // Filtro de status
                const filterSelect = document.getElementById('filterStatus');
                if (filterSelect) {
                    filterSelect.addEventListener('change', (e) => {
                        this.state.filterStatus = e.target.value;
                        this.filterAds();
                        this.renderAdsList();
                    });
                }
                
                // Atualizar lista
                document.getElementById('refreshAds').addEventListener('click', () => {
                    this.loadAds();
                    this.renderAdsList();
                });
                
                // Exportar
                document.getElementById('exportAds').addEventListener('click', () => {
                    this.exportAds();
                });
                
                // Limpar expirados
                document.getElementById('deleteExpired').addEventListener('click', () => {
                    this.deleteExpiredAds();
                });
                
                // Fechar com ESC
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        this.hideAdminPanel();
                        this.hidePreview();
                    }
                });
            },
            
            // Mostrar/ocultar painel
            toggleAdminPanel() {
                const panel = document.getElementById('adminAdPanel');
                if (panel.style.display === 'none') {
                    panel.style.display = 'block';
                    document.body.style.overflow = 'hidden';
                } else {
                    this.hideAdminPanel();
                }
            },
            
            hideAdminPanel() {
                document.getElementById('adminAdPanel').style.display = 'none';
                document.body.style.overflow = 'auto';
                this.resetForm();
            },
            
            // Resetar formulário
            resetForm() {
                document.getElementById('adTitle').value = '';
                document.getElementById('adCampaign').value = '';
                document.getElementById('adDescription').value = '';
                document.getElementById('adUrl').value = '';
                document.getElementById('adUrlText').value = 'Saiba mais';
                document.getElementById('adDuration').value = '30';
                document.getElementById('adPriority').value = 'normal';
                document.getElementById('adActive').checked = true;
                document.getElementById('adOpenNewTab').checked = false;
                
                const uploadArea = document.getElementById('imageUploadArea');
                const preview = document.getElementById('imagePreview');
                const fileInput = document.getElementById('adImage');
                
                uploadArea.style.display = 'block';
                preview.style.display = 'none';
                fileInput.value = '';
                
                document.getElementById('titleCount').textContent = '0/50';
                document.getElementById('descCount').textContent = '0/150';
            },
            
            // Salvar novo anúncio
            // No método saveNewAd() do AdManagementSystem:
saveNewAd() {
    // ... validação anterior ...
    
    // Criar objeto de dados
    const adData = {
        title: title,
        campaign: document.getElementById('adCampaign').value.trim(),
        description: document.getElementById('adDescription').value.trim(),
        image: e.target.result, // Base64 da imagem
        url: url,
        url_text: document.getElementById('adUrlText').value.trim() || 'Saiba mais',
        position: position,
        duration: parseInt(document.getElementById('adDuration').value),
        priority: document.getElementById('adPriority').value,
        status: document.getElementById('adActive').checked ? 'active' : 'inactive',
        open_new_tab: document.getElementById('adOpenNewTab').checked
    };
    
    // Enviar para API
    fetch('api/save_ad.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(adData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Anúncio salvo com sucesso!');
            this.loadAdsFromAPI(); // Carregar anúncios atualizados
            this.resetForm();
            document.querySelector('[data-tab="manage"]').click();
        } else {
            alert('❌ Erro ao salvar: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('❌ Erro de conexão ao salvar anúncio');
    });
},
            
            // Editar anúncio
            editAd(adId) {
                const ad = this.state.ads.find(a => a.id === adId);
                if (!ad) return;
                
                this.state.currentAd = ad;
                
                // Preencher formulário
                document.getElementById('adTitle').value = ad.title;
                document.getElementById('adCampaign').value = ad.campaign || '';
                document.getElementById('adDescription').value = ad.description || '';
                document.getElementById('adUrl').value = ad.url;
                document.getElementById('adUrlText').value = ad.urlText || 'Saiba mais';
                document.getElementById('adPosition').value = ad.position;
                document.getElementById('adDuration').value = Math.ceil((ad.expiresAt - ad.createdAt) / (1000 * 60 * 60 * 24));
                document.getElementById('adPriority').value = ad.priority || 'normal';
                document.getElementById('adActive').checked = ad.status === 'active';
                document.getElementById('adOpenNewTab').checked = ad.openNewTab || false;
                
                // Mostrar preview da imagem
                const previewImage = document.getElementById('previewImage');
                const preview = document.getElementById('imagePreview');
                const uploadArea = document.getElementById('imageUploadArea');
                
                previewImage.src = ad.image;
                preview.style.display = 'block';
                uploadArea.style.display = 'none';
                
                // Ir para aba de criação
                document.querySelector('[data-tab="create"]').click();
                
                // Scroll para o topo
                document.querySelector('.admin-panel-body').scrollTop = 0;
            },
            
            // Alternar status do anúncio
            toggleAdStatus(adId) {
                const ad = this.state.ads.find(a => a.id === adId);
                if (!ad) return;
                
                if (ad.status === 'expired') {
                    alert('⚠️ Não é possível ativar um anúncio expirado.');
                    return;
                }
                
                ad.status = ad.status === 'active' ? 'inactive' : 'active';
                this.saveAds();
                this.renderAdsList();
                this.updateStats();
                
                alert(`✅ Anúncio ${ad.status === 'active' ? 'ativado' : 'desativado'} com sucesso!`);
            },
            
            // Ver estatísticas do anúncio
            viewAdStats(adId) {
                const ad = this.state.ads.find(a => a.id === adId);
                if (!ad) return;
                
                const ctr = ad.impressions > 0 ? ((ad.clicks / ad.impressions) * 100).toFixed(2) : 0;
                
                alert(`📊 Estatísticas do Anúncio:
                
📌 Título: ${ad.title}
🎯 Campanha: ${ad.campaign || 'Não especificada'}
📍 Posição: ${ad.position}
📈 Status: ${ad.status}
👁️ Impressões: ${ad.impressions.toLocaleString()}
🖱️ Cliques: ${ad.clicks.toLocaleString()}
📊 CTR: ${ctr}%
⏰ Criado em: ${new Date(ad.createdAt).toLocaleDateString('pt-PT')}
⌛ Expira em: ${new Date(ad.expiresAt).toLocaleDateString('pt-PT')}
                `);
            },
            
            // Excluir anúncio
            deleteAd(adId) {
                if (!confirm('⚠️ Tem certeza que deseja excluir este anúncio? Esta ação não pode ser desfeita.')) {
                    return;
                }
                
                this.state.ads = this.state.ads.filter(a => a.id !== adId);
                this.saveAds();
                this.renderAdsList();
                this.updateStats();
                
                alert('✅ Anúncio excluído com sucesso!');
            },
            
            // Excluir anúncios expirados
            deleteExpiredAds() {
                const expiredCount = this.state.ads.filter(a => a.status === 'expired').length;
                
                if (expiredCount === 0) {
                    alert('ℹ️ Não há anúncios expirados para excluir.');
                    return;
                }
                
                if (!confirm(`⚠️ Tem certeza que deseja excluir ${expiredCount} anúncio(s) expirado(s)?`)) {
                    return;
                }
                
                this.state.ads = this.state.ads.filter(a => a.status !== 'expired');
                this.saveAds();
                this.renderAdsList();
                this.updateStats();
                
                alert(`✅ ${expiredCount} anúncio(s) expirado(s) excluído(s) com sucesso!`);
            },
            
            // Exportar anúncios
            exportAds() {
                const dataStr = JSON.stringify(this.state.ads, null, 2);
                const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
                
                const exportFileDefaultName = `tvm-ads-${new Date().toISOString().split('T')[0]}.json`;
                
                const linkElement = document.createElement('a');
                linkElement.setAttribute('href', dataUri);
                linkElement.setAttribute('download', exportFileDefaultName);
                linkElement.click();
                
                alert(`✅ ${this.state.ads.length} anúncios exportados com sucesso!`);
            },
            
            // Atualizar estatísticas
            updateStats() {
                const activeAds = this.state.ads.filter(a => a.status === 'active').length;
                const totalImpressions = this.state.ads.reduce((sum, ad) => sum + ad.impressions, 0);
                const totalClicks = this.state.ads.reduce((sum, ad) => sum + ad.clicks, 0);
                const ctr = totalImpressions > 0 ? ((totalClicks / totalImpressions) * 100).toFixed(2) : 0;
                
                document.getElementById('totalAds').textContent = activeAds;
                document.getElementById('totalImpressions').textContent = totalImpressions.toLocaleString();
                document.getElementById('totalClicks').textContent = totalClicks.toLocaleString();
                document.getElementById('ctrRate').textContent = `${ctr}%`;
                
                // Atualizar atividade recente
                this.updateRecentActivity();
            },
            
            // Atualizar atividade recente
            updateRecentActivity() {
                const activityList = document.getElementById('recentActivity');
                if (!activityList) return;
                
                // Ordenar por data de criação (mais recentes primeiro)
                const recentAds = [...this.state.ads]
                    .sort((a, b) => b.createdAt - a.createdAt)
                    .slice(0, 5);
                
                if (recentAds.length === 0) {
                    activityList.innerHTML = `
                        <div class="activity-item">
                            <i class="fas fa-info-circle"></i>
                            <span>Nenhuma atividade recente</span>
                        </div>
                    `;
                    return;
                }
                
                activityList.innerHTML = recentAds.map(ad => {
                    const timeAgo = this.getTimeAgo(ad.createdAt);
                    const action = ad.status === 'active' ? 'publicado' : 'salvo';
                    
                    return `
                        <div class="activity-item">
                            <i class="fas fa-ad"></i>
                            <span>Anúncio "${ad.title}" ${action} ${timeAgo}</span>
                        </div>
                    `;
                }).join('');
            },
            
            // Calcular tempo decorrido
            getTimeAgo(timestamp) {
                const now = Date.now();
                const diff = now - timestamp;
                
                const minutes = Math.floor(diff / (1000 * 60));
                const hours = Math.floor(diff / (1000 * 60 * 60));
                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                
                if (minutes < 1) return 'agora mesmo';
                if (minutes < 60) return `há ${minutes} min`;
                if (hours < 24) return `há ${hours} h`;
                if (days === 1) return 'há 1 dia';
                return `há ${days} dias`;
            },
            
            // Mostrar pré-visualização
            showPreview() {
                const title = document.getElementById('adTitle').value.trim();
                const imageInput = document.getElementById('adImage');
                
                if (!title || !imageInput.files[0]) {
                    alert('⚠️ Preencha o título e selecione uma imagem para pré-visualizar.');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = (e) => {
                    const position = document.getElementById('adPosition').value;
                    const dimensions = {
                        'hero': '728x90',
                        'sidebar': '300x600',
                        'between-news': '728x90',
                        'between-videos': '300x250',
                        'footer': '970x90'
                    }[position];
                    
                    const previewContent = document.getElementById('previewContent');
                    previewContent.innerHTML = `
                        <div class="ad-preview" style="max-width: ${dimensions.split('x')[0]}px; margin: 0 auto;">
                            <div class="preview-header">
                                <h5>Pré-visualização (${dimensions})</h5>
                                <small>Como aparecerá no site</small>
                            </div>
                            
                            <div class="preview-ad" style="
                                background: linear-gradient(135deg, rgba(255,107,0,0.1), rgba(0,58,143,0.1));
                                border-radius: 10px;
                                padding: ${position === 'sidebar' ? '20px' : '15px'};
                                margin: 20px 0;
                                border: 1px solid rgba(255,107,0,0.2);
                            ">
                                <div style="display: ${position === 'sidebar' ? 'block' : 'flex'}; align-items: center; gap: 20px;">
                                    <img src="${e.target.result}" alt="${title}" 
                                         style="
                                             width: ${position === 'sidebar' ? '100%' : '120px'};
                                             height: ${position === 'sidebar' ? 'auto' : '90px'};
                                             object-fit: cover;
                                             border-radius: 8px;
                                         ">
                                    
                                    <div style="flex: 1;">
                                        <div style="
                                            background: linear-gradient(135deg, #FF6B00, #FF4500);
                                            color: white;
                                            padding: 4px 10px;
                                            border-radius: 20px;
                                            font-size: 0.7rem;
                                            font-weight: 700;
                                            display: inline-block;
                                            margin-bottom: 10px;
                                        ">
                                            PATROCINADOR
                                        </div>
                                        
                                        <h4 style="color: white; margin: 0 0 8px 0; font-size: ${position === 'sidebar' ? '1.2rem' : '1rem'}">
                                            ${title}
                                        </h4>
                                        
                                        <p style="color: rgba(255,255,255,0.7); margin: 0 0 15px 0; font-size: 0.9rem;">
                                            ${document.getElementById('adDescription').value || 'Descrição do anúncio...'}
                                        </p>
                                        
                                        <a href="#" style="
                                            display: inline-block;
                                            background: rgba(255,255,255,0.1);
                                            color: white;
                                            padding: 8px 16px;
                                            border-radius: 6px;
                                            text-decoration: none;
                                            font-weight: 600;
                                            font-size: 0.9rem;
                                            border: 1px solid rgba(255,255,255,0.2);
                                        ">
                                            ${document.getElementById('adUrlText').value || 'Saiba mais'}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="preview-info" style="
                                background: rgba(255,255,255,0.05);
                                border-radius: 8px;
                                padding: 15px;
                                margin-top: 20px;
                                font-size: 0.85rem;
                                color: rgba(255,255,255,0.7);
                            ">
                                <p><strong>Informações do anúncio:</strong></p>
                                <p>• Posição: ${position}</p>
                                <p>• Duração: ${document.getElementById('adDuration').value} dias</p>
                                <p>• Prioridade: ${document.getElementById('adPriority').value}</p>
                                <p>• Status: ${document.getElementById('adActive').checked ? 'Ativo' : 'Inativo'}</p>
                                <p>• Nova aba: ${document.getElementById('adOpenNewTab').checked ? 'Sim' : 'Não'}</p>
                            </div>
                        </div>
                    `;
                    
                    document.getElementById('previewModal').style.display = 'flex';
                };
                
                reader.readAsDataURL(imageInput.files[0]);
            },
            
            // Ocultar pré-visualização
            hidePreview() {
                document.getElementById('previewModal').style.display = 'none';
            }
        };

        // Inicializar quando DOM carregar
        document.addEventListener('DOMContentLoaded', () => {
            AdManagementSystem.init();
        });

        // Expor para uso global
        window.AdManagementSystem = AdManagementSystem;
        // No AdManagementSystem:
loadAdsFromAPI() {
    fetch('api/get_ads.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.state.ads = data.ads;
                this.renderAdsList();
                this.updateStats();
            }
        })
        .catch(error => {
            console.error('Erro ao carregar anúncios:', error);
        });
}
    </script>
</body>
</html>