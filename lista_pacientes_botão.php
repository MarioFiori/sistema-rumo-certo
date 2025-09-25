<?php
//lista_pacientes2.menu.php
include 'includes/db_connect.php';
include 'includes/header.php';

$search_query = ""; // Inicializa a variável de busca
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = $conn->real_escape_string($_GET['search']); // Limpa a entrada para segurança
}

// Consulta para buscar os pacientes e as informações relacionadas
// Removi as JOINs que não são usadas na exibição da tabela principal para simplificar a query,
// mas se você precisa delas para filtros ou outras finalidades, pode adicioná-las de volta.
// Para esta listagem, apenas as colunas exibidas na tabela são necessárias.
$sql = "SELECT p.id, p.nome_paciente, p.data_nascimento, p.cpf_paciente, p.data_internacao, u.nome AS unidade_nome
        FROM pacientes p
        LEFT JOIN unidades u ON p.unidade_id = u.id";

// Adiciona a cláusula WHERE se houver um termo de busca
if (!empty($search_query)) {
    $sql .= " WHERE p.nome_paciente LIKE '%" . $search_query . "%'";
}

$sql .= " ORDER BY p.nome_paciente ASC";

$result = $conn->query($sql);

// Verifica se a query falhou
if (!$result) {
    die("Erro na consulta: " . $conn->error);
}
?>
<style>
       body { background-color: #D0E2B0; padding-top: 20px; }
        .container { background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .table-actions { min-width: 120px; text-align: right; }
        a.btn { color: #fff !important; }
        .pagination { justify-content: center; }
</style>
<div class="form-section container-fluid py-4"> <h2 class="text-center mb-4">Listagem de Pacientes</h2>
    <hr class="mb-4">

    <form class="form-inline justify-content-center mb-5" method="GET" action="lista_pacientes2.menu.php">
        <div class="input-group w-75">
            <input type="text" class="form-control" placeholder="Buscar por nome do paciente..." name="search" value="<?php echo htmlspecialchars($search_query); ?>">
            <div class="input-group-append">
                <button class="btn btn-outline-primary" type="submit">Buscar</button>
                <?php if (!empty($search_query)): ?>
                    <a href="lista_pacientes2.menu.php" class="btn btn-outline-danger ml-2">Limpar Busca</a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <div class="text-right mb-4">
        <a href="cadastro_paciente.php" class="btn btn-success btn-lg">Adicionar Novo Paciente</a>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive p-3 border rounded shadow-sm bg-white">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 5%;">ID</th>
                        <th style="width: 25%;">Nome do Paciente</th>
                        <th style="width: 10%;">Unidade</th>
                        <th style="width: 10%;">Data Nasc.</th>
                        <th style="width: 10%;">CPF</th>
                        <th style="width: 10%;">Data Internação</th>
                        <th style="width: 30%;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['nome_paciente']); ?></td>
                            <td><?php echo htmlspecialchars($row['unidade_nome']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['data_nascimento'])); ?></td>
                            <td><?php echo htmlspecialchars($row['cpf_paciente']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['data_internacao'])); ?></td>
                            <td>
							<button type="button" class="btn btn-primary btn-sm">Botão pequeno</button>
                                <a href="visualizar_pacientes.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Visualizar</a>
                                <a href="altera_pacientes.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm mr-1 mb-1">Editar</a>
                                <a href="documentos.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm mr-1 mb-1">Documentos</a>
                                <a href="medicacao.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm mr-1 mb-1">Medicação</a>
							    <a href="manutencao_paciente.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm mr-1 mb-1">Manutenção</a>
                               <!-- <a href="excluir.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Tem certeza que deseja excluir este paciente?');">Excluir</a> -->
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center mt-5 p-3">
            Nenhum paciente encontrado<?php echo !empty($search_query) ? " para o termo '" . htmlspecialchars($search_query) . "'" : ""; ?>.
        </div>
    <?php endif; ?>
</div>
<?php
$conn->close();
include 'includes/footer.php';
?>