<?php
// lista_pacientes.php
session_start();
require_once 'conexao_db.php'; // Inclui o arquivo de conexão

// --- CONFIGURAÇÃO DA PAGINAÇÃO E BUSCA ---

$itens_por_pagina = 10;
$pagina_atual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_atual < 1) {
    $pagina_atual = 1;
}
$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$offset = ($pagina_atual - 1) * $itens_por_pagina;

// --- CONSULTAS AO BANCO DE DADOS ---
$params = [];
$sql_where = '';

// Se houver um termo de busca, adiciona a condição WHERE
if (!empty($busca)) {
    // CORREÇÃO: Usar o marcador nomeado :busca em vez de ?
    $sql_where = "WHERE nome_paciente LIKE :busca";
    $params[':busca'] = '%' . $busca . '%';
}

try {
    // 5. Contar o total de registros
    $sql_total = "SELECT COUNT(id) FROM pacientes $sql_where";
    $stmt_total = $pdo->prepare($sql_total);
    $stmt_total->execute($params);
    $total_itens = $stmt_total->fetchColumn();
    $total_paginas = ceil($total_itens / $itens_por_pagina);

    // 6. Buscar os pacientes para a página atual com busca e limite
    $sql_pacientes = "SELECT id, cod_interno, nome_paciente, prontuario,caixa, cpf_paciente 
                      FROM pacientes 
                      $sql_where 
                      ORDER BY nome_paciente ASC 
                      LIMIT :limit OFFSET :offset"; // :limit e :offset já são nomeados
    
    $stmt_pacientes = $pdo->prepare($sql_pacientes);
    
    // CORREÇÃO: Vincular o parâmetro :busca se ele existir
    if (!empty($busca)) {
        $stmt_pacientes->bindValue(':busca', '%' . $busca . '%');
    }
    
    // Vincular os parâmetros de paginação (isso já estava correto)
    $stmt_pacientes->bindValue(':limit', $itens_por_pagina, PDO::PARAM_INT);
    $stmt_pacientes->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt_pacientes->execute();
    $pacientes = $stmt_pacientes->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro ao buscar pacientes: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Pacientes - Listar</title>
    <link href="vendor/npm-asset/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #D0E2B0; padding-top: 20px; }
        .container { background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .table-actions { min-width: 120px; text-align: right; }
        a.btn { color: #fff !important; }
        .pagination { justify-content: center; }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Lista de Pacientes Cadastrados</h2>
            <a href="cadastro_paciente.php" class="btn btn-success">Cadastrar Novo Paciente</a>
        </div>

        <form action="buscar_prontuarios.php" method="get" class="mb-4">
            <div class="input-group">
                <input type="text" name="busca" class="form-control" placeholder="Buscar por nome do paciente..." value="<?= htmlspecialchars($busca) ?>">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">Buscar</button>
                    <a href="buscar_prontuarios.php" class="btn btn-secondary">Limpar</a>
                </div>
            </div>
        </form>

        <?php
        if(isset($_SESSION['msg'])){
            echo '<div class="alert alert-info" role="alert">' . $_SESSION['msg'] . '</div>';
            unset($_SESSION['msg']);
        }
        ?>

        <table class="table table-striped table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Nome do Paciente</th>
                    <th>Cód. Interno</th>
                    <th>Prontuário</th>
                    <th>CPF</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($pacientes) > 0): ?>
                    <?php foreach ($pacientes as $paciente): ?>
                        <tr>
                            <td><?= htmlspecialchars($paciente['nome_paciente']) ?></td>
                            <td><?= htmlspecialchars($paciente['cod_interno']) ?></td>
                            <td><?= htmlspecialchars($paciente['prontuario']). "-" . htmlspecialchars($paciente['caixa']) ?></td>
                            <td><?= htmlspecialchars($paciente['cpf_paciente']) ?></td>
                            <td class="table-actions">
                                <a href="altera_pacientes.php?id=<?= $paciente['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            <?php if (!empty($busca)): ?>
                                Nenhum paciente encontrado com o nome "<?= htmlspecialchars($busca) ?>".
                            <?php else: ?>
                                Nenhum paciente cadastrado.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

<?php if ($total_paginas > 1): ?>
<nav aria-label="Navegação de página">
    <ul class="pagination">
        <?php
            // Quantos links queremos mostrar antes e depois da página atual
            $max_links = 2;

            // Link "Anterior"
            $pagina_anterior = $pagina_atual - 1;
            if ($pagina_anterior >= 1) {
                echo "<li class='page-item'><a class='page-link' href='?pagina=$pagina_anterior&busca=" . urlencode($busca) . "'>Anterior</a></li>";
            } else {
                echo "<li class='page-item disabled'><span class='page-link'>Anterior</span></li>";
            }

            // Links numéricos
            for ($i = $pagina_atual - $max_links; $i <= $pagina_atual + $max_links; $i++) {
                if ($i >= 1 && $i <= $total_paginas) {
                    $classe_ativa = ($i == $pagina_atual) ? 'active' : '';
                    echo "<li class='page-item $classe_ativa'><a class='page-link' href='?pagina=$i&busca=" . urlencode($busca) . "'>$i</a></li>";
                }
            }

            // Link "Próxima"
            $proxima_pagina = $pagina_atual + 1;
            if ($proxima_pagina <= $total_paginas) {
                echo "<li class='page-item'><a class='page-link' href='?pagina=$proxima_pagina&busca=" . urlencode($busca) . "'>Próxima</a></li>";
            } else {
                echo "<li class='page-item disabled'><span class='page-link'>Próxima</span></li>";
            }
        ?>
    </ul>
</nav>
<?php endif; ?>

    </div>

    <script src="vendor/npm-asset/jquery/dist/jquery.min.js"></script>
    <script src="vendor/npm-asset/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>