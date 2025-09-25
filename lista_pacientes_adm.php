<?php
// lista_pacientes.php
session_start();
require_once 'conexao_db.php'; // Inclui o arquivo de conexão

$pacientes = [];
try {
    $stmt = $pdo->query("SELECT * FROM pacientes ORDER BY data_cadastro DESC");
    $pacientes = $stmt->fetchAll();
} catch (PDOException $e) {
    $_SESSION['error'] = "Erro ao buscar pacientes: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Pacientes - Lista</title>
    <link href="vendor/npm-asset/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 20px;
            padding-bottom: 20px;
            background-color: #D0E2B0;
        }
        .container-main {
            max-width: 1200px; /* Aumentado para melhor visualização da tabela */
        }
        .table-responsive {
            margin-top: 20px;
        }
        h2 {
            margin-bottom: 20px;
            color: #007bff;
        }
        .alert {
            margin-top: 15px;
        }
        .action-buttons a {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <a class="navbar-brand" href="index.php">HOME</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
             <li class="nav-item">
                    <a class="nav-link" href="cadastro_paciente.php">Cadastrar Paciente</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cadastro_paciente.php">Cadastrar Paciente</a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="lista_pacientes2.menu.php">Listar Pacientes <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://rumo-certo.wixsite.com/rumocertodocs/" target="_blank">Intranet Rumo Certo</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container container-main">
        <h2 class="text-center">Lista de Pacientes Cadastrados</h2>
        <hr>

        <?php
        if(isset($_SESSION['msg'])){
            echo '<div class="alert alert-success" role="alert">' . $_SESSION['msg'] . '</div>';
            unset($_SESSION['msg']);
        }
        if(isset($_SESSION['error'])){
            echo '<div class="alert alert-danger" role="alert">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Cód. Interno</th>
                        <th>Nome Paciente</th>
                        <th>CPF</th>
                        <th>Data Internação</th>
                        <th>Unidade</th>
                        <th>Plano Saúde</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pacientes) > 0): ?>
                        <?php foreach ($pacientes as $paciente): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($paciente->cod_interno); ?></td>
                                <td><?php echo htmlspecialchars($paciente->nome_paciente); ?></td>
                                <td><?php echo htmlspecialchars($paciente->cpf_paciente); ?></td>
                                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($paciente->data_internacao))); ?></td>
                                <td>
                                    <?php
                                    // Mapeamento simples para IDs de unidade
                                    $unidades = [1 => 'Unidade Masculina', 2 => 'Unidade Feminina', 3 => 'Unidade 3'];
                                    echo htmlspecialchars($unidades[$paciente->unidade_id] ?? 'N/A');
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($paciente->plano_saude); ?></td>
                                <td class="action-buttons">
                                    <a href="visualizar_pacientes.php?id=<?php echo $paciente->id; ?>" class="btn btn-info btn-sm">Visualizar</a>
                                    <a href="altera_pacientes.php?id=<?php echo $paciente->id; ?>" class="btn btn-warning btn-sm">Editar</a>
                                    <a href="exclui_pacientes.php?id=<?php echo $paciente->id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este paciente?');">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Nenhum paciente cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="vendor/npm-asset/jquery/dist/jquery.min.js"></script>
    <script src="vendor/npm-asset/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendor/npm-asset/bootstrap/dist/js/bootstrap.min.js"></script>
    <?php include 'includes/footer.php'; ?>
</body>
</html>