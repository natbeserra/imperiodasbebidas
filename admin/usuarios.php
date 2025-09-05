<?php
require_once '../auth.php';
requireAdmin();

$mensagem = '';

// Processar adição/edição de usuários
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $telefone = trim($_POST['telefone']);
        $tipo = $_POST['tipo'];
        $ativo = isset($_POST['ativo']) ? 1 : 0;
        
        // Se for um novo usuário, processar senha
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            // Edição de usuário existente
            $id = $_POST['id'];
            
            if (!empty($_POST['senha'])) {
                // Atualizar com nova senha
                $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
                $stmt = $conexao->prepare("UPDATE usuarios SET nome = ?, email = ?, telefone = ?, tipo = ?, ativo = ?, senha = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $telefone, $tipo, $ativo, $senha, $id]);
            } else {
                // Manter senha existente
                $stmt = $conexao->prepare("UPDATE usuarios SET nome = ?, email = ?, telefone = ?, tipo = ?, ativo = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $telefone, $tipo, $ativo, $id]);
            }
            
            $mensagem = "Usuário atualizado com sucesso!";
        } else {
            // Novo usuário - senha obrigatória
            if (empty($_POST['senha'])) {
                throw new Exception("Senha é obrigatória para novo usuário.");
            }
            
            $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
            $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, telefone, senha, tipo, ativo) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $email, $telefone, $senha, $tipo, $ativo]);
            $mensagem = "Usuário adicionado com sucesso!";
        }
        
        header("Location: usuarios.php?mensagem=" . urlencode($mensagem));
        exit();
        
    } catch (Exception $e) {
        $mensagem = "Erro: " . $e->getMessage();
    }
}

// Processar ativação/desativação
if (isset($_GET['toggle'])) {
    try {
        $id = $_GET['toggle'];
        $stmt = $conexao->prepare("UPDATE usuarios SET ativo = NOT ativo WHERE id = ?");
        $stmt->execute([$id]);
        $mensagem = "Status do usuário alterado com sucesso!";
        
        header("Location: usuarios.php?mensagem=" . urlencode($mensagem));
        exit();
        
    } catch (PDOException $e) {
        $mensagem = "Erro ao alterar status: " . $e->getMessage();
    }
}

// Mostrar mensagem da URL se existir
if (isset($_GET['mensagem'])) {
    $mensagem = urldecode($_GET['mensagem']);
}

// Buscar usuários
try {
    $stmt = $conexao->prepare("SELECT * FROM usuarios ORDER BY nome");
    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $usuarios = [];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - Império das Bebidas</title>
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
        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .badge-admin {
            background-color: #dc2626;
            color: white;
        }
        .badge-balconista {
            background-color: #2563eb;
            color: white;
        }
        .badge-cliente {
            background-color: #059669;
            color: white;
        }
        .modal {
            background-color: rgba(0, 0, 0, 0.5);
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
            <li><a href="produtos.php" class="flex items-center p-3 rounded-lg hover:bg-blue-700"><i class="fas fa-hamburger w-6"></i> <span class="ml-3">Produtos</span></a></li>
            <li><a href="usuarios.php" class="flex items-center p-3 rounded-lg bg-blue-700"><i class="fas fa-users w-6"></i> <span class="ml-3">Usuários</span></a></li>
            <li><a href="relatorios.php" class="flex items-center p-3 rounded-lg hover:bg-blue-700"><i class="fas fa-chart-bar w-6"></i> <span class="ml-3">Relatórios</span></a></li>
            <li><a href="../logout.php" class="flex items-center p-3 rounded-lg hover:bg-blue-700"><i class="fas fa-sign-out-alt w-6"></i> <span class="ml-3">Sair</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content ml-64 flex-1 p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Gerenciar Usuários</h1>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold flex items-center" onclick="abrirModal()">
                <i class="fas fa-plus mr-2"></i> Novo Usuário
            </button>
        </div>
        
        <?php if (!empty($mensagem)): ?>
        <div class="alert <?php echo strpos($mensagem, 'Erro') !== false ? 'bg-red-100 border-red-400 text-red-700' : 'bg-green-100 border-green-400 text-green-700'; ?> border-l-4 p-4 mb-6 rounded">
            <?php echo $mensagem; ?>
        </div>
        <?php endif; ?>
        
        <!-- Tabela de Usuários -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telefone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (!empty($usuarios)): ?>
                            <?php foreach ($usuarios as $usuario): 
                                // Verificar se a chave 'ativo' existe e definir um valor padrão se não existir
                                $ativo = isset($usuario['ativo']) ? $usuario['ativo'] : 0;
                                $tipo = isset($usuario['tipo']) ? $usuario['tipo'] : 'cliente';
                            ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($usuario['nome'] ?? ''); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo htmlspecialchars($usuario['email'] ?? ''); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?php echo htmlspecialchars($usuario['telefone'] ?? ''); ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="badge badge-<?php echo $tipo; ?>">
                                        <?php echo ucfirst($tipo); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <label class="switch mr-2">
                                            <input type="checkbox" <?php echo $ativo ? 'checked' : ''; ?> 
                                                   onchange="toggleUsuario(<?php echo $usuario['id']; ?>)">
                                            <span class="slider"></span>
                                        </label>
                                        <span class="text-sm <?php echo $ativo ? 'text-green-600' : 'text-red-600'; ?>">
                                            <?php echo $ativo ? 'Ativo' : 'Inativo'; ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="editarUsuario(<?php echo $usuario['id']; ?>)" class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-edit"></i> Editar
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Nenhum usuário cadastrado
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal para adicionar/editar usuário -->
    <div id="modalUsuario" class="modal fixed inset-0 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="modal-content bg-white rounded-xl shadow-2xl w-full max-w-md">
                <div class="p-6 border-b">
                    <h2 id="modalTitulo" class="text-2xl font-bold text-gray-800">Adicionar Usuário</h2>
                </div>
                
                <form method="POST" action="" id="formUsuario" class="p-6 space-y-4">
                    <input type="hidden" id="usuarioId" name="id">
                    
                    <div>
                        <label for="nome" class="block text-sm font-medium text-gray-700 mb-1">Nome Completo *</label>
                        <input type="text" id="nome" name="nome" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    
                    <div>
                        <label for="telefone" class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                        <input type="tel" id="telefone" name="telefone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="(11) 99999-9999">
                    </div>
                    
                    <div>
                        <label for="senha" class="block text-sm font-medium text-gray-700 mb-1" id="labelSenha">Senha *</label>
                        <input type="password" id="senha" name="senha" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-xs text-gray-500 mt-1 hidden" id="senhaHelp">Deixe em branco para manter a senha atual</p>
                    </div>
                    
                    <div>
                        <label for="tipo" class="block text-sm font-medium text-gray-700 mb-1">Tipo de Usuário *</label>
                        <select id="tipo" name="tipo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">Selecione o tipo</option>
                            <option value="administrador">Administrador</option>
                            <option value="balconista">Balconista</option>
                            <option value="cliente">Cliente</option>
                        </select>
                    </div>
                    
                    <div class="flex items-center">
                        <label class="switch">
                            <input type="checkbox" id="ativo" name="ativo" value="1" checked>
                            <span class="slider"></span>
                        </label>
                        <label for="ativo" class="ml-3 text-sm text-gray-700">Usuário Ativo</label>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50" onclick="fecharModal()">Cancelar</button>
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                            Salvar Usuário
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function abrirModal() {
            document.getElementById('modalTitulo').textContent = 'Adicionar Usuário';
            document.getElementById('usuarioId').value = '';
            document.getElementById('nome').value = '';
            document.getElementById('email').value = '';
            document.getElementById('telefone').value = '';
            document.getElementById('senha').value = '';
            document.getElementById('tipo').value = '';
            document.getElementById('ativo').checked = true;
            document.getElementById('labelSenha').textContent = 'Senha *';
            document.getElementById('senhaHelp').classList.add('hidden');
            document.getElementById('senha').required = true;
            document.getElementById('modalUsuario').classList.remove('hidden');
        }
        
        function fecharModal() {
            document.getElementById('modalUsuario').classList.add('hidden');
        }
        
        function editarUsuario(id) {
            // Em um cenário real, você faria uma requisição AJAX para buscar os dados do usuário
            // Aqui estou simulando com um alerta
            alert('Funcionalidade de edição seria implementada aqui para o ID: ' + id);
            
            // Para fins de demonstração, vamos abrir o modal com alguns dados de exemplo
            document.getElementById('modalTitulo').textContent = 'Editar Usuário';
            document.getElementById('usuarioId').value = id;
            document.getElementById('nome').value = 'Usuário ' + id;
            document.getElementById('email').value = 'usuario' + id + '@exemplo.com';
            document.getElementById('telefone').value = '(11) 99999-999' + id;
            document.getElementById('tipo').value = 'balconista';
            document.getElementById('ativo').checked = true;
            document.getElementById('labelSenha').textContent = 'Nova Senha';
            document.getElementById('senhaHelp').classList.remove('hidden');
            document.getElementById('senha').required = false;
            document.getElementById('modalUsuario').classList.remove('hidden');
        }
        
        function toggleUsuario(id) {
            if (confirm('Deseja alterar o status deste usuário?')) {
                window.location.href = `?toggle=${id}`;
            } else {
                // Recarregar para reverter a mudança visual
                location.reload();
            }
        }
        
        // Fechar modal ao clicar fora
        window.onclick = function(event) {
            if (event.target == document.getElementById('modalUsuario')) {
                fecharModal();
            }
        }
        
        // Tecla ESC fecha o modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                fecharModal();
            }
        });
        
        // Formatação do telefone
        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length > 11) {
                value = value.slice(0, 11);
            }
            
            if (value.length > 10) {
                value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
            } else if (value.length > 6) {
                value = value.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
            } else if (value.length > 2) {
                value = value.replace(/(\d{2})(\d{0,5})/, '($1) $2');
            } else if (value.length > 0) {
                value = value.replace(/(\d{0,2})/, '($1');
            }
            
            e.target.value = value;
        });
    </script>
</body>
</html>