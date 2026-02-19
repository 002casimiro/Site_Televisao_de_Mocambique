<?php
// admin_noticias.php
session_start();

// Verificar autenticação (simplificado)
$adminAutenticado = isset($_SESSION['admin']) && $_SESSION['admin'] === true;

if (!$adminAutenticado) {
    // Em produção, redirecionar para login
    echo "Acesso negado. Faça login primeiro.";
    exit;
}

// Caminho para o arquivo JSON
$arquivoNoticias = 'data/noticias.json';
$noticias = file_exists($arquivoNoticias) ? 
    json_decode(file_get_contents($arquivoNoticias), true) : [];

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    
    switch ($acao) {
        case 'adicionar':
            $novaNoticia = [
                'id' => time(),
                'titulo' => $_POST['titulo'],
                'categoria' => $_POST['categoria'],
                'resumo' => $_POST['resumo'],
                'conteudo' => $_POST['conteudo'],
                'imagem' => $_POST['imagem'],
                'autor' => $_POST['autor'],
                'data' => date('Y-m-d H:i:s'),
                'visualizacoes' => 0,
                'gostos' => 0,
                'comentarios' => 0,
                'destaque' => isset($_POST['destaque'])
            ];
            
            array_unshift($noticias, $novaNoticia);
            file_put_contents($arquivoNoticias, json_encode($noticias, JSON_PRETTY_PRINT));
            $mensagem = "Notícia adicionada com sucesso!";
            break;
            
        case 'editar':
            $id = (int)$_POST['id'];
            foreach ($noticias as &$noticia) {
                if ($noticia['id'] === $id) {
                    $noticia['titulo'] = $_POST['titulo'];
                    $noticia['categoria'] = $_POST['categoria'];
                    $noticia['resumo'] = $_POST['resumo'];
                    $noticia['conteudo'] = $_POST['conteudo'];
                    $noticia['imagem'] = $_POST['imagem'];
                    $noticia['destaque'] = isset($_POST['destaque']);
                    break;
                }
            }
            file_put_contents($arquivoNoticias, json_encode($noticias, JSON_PRETTY_PRINT));
            $mensagem = "Notícia atualizada com sucesso!";
            break;
            
        case 'eliminar':
            $id = (int)$_POST['id'];
            $noticias = array_filter($noticias, function($noticia) use ($id) {
                return $noticia['id'] !== $id;
            });
            file_put_contents($arquivoNoticias, json_encode(array_values($noticias), JSON_PRETTY_PRINT));
            $mensagem = "Notícia eliminada com sucesso!";
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVM - Painel de Notícias</title>
    <style>
        /* INCLUIR AQUI TODO O CSS DO SEU ARQUIVO ORIGINAL */
        
        /* ============================================
           PAINEL DE ADMINISTRAÇÃO - ESTILOS
           ============================================ */
        
        .painel-admin {
            margin-top: 100px;
            min-height: 100vh;
            background: linear-gradient(135deg, #0A0A0A 0%, #121212 100%);
            padding: 40px 0;
        }
        
        .cabecalho-admin {
            text-align: center;
            padding: 40px 20px;
            margin-bottom: 40px;
            background: rgba(255, 107, 0, 0.1);
            border-bottom: 3px solid #FF6B00;
        }
        
        .cabecalho-admin h1 {
            font-size: 2.5rem;
            color: white;
            margin-bottom: 15px;
        }
        
        .cabecalho-admin p {
            color: rgba(255, 255, 255, 0.8);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .container-admin {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }
        
        /* MENU LATERAL */
        .menu-lateral {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid rgba(255, 107, 0, 0.2);
            height: fit-content;
            position: sticky;
            top: 120px;
        }
        
        .menu-lateral h3 {
            color: #FF6B00;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .lista-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .item-menu {
            margin-bottom: 10px;
        }
        
        .botao-menu {
            width: 100%;
            padding: 15px 20px;
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.8);
            text-align: left;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1rem;
        }
        
        .botao-menu:hover,
        .botao-menu.ativo {
            background: rgba(255, 107, 0, 0.2);
            border-color: #FF6B00;
            color: white;
        }
        
        /* ESTATÍSTICAS */
        .cartoes-estatisticas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .cartao-estatistica {
            background: linear-gradient(135deg, rgba(255, 107, 0, 0.1), rgba(255, 69, 0, 0.05));
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            border: 1px solid rgba(255, 107, 0, 0.2);
        }
        
        .cartao-estatistica i {
            font-size: 2.5rem;
            color: #FF6B00;
            margin-bottom: 15px;
        }
        
        .cartao-estatistica .numero {
            font-size: 2.2rem;
            color: white;
            font-weight: 700;
            display: block;
            margin-bottom: 5px;
        }
        
        .cartao-estatistica .rotulo {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        /* FORMULÁRIO */
        .secao-formulario {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 107, 0, 0.2);
        }
        
        .secao-formulario h2 {
            color: #FF6B00;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .formulario-noticia {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .grupo-formulario {
            display: flex;
            flex-direction: column;
        }
        
        .grupo-formulario.full-width {
            grid-column: 1 / -1;
        }
        
        .grupo-formulario label {
            color: white;
            margin-bottom: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .grupo-formulario input,
        .grupo-formulario select,
        .grupo-formulario textarea {
            padding: 14px 18px;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .grupo-formulario input:focus,
        .grupo-formulario select:focus,
        .grupo-formulario textarea:focus {
            outline: none;
            border-color: #FF6B00;
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.2);
        }
        
        .grupo-formulario textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .grupo-formulario textarea#conteudo {
            min-height: 250px;
        }
        
        /* PRÉ-VISUALIZAÇÃO */
        .preview-imagem {
            width: 100%;
            height: 200px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            margin-top: 8px;
            overflow: hidden;
            border: 2px dashed rgba(255, 107, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .preview-imagem img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        
        .preview-imagem.vazia {
            flex-direction: column;
            color: rgba(255, 255, 255, 0.5);
        }
        
        /* LISTA DE NOTÍCIAS */
        .tabela-noticias {
            width: 100%;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(255, 107, 0, 0.2);
        }
        
        .tabela-noticias th {
            background: rgba(255, 107, 0, 0.2);
            color: white;
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
        }
        
        .tabela-noticias td {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.8);
        }
        
        .tabela-noticias tr:last-child td {
            border-bottom: none;
        }
        
        .tabela-noticias tr:hover {
            background: rgba(255, 107, 0, 0.1);
        }
        
        .celda-acao {
            display: flex;
            gap: 10px;
        }
        
        .botao-acao {
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }
        
        .botao-editar {
            background: rgba(0, 123, 255, 0.2);
            color: #007BFF;
            border: 1px solid rgba(0, 123, 255, 0.3);
        }
        
        .botao-editar:hover {
            background: rgba(0, 123, 255, 0.3);
        }
        
        .botao-eliminar {
            background: rgba(220, 53, 69, 0.2);
            color: #DC3545;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }
        
        .botao-eliminar:hover {
            background: rgba(220, 53, 69, 0.3);
        }
        
        .botao-principal {
            background: linear-gradient(135deg, #FF6B00, #FF4500);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1rem;
        }
        
        .botao-principal:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 107, 0, 0.3);
        }
        
        /* ALERTAS */
        .alerta {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideIn 0.3s ease;
        }
        
        .alerta.sucesso {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #28A745;
        }
        
        .alerta.erro {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #DC3545;
        }
        
        /* SWITCH */
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }
        
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(255, 255, 255, 0.1);
            transition: .4s;
            border-radius: 34px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: #FF6B00;
        }
        
        input:checked + .slider:before {
            transform: translateX(30px);
        }
        
        /* RESPONSIVIDADE */
        @media (max-width: 1200px) {
            .container-admin {
                grid-template-columns: 1fr;
            }
            
            .menu-lateral {
                position: static;
                margin-bottom: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .painel-admin {
                margin-top: 80px;
            }
            
            .cabecalho-admin h1 {
                font-size: 2rem;
            }
            
            .tabela-noticias {
                overflow-x: auto;
            }
            
            .tabela-noticias table {
                min-width: 800px;
            }
            
            .formulario-noticia {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .cabecalho-admin h1 {
                font-size: 1.8rem;
            }
            
            .cartoes-estatisticas {
                grid-template-columns: 1fr;
            }
        }
        
        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <main class="painel-admin">
        <div class="cabecalho-admin">
            <div class="container">
                <h1><i class="fas fa-newspaper"></i> Painel de Notícias TVM</h1>
                <p>Gerencie todas as notícias do site da Televisão de Moçambique</p>
            </div>
        </div>
        
        <div class="container container-admin">
            <!-- MENU LATERAL -->
            <aside class="menu-lateral">
                <h3><i class="fas fa-cogs"></i> Menu Admin</h3>
                <ul class="lista-menu">
                    <li class="item-menu">
                        <button class="botao-menu ativo" data-secao="adicionar">
                            <i class="fas fa-plus-circle"></i> Adicionar Notícia
                        </button>
                    </li>
                    <li class="item-menu">
                        <button class="botao-menu" data-secao="gerir">
                            <i class="fas fa-list"></i> Gerir Notícias
                        </button>
                    </li>
                    <li class="item-menu">
                        <button class="botao-menu" data-secao="estatisticas">
                            <i class="fas fa-chart-bar"></i> Estatísticas
                        </button>
                    </li>
                    <li class="item-menu">
                        <a href="noticias.php" class="botao-menu" target="_blank">
                            <i class="fas fa-eye"></i> Ver Site
                        </a>
                    </li>
                </ul>
            </aside>
            
            <!-- CONTEÚDO PRINCIPAL -->
            <div class="conteudo-principal">
                <?php if (isset($mensagem)): ?>
                    <div class="alerta sucesso">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $mensagem; ?>
                    </div>
                <?php endif; ?>
                
                <!-- ESTATÍSTICAS -->
                <div id="secao-estatisticas" class="secao-conteudo" style="display: none;">
                    <div class="cartoes-estatisticas">
                        <div class="cartao-estatistica">
                            <i class="fas fa-newspaper"></i>
                            <span class="numero"><?php echo count($noticias); ?></span>
                            <span class="rotulo">Notícias Publicadas</span>
                        </div>
                        
                        <div class="cartao-estatistica">
                            <i class="fas fa-eye"></i>
                            <span class="numero"><?php echo array_sum(array_column($noticias, 'visualizacoes')); ?></span>
                            <span class="rotulo">Total de Visualizações</span>
                        </div>
                        
                        <div class="cartao-estatistica">
                            <i class="fas fa-heart"></i>
                            <span class="numero"><?php echo array_sum(array_column($noticias, 'gostos')); ?></span>
                            <span class="rotulo">Total de Gostos</span>
                        </div>
                        
                        <div class="cartao-estatistica">
                            <i class="fas fa-comments"></i>
                            <span class="numero"><?php echo array_sum(array_column($noticias, 'comentarios')); ?></span>
                            <span class="rotulo">Comentários</span>
                        </div>
                    </div>
                </div>
                
                <!-- FORMULÁRIO ADICIONAR/EDITAR -->
                <div id="secao-adicionar" class="secao-conteudo">
                    <div class="secao-formulario">
                        <h2><i class="fas fa-edit"></i> <?php echo isset($_GET['editar']) ? 'Editar' : 'Adicionar'; ?> Notícia</h2>
                        
                        <form method="POST" class="formulario-noticia" id="formulario-noticia">
                            <input type="hidden" name="acao" value="<?php echo isset($_GET['editar']) ? 'editar' : 'adicionar'; ?>">
                            
                            <?php if (isset($_GET['editar'])): ?>
                                <input type="hidden" name="id" value="<?php echo $_GET['editar']; ?>">
                            <?php endif; ?>
                            
                            <div class="grupo-formulario">
                                <label for="titulo"><i class="fas fa-heading"></i> Título</label>
                                <input type="text" id="titulo" name="titulo" required 
                                       value="<?php echo isset($_GET['editar']) ? 
                                              htmlspecialchars(array_column($noticias, 'titulo', 'id')[$_GET['editar']] ?? '') : ''; ?>">
                            </div>
                            
                            <div class="grupo-formulario">
                                <label for="categoria"><i class="fas fa-tag"></i> Categoria</label>
                                <select id="categoria" name="categoria" required>
                                    <option value="">Selecione...</option>
                                    <option value="nacional">Nacional</option>
                                    <option value="politica">Política</option>
                                    <option value="economia">Economia</option>
                                    <option value="sociedade">Sociedade</option>
                                    <option value="desporto">Desporto</option>
                                    <option value="cultura">Cultura</option>
                                    <option value="internacional">Internacional</option>
                                </select>
                            </div>
                            
                            <div class="grupo-formulario">
                                <label for="autor"><i class="fas fa-user-edit"></i> Autor</label>
                                <input type="text" id="autor" name="autor" required 
                                       value="<?php echo isset($_GET['editar']) ? 
                                              htmlspecialchars(array_column($noticias, 'autor', 'id')[$_GET['editar']] ?? '') : 'Administrador TVM'; ?>">
                            </div>
                            
                            <div class="grupo-formulario full-width">
                                <label for="resumo"><i class="fas fa-align-left"></i> Resumo</label>
                                <textarea id="resumo" name="resumo" required rows="3"><?php echo isset($_GET['editar']) ? 
                                    htmlspecialchars(array_column($noticias, 'resumo', 'id')[$_GET['editar']] ?? '') : ''; ?></textarea>
                            </div>
                            
                            <div class="grupo-formulario full-width">
                                <label for="conteudo"><i class="fas fa-file-alt"></i> Conteúdo Completo</label>
                                <textarea id="conteudo" name="conteudo" required rows="10"><?php echo isset($_GET['editar']) ? 
                                    htmlspecialchars(array_column($noticias, 'conteudo', 'id')[$_GET['editar']] ?? '') : ''; ?></textarea>
                            </div>
                            
                            <div class="grupo-formulario">
                                <label for="imagem"><i class="fas fa-image"></i> URL da Imagem</label>
                                <input type="url" id="imagem" name="imagem" required 
                                       value="<?php echo isset($_GET['editar']) ? 
                                              htmlspecialchars(array_column($noticias, 'imagem', 'id')[$_GET['editar']] ?? '') : ''; ?>">
                            </div>
                            
                            <div class="grupo-formulario">
                                <label>Pré-visualização da Imagem</label>
                                <div class="preview-imagem vazia" id="preview-imagem">
                                    <i class="fas fa-image"></i>
                                    <span>Pré-visualização</span>
                                </div>
                            </div>
                            
                            <div class="grupo-formulario">
                                <label style="display: flex; justify-content: space-between; align-items: center;">
                                    <span><i class="fas fa-star"></i> Notícia em Destaque</span>
                                    <label class="switch">
                                        <input type="checkbox" name="destaque" id="destaque" 
                                            <?php echo (isset($_GET['editar']) && 
                                                     (array_column($noticias, 'destaque', 'id')[$_GET['editar']] ?? false)) ? 'checked' : ''; ?>>
                                        <span class="slider"></span>
                                    </label>
                                </label>
                                <small style="color: rgba(255,255,255,0.5); margin-top: 5px;">
                                    Notícias em destaque aparecem no topo da página.
                                </small>
                            </div>
                            
                            <div class="grupo-formulario full-width" style="text-align: right;">
                                <button type="submit" class="botao-principal">
                                    <i class="fas fa-paper-plane"></i>
                                    <?php echo isset($_GET['editar']) ? 'Atualizar Notícia' : 'Publicar Notícia'; ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- GERIR NOTÍCIAS -->
                <div id="secao-gerir" class="secao-conteudo" style="display: none;">
                    <div class="secao-formulario">
                        <h2><i class="fas fa-list"></i> Gerir Notícias (<?php echo count($noticias); ?>)</h2>
                        
                        <?php if (empty($noticias)): ?>
                            <p style="color: rgba(255,255,255,0.7); text-align: center; padding: 40px;">
                                Nenhuma notícia publicada ainda.
                            </p>
                        <?php else: ?>
                            <div class="tabela-noticias">
                                <table style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>Título</th>
                                            <th>Categoria</th>
                                            <th>Data</th>
                                            <th>Visualizações</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($noticias as $noticia): ?>
                                            <tr>
                                                <td>
                                                    <div style="display: flex; align-items: center; gap: 10px;">
                                                        <?php if ($noticia['destaque']): ?>
                                                            <i class="fas fa-star" style="color: #FFD700;"></i>
                                                        <?php endif; ?>
                                                        <strong style="color: white;"><?php echo htmlspecialchars($noticia['titulo']); ?></strong>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span style="
                                                        background: rgba(255,107,0,0.2);
                                                        padding: 5px 10px;
                                                        border-radius: 15px;
                                                        font-size: 0.8rem;
                                                        text-transform: uppercase;
                                                    ">
                                                        <?php echo $noticia['categoria']; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('d/m/Y', strtotime($noticia['data'])); ?></td>
                                                <td>
                                                    <span style="color: #FF6B00; font-weight: bold;">
                                                        <?php echo $noticia['visualizacoes']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="celda-acao">
                                                        <a href="?editar=<?php echo $noticia['id']; ?>" 
                                                           class="botao-acao botao-editar">
                                                            <i class="fas fa-edit"></i> Editar
                                                        </a>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="acao" value="eliminar">
                                                            <input type="hidden" name="id" value="<?php echo $noticia['id']; ?>">
                                                            <button type="submit" 
                                                                    class="botao-acao botao-eliminar"
                                                                    onclick="return confirm('Tem a certeza que deseja eliminar esta notícia?')">
                                                                <i class="fas fa-trash"></i> Eliminar
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script>
        // Sistema do Painel Admin
        class PainelAdmin {
            constructor() {
                this.secoes = ['adicionar', 'gerir', 'estatisticas'];
                this.secaoAtiva = 'adicionar';
                this.init();
            }
            
            init() {
                this.setupMenu();
                this.setupPreviewImagem();
                this.verificarEdicao();
                this.setupEditorTexto();
            }
            
            setupMenu() {
                document.querySelectorAll('.botao-menu').forEach(botao => {
                    if (botao.tagName === 'BUTTON') {
                        botao.addEventListener('click', (e) => {
                            const secao = e.target.dataset.secao;
                            if (secao) {
                                this.mudarSecao(secao);
                            }
                        });
                    }
                });
            }
            
            mudarSecao(secao) {
                // Atualizar menu
                document.querySelectorAll('.botao-menu').forEach(b => {
                    b.classList.remove('ativo');
                });
                
                const botaoAtivo = document.querySelector(`[data-secao="${secao}"]`);
                if (botaoAtivo) botaoAtivo.classList.add('ativo');
                
                // Mostrar/ocultar seções
                this.secoes.forEach(s => {
                    const elemento = document.getElementById(`secao-${s}`);
                    if (elemento) {
                        elemento.style.display = s === secao ? 'block' : 'none';
                    }
                });
                
                this.secaoAtiva = secao;
            }
            
            setupPreviewImagem() {
                const campoImagem = document.getElementById('imagem');
                const preview = document.getElementById('preview-imagem');
                
                campoImagem.addEventListener('input', () => {
                    const url = campoImagem.value;
                    
                    if (url) {
                        preview.innerHTML = `<img src="${url}" alt="Pré-visualização" 
                            onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\\'fas fa-exclamation-triangle\\'></i><span>Imagem não carregada</span>';">`;
                        preview.classList.remove('vazia');
                    } else {
                        preview.innerHTML = '<i class="fas fa-image"></i><span>Pré-visualização</span>';
                        preview.classList.add('vazia');
                    }
                });
                
                // Carregar preview inicial se houver valor
                if (campoImagem.value) {
                    campoImagem.dispatchEvent(new Event('input'));
                }
            }
            
            verificarEdicao() {
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.has('editar')) {
                    this.mudarSecao('adicionar');
                    
                    // Preencher categoria
                    const id = urlParams.get('editar');
                    const noticias = <?php echo json_encode(array_column($noticias, null, 'id')); ?>;
                    const noticia = noticias[id];
                    
                    if (noticia) {
                        document.getElementById('categoria').value = noticia.categoria;
                    }
                }
            }
            
            setupEditorTexto() {
                // Editor de texto simplificado
                const textarea = document.getElementById('conteudo');
                if (!textarea) return;
                
                // Adicionar atalhos de teclado
                textarea.addEventListener('keydown', (e) => {
                    // Ctrl+B para negrito
                    if (e.ctrlKey && e.key === 'b') {
                        e.preventDefault();
                        this.inserirTexto(textarea, '**texto em negrito**');
                    }
                    
                    // Ctrl+I para itálico
                    if (e.ctrlKey && e.key === 'i') {
                        e.preventDefault();
                        this.inserirTexto(textarea, '*texto em itálico*');
                    }
                });
            }
            
            inserirTexto(textarea, texto) {
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const selected = textarea.value.substring(start, end);
                
                if (selected) {
                    // Substituir texto selecionado
                    textarea.value = textarea.value.substring(0, start) + 
                                    texto.replace('texto', selected) + 
                                    textarea.value.substring(end);
                } else {
                    // Inserir no cursor
                    textarea.value = textarea.value.substring(0, start) + 
                                    texto + 
                                    textarea.value.substring(start);
                }
                
                textarea.focus();
            }
        }
        
        // Inicializar
        document.addEventListener('DOMContentLoaded', () => {
            window.painelAdmin = new PainelAdmin();
        });
    </script>
</body>
</html>