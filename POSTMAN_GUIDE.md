# Guia de Uso da API no Postman

## ⚠️ IMPORTANTE: URLs Corretas

Certifique-se de que o Apache do XAMPP está rodando e use as seguintes URLs:

**Base URL:** `http://localhost/empresa_api/`

---

## 📋 Endpoints Disponíveis

### 1. GET - Listar Funcionários
- **Método:** `GET`
- **URL:** `http://localhost/empresa_api/get_funcionarios.php`
- **Headers:** Nenhum necessário
- **Body:** Não necessário

### 2. POST - Adicionar Funcionário
- **Método:** `POST`
- **URL:** `http://localhost/empresa_api/add_funcionario.php`
- **Headers:** 
  - `Content-Type: application/json`
- **Body (raw JSON):**
```json
{
    "nome": "João Silva",
    "nascimento": "1990-05-15",
    "funcao": "Desenvolvedor"
}
```

### 3. PUT - Atualizar Funcionário
- **Método:** `PUT`
- **URL:** `http://localhost/empresa_api/update_funcionario.php`
- **Headers:** 
  - `Content-Type: application/json`
- **Body (raw JSON):**
```json
{
    "id": 1,
    "nome": "João Silva Santos",
    "nascimento": "1990-05-15",
    "funcao": "Desenvolvedor Senior"
}
```

### 4. DELETE - Deletar Funcionário
- **Método:** `DELETE`
- **URL:** `http://localhost/empresa_api/delete_funcionario.php`
- **Headers:** 
  - `Content-Type: application/json`
- **Body (raw JSON):**
```json
{
    "id": 1
}
```

---

## 🔧 Configuração no Postman

1. Abra o Postman
2. Crie uma nova requisição
3. Selecione o método HTTP (GET, POST, PUT, DELETE)
4. Digite a URL completa: `http://localhost/empresa_api/[nome_do_arquivo].php`
5. Para POST, PUT e DELETE:
   - Vá na aba "Headers"
   - Adicione: `Content-Type` = `application/json`
   - Vá na aba "Body"
   - Selecione "raw"
   - Selecione "JSON" no dropdown
   - Cole o JSON no corpo

---

## ❌ Problemas Comuns e Soluções

### Erro 404
- **Verifique se o Apache está rodando no XAMPP**
- **Confirme que a URL está correta:** `http://localhost/empresa_api/` + nome do arquivo
- **Teste acessando:** `http://localhost/empresa_api/index.php` no navegador

### Erro de conexão
- Verifique se o MySQL está rodando no XAMPP
- Confirme as credenciais no arquivo `db.php`
- Verifique se o banco de dados `api_teste` existe

### Erro de CORS
- Os headers CORS já foram adicionados nos arquivos
- Se ainda houver problemas, verifique se o módulo `mod_headers` está habilitado no Apache

---

## 🧪 Teste Rápido

1. Primeiro, teste o GET:
   - URL: `http://localhost/empresa_api/get_funcionarios.php`
   - Deve retornar uma lista (pode estar vazia `[]`)

2. Depois teste o POST para adicionar um funcionário

3. Teste o GET novamente para ver o funcionário adicionado

