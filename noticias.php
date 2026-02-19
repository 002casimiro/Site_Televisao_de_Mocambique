<?php
// ============================================
// noticias.php - TUDO: Admin + Upload + Banco
// ============================================

// Se enviou formulário, processa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // SALVAR NOTÍCIA
    salvarNoticia();
}

// Se pediu para apagar
if (isset($_GET['apagar'])) {
    apagarNoticia($_GET['apagar']);
}

// FUNÇÃO: Salvar notícia
function salvarNoticia() {
    $uploadDir = 'assets/uploads/noticias/';
    
    // Criar pasta se não existir
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Processar imagem
    $imagemPath = '';
    
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
        $file = $_FILES['imagem'];
        
        // Validar
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowed)) {
            $erro = "Tipo de imagem inválido";
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $erro = "Imagem muito grande (máx 2MB)";
        } else {
            // Nome único
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'noticia_' . time() . '_' . uniqid() . '.' . $ext;
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $imagemPath = 'assets/uploads/noticias/' . $filename;
            }
        }
    }
    
    // Dados da notícia
    $noticia = [
        'id' => uniqid(),
        'titulo' => $_POST['titulo'] ?? '',
        'descricao' => $_POST['descricao'] ?? '',
        'imagem' => $imagemPath ?: ($_POST['imagem_url'] ?? ''),
        'fonte' => $_POST['fonte'] ?? 'site',
        'url' => $_POST['url'] ?? '',
        'data' => date('Y-m-d H:i:s'),
        'destaque' => isset($_POST['destaque']) ? true : false,
        'status' => 'ativo'
    ];
    
    // Salvar no JSON
    $noticias = carregarNoticias();
    array_unshift($noticias, $noticia); // Adiciona no início
  file_put_contents('db/noticias.json', json_encode($noticias, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    $sucesso = "✅ Notícia salva com sucesso!";
}

// FUNÇÃO: Apagar notícia
function apagarNoticia($id) {
    $noticias = carregarNoticias();
    $noticias = array_filter($noticias, function($n) use ($id) {
        return $n['id'] !== $id;
    });
    file_put_contents('db/noticias.json', json_encode(array_values($noticias), JSON_PRETTY_PRINT));
}

// FUNÇÃO: Carregar todas
function carregarNoticias() {
    if (!file_exists('db/noticias.json')) {
        // Criar arquivo com exemplo
        $exemplo = [[
            'id' => '1',
            'titulo' => 'TVM - Exemplo',
            'descricao' => 'Primeira notícia do site TVM',
            'imagem' => 'assets/images/placeholder.jpg',
            'fonte' => 'site',
            'url' => '',
            'data' => date('Y-m-d H:i:s'),
            'destaque' => true,
            'status' => 'ativo'
        ]];
        file_put_contents('db/noticias.json', json_encode($exemplo, JSON_PRETTY_PRINT));
        return $exemplo;
    }
    
    return json_decode(file_get_contents('db/noticias.json'), true) ?: [];
}

// Carregar notícias para mostrar
$todasNoticias = carregarNoticias();
$noticiasAtivas = array_filter($todasNoticias, function($n) {
    return ($n['status'] ?? 'ativo') === 'ativo';
});
// Adicione esta função no início do noticias.php
function limparCaminho($caminho) {
    return str_replace('\\/', '/', $caminho);
}

// E quando salvar a imagem:
$imagemPath = limparCaminho('assets/uploads/noticias/' . $filename);
// ============================================
// HTML DO FORMULÁRIO
// ============================================
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Notícias - TVM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            background: white; 
            border-radius: 15px; 
            padding: 30px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        h1 { 
            color: #003366; 
            border-bottom: 3px solid #FF6B00; 
            padding-bottom: 15px; 
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .tab {
            padding: 12px 25px;
            background: #f0f0f0;
            border: none;
            border-radius: 8px 8px 0 0;
            cursor: pointer;
            font-weight: 600;
            color: #666;
            transition: all 0.3s;
        }
        
        .tab.active {
            background: #003366;
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* ========== FORMULÁRIO ========== */
        .form-group { margin-bottom: 20px; }
        label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #333;
        }
        
        input, textarea, select { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
            font-size: 16px; 
        }
        
        textarea { min-height: 100px; resize: vertical; }
        
        /* ========== UPLOAD SIMPLES ========== */
        .upload-area {
            border: 3px dashed #0066CC;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            background: #f8fbff;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .upload-area:hover {
            border-color: #FF6B00;
            background: #fff4e6;
        }
        
        .upload-btn {
            background: #0066CC;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
        }
        
        .image-preview {
            max-width: 200px;
            margin: 15px auto;
            display: none;
        }
        
        .image-preview img {
            width: 100%;
            border-radius: 8px;
        }
        
        /* ========== LISTA DE NOTÍCIAS ========== */
        .noticias-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .noticia-item {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
        }
        
        .noticia-img {
            height: 150px;
            width: 100%;
            background-size: cover;
            background-position: center;
        }
        
        .noticia-content {
            padding: 15px;
        }
        
        .noticia-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        
        .btn {
            padding: 8px 15px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            flex: 1;
        }
        
        .btn-editar {
            background: #0066CC;
            color: white;
        }
        
        .btn-apagar {
            background: #dc3545;
            color: white;
        }
        
        /* ========== MENSAGENS ========== */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>
            <i class="fas fa-newspaper" style="color: #FF6B00;"></i>
            📰 Gestão de Notícias TVM
        </h1>
        
        <?php if (isset($sucesso)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $sucesso; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($erro)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $erro; ?>
            </div>
        <?php endif; ?>
        
        <div class="tabs">
            <button class="tab active" onclick="abrirTab('adicionar')">
                <i class="fas fa-plus"></i> Adicionar Notícia
            </button>
            <button class="tab" onclick="abrirTab('gerir')">
                <i class="fas fa-list"></i> Gerir Notícias (<?php echo count($noticiasAtivas); ?>)
            </button>
        </div>
        
        <!-- ABA 1: ADICIONAR NOTÍCIA -->
        <div id="adicionar" class="tab-content active">
            <form method="POST" enctype="multipart/form-data" onsubmit="return validarForm()">
                <div class="form-group">
                    <label for="titulo">
                        <i class="fas fa-heading"></i> Título da Notícia:
                    </label>
                    <input type="text" id="titulo" name="titulo" 
                           placeholder="Ex: TVM - Serviços Cívicos de Moçambique" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="descricao">
                        <i class="fas fa-align-left"></i> Descrição:
                    </label>
                    <textarea id="descricao" name="descricao" 
                              placeholder="Descreva a notícia..." 
                              required></textarea>
                </div>
                
                <div class="form-group">
                    <label>
                        <i class="fas fa-image"></i> Imagem da Notícia:
                    </label>
                    
                    <!-- ÁREA DE UPLOAD SIMPLES -->
                    <div class="upload-area" onclick="document.getElementById('imagemFile').click()">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 3rem; color: #0066CC;"></i>
                        <h3>Clique para escolher uma imagem</h3>
                        <p>Arraste ou clique para selecionar</p>
                        <p><small>Formatos: JPG, PNG, GIF (Max: 2MB)</small></p>
                        
                        <input type="file" id="imagemFile" name="imagem" 
                               accept="image/*" style="display: none;" 
                               onchange="mostrarPreview(this)">
                    </div>
                    
                    <!-- PREVIEW -->
                    <div class="image-preview" id="imagePreview">
                        <img id="previewImg" src="" alt="Preview">
                        <button type="button" onclick="removerImagem()" 
                                style="margin-top: 10px; padding: 8px 15px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">
                            <i class="fas fa-trash"></i> Remover
                        </button>
                    </div>
                    
                    <!-- URL ALTERNATIVA -->
                    <div style="margin-top: 20px;">
                        <p style="text-align: center; color: #666;">OU</p>
                        <input type="url" id="imagemUrl" name="imagem_url" 
                               placeholder="https://exemplo.com/imagem.jpg">
                        <small style="color: #888;">Use URL de imagem da internet</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="fonte">
                        <i class="fas fa-source"></i> Fonte:
                    </label>
                    <select id="fonte" name="fonte" required>
                        <option value="">Selecione a fonte</option>
                        <option value="linkedin">LinkedIn TVM</option>
                        <option value="facebook">Facebook TVM</option>
                        <option value="instagram">Instagram TVM</option>
                        <option value="site">Site Oficial TVM</option>
                        <option value="outro">Outra fonte</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="url">
                        <i class="fas fa-external-link-alt"></i> Link Original:
                    </label>
                    <input type="url" id="url" name="url" 
                           placeholder="https://www.linkedin.com/posts/..." 
                           required>
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" id="destaque" name="destaque">
                        <span>
                            <i class="fas fa-star" style="color: #FFD700;"></i> 
                            Marcar como Destaque
                        </span>
                    </label>
                </div>
                
                <button type="submit" class="upload-btn" style="width: 100%;">
                    <i class="fas fa-save"></i> Salvar Notícia
                </button>
            </form>
        </div>
        
        <!-- ABA 2: GERIR NOTÍCIAS -->
        <div id="gerir" class="tab-content">
            <h3>Todas as Notícias (<?php echo count($noticiasAtivas); ?>)</h3>
            
            <div class="noticias-grid">
                <?php foreach ($noticiasAtivas as $noticia): ?>
                <div class="noticia-item">
                    <div class="noticia-img" style="background-image: url('<?php echo $noticia['imagem']; ?>');"></div>
                    <div class="noticia-content">
                        <h4><?php echo htmlspecialchars(substr($noticia['titulo'], 0, 50)); ?>...</h4>
                        <p style="color: #666; font-size: 0.9rem;">
                            <?php echo date('d/m/Y H:i', strtotime($noticia['data'])); ?>
                            • <?php echo $noticia['fonte']; ?>
                            <?php if ($noticia['destaque']): ?>
                                <span style="color: #FF6B00; font-weight: bold;">⭐ Destaque</span>
                            <?php endif; ?>
                        </p>
                        
                        <div class="noticia-actions">
                            <button class="btn btn-editar" onclick="editarNoticia('<?php echo $noticia['id']; ?>')">
                                <i class="fas fa-edit"></i> Editar
                            </button>
                            <button class="btn btn-apagar" onclick="confirmarApagar('<?php echo $noticia['id']; ?>')">
                                <i class="fas fa-trash"></i> Apagar
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (empty($noticiasAtivas)): ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: #666;">
                    <i class="fas fa-newspaper" style="font-size: 3rem;"></i>
                    <h3>Nenhuma notícia ainda</h3>
                    <p>Adicione a primeira notícia usando a aba "Adicionar Notícia"</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // ============================================
        // FUNÇÕES SIMPLES
        // ============================================
        
        // Alternar abas
        function abrirTab(tabName) {
            // Esconder todas
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Mostrar selecionada
            document.getElementById(tabName).classList.add('active');
            
            // Ativar botão
            document.querySelectorAll('.tab').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Mostrar preview da imagem
        function mostrarPreview(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Remover imagem
        function removerImagem() {
            document.getElementById('imagemFile').value = '';
            document.getElementById('previewImg').src = '';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('imagemUrl').value = '';
        }
        
        // Validar formulário
        function validarForm() {
            const titulo = document.getElementById('titulo').value;
            const descricao = document.getElementById('descricao').value;
            const imagemFile = document.getElementById('imagemFile').files[0];
            const imagemUrl = document.getElementById('imagemUrl').value;
            
            if (!titulo || !descricao) {
                alert('Preencha título e descrição');
                return false;
            }
            
            if (!imagemFile && !imagemUrl) {
                alert('Selecione uma imagem ou informe uma URL');
                return false;
            }
            
            return true;
        }
        
        // Apagar notícia
        function confirmarApagar(id) {
            if (confirm('Tem certeza que quer apagar esta notícia?')) {
                window.location.href = 'noticias.php?apagar=' + id;
            }
        }
        
        // Editar notícia (simples - poderia ser mais complexo)
        function editarNoticia(id) {
            if (confirm('Edição simples: Vamos duplicar a notícia para editar?')) {
                // Aqui poderia carregar dados no formulário
                // Por enquanto só um alert
                alert('Para editar, apague e crie novamente (sistema simples).');
            }
        }
        
        // Inicializar
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Sistema de notícias carregado!');
        });
    </script>
</body>
</html>