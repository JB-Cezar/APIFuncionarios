<?php
/**
 * ============================================
 * GET_FUNCIONARIOS.PHP - Endpoint GET
 * ============================================
 * 
 * Este arquivo implementa o endpoint GET da API REST.
 * Ele retorna todos os funcionários cadastrados no banco de dados.
 * 
 * Método HTTP: GET
 * Retorno: JSON array com todos os funcionários
 * 
 * Exemplo de resposta:
 * [
 *   {
 *     "id": 1,
 *     "nome": "João Silva",
 *     "nascimento": "1990-05-15",
 *     "funcao": "Desenvolvedor"
 *   }
 * ]
 */

// Define o cabeçalho HTTP para indicar que a resposta é JSON
header("Content-Type: application/json");

// Habilita CORS (Cross-Origin Resource Sharing) para permitir requisições de outros domínios
// O asterisco (*) permite requisições de qualquer origem (útil para desenvolvimento)
header("Access-Control-Allow-Origin: *");

// Especifica quais métodos HTTP são permitidos para este endpoint
header("Access-Control-Allow-Methods: GET");

// Habilita exibição de erros para facilitar o debug durante desenvolvimento
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclui o arquivo de conexão com o banco de dados
include 'db.php';

// Query SQL para buscar todos os funcionários
// SELECT * retorna todas as colunas da tabela
$sql = "SELECT * FROM funcionarios";

// Executa a query e armazena o resultado
$result = $conn->query($sql);

// Inicializa um array vazio para armazenar os funcionários
$funcionarios = [];

// Verifica se a query foi executada com sucesso E se retornou registros
if ($result && $result->num_rows > 0) {
    // Loop através de cada linha retornada pelo banco
    // fetch_assoc() retorna cada linha como um array associativo
    while($row = $result->fetch_assoc()) {
        // Adiciona cada funcionário ao array
        $funcionarios[] = $row;
    }
    
    // Converte o array PHP para JSON e envia como resposta
    // JSON_PRETTY_PRINT: formata o JSON com indentação (facilita leitura)
    // JSON_UNESCAPED_UNICODE: permite caracteres especiais (acentos, etc)
    echo json_encode($funcionarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} else {
    // Se não houver funcionários, retorna um array vazio em JSON
    echo json_encode([]);
}

// Fecha a conexão com o banco de dados para liberar recursos
$conn->close();
?>
