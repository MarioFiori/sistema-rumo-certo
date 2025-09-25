<?php
// Coloque o 'require_once' no topo para proteger a página
require_once 'verifica_login.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Título da Sua Página</title>
    
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* Estilos Padrão do Dashboard */
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa; /* Fundo cinza claro */
        }
        .sidebar {
            width: 250px;
            background-color: #343a40; /* Barra lateral escura */
            color: white;
            flex-shrink: 0;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 1rem;
            display: flex;
            align-items: center;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #495057;
            color: white;
        }
        .sidebar .nav-link .fa-fw {
            margin-right: 10px; /* Ícone afastado do texto */
        }
        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            font-size: 1.25rem;
            font-weight: bold;
            border-bottom: 1px solid #495057;
        }
        .main-content {
            flex-grow: 1; /* Ocupa o resto da tela */
            padding: 30px;
        }
        .user-dropdown {
            position: absolute;
            bottom: 0;
            width: 100%;
            border-top: 1px solid #495057;
        }
        .card-header h4 {
            margin-bottom: 0;
        }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column p-0">
    <div class="sidebar-header">
        Rumo Certo
    </div>
    
    <ul class="nav flex-column flex-grow-1">
        <li class="nav-item">
            <a class="nav-link" href="index.php">
                <i class="fas fa-home fa-fw"></i> Início
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="cadastro_paciente.php">
                <i class="fas fa-user-plus fa-fw"></i> Cadastrar Paciente
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="lista_pacientes2.menu.php">
                <i class="fas fa-users fa-fw"></i> Listar Pacientes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="buscar_prontuarios.php">
                <i class="fas fa-file-medical fa-fw"></i> Buscar Prontuários
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./agenda-saidas/index.php">
                <i class="fas fa-car fa-fw"></i> Saída de Carros
            </a>
        </li>
        </ul>

    <div class="user-dropdown">
         <div class="dropdown">
            <a href="#" class="nav-link dropdown-toggle" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-user-circle fa-fw"></i> 
                <?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário'); ?>
            </a>
            <div class="dropdown-menu dropdown-menu-dark" aria-labelledby="userMenu">
                <a class="dropdown-item" href="logout.php">
                    <i class="fas fa-sign-out-alt fa-fw"></i> Sair
                </a>
            </div>
        </div>
    </div>
</div>
<div class="main-content">
    <div class="container-fluid">

        <div class="card shadow-sm">
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-file-alt mr-2"></i> Título da Página
                </h4>
            </div>
            <div class="card-body">
                <p>
                    Todo o conteúdo específico da sua nova página, como formulários, tabelas, textos e outros componentes, deve ser colocado aqui dentro.
                </p>
                <p>
                    Você pode remover este card de exemplo e começar do zero ou usá-lo como base para seu conteúdo.
                </p>
            </div>
        </div>

        </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>