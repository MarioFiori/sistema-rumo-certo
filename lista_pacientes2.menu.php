<?php
// lista_pacientes2.menu.php
require_once 'verifica_login.php';
require_once 'conexao_db.php';
require_once 'includes/header.php';
$cargos_permitidos = ['admin', 'gerente'];
$versao_pagina = "1.0 - lista_pacientes2.menu com Modal";
// --- LÓGICA DE PAGINAÇÃO E BUSCA (VERSÃO CORRIGIDA) ---

$itens_por_pagina = 10;
$pagina_atual = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($pagina_atual < 1) $pagina_atual = 1;
$offset = ($pagina_atual - 1) * $itens_por_pagina;
$search_query = $_GET['search'] ?? '';

// --- CONSULTAS AO BANCO DE DADOS (COM PARÂMETROS NOMEADOS) ---

$sql_base = "FROM pacientes p ";
$sql_where = "where p.status_id = 1 ";
$params = []; // Array para os parâmetros nomeados

// Adiciona a cláusula WHERE se houver um termo de busca
if (!empty($search_query)) {
    // ANTES: Era "LIKE ?" (posicional)
    // DEPOIS: Agora é "LIKE :search" (nomeado)
    $sql_where = " WHERE p.status_id = 1 and p.nome_paciente LIKE :search";
    $params[':search'] = "%" . $search_query . "%";
}

try {
    // 1. Contar o total de itens (aqui não precisa de LIMIT/OFFSET, então está ok)
    $sql_count = "SELECT COUNT(p.id) " . $sql_base . $sql_where;
    $stmt_count = $pdo->prepare($sql_count);
    $stmt_count->execute($params); // Passa o array de params (pode estar vazio ou com :search)
    $total_itens = $stmt_count->fetchColumn();
    $total_paginas = ceil($total_itens / $itens_por_pagina);

    // 2. Montar a consulta principal APENAS com marcadores nomeados
    $sql_data = "SELECT p.id, p.prontuario, p.caixa, p.nome_paciente, p.data_nascimento, p.cpf_paciente, p.data_internacao "
        . $sql_base . $sql_where
        . " ORDER BY p.data_atualizacao DESC LIMIT :limit OFFSET :offset";

    $stmt_data = $pdo->prepare($sql_data);

    // 3. Vincular os parâmetros de forma clara e segura

    // Vincula o parâmetro de busca, se existir
    if (!empty($search_query)) {
        $stmt_data->bindValue(':search', $params[':search'], PDO::PARAM_STR);
    }

    // Vincula os parâmetros de paginação (sempre existem)
    $stmt_data->bindValue(':limit', $itens_por_pagina, PDO::PARAM_INT);
    $stmt_data->bindValue(':offset', $offset, PDO::PARAM_INT);

    // 4. Executar a consulta
    $stmt_data->execute();
    $pacientes = $stmt_data->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro na consulta ao banco de dados: " . $e->getMessage());
}

// O restante do arquivo (o HTML) continua aqui...
// Exibe mensagens de sucesso ou erro da sessão
?>

<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h4 mb-0 text-center">Lista de Manutenção Administrativa</h2>
        </div>
        <div class="card-body p-4">
            <?php
            // Exibe mensagens de sucesso ou erro da sessão de forma segura e dispensável
            if (isset($_SESSION['msg'])) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                echo '  <strong>Sucesso!</strong> ' . htmlspecialchars($_SESSION['msg']);
                echo '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>';
                echo '</div>';
                unset($_SESSION['msg']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                echo '  <strong>Erro:</strong> ' . htmlspecialchars($_SESSION['error']);
                echo '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>';
                echo '</div>';
                unset($_SESSION['error']);
            }
            ?>
            <form class="d-flex justify-content-center mb-4" method="GET" action="lista_pacientes2.menu.php">
                <div class="input-group" style="max-width: 450px;">
                    <input type="text" class="form-control" placeholder="Buscar por nome do paciente..." name="search" value="<?= htmlspecialchars($search_query); ?>">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                    <?php if (!empty($search_query)): ?>
                        <a href="lista_pacientes2.menu.php" class="btn btn-danger ms-2">Limpar</a>
                    <?php endif; ?>
                </div>
            </form>

            <div class="text-end mb-3">
                <a href="lista_pacientes_ADM_.php" class="btn btn-info btn-sm">Lista de Prontuários</a>
                <a href="cadastro_paciente.php" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Adicionar Novo Paciente
                </a>
            </div>

            <?php if (!empty($pacientes)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nome do Paciente</th>
                                <th>Prontuário - CX</th>
                                <th>CPF</th>
                                <th>Data Internação</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pacientes as $paciente): ?>
                                <tr>
                                    <td><?= $paciente['id']; ?></td>
                                    <td><?= htmlspecialchars($paciente['nome_paciente']); ?></td>
                                    <td><?= htmlspecialchars($paciente['prontuario']) . " - " . htmlspecialchars($paciente['caixa']); ?></td>
                                    <td><?= htmlspecialchars($paciente['cpf_paciente']); ?></td>
                                    <td><?= date('d/m/Y', strtotime($paciente['data_internacao'])); ?></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="visualizar_pacientes.php?id=<?= $paciente['id']; ?>" class="btn btn-info btn-sm" title="Visualizar"><i class="fas fa-eye"></i></a>
                                            <a href="medicacao.php?id=<?= $paciente['id']; ?>" class="btn btn-primary btn-sm" title="medicação"><i class="fas fa-ambulance"></i></a>
                                            <a href="hall_itens_pacientes.php?id=<?= $paciente['id']; ?>" class="btn btn-success btn-sm" title="hall"><i class="fas fa-briefcase"></i></a>
                                            <?php
                                            // Primeiro, criamos um array com os cargos permitidos
                                            $cargos_permitidos = ['admin'];

                                            // Depois, verificamos se o cargo do usuário está na lista
                                            if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], $cargos_permitidos)):
                                            ?>
                                                <a href="altera_pacientes.php?id=<?= $paciente['id']; ?>" class="btn btn-warning btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                                            <?php endif; ?>
                                            <a href="documentos.php?id=<?= $paciente['id']; ?>" class="btn btn-secondary btn-sm" title="Documentos"><i class="fas fa-file-alt"></i></a>
                                            <a href="manutencao_paciente.php?id=<?= $paciente['id']; ?>" class="btn btn-dark btn-sm" title="Manutenção"><i class="fas fa-cogs"></i></a>
                                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                                <a href="excluir_paciente.php?id=<?= $paciente['id']; ?>" class="btn btn-danger btn-sm" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir este paciente?');"><i class="fas fa-trash-alt"></i></a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-warning text-center mt-5 p-3">
                    Nenhum paciente encontrado<?php echo !empty($search_query) ? " com o nome '" . htmlspecialchars($search_query) . "'" : ""; ?>.
                </div>
            <?php endif; ?>

            <?php if ($total_paginas > 1): ?>
                <nav class="mt-4 d-flex justify-content-center" aria-label="Navegação da página">
                    <ul class="pagination">
                        <?php
                        $max_links = 2;
                        $url_anterior = "?page=" . ($pagina_atual - 1) . "&search=" . urlencode($search_query);
                        echo '<li class="page-item ' . ($pagina_atual <= 1 ? 'disabled' : '') . '"><a class="page-link" href="' . $url_anterior . '">Anterior</a></li>';

                        for ($p = $pagina_atual - $max_links; $p <= $pagina_atual + $max_links; $p++) {
                            if ($p >= 1 && $p <= $total_paginas) {
                                $classe_ativa = ($p == $pagina_atual) ? 'active' : '';
                                $url_pagina = "?page=$p&search=" . urlencode($search_query);
                                echo '<li class="page-item ' . $classe_ativa . '"><a class="page-link" href="' . $url_pagina . '">' . $p . '</a></li>';
                            }
                        }

                        $url_proximo = "?page=" . ($pagina_atual + 1) . "&search=" . urlencode($search_query);
                        echo '<li class="page-item ' . ($pagina_atual >= $total_paginas ? 'disabled' : '') . '"><a class="page-link" href="' . $url_proximo . '">Próxima</a></li>';
                        ?>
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

<?php require_once 'includes/footer.php'; ?>