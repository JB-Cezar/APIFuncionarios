<?php
/**
 * ============================================
 * DB.PHP - Arquivo de Conexão com Banco de Dados
 * ============================================
 * 
 * Este arquivo é responsável por estabelecer a conexão com o banco de dados MySQL.
 * Ele utiliza a extensão mysqli do PHP para criar uma conexão persistente.
 * 
 * Funcionalidades:
 * - Define as credenciais de acesso ao banco de dados
 * - Cria uma instância da classe mysqli
 * - Trata erros de conexão retornando JSON
 * 
 * Variáveis de Configuração:
 * - $host: endereço do servidor MySQL (geralmente 'localhost')
 * - $user: usuário do banco de dados
 * - $pass: senha do banco de dados
 * - $dbname: nome do banco de dados a ser utilizado
 */

// Configurações de conexão com o banco de dados
$host = "localhost";      // Servidor MySQL (local)
$user = "root";           // Usuário do banco de dados
$pass = "";               // Senha do banco de dados (vazia por padrão no XAMPP)
$dbname = "api_teste";    // Nome do banco de dados

// Cria uma nova conexão usando a classe mysqli
// mysqli é uma extensão melhorada do MySQLi (MySQL Improved)
$conn = new mysqli($host, $user, $pass, $dbname);

// Verifica se houve erro na conexão
if ($conn->connect_error) {
    // Se houver erro, encerra a execução e retorna JSON com mensagem de erro
    // Isso permite que a API retorne um erro formatado em JSON
    die(json_encode(["error" => "Erro na conexão: " . $conn->connect_error]));
}

// Se a conexão foi bem-sucedida, a variável $conn está disponível
// para uso em outros arquivos que incluam este arquivo
?>
