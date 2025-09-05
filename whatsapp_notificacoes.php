<?php
require_once 'conexao.php';

class WhatsAppNotificacoes {
    private $conexao;
    private $api_url = 'https://api.whatsapp.com/send'; // URL base do WhatsApp
    private $telefone_empresa = '558994650291'; // Número da empresa (formato internacional sem +)
    
    public function __construct($conexao) {
        $this->conexao = $conexao;
    }
    
    /**
     * Envia notificação de novo pedido
     */
    public function enviarNotificacaoNovoPedido($pedido_id) {
        $pedido = $this->obterDetalhesPedido($pedido_id);
        if (!$pedido) return false;
        
        $cliente = $this->obterDadosCliente($pedido['id_usuario']);
        
        $mensagem = $this->construirMensagemNovoPedido($pedido, $cliente);
        $url_whatsapp = $this->construirURLWhatsApp($mensagem);
        
        // Registrar a notificação no banco de dados
        $this->registrarNotificacao($pedido_id, 'novo_pedido', $mensagem, $url_whatsapp);
        
        return $url_whatsapp;
    }
    
    /**
     * Envia notificação de mudança de status
     */
    public function enviarNotificacaoStatus($pedido_id, $novo_status) {
        $pedido = $this->obterDetalhesPedido($pedido_id);
        if (!$pedido) return false;
        
        $cliente = $this->obterDadosCliente($pedido['id_usuario']);
        
        $mensagem = $this->construirMensagemStatus($pedido, $cliente, $novo_status);
        $url_whatsapp = $this->construirURLWhatsApp($mensagem);
        
        // Registrar a notificação no banco de dados
        $this->registrarNotificacao($pedido_id, 'atualizacao_status', $mensagem, $url_whatsapp);
        
        return $url_whatsapp;
    }
    
    /**
     * Obtém detalhes do pedido
     */
    private function obterDetalhesPedido($pedido_id) {
        $stmt = $this->conexao->prepare("
            SELECT p.*, u.nome as cliente_nome, u.telefone 
            FROM pedidos p 
            JOIN usuarios u ON p.id_usuario = u.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$pedido_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtém dados do cliente
     */
    private function obterDadosCliente($usuario_id) {
        $stmt = $this->conexao->prepare("SELECT nome, telefone FROM usuarios WHERE id = ?");
        $stmt->execute([$usuario_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Constrói mensagem para novo pedido
     */
    private function construirMensagemNovoPedido($pedido, $cliente) {
        $status_text = $this->getStatusText($pedido['status']);
        $tipo_entrega_text = $this->getTipoEntregaText($pedido['tipo_entrega']);
        
        $mensagem = "🆕 *NOVO PEDIDO* #{$pedido['id']}\n";
        $mensagem .= "——————————————\n";
        $mensagem .= "👤 *Cliente:* {$cliente['nome']}\n";
        $mensagem .= "📞 *Telefone:* {$cliente['telefone']}\n";
        $mensagem .= "🚚 *Tipo de Entrega:* {$tipo_entrega_text}\n";
        
        if (!empty($pedido['endereco_entrega'])) {
            $mensagem .= "📍 *Endereço:* {$pedido['endereco_entrega']}\n";
        }
        
        $mensagem .= "💳 *Pagamento:* " . ucfirst($pedido['forma_pagamento']) . "\n";
        $mensagem .= "💰 *Total:* R$ " . number_format($pedido['total'], 2, ',', '.') . "\n";
        $mensagem .= "——————————————\n";
        $mensagem .= "📋 *Itens do Pedido:*\n";
        
        // Buscar itens do pedido
        $itens = $this->obterItensPedido($pedido['id']);
        foreach ($itens as $item) {
            $mensagem .= "• {$item['quantidade']}x {$item['produto_nome']}";
            if (!empty($item['observacao'])) {
                $mensagem .= " ({$item['observacao']})";
            }
            $mensagem .= " - R$ " . number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.') . "\n";
        }
        
        $mensagem .= "——————————————\n";
        $mensagem .= "📊 *Status:* {$status_text}\n";
        
        return urlencode($mensagem);
    }
    
    /**
     * Constrói mensagem para atualização de status
     */
    private function construirMensagemStatus($pedido, $cliente, $novo_status) {
        $status_text = $this->getStatusText($novo_status);
        $tipo_entrega_text = $this->getTipoEntregaText($pedido['tipo_entrega']);
        
        $mensagem = "🔄 *ATUALIZAÇÃO DE PEDIDO* #{$pedido['id']}\n";
        $mensagem .= "——————————————\n";
        $mensagem .= "👤 *Cliente:* {$cliente['nome']}\n";
        $mensagem .= "📞 *Telefone:* {$cliente['telefone']}\n";
        $mensagem .= "——————————————\n";
        $mensagem .= "📊 *Novo Status:* {$status_text}\n";
        
        // Adicionar informações específicas baseadas no status
        switch ($novo_status) {
            case 'preparando':
                $mensagem .= "⏱️ *Tempo estimado:* 20-30 minutos\n";
                break;
            case 'caminho':
                if ($pedido['tipo_entrega'] == 'entrega') {
                    $mensagem .= "⏱️ *Tempo estimado:* 10-15 minutos\n";
                } else {
                    $mensagem .= "✅ *Pedido pronto para retirada*\n";
                }
                break;
            case 'entregue':
                $mensagem .= "✅ *Pedido finalizado com sucesso!*\n";
                $mensagem .= "🙏 *Agradecemos pela preferência!*\n";
                break;
        }
        
        $mensagem .= "——————————————\n";
        $mensagem .= "💰 *Total:* R$ " . number_format($pedido['total'], 2, ',', '.') . "\n";
        
        return urlencode($mensagem);
    }
    
    /**
     * Obtém itens do pedido
     */
    private function obterItensPedido($pedido_id) {
        $stmt = $this->conexao->prepare("
            SELECT pi.*, p.nome as produto_nome 
            FROM pedido_itens pi 
            JOIN produtos p ON pi.id_produto = p.id 
            WHERE pi.id_pedido = ?
        ");
        $stmt->execute([$pedido_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Constrói URL do WhatsApp
     */
    private function construirURLWhatsApp($mensagem) {
        return "{$this->api_url}?phone={$this->telefone_empresa}&text={$mensagem}";
    }
    
    /**
     * Registra notificação no banco de dados
     */
    private function registrarNotificacao($pedido_id, $tipo, $mensagem, $url) {
        $stmt = $this->conexao->prepare("
            INSERT INTO notificacoes_whatsapp (pedido_id, tipo, mensagem, url, data_envio) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$pedido_id, $tipo, urldecode($mensagem), $url]);
    }
    
    /**
     * Texto para status
     */
    private function getStatusText($status) {
        $statuses = [
            'pendente' => 'Pendente',
            'preparando' => 'Em Preparação',
            'caminho' => 'Saiu para Entrega',
            'entregue' => 'Entregue',
            'cancelado' => 'Cancelado'
        ];
        return $statuses[strtolower($status)] ?? $status;
    }
    
    /**
     * Texto para tipo de entrega
     */
    private function getTipoEntregaText($tipo) {
        $tipos = [
            'retirada' => 'Retirada no Local',
            'consumir_no_local' => 'Consumir no Local',
            'entrega' => 'Entrega'
        ];
        return $tipos[strtolower($tipo)] ?? $tipo;
    }
}

// Uso da classe (exemplo)
$whatsappNotificacoes = new WhatsAppNotificacoes($conexao);

// Para enviar notificação de novo pedido (chamar após criar um pedido)
// $url_whatsapp = $whatsappNotificacoes->enviarNotificacaoNovoPedido($pedido_id);

// Para enviar notificação de mudança de status (chamar ao atualizar status)
// $url_whatsapp = $whatsappNotificacoes->enviarNotificacaoStatus($pedido_id, $novo_status);
?>