<!--
    ============================================
    DASHBOARD.PHP - Painel de Gerenciamento
    ============================================
    
    Este arquivo é a interface principal do sistema de gerenciamento de funcionários.
    Ele fornece uma interface web completa com:
    - Lista de funcionários em formato de tabela
    - Formulário para adicionar/editar funcionários
    - Funcionalidades de CRUD (Create, Read, Update, Delete)
    
    Tecnologias utilizadas:
    - HTML5 para estrutura
    - CSS3 para estilização (arquivo externo: stily.css)
    - JavaScript (ES6+) para interatividade
    - Fetch API para comunicação com a API REST
-->

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Meta tags para configuração da página -->
    <meta charset="UTF-8">
    <!-- Viewport responsivo para dispositivos móveis -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Funcionários</title>
    <!-- Link para arquivo CSS externo com estilos da aplicação -->
    <link rel="stylesheet" href="stily.css">
</head>
<body>
    <!-- Container principal que centraliza todo o conteúdo -->
    <div class="container">
        <!-- Cabeçalho da aplicação com título e descrição -->
        <div class="header">
            <h1>👥 Painel de Funcionários</h1>
            <p>Gerencie seus funcionários de forma simples e eficiente</p>
        </div>

        <!-- Grid com duas colunas: lista de funcionários e formulário -->
        <div class="main-content">
            <!-- ============================================
                 PAINEL DE LISTAGEM DE FUNCIONÁRIOS
                 ============================================ -->
            <div class="panel">
                <h2>📋 Lista de Funcionários</h2>
                
                <!-- Div para exibir mensagens de feedback (sucesso/erro) -->
                <div class="message" id="message"></div>
                
                <div class="table-container">
                    <!-- Indicador de carregamento exibido enquanto busca os dados -->
                    <div id="loading" class="loading">Carregando funcionários...</div>
                    
                    <!-- Estado vazio: exibido quando não há funcionários cadastrados -->
                    <div id="empty-state" class="empty-state" style="display: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p>Nenhum funcionário cadastrado ainda.</p>
                        <p>Use o formulário ao lado para adicionar um novo funcionário.</p>
                    </div>
                    
                    <!-- Tabela HTML para exibir os funcionários -->
                    <table id="tabelaFuncionarios" style="display: none;">
                        <!-- Cabeçalho da tabela com colunas -->
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Data de Nascimento</th>
                                <th>Função</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <!-- Corpo da tabela - será preenchido dinamicamente via JavaScript -->
                        <tbody id="tbodyFuncionarios">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ============================================
                 PAINEL DE FORMULÁRIO (ADD/EDIT)
                 ============================================ -->
            <div class="panel">
                <!-- Título dinâmico que muda entre "Adicionar" e "Editar" -->
                <h2 id="formTitle">➕ Adicionar Funcionário</h2>
                
                <!-- Mensagens de feedback específicas do formulário -->
                <div class="message" id="formMessage"></div>
                
                <!-- Formulário para adicionar ou editar funcionários -->
                <form id="formFuncionario">
                    <!-- Campo hidden para armazenar o ID durante a edição -->
                    <input type="hidden" id="funcionarioId" name="id">
                    
                    <!-- Grupo de campos do formulário -->
                    <div class="form-group">
                        <label for="nome">Nome Completo *</label>
                        <!-- Campo obrigatório para o nome do funcionário -->
                        <input type="text" id="nome" name="nome" required placeholder="Ex: João Silva">
                    </div>

                    <div class="form-group">
                        <label for="nascimento">Data de Nascimento * (MM/DD/YYYY)</label>
                        <!-- Campo de texto livre para data no formato MM/DD/YYYY (mês/dia/ano) -->
                        <!-- Sem restrição de data válida - permite qualquer valor (meses > 12, dias > 31, etc) -->
                        <input type="text" id="nascimento" name="nascimento" required placeholder="MM/DD/YYYY (Ex: 05/15/1990)">
                    </div>

                    <div class="form-group">
                        <label for="funcao">Função *</label>
                        <!-- Campo para a função/cargo do funcionário -->
                        <input type="text" id="funcao" name="funcao" required placeholder="Ex: Desenvolvedor">
                    </div>

                    <!-- Botões de ação do formulário -->
                    <div class="form-actions">
                        <!-- Botão principal que muda entre "Adicionar" e "Atualizar" -->
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <span id="btnText">Adicionar</span>
                        </button>
                        <!-- Botão de cancelar (visível apenas durante edição) -->
                        <button type="button" class="btn btn-secondary" id="btnCancel" style="display: none;">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================
         SCRIPT JAVASCRIPT - LÓGICA DA APLICAÇÃO
         ============================================ -->
    <script>
        // ============================================
        // VARIÁVEIS GLOBAIS
        // ============================================
        
        // Array para armazenar todos os funcionários carregados do servidor
        let funcionarios = [];
        
        // Flag booleana para controlar se estamos no modo de edição ou adição
        let modoEdicao = false;

        // ============================================
        // FUNÇÃO: showMessage()
        // ============================================
        // Descrição: Exibe mensagens de feedback para o usuário
        // Parâmetros:
        //   - message: texto da mensagem a ser exibida
        //   - type: tipo da mensagem ('success' ou 'error')
        //   - elementId: ID do elemento HTML onde exibir a mensagem
        // Retorno: nenhum
        // ============================================
        function showMessage(message, type = 'success', elementId = 'message') {
            // Obtém o elemento HTML onde a mensagem será exibida
            const messageEl = document.getElementById(elementId);
            // Define o texto da mensagem
            messageEl.textContent = message;
            // Aplica classes CSS para estilização (success ou error)
            messageEl.className = `message ${type} show`;
            
            // Remove a mensagem automaticamente após 5 segundos
            setTimeout(() => {
                messageEl.classList.remove('show');
            }, 5000);
        }

        // ============================================
        // FUNÇÃO: carregarFuncionarios()
        // ============================================
        // Descrição: Busca todos os funcionários da API e exibe na tabela
        // Parâmetros: nenhum
        // Retorno: Promise (async/await)
        // 
        // Fluxo:
        // 1. Mostra indicador de carregamento
        // 2. Faz requisição GET para get_funcionarios.php
        // 3. Processa a resposta JSON
        // 4. Renderiza os dados na tabela ou mostra estado vazio
        // ============================================
        async function carregarFuncionarios() {
            // Obtém referências aos elementos HTML necessários
            const loading = document.getElementById('loading');
            const tabela = document.getElementById('tabelaFuncionarios');
            const emptyState = document.getElementById('empty-state');
            const tbody = document.getElementById('tbodyFuncionarios');

            try {
                // Mostra indicador de carregamento e oculta outros elementos
                loading.style.display = 'block';
                tabela.style.display = 'none';
                emptyState.style.display = 'none';

                // Faz requisição HTTP GET para a API usando Fetch API
                const response = await fetch('get_funcionarios.php');
                // Converte a resposta para formato JSON
                const data = await response.json();

                // Armazena os funcionários na variável global
                funcionarios = data;
                // Oculta o indicador de carregamento
                loading.style.display = 'none';

                // Verifica se há funcionários cadastrados
                if (data.length === 0) {
                    // Se não houver, exibe o estado vazio
                    emptyState.style.display = 'block';
                } else {
                    // Se houver, exibe a tabela e preenche com os dados
                    tabela.style.display = 'table';
                    tbody.innerHTML = ''; // Limpa o conteúdo anterior

                    // Itera sobre cada funcionário e cria uma linha na tabela
                    data.forEach(funcionario => {
                        const tr = document.createElement('tr');
                        // Cria o HTML da linha com os dados do funcionário
                        tr.innerHTML = `
                            <td>${funcionario.id}</td>
                            <td>${funcionario.nome}</td>
                            <td>${formatarData(funcionario.nascimento)}</td>
                            <td>${funcionario.funcao}</td>
                            <td class="actions">
                                <!-- Botão para editar - chama função editarFuncionario() -->
                                <button class="btn btn-warning btn-sm" onclick="editarFuncionario(${funcionario.id})">
                                    ✏️ Editar
                                </button>
                                <!-- Botão para deletar - chama função deletarFuncionario() -->
                                <button class="btn btn-danger btn-sm" onclick="deletarFuncionario(${funcionario.id})">
                                    🗑️ Deletar
                                </button>
                            </td>
                        `;
                        // Adiciona a linha ao corpo da tabela
                        tbody.appendChild(tr);
                    });
                }
            } catch (error) {
                // Em caso de erro, oculta o carregamento e exibe mensagem de erro
                loading.style.display = 'none';
                showMessage('Erro ao carregar funcionários: ' + error.message, 'error');
            }
        }

        // ============================================
        // FUNÇÃO: formatarData()
        // ============================================
        // Descrição: Converte data do banco (MM/DD/YYYY) para formato de exibição (DD/MM/YYYY)
        // Parâmetros:
        //   - data: string no formato MM/DD/YYYY (do banco) ou YYYY-MM-DD (do input)
        // Retorno: string formatada no padrão brasileiro (DD/MM/YYYY) ou '-' se data inválida
        // ============================================
        function formatarData(data) {
            // Verifica se a data existe
            if (!data) return '-';
            
            // Se a data já está no formato MM/DD/YYYY (do banco)
            if (data.includes('/')) {
                const partes = data.split('/');
                if (partes.length === 3) {
                    // Converte MM/DD/YYYY para DD/MM/YYYY
                    return `${partes[1]}/${partes[0]}/${partes[2]}`;
                }
            }
            
            // Se a data está no formato YYYY-MM-DD (do input HTML5)
            if (data.includes('-')) {
                const partes = data.split('-');
                if (partes.length === 3) {
                    // Converte YYYY-MM-DD para DD/MM/YYYY
                    return `${partes[2]}/${partes[1]}/${partes[0]}`;
                }
            }
            
            return data; // Retorna como está se não conseguir converter
        }

        // ============================================
        // FUNÇÃO: converterDataParaBanco()
        // ============================================
        // Descrição: Garante que a data está no formato MM/DD/YYYY (formato do banco)
        // Parâmetros:
        //   - data: string no formato MM/DD/YYYY (do input) ou YYYY-MM-DD
        // Retorno: string no formato MM/DD/YYYY (formato do banco)
        // ============================================
        function converterDataParaBanco(data) {
            if (!data) return '';
            
            // Se já está no formato correto (MM/DD/YYYY), retorna como está
            if (data.includes('/') && data.split('/').length === 3) {
                return data;
            }
            
            // Se veio no formato YYYY-MM-DD, converte para MM/DD/YYYY
            if (data.includes('-')) {
                const partes = data.split('-');
                if (partes.length === 3) {
                    // YYYY-MM-DD -> MM/DD/YYYY
                    return `${partes[1]}/${partes[2]}/${partes[0]}`;
                }
            }
            
            // Retorna como está (sem validação de formato válido)
            return data;
        }

        // ============================================
        // FUNÇÃO: converterDataDoBanco()
        // ============================================
        // Descrição: Retorna a data do banco (MM/DD/YYYY) para exibir no input de texto
        // Parâmetros:
        //   - data: string no formato MM/DD/YYYY (do banco)
        // Retorno: string no formato MM/DD/YYYY (para input de texto)
        // ============================================
        function converterDataDoBanco(data) {
            if (!data) return '';
            
            // Se já está no formato MM/DD/YYYY, retorna como está
            if (data.includes('/')) {
                return data;
            }
            
            // Se está no formato YYYY-MM-DD, converte para MM/DD/YYYY
            if (data.includes('-')) {
                const partes = data.split('-');
                if (partes.length === 3) {
                    // YYYY-MM-DD -> MM/DD/YYYY
                    return `${partes[1]}/${partes[2]}/${partes[0]}`;
                }
            }
            
            // Retorna como está
            return data;
        }

        // ============================================
        // FUNÇÃO: adicionarFuncionario()
        // ============================================
        // Descrição: Envia requisição POST para criar um novo funcionário
        // Parâmetros:
        //   - formData: objeto com dados do funcionário (nome, nascimento, funcao)
        // Retorno: Promise (async/await)
        // 
        // Fluxo:
        // 1. Converte a data para o formato do banco (MM/DD/YYYY)
        // 2. Envia dados via POST para add_funcionario.php
        // 3. Processa a resposta
        // 4. Exibe mensagem de sucesso/erro
        // 5. Limpa formulário e recarrega a lista
        // ============================================
        async function adicionarFuncionario(formData) {
            try {
                // Converte a data de YYYY-MM-DD (input) para MM/DD/YYYY (banco)
                const dataFormatada = {
                    ...formData,
                    nascimento: converterDataParaBanco(formData.nascimento)
                };
                
                // Faz requisição HTTP POST para a API
                const response = await fetch('add_funcionario.php', {
                    method: 'POST', // Método HTTP POST para criar novo registro
                    headers: {
                        'Content-Type': 'application/json' // Indica que estamos enviando JSON
                    },
                    body: JSON.stringify(dataFormatada) // Converte objeto JavaScript para JSON
                });

                // Converte resposta para JSON
                const data = await response.json();

                // Verifica se houve erro na resposta
                if (data.erro) {
                    showMessage(data.erro, 'error', 'formMessage');
                } else {
                    // Exibe mensagem de sucesso
                    showMessage(data.mensagem || 'Funcionário adicionado com sucesso!', 'success', 'formMessage');
                    // Limpa os campos do formulário
                    document.getElementById('formFuncionario').reset();
                    // Recarrega a lista de funcionários para mostrar o novo registro
                    carregarFuncionarios();
                }
            } catch (error) {
                // Em caso de erro na requisição, exibe mensagem de erro
                showMessage('Erro ao adicionar funcionário: ' + error.message, 'error', 'formMessage');
            }
        }

        // ============================================
        // FUNÇÃO: editarFuncionario()
        // ============================================
        // Descrição: Preenche o formulário com dados do funcionário para edição
        // Parâmetros:
        //   - id: ID do funcionário a ser editado
        // Retorno: nenhum
        // 
        // Fluxo:
        // 1. Busca o funcionário no array pelo ID
        // 2. Converte a data do banco (MM/DD/YYYY) para formato do input (YYYY-MM-DD)
        // 3. Preenche os campos do formulário com os dados
        // 4. Altera o modo para edição
        // 5. Atualiza a interface (título, botões)
        // ============================================
        function editarFuncionario(id) {
            // Busca o funcionário no array usando o método find()
            const funcionario = funcionarios.find(f => f.id == id);
            // Se não encontrar, encerra a função
            if (!funcionario) return;

            // Ativa o modo de edição
            modoEdicao = true;
            
            // Converte a data do formato do banco (MM/DD/YYYY) para formato do input (YYYY-MM-DD)
            const dataFormatada = converterDataDoBanco(funcionario.nascimento);
            
            // Preenche os campos do formulário com os dados do funcionário
            document.getElementById('funcionarioId').value = funcionario.id;
            document.getElementById('nome').value = funcionario.nome;
            document.getElementById('nascimento').value = dataFormatada;
            document.getElementById('funcao').value = funcionario.funcao;
            
            // Atualiza a interface para o modo de edição
            document.getElementById('formTitle').textContent = '✏️ Editar Funcionário';
            document.getElementById('btnText').textContent = 'Atualizar';
            document.getElementById('btnCancel').style.display = 'inline-block';
            
            // Faz scroll suave até o formulário para melhorar UX
            document.querySelector('.panel:last-child').scrollIntoView({ behavior: 'smooth' });
        }

        // ============================================
        // FUNÇÃO: atualizarFuncionario()
        // ============================================
        // Descrição: Envia requisição PUT para atualizar um funcionário existente
        // Parâmetros:
        //   - formData: objeto com dados atualizados (id, nome, nascimento, funcao)
        // Retorno: Promise (async/await)
        // 
        // Fluxo:
        // 1. Converte a data para o formato do banco (MM/DD/YYYY)
        // 2. Envia dados via PUT para update_funcionario.php
        // 3. Processa a resposta
        // 4. Exibe mensagem de sucesso/erro
        // 5. Reseta formulário e recarrega a lista
        // ============================================
        async function atualizarFuncionario(formData) {
            try {
                // Converte a data de YYYY-MM-DD (input) para MM/DD/YYYY (banco)
                const dataFormatada = {
                    ...formData,
                    nascimento: converterDataParaBanco(formData.nascimento)
                };
                
                // Faz requisição HTTP PUT para atualizar o registro
                const response = await fetch('update_funcionario.php', {
                    method: 'PUT', // Método HTTP PUT para atualizar registro existente
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(dataFormatada)
                });

                const data = await response.json();

                // Verifica se houve erro na resposta
                if (data.error) {
                    showMessage(data.error, 'error', 'formMessage');
                } else {
                    // Exibe mensagem de sucesso
                    showMessage(data.message || 'Funcionário atualizado com sucesso!', 'success', 'formMessage');
                    // Reseta o formulário para voltar ao modo de adição
                    resetarFormulario();
                    // Recarrega a lista para mostrar as alterações
                    carregarFuncionarios();
                }
            } catch (error) {
                showMessage('Erro ao atualizar funcionário: ' + error.message, 'error', 'formMessage');
            }
        }

        // ============================================
        // FUNÇÃO: deletarFuncionario()
        // ============================================
        // Descrição: Envia requisição DELETE para remover um funcionário
        // Parâmetros:
        //   - id: ID do funcionário a ser deletado
        // Retorno: Promise (async/await)
        // 
        // Fluxo:
        // 1. Busca o funcionário para exibir nome na confirmação
        // 2. Solicita confirmação do usuário
        // 3. Envia requisição DELETE
        // 4. Exibe mensagem e recarrega a lista
        // ============================================
        async function deletarFuncionario(id) {
            // Busca o funcionário para exibir nome na confirmação
            const funcionario = funcionarios.find(f => f.id == id);
            if (!funcionario) return;

            // Solicita confirmação do usuário antes de deletar
            if (!confirm(`Tem certeza que deseja deletar o funcionário "${funcionario.nome}"?`)) {
                return; // Se o usuário cancelar, encerra a função
            }

            try {
                // Faz requisição HTTP DELETE para remover o registro
                const response = await fetch('delete_funcionario.php', {
                    method: 'DELETE', // Método HTTP DELETE para remover registro
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id }) // Envia apenas o ID
                });

                const data = await response.json();

                // Verifica se houve erro na resposta
                if (data.error) {
                    showMessage(data.error, 'error');
                } else {
                    // Exibe mensagem de sucesso
                    showMessage(data.message || 'Funcionário deletado com sucesso!', 'success');
                    // Recarrega a lista para remover o item deletado
                    carregarFuncionarios();
                }
            } catch (error) {
                showMessage('Erro ao deletar funcionário: ' + error.message, 'error');
            }
        }

        // ============================================
        // FUNÇÃO: resetarFormulario()
        // ============================================
        // Descrição: Volta o formulário ao estado inicial (modo de adição)
        // Parâmetros: nenhum
        // Retorno: nenhum
        // ============================================
        function resetarFormulario() {
            // Desativa o modo de edição
            modoEdicao = false;
            // Limpa todos os campos do formulário
            document.getElementById('formFuncionario').reset();
            // Limpa o campo hidden do ID
            document.getElementById('funcionarioId').value = '';
            // Restaura o título do formulário
            document.getElementById('formTitle').textContent = '➕ Adicionar Funcionário';
            // Restaura o texto do botão
            document.getElementById('btnText').textContent = 'Adicionar';
            // Oculta o botão de cancelar
            document.getElementById('btnCancel').style.display = 'none';
        }

        // ============================================
        // EVENT LISTENERS - INTERAÇÕES DO USUÁRIO
        // ============================================

        // Listener para o evento de submit do formulário
        document.getElementById('formFuncionario').addEventListener('submit', async (e) => {
            // Previne o comportamento padrão (recarregar página)
            e.preventDefault();

            // Coleta os dados do formulário em um objeto
            const formData = {
                nome: document.getElementById('nome').value,
                nascimento: document.getElementById('nascimento').value,
                funcao: document.getElementById('funcao').value
            };

            // Verifica se está no modo de edição ou adição
            if (modoEdicao) {
                // Se estiver editando, adiciona o ID e chama função de atualização
                formData.id = document.getElementById('funcionarioId').value;
                await atualizarFuncionario(formData);
            } else {
                // Se estiver adicionando, chama função de criação
                await adicionarFuncionario(formData);
            }
        });

        // Listener para o botão de cancelar (volta ao modo de adição)
        document.getElementById('btnCancel').addEventListener('click', () => {
            resetarFormulario();
        });

        // ============================================
        // INICIALIZAÇÃO DA APLICAÇÃO
        // ============================================

        // Carrega a lista de funcionários quando a página é carregada
        carregarFuncionarios();

        // Atualiza a lista automaticamente a cada 30 segundos
        // Isso mantém os dados sincronizados caso haja alterações externas
        setInterval(carregarFuncionarios, 30000);
    </script>
</body>
</html>

