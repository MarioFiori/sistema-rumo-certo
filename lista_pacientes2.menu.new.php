<?php
// 1. INICIALIZAÇÃO E SEGURANÇA
require_once 'verifica_login.php';
require_once 'conexao_db.php';

// --- LÓGICA DE PAGINAÇÃO E BUSCA ---
$itens_por_pagina = 10;
$pagina_atual = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($pagina_atual < 1) $pagina_atual = 1;
$offset = ($pagina_atual - 1) * $itens_por_pagina;
$search_query = $_GET['search'] ?? '';

// --- CONSULTAS AO BANCO DE DADOS (VERSÃO CORRIGIDA) ---

// Array de parâmetros que será usado nas duas consultas
$params = [];

// Base da consulta SQL
$sql_base = "FROM pacientes p LEFT JOIN unidades u ON p.unidade_id = u.id";
$sql_where = "";

// Adiciona a cláusula WHERE e o parâmetro NOMEADO se houver busca
if (!empty($search_query)) {
    // USAREMOS ':search_term' COMO NOSSO MARCADOR NOMEADO
    $sql_where = " WHERE p.nome_paciente LIKE :search_term";
    $params[':search_term'] = "%" . $search_query . "%";
}

try {
    // 1. Contar o total de itens para calcular as páginas
    $sql_count = "SELECT COUNT(p.id) " . $sql_base . $sql_where;
    $stmt_count = $pdo->prepare($sql_count);
    // Executa a contagem com os parâmetros (pode ser o array de busca vazio ou com o termo)
    $stmt_count->execute($params);
    $total_itens = $stmt_count->fetchColumn();
    $total_paginas = ceil($total_itens / $itens_por_pagina);

    // 2. Montar a consulta principal para buscar os dados da página
    // Adicionamos os marcadores :limit e :offset
    $sql_data = "SELECT p.id, p.prontuario, p.caixa, p.nome_paciente, p.data_nascimento, p.cpf_paciente, p.data_internacao, u.nome AS unidade_nome " 
              . $sql_base . $sql_where 
              . " ORDER BY p.data_atualizacao DESC LIMIT :limit OFFSET :offset";
              
    $stmt_data = $pdo->prepare($sql_data);

    // Agora, vinculamos todos os parâmetros pelo nome.
    // Primeiro, o termo de busca (se existir)
    if (!empty($search_query)) {
        $stmt_data->bindValue(':search_term', $params[':search_term'], PDO::PARAM_STR);
    }
    
    // Depois, os parâmetros de paginação, que sempre existem
    $stmt_data->bindValue(':limit', $itens_por_pagina, PDO::PARAM_INT);
    $stmt_data->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    // Executa a consulta
    $stmt_data->execute();
    $pacientes = $stmt_data->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // A mensagem de erro agora deve desaparecer ou, se houver outro problema, será mais clara.
    die("Erro na consulta ao banco de dados: " . $e->getMessage());
}

// =========================================================================
// Define o título desta página e INCLUI O HEADER PADRÃO
// =========================================================================
$page_title = 'Listagem de Pacientes';
require_once 'includes/header.php'; 
// =========================================================================
?>
<div class="form-section">
    <h2 class="text-center mb-4"><span class="badge badge-secondary">Listagem de Pacientes</span></h2>
    <hr class="mb-4">

    <form class="form-inline justify-content-center mb-5" method="GET" action="lista_pacientes2.menu.php">
        <div class="input-group w-75">
            <input type="text" class="form-control" placeholder="Buscar por nome do paciente..." name="search" value="<?php echo htmlspecialchars($search_query); ?>">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">Buscar</button>
                <?php if (!empty($search_query)): ?>
                    <a href="lista_pacientes2.menu.php" class="btn btn-danger ml-2">Limpar Busca</a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <div class="text-right mb-3">
        <a href="lista_pacientes_ADM_.php" class="btn btn-info btn-sm">Lista de Prontuarios</a>
        <a href="cadastro_paciente.php" class="btn btn-success btn-sm">Adicionar Novo Paciente</a>
    </div>

    <?php if (!empty($pacientes)): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nome do Paciente</th>
                        <th>Prontuario-CX</th>
                        <th>CPF</th>
                        <th>Data Internação</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pacientes as $paciente): ?>
                        <tr>
                            <td><?php echo $paciente['id']; ?></td>
                            <td><?php echo htmlspecialchars($paciente['nome_paciente']); ?></td>
                            <td><?php echo htmlspecialchars($paciente['prontuario']) . "-" . htmlspecialchars($paciente['caixa']); ?></td>
                            <td><?php echo htmlspecialchars($paciente['cpf_paciente']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($paciente['data_internacao'])); ?></td>
                            <td class="text-center action-buttons">
                                <a href="visualizar_pacientes.php?id=<?php echo $paciente['id']; ?>" class="btn btn-info btn-sm">Visualizar</a>
                                <a href="altera_pacientes.php?id=<?php echo $paciente['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
								<a href="documentos.php?id=<?php echo $paciente['id']; ?>" class="btn btn-secondary btn-sm">Documentos</a> 
                                <a href="manutencao_paciente.php?id=<?php echo $paciente['id']; ?>" class="btn btn-dark btn-sm">Manutenção</a>                                </td>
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
    <nav class="mt-4" aria-label="Navegação da página">
        <ul class="pagination">
            </ul>
    </nav>
    <?php endif; ?>

</div> <?php
// =========================================================================
// INCLUI O FOOTER PADRÃO
// =========================================================================
require_once 'includes/footer.php';
?>