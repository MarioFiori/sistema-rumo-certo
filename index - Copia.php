<?php
// index.php
// Este script verifica se o usuário está logado. Deve ser incluído em todas as páginas protegidas.
require_once 'verifica_login.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Principal</title>
    <link href="vendor/npm-asset/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* Estilos para o layout do dashboard */
        body {
            display: flex;
            min-height: 100vh;
            background-color: #d2dbe5;
            /* Fundo mais claro e neutro */
        }

        .sidebar {
            width: 250px;
            background-color: #343a40;
            /* Barra lateral escura */
            color: white;
            flex-shrink: 0;
            /* Impede que a sidebar encolha */
        }

        .sidebar .nav-link {
            color: #adb5bd;
            padding: 1rem;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #495057;
            color: white;
        }

        .sidebar .nav-link .fa-fw {
            margin-right: 10px;
            /* Espaço entre ícone e texto */
        }

        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            font-size: 1.25rem;
            font-weight: bold;
            border-bottom: 1px solid #495057;
        }

        .main-content {
            flex-grow: 1;
            /* Ocupa o espaço restante */
            padding: 30px;
        }

        .welcome-card {
            padding: 2rem;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            /* Sombra mais suave */
        }

        .logo-painel {
            max-width: 500px;
            margin: 1.5rem 0;
        }

        /* Estilo para o dropdown de usuário */
        .user-dropdown {
            position: absolute;
            bottom: 0;
            width: 100%;
            border-top: 1px solid #495057;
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
                <a class="nav-link active" href="index.php">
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
                <a class="nav-link" href="lista_prontuarios_menutencao.php">
                    <i class="fas fa-file-medical fa-fw"></i> Prontuários Manutenção
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="./agenda-saidas/agenda.php">
                    <i class="fas fa-car fa-fw"></i> Saída de Carros
                </a>
            </li>
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="cadastro_usuario.php">
                        <i class="fas fa-users fa-fw"></i> Cadastro de usuarios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../controle_projetos/dev_log.php">
                        <i class="fas fa-users fa-fw"></i> Diário de Bordo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="gerar_recibo.php">
                        <i class="fas fa-users fa-fw"></i> Gerar Recibos
                    </a>
                </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt fa-fw"></i> Sair
                </a>
            </li>
        </ul>

    </div>

    <div class="main-content">
        <div class="container-fluid">
            <div class="card welcome-card text-center">
                <div class="card-body">
                    <h1 class="card-title">Seja bem-vindo(a)!</h1>
                    <p class="text-muted">Painel Administrativo do Sistema</p>

                    <img src="imagens/Logo Rumo Certo2000x1000.png" alt="Logo da Empresa" class="logo-painel">

                    <h2 class="h4 mt-4">Olá, <span class="text-primary"><?php echo htmlspecialchars($_SESSION['username']); ?></span>!</h2>
                    <p class="card-text">Use o menu lateral para navegar pelas funcionalidades do sistema.</p>
                    <p>&copy; <?php echo date("Y"); ?> Gerenciamento de Pacientes v3.1 Todos os direitos reservados FioriTech Solutios.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/npm-asset/jquery/dist/jquery.min.js"></script>
    <script src="vendor/npm-asset/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendor/npm-asset/bootstrap/dist/js/bootstrap.min.js"></script>
</body>

</html>