<?php
require_once '../auth.php';
requireStaff();

$mensagem = '';

// Processar adição/edição de produtos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = trim($_POST['nome']);
        $descricao = trim($_POST['descricao']);
        
        // Corrigir formatação do preço
        $preco = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['preco']);
        $preco = floatval($preco);
        
        $id_categoria = $_POST['id_categoria'];
        $ativo = isset($_POST['ativo']) ? 1 : 0;
        
        // Processar upload da foto
        $foto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $extensao = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $nome_arquivo = 'produto_' . time() . '_' . rand(1000, 9999) . '.' . $extensao;
            $diretorio = '../assets/images/produtos/';
            
            // Criar diretório se não existir
            if (!is_dir($diretorio)) {
                mkdir($diretorio, 0777, true);
            }
            
            $caminho_completo = $diretorio . $nome_arquivo;
            
            // Verificar si é uma imagem válida
            $check = getimagesize($_FILES['foto']['tmp_name']);
            if ($check !== false) {
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminho_completo)) {
                    $foto = 'assets/images/produtos/' . $nome_arquivo;
                } else {
                    throw new Exception("Erro ao fazer upload da imagem.");
                }
            } else {
                throw new Exception("Arquivo não é uma imagem válida.");
            }
        }
        
        // Validar campos obrigatórios
        if (empty($nome) || empty($preco) || empty($id_categoria)) {
            throw new Exception("Preencha todos os campos obrigatórios.");
        }
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            // Editar produto existente
            $id = $_POST['id'];
            
            if ($foto) {
                // Buscar foto antiga para excluir
                $stmt_foto = $conexao->prepare("SELECT foto FROM produtos WHERE id = ?");
                $stmt_foto->execute([$id]);
                $produto_antigo = $stmt_foto->fetch(PDO::FETCH_ASSOC);
                
                if ($produto_antigo && $produto_antigo['foto']) {
                    $caminho_foto_antiga = '../' . $produto_antigo['foto'];
                    if (file_exists($caminho_foto_antiga)) {
                        unlink($caminho_foto_antiga);
                    }
                }
                
                // Atualizar com nova foto
                $stmt = $conexao->prepare("UPDATE produtos SET nome = ?, descricao = ?, foto = ?, preco = ?, id_categoria = ?, ativo = ? WHERE id = ?");
                $stmt->execute([$nome, $descricao, $foto, $preco, $id_categoria, $ativo, $id]);
            } else {
                // Manter foto existente
                $stmt = $conexao->prepare("UPDATE produtos SET nome = ?, descricao = ?, preco = ?, id_categoria = ?, ativo = ? WHERE id = ?");
                $stmt->execute([$nome, $descricao, $preco, $id_categoria, $ativo, $id]);
            }
            
            $mensagem = "Produto atualizado com sucesso!";
        } else {
            // Adicionar novo produto
            $stmt = $conexao->prepare("INSERT INTO produtos (nome, descricao, foto, preco, id_categoria, ativo) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $descricao, $foto, $preco, $id_categoria, $ativo]);
            $mensagem = "Produto adicionado com sucesso!";
        }
        
        // Recarregar a página para ver as mudanças
        header("Location: produtos.php?mensagem=" . urlencode($mensagem));
        exit();
        
    } catch (Exception $e) {
        $mensagem = "Erro: " . $e->getMessage();
    }
}
$query_categorias = "SELECT * FROM categorias WHERE ativo = 1 ORDER BY nome";
$stmt_categorias = $conexao->prepare($query_categorias);
$stmt_categorias->execute();
$categorias_pdv = $stmt_categorias->fetchAll(PDO::FETCH_ASSOC);

// Buscar produtos ativos para o PDV
$query_produtos_pdv = "SELECT * FROM produtos WHERE ativo = 1 ORDER BY nome";
$stmt_produtos_pdv = $conexao->prepare($query_produtos_pdv);
$stmt_produtos_pdv->execute();
$produtos_pdv = $stmt_produtos_pdv->fetchAll(PDO::FETCH_ASSOC);
?>
// Processar exclusão de produto
if (isset($_GET['excluir'])) {
    try {
        $id = $_GET['excluir'];
        
        // Buscar foto para excluir do servidor
        $stmt_foto = $conexao->prepare("SELECT foto FROM produtos WHERE id = ?");
        $stmt_foto->execute([$id]);
        $produto = $stmt_foto->fetch(PDO::FETCH_ASSOC);
        
        if ($produto && $produto['foto']) {
            $caminho_foto = '../' . $produto['foto'];
            if (file_exists($caminho_foto)) {
                unlink($caminho_foto);
            }
        }
        
        $stmt = $conexao->prepare("DELETE FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
        $mensagem = "Produto excluído com sucesso!";
        
        header("Location: produtos.php?mensagem=" . urlencode($mensagem));
        exit();
        
    } catch (PDOException $e) {
        $mensagem = "Erro ao excluir produto: " . $e->getMessage();
    }
}

// Mostrar mensagem da URL se existir
if (isset($_GET['mensagem'])) {
    $mensagem = urldecode($_GET['mensagem']);
}

// Buscar categorias
try {
    $stmt = $conexao->prepare("SELECT * FROM categorias ORDER BY nome");
    $stmt->execute();
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $categorias = [];
}

// Buscar produtos
try {
    $stmt = $conexao->prepare("
        SELECT p.*, c.nome as categoria_nome 
        FROM produtos p 
        LEFT JOIN categorias c ON p.id_categoria = c.id 
        ORDER BY p.nome
    ");
    $stmt->execute();
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $produtos = [];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Produtos - Império das Bebidas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .sidebar {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
        }
        .sidebar-menu li:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .sidebar-menu li.active {
            background: rgba(255, 255, 255, 0.2);
        }
        .product-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .modal {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }
        .image-upload {
            border: 2px dashed #d1d5db;
            transition: border-color 0.2s ease;
        }
        .image-upload:hover {
            border-color: #3b82f6;
        }
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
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
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #10b981;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        
        /* Barra de rolagem personalizada */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        /* Para Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: #c1c1c1 #f1f1f1;
        }
        
        /* Rolagem suave */
        html {
            scroll-behavior: smooth;
        }
        
        /* Container principal com rolagem */
        .main-content {
            max-height: 100vh;
            overflow-y: auto;
        }
        
        /* Ajuste para a grid de produtos */
        .products-grid-container {
            max-height: calc(100vh - 180px);
            overflow-y: auto;
            padding-right: 5px;
        }
        
        /* NOVOS ESTILOS PARA O MODAL COM ROLAGEM */
        .modal-container {
            max-height: 90vh;
            overflow-y: auto;
            width: 100%;
            max-width: 500px;
        }
        
        .modal-form-container {
            max-height: 70vh;
            overflow-y: auto;
            padding-right: 8px;
        }
        
        .modal-form-container::-webkit-scrollbar {
            width: 6px;
        }
        
        .modal-form-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        .fixed-modal-buttons {
            background: white;
            padding: 16px;
            border-top: 1px solid #e5e7eb;
            position: sticky;
            bottom: 0;
            z-index: 10;
        }
    </style>
</head>
<body class="bg-gray-50 flex">
    <!-- Sidebar -->
    <div class="sidebar w-64 min-h-screen text-white fixed">
        <div class="p-6">
            <h2 class="text-2xl font-bold">Império Bebidas</h2>
        </div>
        <ul class="sidebar-menu space-y-2 p-4">
            <li><a href="dashboard.php" class="flex items-center p-3 rounded-lg hover:bg-blue-700"><i class="fas fa-tachometer-alt w-6"></i> <span class="ml-3">Dashboard</span></a></li>
            <li><a href="pedidos.php" class="flex items-center p-3 rounded-lg hover:bg-blue-700"><i class="fas fa-shopping-cart w-6"></i> <span class="ml-3">Pedidos</span></a></li>
            <li><a href="produtos.php" class="flex items-center p-3 rounded-lg bg-blue-700"><i class="fas fa-hamburger w-6"></i> <span class="ml-3">Produtos</span></a></li>
            <li><a href="usuarios.php" class="flex items-center p-3 rounded-lg hover:bg-blue-700"><i class="fas fa-users w-6"></i> <span class="ml-3">Usuários</span></a></li>
            <li><a href="relatorios.php" class="flex items-center p-3 rounded-lg hover:bg-blue-700"><i class="fas fa-chart-bar w-6"></i> <span class="ml-3">Relatórios</span></a></li>
            <li><a href="../logout.php" class="flex items-center p-3 rounded-lg hover:bg-blue-700"><i class="fas fa-sign-out-alt w-6"></i> <span class="ml-3">Sair</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content ml-64 flex-1 p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Gerenciar Produtos</h1>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center" onclick="abrirModal()">
                <i class="fas fa-plus mr-2"></i> Novo Produto
            </button>
        </div>
        
        <?php if (!empty($mensagem)): ?>
        <div class="alert <?php echo strpos($mensagem, 'Erro') !== false ? 'bg-red-100 border-red-400 text-red-700' : 'bg-green-100 border-green-400 text-green-700'; ?> border-l-4 p-4 mb-6 rounded">
            <?php echo $mensagem; ?>
        </div>
        <?php endif; ?>
        
        <!-- Visualização em Grid com container de rolagem -->
        <div class="products-grid-container">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php if (!empty($produtos)): ?>
                    <?php foreach ($produtos as $produto): ?>
                    <div class="product-card bg-white rounded-xl shadow-md overflow-hidden">
                        <div class="h-40 overflow-hidden">
                            <img src="../<?php echo $produto['foto'] ?: 'assets/images/produto-padrao.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($produto['nome']); ?>"
                                 class="w-full h-full object-contain p-2"
                                 onerror="this.src='../assets/images/produto-padrao.jpg'">
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars($produto['nome']); ?></h3>
                            <p class="text-2xl font-bold text-blue-600 mb-2">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                            <span class="inline-block bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-sm mb-3">
                                <?php echo htmlspecialchars($produto['categoria_nome']); ?>
                            </span>
                            
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <label class="switch mr-2">
                                        <input type="checkbox" <?php echo $produto['ativo'] ? 'checked' : ''; ?> 
                                               onchange="toggleAtivo(<?php echo $produto['id']; ?>, this.checked)">
                                        <span class="slider"></span>
                                    </label>
                                    <span class="text-sm <?php echo $produto['ativo'] ? 'text-green-600' : 'text-red-600'; ?>">
                                        <?php echo $produto['ativo'] ? 'Ativo' : 'Inativo'; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex space-x-2">
                                <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-sm flex items-center flex-1 justify-center" 
                                        onclick="editarProduto(<?php echo $produto['id']; ?>)">
                                    <i class="fas fa-edit mr-1"></i> Editar
                                </button>
                                <button class="bg-red-500 hover:bg-red-600 text-white px-1 py-2 rounded-lg text-sm flex items-center flex-1 justify-center" 
                                        onclick="confirmarExclusao(<?php echo $produto['id']; ?>)">
                                    <i class="fas fa-trash mr-1"></i> Excluir
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg">Nenhum produto cadastrado</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Modal para adicionar/editar produto - MODIFICADO PARA PERMITIR ROLAGEM -->
    <div id="modalProduto" class="modal fixed inset-0 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="modal-container bg-white rounded-xl shadow-2xl mx-auto">
                <div class="p-4 border-b sticky top-0 bg-white z-10">
                    <h2 id="modalTitulo" class="text-xl font-bold text-gray-800">Adicionar Produto</h2>
                </div>
                
                <div class="modal-form-container p-4">
                    <form method="POST" action="" enctype="multipart/form-data" id="formProduto" class="space-y-4">
                        <input type="hidden" id="produtoId" name="id">
                        
                        <div>
                            <label for="nome" class="block text-sm font-medium text-gray-700 mb-1">Nome do Produto *</label>
                            <input type="text" id="nome" name="nome" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                        </div>
                        
                        <div>
                            <label for="descricao" class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                            <textarea id="descricao" name="descricao" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" rows="2" placeholder="Descreva o produto..."></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Foto do Produto</label>
                            <div class="image-upload border-2 border-dashed border-gray-300 rounded-lg p-4 text-center cursor-pointer transition-colors" onclick="document.getElementById('foto').click()">
                                <i class="fas fa-cloud-upload-alt text-2xl text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-600">Clique para selecionar uma imagem</p>
                                <p class="text-xs text-gray-400">Formatos: JPG, PNG, GIF (Máx: 2MB)</p>
                                <input type="file" id="foto" name="foto" accept="image/*" class="hidden" onchange="previewImage(this)">
                            </div>
                            <div id="imagePreview" class="mt-2 hidden">
                                <img src="" alt="Preview" class="w-24 h-24 object-contain rounded-lg border">
                            </div>
                        </div>
                        
                        <div>
                            <label for="preco" class="block text-sm font-medium text-gray-700 mb-1">Preço (R$) *</label>
                            <input type="text" id="preco" name="preco" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" required placeholder="0,00">
                        </div>
                        
                        <div>
                            <label for="id_categoria" class="block text-sm font-medium text-gray-700 mb-1">Categoria *</label>
                            <select id="id_categoria" name="id_categoria" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                                <option value="">Selecione uma categoria</option>
                                <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo $categoria['id']; ?>"><?php echo htmlspecialchars($categoria['nome']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="flex items-center">
                            <label class="switch">
                                <input type="checkbox" id="ativo" name="ativo" value="1" checked>
                                <span class="slider"></span>
                            </label>
                            <label for="ativo" class="ml-3 text-sm text-gray-700">Produto Ativo</label>
                        </div>
                    </form>
                </div>
                
                <div class="fixed-modal-buttons flex justify-end space-x-2">
                    <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 text-sm" onclick="fecharModal()">Cancelar</button>
                    <button type="button" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium text-sm" onclick="document.getElementById('formProduto').submit()">
                        Salvar Produto
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function abrirModal() {
            document.getElementById('modalTitulo').textContent = 'Adicionar Produto';
            document.getElementById('produtoId').value = '';
            document.getElementById('nome').value = '';
            document.getElementById('descricao').value = '';
            document.getElementById('preco').value = '';
            document.getElementById('id_categoria').value = '';
            document.getElementById('ativo').checked = true;
            document.getElementById('imagePreview').classList.add('hidden');
            document.getElementById('modalProduto').classList.remove('hidden');
        }
        
        function fecharModal() {
            document.getElementById('modalProduto').classList.add('hidden');
        }
        
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const previewImg = preview.querySelector('img');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function editarProduto(id) {
            fetch(`get_produto.php?id=${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Erro ao carregar produto');
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data.success) {
                        throw new Error(data.error);
                    }
                    
                    const produto = data.produto;
                    document.getElementById('modalTitulo').textContent = 'Editar Produto';
                    document.getElementById('produtoId').value = produto.id;
                    document.getElementById('nome').value = produto.nome;
                    document.getElementById('descricao').value = produto.descricao;
                    
                    // Converter preço para número antes de formatar
                    const preco = parseFloat(produto.preco);
                    document.getElementById('preco').value = preco.toFixed(2).replace('.', ',');
                    
                    document.getElementById('id_categoria').value = produto.id_categoria;
                    document.getElementById('ativo').checked = produto.ativo == 1;
                    
                    // Mostrar preview da imagem atual se existir
                    const preview = document.getElementById('imagePreview');
                    const previewImg = preview.querySelector('img');
                    
                    if (produto.foto) {
                        previewImg.src = '../' + produto.foto;
                        preview.classList.remove('hidden');
                    } else {
                        preview.classList.add('hidden');
                    }
                    
                    document.getElementById('modalProduto').classList.remove('hidden');
                })
                .catch(error => {
                    alert('Erro: ' + error.message);
                    console.error('Erro ao editar produto:', error);
                });
        }
        
        function toggleAtivo(id, ativo) {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('ativo', ativo ? 1 : 0);
            
            fetch('toggle_ativo.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    alert('Erro ao alterar status: ' + data.message);
                    location.reload();
                }
            })
            .catch(error => {
                alert('Erro de conexão: ' + error.message);
                location.reload();
            });
        }
        
        function confirmarExclusao(id) {
            if (confirm('Tem certeza que deseja excluir este produto?')) {
                window.location.href = `?excluir=${id}`;
            }
        }
        
        // Fechar modal ao clicar fora
        window.onclick = function(event) {
            if (event.target == document.getElementById('modalProduto')) {
                fecharModal();
            }
        }
        
        // Formatação do preço
        document.getElementById('preco').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value === '') {
                e.target.value = '';
                return;
            }
            
            // Garantir que não comece com zero desnecessário
            if (value.length > 2) {
                value = value.replace(/^0+/, '');
            }
            
            if (value === '') {
                e.target.value = '';
                return;
            }
            
            const valorNumerico = parseInt(value) / 100;
            e.target.value = valorNumerico.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        });

        // Tecla ESC fecha o modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                fecharModal();
            }
        });
    </script>
</body>
</html>