<?php
// medicacao.PHP - VERSÃO REFATORADA
session_start();
require_once 'conexao/conexao.php';
$versao_pagina = "1.0 - Manutenção com Modal";
// Define o fuso horário para consistência nas datas
date_default_timezone_set('America/Sao_Paulo');

// Validação do ID do paciente na URL
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Erro Crítico: ID do paciente não fornecido ou inválido.");
}
$paciente_id = (int)$_GET['id'];

// ===================================================================================
// PARTE 1: LÓGICA DE PROCESSAMENTO DE FORMULÁRIO (POST) - "O Controlador"
// ===================================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data_prescricao = $_POST['data_prescricao'];
        $medicamentos = $_POST['medicamento'] ?? [];
        $form_prescricao_id = filter_input(INPUT_POST, 'prescricao_id', FILTER_VALIDATE_INT);
        $codigo_paciente_post = $_POST['codigo_paciente'] ?? ''; // Pega o CPF do campo hidden

        // Checagem de duplicidade apenas ao criar uma NOVA prescrição
        if (!$form_prescricao_id) {
            $stmt_check = $pdo->prepare("SELECT id FROM prescricoes WHERE paciente_id = ? AND data_prescricao = ?");
            $stmt_check->execute([$paciente_id, $data_prescricao]);
            if ($existing = $stmt_check->fetch(PDO::FETCH_ASSOC)) {
                $_SESSION['show_duplicate_modal'] = true;
                $_SESSION['existing_prescription_id'] = $existing['id'];
                $_SESSION['duplicate_date'] = date('d/m/Y', strtotime($data_prescricao));
                header("Location: medicacao.php?id=" . $paciente_id);
                exit();
            }
        }

        $pdo->beginTransaction();

        if ($form_prescricao_id) { // Modo Edição
            $stmt = $pdo->prepare("UPDATE prescricoes SET data_prescricao = ? WHERE id = ? AND paciente_id = ?");
            $stmt->execute([$data_prescricao, $form_prescricao_id, $paciente_id]);
            
            $stmt = $pdo->prepare("DELETE FROM prescricao_itens WHERE prescricao_id = ?");
            $stmt->execute([$form_prescricao_id]);
            $prescricao_id_final = $form_prescricao_id;
            $_SESSION['msg'] = "<div class='alert alert-success'>Prescrição atualizada com sucesso!</div>";
        } else { // Modo Novo
            $stmt = $pdo->prepare("INSERT INTO prescricoes (paciente_id, data_prescricao, codigo_paciente) VALUES (?, ?, ?)");
            $stmt->execute([$paciente_id, $data_prescricao, $codigo_paciente_post]);
            $prescricao_id_final = $pdo->lastInsertId();
            $_SESSION['msg'] = "<div class='alert alert-success'>Nova prescrição salva com sucesso!</div>";
        }

        $stmt_item = $pdo->prepare("INSERT INTO prescricao_itens (prescricao_id, medicamento, qtd_manha, qtd_tarde, qtd_noite) VALUES (?, ?, ?, ?, ?)");
        foreach ($medicamentos as $key => $med) {
            if (!empty(trim($med))) {
                $stmt_item->execute([
                    $prescricao_id_final,
                    trim($med),
                    intval($_POST['qtd_manha'][$key] ?? 0),
                    intval($_POST['qtd_tarde'][$key] ?? 0),
                    intval($_POST['qtd_noite'][$key] ?? 0)
                ]);
            }
        }
        $pdo->commit();

    } catch (PDOException $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        // Em vez de 'die', redirecionamos com uma mensagem de erro
        $_SESSION['msg'] = "<div class='alert alert-danger'>Erro ao salvar a prescrição: " . $e->getMessage() . "</div>";
    }

    // Redireciona de volta para a página para evitar reenvio do formulário (Padrão Post-Redirect-Get)
    header("Location: medicacao.php?id=" . $paciente_id);
    exit();
}

// ===================================================================================
// PARTE 2: LÓGICA DE PREPARAÇÃO DE DADOS PARA EXIBIÇÃO (GET) - "O Modelo"
// ===================================================================================
try {
    // Busca dados do paciente
    $stmt_paciente = $pdo->prepare("SELECT nome_paciente, cpf_paciente FROM pacientes WHERE id = ?");
    $stmt_paciente->execute([$paciente_id]);
    $paciente_data = $stmt_paciente->fetch(PDO::FETCH_ASSOC);
    if (!$paciente_data) { die("Erro: Paciente com ID $paciente_id não foi encontrado."); }
    $paciente_nome = $paciente_data['nome_paciente'];
    $codigo_paciente = $paciente_data['cpf_paciente'];

    // Prepara variáveis para o formulário
    $data_prescricao_form = date('Y-m-d');
    $current_prescricao_items = [];
    $prescricao_id_to_edit = null;

    // Se estiver no modo de edição, busca os dados da prescrição a ser editada
    if (isset($_GET['prescricao_id']) && filter_var($_GET['prescricao_id'], FILTER_VALIDATE_INT)) {
        $prescricao_id_to_edit = (int)$_GET['prescricao_id'];
        $stmt_load = $pdo->prepare("SELECT p.data_prescricao, pi.medicamento, pi.qtd_manha, pi.qtd_tarde, pi.qtd_noite FROM prescricoes p JOIN prescricao_itens pi ON p.id = pi.prescricao_id WHERE p.id = ? AND p.paciente_id = ?");
        $stmt_load->execute([$prescricao_id_to_edit, $paciente_id]);
        $current_prescricao_items = $stmt_load->fetchAll(PDO::FETCH_ASSOC);

        if ($current_prescricao_items) {
            $data_prescricao_form = $current_prescricao_items[0]['data_prescricao'];
        } else {
            $_SESSION['msg'] = "<div class='alert alert-warning'>A prescrição que você tentou editar não foi encontrada.</div>";
            header("Location: medicacao.php?id=" . $paciente_id);
            exit();
        }
    }

    // Busca o histórico de prescrições para o accordion
    $grouped_prescricoes = [];
    $stmt_hist = $pdo->prepare("SELECT p.id as prescricao_id, p.data_prescricao, pi.medicamento, pi.qtd_manha, pi.qtd_tarde, pi.qtd_noite FROM prescricoes p LEFT JOIN prescricao_itens pi ON p.id = pi.prescricao_id WHERE p.paciente_id = ? ORDER BY p.data_prescricao DESC, p.id DESC, pi.id ASC");
    $stmt_hist->execute([$paciente_id]);
    while ($row = $stmt_hist->fetch(PDO::FETCH_ASSOC)) {
        $prescricao_id = $row['prescricao_id'];
        if (!isset($grouped_prescricoes[$prescricao_id])) {
            $grouped_prescricoes[$prescricao_id] = ['id' => $prescricao_id, 'data_prescricao' => $row['data_prescricao'], 'itens' => []];
        }
        if ($row['medicamento'] !== null) {
            $grouped_prescricoes[$prescricao_id]['itens'][] = $row;
        }
    }
    
    // Prepara dados para o modal de duplicidade
    $show_modal = $_SESSION['show_duplicate_modal'] ?? false;
    $existing_id = $_SESSION['existing_prescription_id'] ?? null;
    $duplicate_date = $_SESSION['duplicate_date'] ?? '';
    unset($_SESSION['show_duplicate_modal'], $_SESSION['existing_prescription_id'], $_SESSION['duplicate_date']);

} catch (PDOException $e) {
    die("Erro de Banco de Dados: " . $e->getMessage());
}

// ===================================================================================
// PARTE 3: EXIBIÇÃO (HTML) - "A Visão"
// ===================================================================================
require_once 'includes/header.php'; // Inclui o header padrão
?>

<div class="container my-5">
    
    <?php
    // Exibe mensagens da sessão (de POSTs, edições não encontradas, etc.)
    if (isset($_SESSION['msg'])) {
        echo $_SESSION['msg']; // A mensagem já vem com a div do alert
        unset($_SESSION['msg']);
    }
    ?>

    <div class="card shadow-sm">
        <div class="card-header py-3">
            <h4 class="mb-0"><i class="fas fa-pills me-2 text-primary"></i>
                <?= $prescricao_id_to_edit ? 'Editando Prescrição' : 'Nova Prescrição para'; ?>
                <strong><?= htmlspecialchars($paciente_nome); ?></strong>
            </h4>
        </div>
        <div class="card-body p-4">
		
            <form action="medicacao.php?id=<?= $paciente_id; ?>" method="post">
                <input type="hidden" name="prescricao_id" value="<?= htmlspecialchars($prescricao_id_to_edit ?? ''); ?>">
                <input type="hidden" name="codigo_paciente" value="<?= htmlspecialchars($codigo_paciente); ?>">

                <div class="row mb-4">
                    <div class="col-md-6"><label class="form-label">Paciente</label><input type="text" class="form-control" value="<?= htmlspecialchars($paciente_nome); ?>" readonly></div>
                    <div class="col-md-3"><label class="form-label">CPF</label><input type="text" class="form-control" value="<?= htmlspecialchars($codigo_paciente); ?>" readonly></div>
                    <div class="col-md-3"><label class="form-label">Data da Prescrição</label><input type="date" class="form-control" name="data_prescricao" value="<?= htmlspecialchars($data_prescricao_form); ?>" required></div>
                </div>

                <hr class="my-4">
                <h5 class="mb-3">Medicamentos</h5>
                <div id="medicamentos-container" class="d-grid gap-3"></div>
                <button type="button" class="btn btn-outline-primary mt-3" id="add-medicamento"><i class="fas fa-plus me-2"></i>Adicionar Medicação</button>
        </div>
        <div class="card-footer text-end bg-light p-3">
                <div class="d-flex justify-content-end gap-2">
                    <a href="lista_pacientes2.menu.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar à Lista</a>
                    <?php if ($prescricao_id_to_edit): ?>
                        <a href="medicacao.php?id=<?= $paciente_id; ?>" class="btn btn-warning"><i class="fas fa-times me-2"></i>Cancelar Edição</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Salvar Prescrição</button>
                </div>
            </form> </div>
    </div>

    <div class="card shadow-sm mt-5">
        <div class="card-header py-3"><h4 class="mb-0"><i class="fas fa-history me-2"></i>Histórico de Prescrições</h4></div>
        <div class="card-body p-0">
            <?php if (!empty($grouped_prescricoes)): ?>
                <div class="accordion accordion-flush" id="prescricoesAccordion">
                    <?php foreach ($grouped_prescricoes as $presc_id => $presc_data): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= $presc_id; ?>">Prescrição de: <strong><?= date('d/m/Y', strtotime($presc_data['data_prescricao'])); ?></strong></button></h2>
                            <div id="collapse-<?= $presc_id; ?>" class="accordion-collapse collapse" data-bs-parent="#prescricoesAccordion">
                                <div class="accordion-body">
                                    <?php if (!empty($presc_data['itens'])): ?>
                                        <ul class="list-group list-group-flush">
                                            <?php foreach ($presc_data['itens'] as $item): ?>
                                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                                    <span><?= htmlspecialchars($item['medicamento']); ?></span>
                                                    <div class="d-flex gap-2 mt-2 mt-sm-0">
                                                        <span class="badge text-bg-primary">Manhã: <?= (int)$item['qtd_manha']; ?></span>
                                                        <span class="badge text-bg-info">Tarde: <?= (int)$item['qtd_tarde']; ?></span>
                                                        <span class="badge text-bg-dark">Noite: <?= (int)$item['qtd_noite']; ?></span>
                                                    </div>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <div class="text-end mt-3"><a href="medicacao.php?id=<?= $paciente_id; ?>&prescricao_id=<?= $presc_data['id']; ?>" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit me-1"></i>Editar</a></div>
                                    <?php else: ?><p class="text-muted mb-0">Nenhum medicamento nesta prescrição.</p><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?><div class="p-4 text-center text-muted">Nenhuma prescrição encontrada.</div><?php endif; ?>
        </div>
    </div>
</div>

<template id="medicamento-template">
    <div class="row g-2 p-3 border rounded medicamento-row align-items-center">
        <div class="col-md-6"><label class="form-label small">Medicação</label><input type="text" class="form-control form-control-sm" name="medicamento[]" required></div>
        <div class="col"><label class="form-label small">Manhã</label><input type="number" class="form-control form-control-sm" name="qtd_manha[]" value="0" min="0"></div>
        <div class="col"><label class="form-label small">Tarde</label><input type="number" class="form-control form-control-sm" name="qtd_tarde[]" value="0" min="0"></div>
        <div class="col"><label class="form-label small">Noite</label><input type="number" class="form-control form-control-sm" name="qtd_noite[]" value="0" min="0"></div>
        <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm remove-medicamento" title="Remover"><i class="fas fa-trash-alt"></i></button></div>
    </div>
</template>

<div class="modal fade" id="duplicateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Prescrição Duplicada</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><p>Já existe uma prescrição para este paciente na data <strong><?= $duplicate_date; ?></strong>.</p><p>O que você deseja fazer?</p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-arrow-left me-1"></i>Voltar</button>
                <a href="#" id="editExistingBtn" class="btn btn-primary"><i class="fas fa-edit me-1"></i>Ver / Editar Existente</a>
            </div>
        </div>
    </div>
</div>
<div class="container text-center mt-4">
    <small class="text-muted">
        Versão do Formulário: <?= htmlspecialchars($versao_pagina); ?> | 
        Última Atualização: <?= date("d/m/Y H:i", filemtime(__FILE__)); ?>
    </small>
</div>
<?php
// O footer deve conter o Bootstrap JS Bundle
require_once 'includes/footer.php';
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('medicamentos-container');
    const addButton = document.getElementById('add-medicamento');
    const template = document.getElementById('medicamento-template');

    const addMedicamentoRow = (item = {}) => {
        const clone = template.content.cloneNode(true);
        clone.querySelector('[name="medicamento[]"]').value = item.medicamento || '';
        clone.querySelector('[name="qtd_manha[]"]').value = item.qtd_manha || 0;
        clone.querySelector('[name="qtd_tarde[]"]').value = item.qtd_tarde || 0;
        clone.querySelector('[name="qtd_noite[]"]').value = item.qtd_noite || 0;
        container.appendChild(clone);
    };

    container.addEventListener('click', e => {
        if (e.target.closest('.remove-medicamento')) {
            e.target.closest('.medicamento-row').remove();
            if (container.childElementCount === 0) {
                addMedicamentoRow();
            }
        }
    });
    addButton.addEventListener('click', () => addMedicamentoRow());

    // Popula o formulário com os dados da prescrição a ser editada
    const prescricaoItems = <?php echo json_encode($current_prescricao_items); ?>;
    if (prescricaoItems && prescricaoItems.length > 0) {
        prescricaoItems.forEach(item => addMedicamentoRow(item));
    } else {
        addMedicamentoRow(); // Adiciona uma linha em branco se for uma nova prescrição
    }

    // Lógica para mostrar o modal de duplicidade
    const showModalFlag = <?php echo json_encode($show_modal); ?>;
    if (showModalFlag) {
        const duplicateModal = new bootstrap.Modal(document.getElementById('duplicateModal'));
        document.getElementById('editExistingBtn').href = `medicacao.php?id=<?php echo $paciente_id; ?>&prescricao_id=<?php echo $existing_id; ?>`;
        duplicateModal.show();
    }
});
</script>