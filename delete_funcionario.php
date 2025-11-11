<?php
/**
 * ============================================
 * DELETE_FUNCIONARIO.PHP - Endpoint DELETE
 * ============================================
 * 
 * Este arquivo implementa o endpoint DELETE da API REST.
 * Ele remove um funcionário do banco de dados.
 * 
 * Método HTTP: DELETE
 * Content-Type: application/json
 * 
 * Corpo da requisição (JSON):
 * {
 *   "id": 1
 * }
 * 
 * Resposta de sucesso:
 * { "message": "Funcionário removido com sucesso!" }
 * 
 * Resposta de erro:
 * { "error": "Mensagem de erro" }
 * 
 * ATENÇÃO: Esta operação é irreversível. O registro será
 * permanentemente removido do banco de dados.
 */

// Define o cabeçalho HTTP para indicar que a resposta é JSON
header("Content-Type: application/json");

// Habilita CORS para permitir requisições de outros domínios
header("Access-Control-Allow-Origin: *");

// Especifica que este endpoint aceita requisições DELETE
header("Access-Control-Allow-Methods: DELETE");

// Permite o header Content-Type nas requisições CORS
header("Access-Control-Allow-Headers: Content-Type");

// Inclui o arquivo de conexão com o banco de dados
include "db.php";

// Lê e decodifica o corpo da requisição JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validação: verifica se o ID foi fornecido (obrigatório para DELETE)
if (!isset($data["id"])) {
    echo json_encode(["error" => "Campo 'id' é obrigatório"]);
    exit; // Encerra a execução se o ID não for fornecido
}

// Converte o ID para inteiro para garantir segurança
// intval() garante que mesmo se vier como string, será convertido para número
// Isso previne SQL Injection quando usado em conjunto com WHERE id = $id
$id = intval($data["id"]);

// Query SQL para deletar o funcionário
// DELETE FROM remove o registro da tabela baseado no ID
$sql = "DELETE FROM funcionarios WHERE id = $id";

// Executa a query
if ($conn->query($sql)) {
    // Se a execução foi bem-sucedida, retorna mensagem de sucesso
    echo json_encode(["message" => "Funcionário removido com sucesso!"]);
} else {
    // Se houve erro, retorna a mensagem de erro do MySQL
    echo json_encode(["error" => "Erro: " . $conn->error]);
}
?>
