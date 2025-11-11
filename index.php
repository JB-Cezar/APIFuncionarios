<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API de Funcionários</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 600px;
            text-align: center;
        }
        h2 {
            color: #667eea;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        ul {
            text-align: left;
            margin: 20px 0;
            line-height: 2;
        }
        li {
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>API de Funcionários</h2>
        <p>Banco de dados: <b>api_teste</b></p>
        <ul>
            <li>GET - /get_funcionarios.php</li>
            <li>POST - /add_funcionario.php</li>
            <li>PUT - /update_funcionario.php</li>
            <li>DELETE - /delete_funcionario.php</li>
        </ul>
        <a href="dashboard.php" class="btn">🚀 Acessar Painel de Funcionários</a>
    </div>
</body>
</html>
