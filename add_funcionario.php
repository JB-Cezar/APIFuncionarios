<?php
/**
 * ============================================
 * ADD_FUNCIONARIO.PHP - Endpoint POST
 * ============================================
 * 
 * Este arquivo implementa o endpoint POST da API REST.
 * Ele cria um novo funcionário no banco de dados.
 * 
 * Método HTTP: POST
 * Content-Type: application/json
 * 
 * Corpo da requisição (JSON):
 * {
 *   "nome": "João Silva",
 *   "nascimento": "1990-05-15",
 *   "funcao": "Desenvolvedor"
 * }
 * 
 * Resposta de sucesso:
 * { "mensagem": "Funcionário adicionado com sucesso" }
 * 
 * Resposta de erro:
 * { "erro": "Mensagem de erro" }
 */

// Define o cabeçalho HTTP para indicar que a resposta é JSON
header("Content-Type: application/json");

// Habilita CORS para permitir requisições de outros domínios
header("Access-Control-Allow-Origin: *");

// Especifica que este endpoint aceita requisições POST
header("Access-Control-Allow-Methods: POST");

// Permite o header Content-Type nas requisições CORS
header("Access-Control-Allow-Headers: Content-Type");

// Habilita exibição de erros para debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Inclui o arquivo de conexão com o banco de dados
include 'db.php';

// Lê o corpo da requisição HTTP (raw input)
// php://input é um stream que permite ler dados brutos do corpo da requisição
// json_decode converte o JSON em um array associativo PHP
$data = json_decode(file_get_contents("php://input"), true);

// Validação: verifica se todos os campos obrigatórios foram enviados
// isset() verifica se a variável existe e não é null
if (!isset($data['nome']) || !isset($data['nascimento']) || !isset($data['funcao'])) {
    // Se algum campo estiver faltando, retorna erro e encerra a execução
    echo json_encode(["erro" => "Campos obrigatórios: nome, nascimento, funcao"]);
    exit;
}

// Extrai os valores do array para variáveis individuais
$nome = $data['nome'];
$nascimento = $data['nascimento'];
$funcao = $data['funcao'];

// PREPARED STATEMENT - Segurança contra SQL Injection
// prepare() prepara a query SQL com placeholders (?) que serão substituídos depois
// Isso previne SQL Injection porque os valores são tratados separadamente
$stmt = $conn->prepare("INSERT INTO funcionarios (nome, nascimento, funcao) VALUES (?, ?, ?)");

// bind_param() vincula os parâmetros aos placeholders
// "sss" significa: string, string, string (tipo de cada parâmetro)
// Os parâmetros são: $nome, $nascimento, $funcao
$stmt->bind_param("sss", $nome, $nascimento, $funcao);

// Executa a query preparada
if ($stmt->execute()) {
    // Se a execução foi bem-sucedida, retorna mensagem de sucesso
    echo json_encode(["mensagem" => "Funcionário adicionado com sucesso"]);
} else {
    // Se houve erro, retorna a mensagem de erro do MySQL
    echo json_encode(["erro" => $stmt->error]);
}

// Fecha o statement para liberar recursos
$stmt->close();

// Fecha a conexão com o banco de dados
$conn->close();
?>
