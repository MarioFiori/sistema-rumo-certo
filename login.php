<?php
// login.php
session_start();
$versao_pagina = "1.0 - Manutenção com Modal";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Pacientes</title>
    <link href="vendor/npm-asset/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: #d2dbe5; /* Mesma cor de fundo do conteúdo do painel */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }
        .logo {
            max-width: 180px; /* Ajuste sutil no tamanho */
            margin-bottom: 25px;
        }
        .form-title {
            color: #343a40;
            font-weight: 600;
            margin-bottom: 2rem;
        }
        .input-group-text {
            background-color: #e9ecef;
            border: 1px solid #ced4da;
            width: 42px; /* Largura fixa para os ícones */
            justify-content: center;
        }
        .form-control {
            height: calc(1.5em + .75rem + 8px); /* Aumenta a altura do campo */
            padding: .375rem .75rem;
            font-size: 1rem;
        }
        .btn-primary {
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.2s ease; /* Transição suave */
        }
        .btn-primary:hover {
            transform: translateY(-2px); /* Efeito de elevação */
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
        }
        .alert-danger {
            display: flex;
            align-items: center;
        }
        .alert-danger .fa-exclamation-triangle {
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <div class="login-container text-center">
        <img src="imagens/logo Rumo Certo Gande.png" alt="Logo da Empresa" class="logo">
        <h4 class="form-title">Acesso ao Sistema</h4>

        <?php
        if (isset($_SESSION['error'])) {
            // Adiciona um ícone ao alerta de erro
            echo '<div class="alert alert-danger" role="alert"><i class="fas fa-exclamation-triangle"></i> ' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <form action="processa_login.php" method="post">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                </div>
                <input type="text" name="usuario" class="form-control" placeholder="Usuário" required>
            </div>

            <div class="input-group mb-4">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                </div>
                <input type="password" name="senha" class="form-control" placeholder="Senha" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> Entrar
            </button>
        </form>
    </div>

    <script src="vendor/npm-asset/jquery/dist/jquery.min.js"></script>
    <script src="vendor/npm-asset/bootstrap/dist/js/bootstrap.min.js"></script>
</body>

</html>
