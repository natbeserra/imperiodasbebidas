<?php
// conexao.php

// Verifica se a constante de conexão já foi definida
if (!defined('CONEXAO_INCLUIDA')) {
    define('CONEXAO_INCLUIDA', true);

    // Configurações do banco de dados
    $host = "localhost";
    $dbname = "burger_db";
    $username = "root";
    $password = "";

    // Opções adicionais do PDO
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_PERSISTENT => true // Conexões persistentes para melhor performance
    ];

    try {
        // Cria a conexão PDO
        $conexao = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            $options
        );
        
        // Define o timezone para evitar problemas com datas
        $conexao->exec("SET time_zone = '-03:00'");
        
    } catch (PDOException $e) {
        // Log do erro em produção (não exibir diretamente ao usuário)
        error_log("Erro de conexão: " . $e->getMessage());
        
        // Mensagem amigável para o usuário
        die("Desculpe, ocorreu um erro ao conectar ao banco de dados. Por favor, tente novamente mais tarde.");
    }

    // Função auxiliar para executar consultas com parâmetros
    function dbQuery($sql, $params = []) {
        global $conexao;
        
        try {
            $stmt = $conexao->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Erro na consulta SQL: " . $e->getMessage());
            return false;
        }
    }
}
?>