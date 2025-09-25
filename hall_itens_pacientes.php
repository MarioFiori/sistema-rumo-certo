<?php
// hall_itens_pacientes.php - VERSÃO REFATORADA
session_start();
require_once 'conexao/conexao.php';
$versao_pagina = "1.0 - Manutenção com Modal";
date_default_timezone_set('America/Sao_Paulo');

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Erro Crítico: ID do paciente não fornecido ou inválido.");
}
$paciente_id = (int)$_GET['id'];

// ===================================================================================
// FUNÇÃO AUXILIAR PARA UPLOAD DE ARQUIVO
// ===================================================================================
function handleFileUpload($file, $paciente_id, $old_photo_path = null) {
    if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/' . $paciente_id . '_paciente/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Validação de segurança básica
        $file_info = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $file_info->file($file['tmp_name']);
        $allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if (!in_array($mime_type, $allowed_mime_types)) {
            return ['error' => 'Tipo de arquivo inválido. Apenas JPG, PNG, GIF e WEBP são permitidos.'];
        }
        if ($file['size'] > 5 * 1024 * 1024) { // 5 MB limit
            return ['error' => 'O arquivo é muito grande. O limite é de 5MB.'];
        }

        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $unique_filename = uniqid('pertences_', true) . '.' . $file_extension;
        $target_file = $upload_dir . $unique_filename;

        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            // Se o upload foi bem-sucedido e existe uma foto antiga, apaga-a
            if ($old_photo_path && file_exists($old_photo_path)) {
                unlink($old_photo_path);
            }
            return ['success' => $target_file];
        } else {
            return ['error' => 'Ocorreu um erro ao mover o arquivo enviado.'];
        }
    }
    return ['success' => null]; // Nenhuma nova foto enviada
}

// ===================================================================================
// PARTE 1: PROCESSAMENTO DE FORMULÁRIO (POST)
// ===================================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data_pertences = $_POST['data_pertences'];
        $itens_pertences = $_POST['pertences'] ?? [];
        $form_pertences_id = filter_input(INPUT_POST, 'pertences_id', FILTER_VALIDATE_INT);
        $codigo_paciente_post = $_POST['codigo_paciente'] ?? '';
        $foto_antiga = $_POST['foto_antiga'] ?? null;
        
        // Lida com o upload da foto usando a nova função
        $upload_result = handleFileUpload($_FILES['foto_pertences'], $paciente_id, $foto_antiga);

        if (isset($upload_result['error'])) {
            throw new Exception($upload_result['error']);
        }
        $caminho_foto_db = $upload_result['success'];

        $pdo->beginTransaction();

        if ($form_pertences_id) { // Modo Edição
            // Constrói a query de update dinamicamente
            $sql_update = "UPDATE pertences SET data_pertences = ?, codigo_paciente = ? " . ($caminho_foto_db ? ", caminho_foto = ? " : "") . "WHERE id = ? AND paciente_id = ?";
            $params = [$data_pertences, $codigo_paciente_post];
            if ($caminho_foto_db) $params[] = $caminho_foto_db;
            $params[] = $form_pertences_id;
            $params[] = $paciente_id;
            
            $stmt = $pdo->prepare($sql_update);
            $stmt->execute($params);

            $stmt = $pdo->prepare("DELETE FROM pertences_itens WHERE pertences_id = ?");
            $stmt->execute([$form_pertences_id]);
            $pertences_id_final = $form_pertences_id;
            $_SESSION['msg'] = "<div class='alert alert-success'>Registro de pertences atualizado com sucesso!</div>";
        } else { // Modo Novo
            $stmt = $pdo->prepare("INSERT INTO pertences (paciente_id, data_pertences, codigo_paciente, caminho_foto) VALUES (?, ?, ?, ?)");
            $stmt->execute([$paciente_id, $data_pertences, $codigo_paciente_post, $caminho_foto_db]);
            $pertences_id_final = $pdo->lastInsertId();
            $_SESSION['msg'] = "<div class='alert alert-success'>Novo registro de pertences salvo com sucesso!</div>";
        }

        $stmt_item = $pdo->prepare("INSERT INTO pertences_itens (pertences_id, pertences, qtd_entrada, qtd_saida) VALUES (?, ?, ?, ?)");
        foreach ($itens_pertences as $key => $item_desc) {
            if (!empty(trim($item_desc))) {
                $stmt_item->execute([$pertences_id_final, trim($item_desc), intval($_POST['qtd_entrada'][$key] ?? 0), intval($_POST['qtd_saida'][$key] ?? 0)]);
            }
        }
        $pdo->commit();

    } catch (Exception $e) { // Captura PDOException e Exception geral
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['msg'] = "<div class='alert alert-danger'>Erro ao salvar: " . $e->getMessage() . "</div>";
    }

    header("Location: hall_itens_pacientes.php?id=" . $paciente_id);
    exit();
}

// ===================================================================================
// PARTE 2: PREPARAÇÃO DE DADOS PARA EXIBIÇÃO (GET)
// ===================================================================================
try {
    $stmt_paciente = $pdo->prepare("SELECT nome_paciente, cpf_paciente FROM pacientes WHERE id = ?");
    $stmt_paciente->execute([$paciente_id]);
    $paciente_data = $stmt_paciente->fetch(PDO::FETCH_ASSOC);
    if (!$paciente_data) { die("Erro: Paciente com ID $paciente_id não foi encontrado."); }
    $paciente_nome = $paciente_data['nome_paciente'];
    $codigo_paciente = $paciente_data['cpf_paciente'];

    $data_pertences_form = date('Y-m-d');
    $current_pertences_items = [];
    $pertences_id_to_edit = null;
    $caminho_foto_atual = '';

    if (isset($_GET['pertences_id']) && filter_var($_GET['pertences_id'], FILTER_VALIDATE_INT)) {
        $pertences_id_to_edit = (int)$_GET['pertences_id'];
        $stmt_load = $pdo->prepare("SELECT p.data_pertences, p.caminho_foto, pi.pertences, pi.qtd_entrada, pi.qtd_saida FROM pertences p JOIN pertences_itens pi ON p.id = pi.pertences_id WHERE p.id = ? AND p.paciente_id = ?");
        $stmt_load->execute([$pertences_id_to_edit, $paciente_id]);
        $current_pertences_items = $stmt_load->fetchAll(PDO::FETCH_ASSOC);

        if ($current_pertences_items) {
            $data_pertences_form = $current_pertences_items[0]['data_pertences'];
            $caminho_foto_atual = $current_pertences_items[0]['caminho_foto'];
        } else {
            $_SESSION['msg'] = "<div class='alert alert-warning'>O registro de pertences que você tentou editar não foi encontrado.</div>";
            header("Location: hall_itens_pacientes.php?id=" . $paciente_id);
            exit();
        }
    }

    // Busca o histórico para o accordion
    $grouped_pertences = [];
    $stmt_hist = $pdo->prepare("SELECT p.id as pertences_id, p.data_pertences, p.caminho_foto, pi.pertences, pi.qtd_entrada, pi.qtd_saida FROM pertences p LEFT JOIN pertences_itens pi ON p.id = pi.pertences_id WHERE p.paciente_id = ? ORDER BY p.data_pertences DESC, p.id DESC, pi.id ASC");
    $stmt_hist->execute([$paciente_id]);
    while ($row = $stmt_hist->fetch(PDO::FETCH_ASSOC)) {
        $pertences_id = $row['pertences_id'];
        if (!isset($grouped_pertences[$pertences_id])) {
            $grouped_pertences[$pertences_id] = ['id' => $pertences_id, 'data_pertences' => $row['data_pertences'], 'caminho_foto' => $row['caminho_foto'], 'itens' => []];
        }
        if ($row['pertences'] !== null) {
            $grouped_pertences[$pertences_id]['itens'][] = $row;
        }
    }

} catch (PDOException $e) {
    die("Erro de Banco de Dados: " . $e->getMessage());
}

// ===================================================================================
// PARTE 3: EXIBIÇÃO (HTML)
// ===================================================================================
require_once 'includes/header.php';
?>

<div class="container my-5">
    <?php if (isset($_SESSION['msg'])) { echo $_SESSION['msg']; unset($_SESSION['msg']); } ?>

    <div class="card shadow-sm">
        <div class="card-header py-3">
            <h4 class="mb-0"><i class="fas fa-box-open me-2 text-primary"></i>
                <?= $pertences_id_to_edit ? 'Editando Registro de Pertences de' : 'Lista de Pertences de :'; ?>
                <strong><?= htmlspecialchars($paciente_nome); ?></strong>
            </h4>
        </div>
        <div class="card-body p-4">
		
            <form action="hall_itens_pacientes.php?id=<?= $paciente_id; ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="pertences_id" value="<?= htmlspecialchars($pertences_id_to_edit ?? ''); ?>">
                <input type="hidden" name="codigo_paciente" value="<?= htmlspecialchars($codigo_paciente); ?>">
                <input type="hidden" name="foto_antiga" value="<?= htmlspecialchars($caminho_foto_atual); ?>">

                <div class="row align-items-end mb-4">
                    <div class="col-md-4"><label class="form-label">Paciente</label><input type="text" class="form-control" value="<?= htmlspecialchars($paciente_nome); ?>" readonly></div>
                    <div class="col-md-3"><label class="form-label">CPF</label><input type="text" class="form-control" value="<?= htmlspecialchars($codigo_paciente); ?>" readonly></div>
                    <div class="col-md-2"><label class="form-label">Data</label><input type="date" class="form-control" name="data_pertences" value="<?= htmlspecialchars($data_pertences_form); ?>" required></div>
                    <div class="col-md-3"><label for="foto_pertences" class="form-label">Foto dos Itens</label><input class="form-control" type="file" id="foto_pertences" name="foto_pertences" accept="image/*"></div>
                </div>

                <?php if ($pertences_id_to_edit && !empty($caminho_foto_atual) && file_exists($caminho_foto_atual)): ?>
                <div class="mb-4 text-center text-md-start">
                    <label class="form-label d-block">Foto Atual:</label>
                    <a href="<?= htmlspecialchars($caminho_foto_atual); ?>" target="_blank">
                        <img src="<?= htmlspecialchars($caminho_foto_atual); ?>" alt="Foto Atual dos Pertences" class="img-thumbnail" style="max-width: 200px; height: auto;">
                    </a>
                </div>
                <?php endif; ?>

                <hr class="my-4">
                <h5 class="mb-3">Lista de Itens</h5>
                <div id="pertences-container" class="d-grid gap-3"></div>
                <button type="button" class="btn btn-outline-primary mt-3" id="add-item-btn"><i class="fas fa-plus me-2"></i>Adicionar Item</button>
        </div>
        <div class="card-footer text-end bg-light p-3">
            <div class="d-flex justify-content-end gap-2">
                <a href="lista_pacientes2.menu.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Voltar à Lista</a>
                <?php if ($pertences_id_to_edit): ?>
                    <a href="hall_itens_pacientes.php?id=<?= $paciente_id; ?>" class="btn btn-warning"><i class="fas fa-times me-2"></i>Cancelar Edição</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Salvar Registro</button>
            </div>
            </form>
        </div>
    </div>
    
    <div class="card shadow-sm mt-5">
        <div class="card-header py-3"><h4 class="mb-0"><i class="fas fa-history me-2"></i>Histórico de Pertences</h4></div>
        <div class="card-body p-0">
            <?php if (!empty($grouped_pertences)): ?>
                <div class="accordion accordion-flush" id="pertencesAccordion">
                    <?php foreach ($grouped_pertences as $p_id => $p_data): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= $p_id; ?>">Registro de: <strong><?= date('d/m/Y', strtotime($p_data['data_pertences'])); ?></strong></button></h2>
                            <div id="collapse-<?= $p_id; ?>" class="accordion-collapse collapse" data-bs-parent="#pertencesAccordion">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <?php if (!empty($p_data['caminho_foto']) && file_exists($p_data['caminho_foto'])): ?>
                                                <p class="fw-bold">Foto Registrada:</p>
                                                <a href="<?= htmlspecialchars($p_data['caminho_foto']); ?>" target="_blank"><img src="<?= htmlspecialchars($p_data['caminho_foto']); ?>" alt="Foto dos Pertences" class="img-fluid rounded"></a>
                                            <?php else: ?><p class="text-muted">Nenhuma foto registrada.</p><?php endif; ?>
                                        </div>
                                        <div class="col-md-9">
                                            <p class="fw-bold">Itens:</p>
                                            <?php if (!empty($p_data['itens'])): ?>
                                                <ul class="list-group list-group-flush">
                                                    <?php foreach ($p_data['itens'] as $item): ?>
                                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                                            <span><?= htmlspecialchars($item['pertences']); ?></span>
                                                            <div class="d-flex gap-2 mt-2 mt-sm-0">
                                                                <span class="badge text-bg-success">Entrada: <?= (int)$item['qtd_entrada']; ?></span>
                                                                <span class="badge text-bg-danger">Saída: <?= (int)$item['qtd_saida']; ?></span>
                                                            </div>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                                <div class="text-end mt-3"><a href="hall_itens_pacientes.php?id=<?= $paciente_id; ?>&pertences_id=<?= $p_data['id']; ?>" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit me-1"></i>Editar este Registro</a></div>
                                            <?php else: ?><p class="text-muted mb-0">Nenhum item relacionado.</p><?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?><div class="p-4 text-center text-muted">Nenhum histórico de pertences encontrado.</div><?php endif; ?>
        </div>
    </div>
</div>

<template id="item-template">
    <div class="row g-2 p-3 border rounded align-items-center bg-light">
        <div class="col-md-8"><label class="form-label small">Descrição do Item</label><input type="text" class="form-control form-control-sm" name="pertences[]" required></div>
        <div class="col"><label class="form-label small">Qtd. Entrada</label><input type="number" class="form-control form-control-sm" name="qtd_entrada[]" value="1" min="0"></div>
        <div class="col"><label class="form-label small">Qtd. Saída</label><input type="number" class="form-control form-control-sm" name="qtd_saida[]" value="0" min="0"></div>
        <div class="col-auto"><button type="button" class="btn btn-sm btn-outline-danger remove-item-btn" title="Remover Item"><i class="fas fa-trash-alt"></i></button></div>
    </div>
</template>

<div class="container text-center mt-4">
    <small class="text-muted">
        Versão do Formulário: <?= htmlspecialchars($versao_pagina); ?> | 
        Última Atualização: <?= date("d/m/Y H:i", filemtime(__FILE__)); ?>
    </small>
</div>
<?php require_once 'includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('pertences-container');
    const addButton = document.getElementById('add-item-btn');
    const template = document.getElementById('item-template');

    const addPertencesRow = (item = {}) => {
        const clone = template.content.cloneNode(true);
        clone.querySelector('[name="pertences[]"]').value = item.pertences || '';
        clone.querySelector('[name="qtd_entrada[]"]').value = item.qtd_entrada !== undefined ? item.qtd_entrada : 1;
        clone.querySelector('[name="qtd_saida[]"]').value = item.qtd_saida || 0;
        container.appendChild(clone);
    };

    container.addEventListener('click', e => {
        const removeBtn = e.target.closest('.remove-item-btn');
        if (removeBtn) {
            removeBtn.closest('.row').remove();
            if (container.childElementCount === 0) {
                addPertencesRow();
            }
        }
    });
    addButton.addEventListener('click', () => addPertencesRow());

    const pertencesItems = <?php echo json_encode($current_pertences_items); ?>;
    if (pertencesItems && pertencesItems.length > 0) {
        pertencesItems.forEach(item => addPertencesRow(item));
    } else {
        addPertencesRow();
    }
});
</script>