<?php
/**
 * ============================================
 * UPDATE_FUNCIONARIO.PHP - Endpoint PUT
 * ============================================
 * 
 * Este arquivo implementa o endpoint PUT da API REST.
 * Ele atualiza os dados de um funcionário existente no banco de dados.
 * 
 * Método HTTP: PUT
 * Content-Type: application/json
 * 
 * Corpo da requisição (JSON):
 * {
 *   "id": 1,
 *   "nome": "João Silva Santos",
 *   "nascimento": "1990-05-15",
 *   "funcao": "Desenvolvedor Senior"
 * }
 * 
 * Nota: Campos opcionais podem ser omitidos. Apenas o ID é obrigatório.
 * 
 * Resposta de sucesso:
 * { "message": "Funcionário atualizado com sucesso!" }
 * 
 * Resposta de erro:
 * { "error": "Mensagem de erro" }
 */

// Define o cabeçalho HTTP para indicar que a resposta é JSON
header("Content-Type: application/json");

// Habilita CORS para permitir requisições de outros domínios
header("Access-Control-Allow-Origin: *");

// Especifica que este endpoint aceita requisições PUT
header("Access-Control-Allow-Methods: PUT");

// Permite o header Content-Type nas requisições CORS
header("Access-Control-Allow-Headers: Content-Type");

// Inclui o arquivo de conexão com o banco de dados
include "db.php";

// Lê e decodifica o corpo da requisição JSON
$data = json_decode(file_get_contents("php://input"), true);

// Validação: verifica se o ID foi fornecido (obrigatório para UPDATE)
if (!isset($data["id"])) {
    echo json_encode(["error" => "Campo 'id' é obrigatório"]);
    exit; // Encerra a execução se o ID não for fornecido
}

// Converte o ID para inteiro para garantir segurança
// intval() garante que mesmo se vier como string, será convertido para número
$id = intval($data["id"]);

// Extrai os dados do array, usando operador null coalescing (??) para valores padrão
// real_escape_string() escapa caracteres especiais para prevenir SQL Injection
// Se o campo não existir, usa string vazia como padrão
$nome = $conn->real_escape_string($data["nome"] ?? "");
$nascimento = $conn->real_escape_string($data["nascimento"] ?? "");
$funcao = $conn->real_escape_string($data["funcao"] ?? "");

// Query SQL para atualizar o funcionário
// IF() é uma função MySQL que atualiza apenas se o novo valor não estiver vazio
// Isso permite atualização parcial: apenas os campos enviados são atualizados
$sql = "UPDATE funcionarios SET
        nome = IF('$nome' != '', '$nome', nome),
        nascimento = IF('$nascimento' != '', '$nascimento', nascimento),
        funcao = IF('$funcao' != '', '$funcao', funcao)
        WHERE id = $id";

// Executa a query
if ($conn->query($sql)) {
    // Se a execução foi bem-sucedida, retorna mensagem de sucesso
    echo json_encode(["message" => "Funcionário atualizado com sucesso!"]);
} else {
    // Se houve erro, retorna a mensagem de erro do MySQL
    echo json_encode(["error" => "Erro: " . $conn->error]);
}
?>
