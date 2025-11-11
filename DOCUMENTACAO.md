# 📚 Documentação Completa da API de Funcionários

## 📋 Índice

1. [Visão Geral](#visão-geral)
2. [Estrutura do Projeto](#estrutura-do-projeto)
3. [Tecnologias Utilizadas](#tecnologias-utilizadas)
4. [Arquitetura da API](#arquitetura-da-api)
5. [Endpoints da API](#endpoints-da-api)
6. [Interface Web (Dashboard)](#interface-web-dashboard)
7. [Banco de Dados](#banco-de-dados)
8. [Segurança](#segurança)
9. [Como Usar](#como-usar)

---

## 🎯 Visão Geral

Este projeto é uma **API REST** completa para gerenciamento de funcionários, desenvolvida em **PHP** com interface web moderna em **HTML, CSS e JavaScript**. O sistema permite realizar operações CRUD (Create, Read, Update, Delete) sobre funcionários.

### Funcionalidades Principais:
- ✅ Listar todos os funcionários
- ✅ Adicionar novos funcionários
- ✅ Editar funcionários existentes
- ✅ Deletar funcionários
- ✅ Interface web intuitiva e responsiva
- ✅ API REST completa documentada

---

## 📁 Estrutura do Projeto

```
empresa_api/
│
├── db.php                    # Arquivo de conexão com banco de dados
├── get_funcionarios.php      # Endpoint GET (listar funcionários)
├── add_funcionario.php       # Endpoint POST (adicionar funcionário)
├── update_funcionario.php    # Endpoint PUT (atualizar funcionário)
├── delete_funcionario.php    # Endpoint DELETE (remover funcionário)
│
├── dashboard.php             # Interface web principal
├── index.php                 # Página inicial
├── stily.css                 # Estilos CSS da aplicação
│
├── .htaccess                 # Configurações do Apache
├── POSTMAN_GUIDE.md          # Guia de uso no Postman
└── DOCUMENTACAO.md           # Este arquivo
```

---

## 🛠️ Tecnologias Utilizadas

### Backend:
- **PHP 7.4+**: Linguagem de programação server-side
- **MySQLi**: Extensão PHP para conexão com MySQL
- **MySQL**: Banco de dados relacional

### Frontend:
- **HTML5**: Estrutura da página
- **CSS3**: Estilização (Grid, Flexbox, Animações)
- **JavaScript (ES6+)**: Lógica e interatividade
- **Fetch API**: Comunicação com a API REST

### Servidor:
- **Apache**: Servidor web (XAMPP)
- **.htaccess**: Configurações do servidor

---

## 🏗️ Arquitetura da API

### Padrão REST:
A API segue os princípios REST (Representational State Transfer):

- **GET**: Buscar/ler dados
- **POST**: Criar novos dados
- **PUT**: Atualizar dados existentes
- **DELETE**: Remover dados

### Fluxo de Dados:

```
Cliente (Frontend)
    ↓
Requisição HTTP (GET/POST/PUT/DELETE)
    ↓
Endpoint PHP (get_funcionarios.php, etc.)
    ↓
Conexão MySQL (db.php)
    ↓
Banco de Dados MySQL
    ↓
Resposta JSON
    ↓
Cliente (Frontend)
```

---

## 🔌 Endpoints da API

### 1. GET - Listar Funcionários

**URL:** `get_funcionarios.php`  
**Método:** `GET`  
**Headers:** Nenhum necessário  
**Resposta:**
```json
[
  {
    "id": 1,
    "nome": "João Silva",
    "nascimento": "1990-05-15",
    "funcao": "Desenvolvedor"
  }
]
```

---

### 2. POST - Adicionar Funcionário

**URL:** `add_funcionario.php`  
**Método:** `POST`  
**Headers:** `Content-Type: application/json`  
**Body:**
```json
{
  "nome": "João Silva",
  "nascimento": "1990-05-15",
  "funcao": "Desenvolvedor"
}
```
**Resposta de Sucesso:**
```json
{
  "mensagem": "Funcionário adicionado com sucesso"
}
```

---

### 3. PUT - Atualizar Funcionário

**URL:** `update_funcionario.php`  
**Método:** `PUT`  
**Headers:** `Content-Type: application/json`  
**Body:**
```json
{
  "id": 1,
  "nome": "João Silva Santos",
  "nascimento": "1990-05-15",
  "funcao": "Desenvolvedor Senior"
}
```
**Resposta de Sucesso:**
```json
{
  "message": "Funcionário atualizado com sucesso!"
}
```

---

### 4. DELETE - Remover Funcionário

**URL:** `delete_funcionario.php`  
**Método:** `DELETE`  
**Headers:** `Content-Type: application/json`  
**Body:**
```json
{
  "id": 1
}
```
**Resposta de Sucesso:**
```json
{
  "message": "Funcionário removido com sucesso!"
}
```

---

## 🖥️ Interface Web (Dashboard)

### Arquivo: `dashboard.php`

A interface web fornece uma experiência completa para gerenciar funcionários sem precisar usar ferramentas externas como Postman.

### Funcionalidades da Interface:

1. **Lista de Funcionários**
   - Tabela organizada com todos os funcionários
   - Botões de ação (Editar/Deletar) em cada linha
   - Atualização automática a cada 30 segundos
   - Estado vazio quando não há dados

2. **Formulário de Adição/Edição**
   - Campos: Nome, Data de Nascimento, Função
   - Validação HTML5
   - Modo duplo: Adicionar ou Editar
   - Botão de cancelar durante edição

3. **Mensagens de Feedback**
   - Mensagens de sucesso (verde)
   - Mensagens de erro (vermelho)
   - Desaparecimento automático após 5 segundos

### Tecnologias Frontend:

- **HTML5**: Estrutura semântica
- **CSS3**: Grid Layout, Flexbox, Animações
- **JavaScript ES6+**: Async/Await, Fetch API, DOM Manipulation

---

## 🗄️ Banco de Dados

### Estrutura da Tabela `funcionarios`:

```sql
CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    nascimento DATE NOT NULL,
    funcao VARCHAR(255) NOT NULL
);
```

### Campos:

- **id**: Chave primária, auto-incremento
- **nome**: Nome completo do funcionário (VARCHAR 255)
- **nascimento**: Data de nascimento (DATE)
- **funcao**: Cargo/função do funcionário (VARCHAR 255)

### Configuração de Conexão:

As credenciais estão no arquivo `db.php`:
- **Host**: localhost
- **Usuário**: root
- **Senha**: (vazia no XAMPP padrão)
- **Banco**: api_teste

---

## 🔒 Segurança

### Medidas Implementadas:

1. **Prepared Statements** (add_funcionario.php)
   - Previne SQL Injection
   - Usa placeholders (?) e bind_param()

2. **Validação de Dados**
   - Verificação de campos obrigatórios
   - Conversão de tipos (intval para IDs)

3. **Escape de Strings**
   - real_escape_string() em update_funcionario.php
   - Previne caracteres especiais maliciosos

4. **CORS Configurado**
   - Headers apropriados para desenvolvimento
   - Controle de origens permitidas

### Recomendações para Produção:

- ⚠️ Não usar `Access-Control-Allow-Origin: *` em produção
- ⚠️ Implementar autenticação (JWT, OAuth)
- ⚠️ Usar HTTPS
- ⚠️ Implementar rate limiting
- ⚠️ Validar e sanitizar todos os inputs
- ⚠️ Usar prepared statements em todos os endpoints

---

## 🚀 Como Usar

### Pré-requisitos:

1. **XAMPP** instalado e configurado
2. **Apache** e **MySQL** rodando
3. Banco de dados `api_teste` criado
4. Tabela `funcionarios` criada

### Passo a Passo:

1. **Configurar Banco de Dados:**
   ```sql
   CREATE DATABASE api_teste;
   USE api_teste;
   CREATE TABLE funcionarios (
       id INT AUTO_INCREMENT PRIMARY KEY,
       nome VARCHAR(255) NOT NULL,
       nascimento DATE NOT NULL,
       funcao VARCHAR(255) NOT NULL
   );
   ```

2. **Colocar Arquivos no XAMPP:**
   - Copiar pasta `empresa_api` para `xampp/htdocs/`

3. **Acessar Interface Web:**
   - Abrir navegador: `http://localhost/empresa_api/dashboard.php`

4. **Testar API no Postman:**
   - Ver arquivo `POSTMAN_GUIDE.md` para detalhes

---

## 📝 Exemplos de Uso

### Exemplo 1: Adicionar Funcionário via API

```javascript
fetch('add_funcionario.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        nome: "Maria Santos",
        nascimento: "1995-03-20",
        funcao: "Designer"
    })
})
.then(response => response.json())
.then(data => console.log(data));
```

### Exemplo 2: Listar Funcionários

```javascript
fetch('get_funcionarios.php')
    .then(response => response.json())
    .then(data => console.log(data));
```

---

## 🎓 Conceitos Aprendidos

Este projeto demonstra:

1. **API REST**: Padrão de arquitetura para APIs
2. **CRUD Completo**: Create, Read, Update, Delete
3. **Frontend Moderno**: HTML5, CSS3, JavaScript ES6+
4. **Comunicação Assíncrona**: Fetch API, Async/Await
5. **Segurança**: Prepared Statements, Validação
6. **Responsividade**: CSS Grid e Flexbox
7. **UX/UI**: Animações, Feedback visual, Estados vazios

---

## 📞 Suporte

Para dúvidas ou problemas:
- Verifique se Apache e MySQL estão rodando
- Confirme que o banco de dados existe
- Verifique os logs de erro do PHP
- Consulte o arquivo `.htaccess` para configurações

---

**Desenvolvido para trabalho acadêmico**  
**Data:** 2024  
**Linguagens:** PHP, HTML, CSS, JavaScript  
**Banco de Dados:** MySQL

