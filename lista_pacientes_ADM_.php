<?php
// lista_pacientes_ADM_.php
require_once 'verifica_login.php';
require_once 'conexao_db.php';
require_once 'includes/header.php';
$versao_pagina = "1.0 - Manutenção com Modal";
// --- LÓGICA DE PESQUISA E PAGINAÇÃO (Seu código original, sem alterações) ---
$limite_por_pagina = 10;
$pagina_atual = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($pagina_atual - 1) * $limite_por_pagina;

$termo_pesquisa = isset($_GET['search']) ? trim($_GET['search']) : '';
$parametros_query = [];
$sql_where = '';

if (!empty($termo_pesquisa)) {
    $sql_where = "WHERE nome_paciente LIKE :termo_pesquisa OR cpf_paciente LIKE :termo_pesquisa OR cod_interno LIKE :termo_pesquisa";
    $parametros_query[':termo_pesquisa'] = '%' . $termo_pesquisa . '%';
}

try {
    $sql_total = "SELECT COUNT(*) FROM pacientes " . $sql_where;
    $stmt_total = $pdo->prepare($sql_total);
    $stmt_total->execute($parametros_query);
    $total_registros = $stmt_total->fetchColumn();
} catch (PDOException $e) {
    $_SESSION['error'] = "Erro ao contar pacientes: " . $e->getMessage();
    $total_registros = 0;
}

$total_paginas = ceil($total_registros / $limite_por_pagina);
$pacientes = [];

if ($total_registros > 0) {
    try {
        $sql_pacientes = "SELECT * FROM pacientes " . $sql_where . " ORDER BY data_internacao desc LIMIT :limite OFFSET :offset";
        $stmt_pacientes = $pdo->prepare($sql_pacientes);

        if (!empty($termo_pesquisa)) {
            $stmt_pacientes->bindValue(':termo_pesquisa', $parametros_query[':termo_pesquisa']);
        }
        $stmt_pacientes->bindValue(':limite', $limite_por_pagina, PDO::PARAM_INT);
        $stmt_pacientes->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt_pacientes->execute();
        $pacientes = $stmt_pacientes->fetchAll(PDO::FETCH_OBJ);
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erro ao buscar pacientes: " . $e->getMessage();
    }
}
?>

<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h4 mb-0 text-center">Busca de Prontuários</h2>
        </div>
        <div class="card-body">

            <?php
            // Exibição de mensagens (alertas)
            if (isset($_SESSION['msg'])) {
                echo '<div class="alert alert-success" role="alert">' . htmlspecialchars($_SESSION['msg']) . '</div>';
                unset($_SESSION['msg']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-danger" role="alert">' . htmlspecialchars($_SESSION['error']) . '</div>';
                unset($_SESSION['error']);
            }
            ?>

            <form action="lista_pacientes_ADM_.php" method="get" class="mb-4">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Pesquisar por nome, CPF ou código interno..." value="<?= htmlspecialchars($termo_pesquisa); ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Pesquisar
                    </button>
                    <?php if (!empty($termo_pesquisa)): ?>
                        <a href="lista_pacientes_ADM_.php" class="btn btn-secondary">Limpar</a>
                    <?php endif; ?>
                    <?php if (!empty($termo_pesquisa)): ?>
                        <a href="cadastro_paciente.php" class="btn btn-warning">Cadastrar</a>
                    <?php endif; ?>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Prontuário-CX</th>
                            <th>Nome Paciente</th>
                            <th>CPF</th>
                            <th>Data Internação</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pacientes) > 0): ?>
                            <?php foreach ($pacientes as $paciente): ?>
                                <tr>
                                    <td><?= htmlspecialchars($paciente->prontuario) . "-" . htmlspecialchars($paciente->caixa); ?></td>
                                    <td><?= htmlspecialchars($paciente->nome_paciente); ?></td>
                                    <td><?= htmlspecialchars($paciente->cpf_paciente); ?></td>
                                    <td><?= date('d/m/Y', strtotime($paciente->data_internacao)); ?></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="manutencao_paciente.php?id=<?= $paciente->id; ?>" class="btn btn-info btn-sm" title="Manutenção"><i class="fas fa-cogs"></i></a>
                                            <a href="altera_pacientes.php?id=<?= $paciente->id; ?>" class="btn btn-warning btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                                            <a href="gerar_contrato.php?id=<?= $paciente->id; ?>" class="btn btn-dark btn-sm" title="Gerar Contrato Particular"><i class="fa-solid fa-money-bill-1-wave"></i></a>
                                            <a href="gerar_contrato_convenio.php?id=<?= $paciente->id; ?>" class="btn btn-danger btn-sm" title="Gerar Contrato convenio"><i class="fa-solid fa-money-check-dollar"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Nenhum paciente encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_paginas > 1): ?>
                <nav class="d-flex justify-content-center">
                    <ul class="pagination">
                        <li class="page-item <?= ($pagina_atual == 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=1&search=<?= urlencode($termo_pesquisa); ?>">Primeira</a>
                        </li>
                        <li class="page-item <?= ($pagina_atual <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?= $pagina_atual - 1; ?>&search=<?= urlencode($termo_pesquisa); ?>">Anterior</a>
                        </li>

                        <?php
                        // Lógica para exibir os links numéricos
                        $range = 2;
                        for ($i = $pagina_atual - $range; $i <= $pagina_atual + $range; $i++):
                            if ($i >= 1 && $i <= $total_paginas): ?>
                                <li class="page-item <?= ($pagina_atual == $i) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($termo_pesquisa); ?>"><?= $i; ?></a>
                                </li>
                        <?php endif;
                        endfor; ?>

                        <li class="page-item <?= ($pagina_atual >= $total_paginas) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?= $pagina_atual + 1; ?>&search=<?= urlencode($termo_pesquisa); ?>">Próxima</a>
                        </li>
                        <li class="page-item <?= ($pagina_atual == $total_paginas) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?= $total_paginas; ?>&search=<?= urlencode($termo_pesquisa); ?>">Última</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>

        </div>
    </div>
</div>
<div class="container text-center mt-4">
    <small class="text-muted">
        Versão do Formulário: <?= htmlspecialchars($versao_pagina); ?> |
        Última Atualização: <?= date("d/m/Y H:i", filemtime(__FILE__)); ?>
    </small>
</div>
<?php include 'includes/footer.php'; ?>