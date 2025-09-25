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
    <title>Sistema Integrado</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome (para ícones) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            background-color: #d2dbe5;
            /* Um cinza claro de fundo */
        }

        body {
            display: flex;
            flex-direction: column;
            /* Organiza o layout em coluna (navbar em cima, conteúdo em baixo) */
        }

        .main-content {
            flex-grow: 1;
            /* Faz o conteúdo principal ocupar o espaço restante */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .logo {
            width: 1000px;
            /* Ajuste o tamanho do seu logo */
            height: auto;
            margin-bottom: 20px;
        }

        /* Estilização do item de menu com ícone */
        .dropdown-item i {
            width: 20px;
            /* Alinha os ícones */
            margin-right: 8px;
        }
    </style>
</head>

<body>

    <!-- BARRA DE NAVEGAÇÃO SUPERIOR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">


        <div class="container-fluid">
            <a class="navbar-brand text-primary" href="#">
                <i class="fas fa-hospital-user me-2"></i>
                <strong>Sistema Integrado</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <!-- Menu Dropdown: Administrativo -->
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="pacientesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Gestão Adiminstração
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="pacientesDropdown">
                                <li>
                                    <a class="dropdown-item" href="cadastro_usuario.php">
                                        <i class="fas fa-user-plus"></i> Cadastrar Usuarios
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="../controle_projetos/dev_log.php">
                                        <i class="fas fa-users"></i> Diario de Bordo
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="lista_prontuarios_menutencao.php">
                                        <i class="fas fa-users"></i> Manutenção Prontuarios
                                    </a>
                                </li>
							     <li>
                                    <a class="dropdown-item" href="agenda-saidas/agenda.php">
                                        <i class="fas fa-users"></i> Saida de Carros
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <!-- Menu Dropdown: Pacientes -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pacientesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Gestão de Pacientes
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="pacientesDropdown">
                            <li>
                                <a class="dropdown-item" href="cadastro_paciente.php">
                                    <i class="fas fa-user-plus"></i> Cadastrar Paciente
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="lista_pacientes2.menu.php">
                                    <i class="fas fa-users"></i> Listar Pacientes
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="lista_prontuarios_menutencao.php">
                                    <i class="fas fa-users"></i> Manutenção Prontuarios
                                </a>
                            </li>
                        </ul>
                    </li>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                        <!-- Menu Dropdown: Financeiro -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="financeiroDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Financeiro
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="financeiroDropdown">
                                <li>
                                    <a class="dropdown-item" href="gerar_recibo.php">
                                        <i class="fas fa-receipt"></i> Emitir Recibo
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="../caixinha_hrc/index.php">
                                        <i class="fas fa-cash-register"></i> Caixa da Cantina
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="lista_pacientes_ADM_.php">
                                        <i class="fas fa-cash-register"></i> Emissão de Contratos
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <!-- Menu Dropdown: Ferramentas -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="ferramentasDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Estoque
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="ferramentasDropdown">
                            <li>
                                <a class="dropdown-item" href="controle estoque/estoque.php">
                                    <i class="fas fa-clipboard-list"></i> Movimentação Estoque Limpeza
                                </a>
                            </li>
							  <li>
                                <a class="dropdown-item" href="pdv-cantina/index.php">
                                    <i class="fas fa-clipboard-list"></i> Cantina
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO PRINCIPAL COM O LOGO -->
    <div class="main-content">
        <div>
            <img src='imagens/Logo Rumo Certo2000x1000.png' alt="Logo da Empresa" class="logo">
            <h1 class="h3">Bem-vindo ao Sistema</h1>
            <p>&copy; <?php echo date("Y"); ?> Gerenciamento de Pacientes v3.2.1 Todos os direitos reservados FioriTech Solutios.</p>
        </div>
    </div>

    <!-- Bootstrap 5 JS (essencial para os dropdowns do menu funcionarem) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>