<?php
// manutencao_paciente.php - VERSÃO COM MODAL
session_start();
require_once 'conexao_db.php';
require_once 'includes/options.php'; // <-- INCLUI NOSSAS OPÇÕES!
function is_selected($valor_da_opcao, $valor_do_banco)
{
    return ($valor_da_opcao ?? '') == ($valor_do_banco ?? '') ? 'selected' : '';
}
$versao_pagina = "1.0 - Manutenção com Modal";

// Validação inicial do ID da EVOLUÇÃO
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    $_SESSION['error'] = "ID do registro de evolução inválido.";
    header('Location: lista_pacientes2.menu.php');
    exit();
}
$evolucao_id = (int)$_GET['id'];

try {
    // 1. Busca o registro de evolução
    $stmt_evolucao = $pdo->prepare("SELECT * FROM evolucao_atividades_paciente WHERE id = ?");
    $stmt_evolucao->execute([$evolucao_id]);
    $evolucao = $stmt_evolucao->fetch(PDO::FETCH_OBJ);

    if (!$evolucao) {
        $_SESSION['error'] = "Registro de evolução não encontrado.";
        header('Location: lista_pacientes2.menu.php');
        exit();
    }

    // 2. Busca os dados do paciente associado
    $paciente_id = $evolucao->paciente_id;
    $stmt_paciente = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt_paciente->execute([$paciente_id]);
    $paciente = $stmt_paciente->fetch(PDO::FETCH_OBJ);

    if (!$paciente) {
        $_SESSION['error'] = "O paciente associado a este registro não foi encontrado.";
        header('Location: lista_pacientes2.menu.php');
        exit();
    }

    // 3. Busca os documentos do paciente
    $stmt_docs = $pdo->prepare("SELECT * FROM documentos WHERE paciente_id = ? ORDER BY data_upload DESC");
    $stmt_docs->execute([$paciente_id]);
    $documentos = $stmt_docs->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    error_log("Erro de banco de dados em manutencao_paciente.php: " . $e->getMessage());
    $_SESSION['error'] = "Ocorreu um erro ao carregar os dados.";
    header('Location: lista_pacientes2.menu.php');
    exit();
}

require_once 'includes/header.php';
?>
<style>
    .conteudo-modal-pdf {
        width: 100%;
        height: 75vh;
        border: none;
    }

    .conteudo-modal-imagem {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }
</style>
<div class="container my-4">

    <div class="card shadow-sm mb-4">
        <div class="card-body bg-light">
            <h4 class="card-title"><strong>Paciente:</strong> <?= htmlspecialchars($paciente->nome_paciente); ?></h4>
            <div class="row">
                <div class="col-md-3"><strong>Cód. Interno:</strong> <?= htmlspecialchars($paciente->cod_interno); ?></div>
                <div class="col-md-3"><strong>CPF:</strong> <?= htmlspecialchars($paciente->cpf_paciente); ?></div>
                <div class="col-md-3"><strong>RG:</strong> <?= htmlspecialchars($paciente->rg_paciente); ?></div>
                <div class="col-md-3"><strong>Nascimento:</strong> <?= date('d/m/Y', strtotime($paciente->data_nascimento)); ?></div>
            </div>
        </div>
    </div>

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

    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="h5 mb-0">Evolução, Atividades e Documentos</h3>
        </div>
        <div class="card-body p-4">

            <form action="update_atividades_paciente.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                <input type="hidden" name="evolucao_id" value="<?= $evolucao->id; ?>">
                <input type="hidden" name="paciente_id" value="<?= $paciente->id; ?>">

                <h4 class="mb-3">Evolução e Responsáveis</h4>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="unidade_id" class="form-label"><strong>Unidade</strong></label>
                        <select name="unidade_id" id="unidade_id" class="form-select">

                            <?php foreach ($unidades_options as $id => $nome): ?>

                                <option value="<?= $id; ?>"
                                    <?= is_selected($id, $paciente->unidade_id); ?>>
                                    <?= htmlspecialchars($nome); ?>
                                </option>

                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="status_id" class="form-label"><strong>Status</strong></label>
                        <select name="status_id" id="status_id" class="form-select">
                            <?php foreach ($status_options as $id => $nome): ?>
                                <option value="<?= $id; ?>" <?= is_selected($id, $paciente->status_id); ?>>
                                    <?= htmlspecialchars($nome); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="terapeuta" class="form-label"><strong>Terapeuta Responsável</strong></label>
                        <input type="text" name="terapeuta" id="terapeuta" class="form-control" value="<?= htmlspecialchars($evolucao->terapeuta ?? ''); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="psicologo" class="form-label"><strong>Psicólogo Responsável</strong></label>
                        <input type="text" name="psicologo" id="psicologo" class="form-control" value="<?= htmlspecialchars($evolucao->psicologo ?? ''); ?>">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label for="prev_alta" class="form-label"><strong>Previsão de Alta</strong></label>
                        <input type="text" name="prev_alta" id="prev_alta" class="form-control" placeholder="Ex: DD/MM/AAAA ou Em avaliação" value="<?= htmlspecialchars($evolucao->prev_alta ?? ''); ?>">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="conteudo" class="form-label"><strong>Descrição das Atividades / Evolução</strong></label>
                    <textarea name="conteudo" id="conteudo" class="form-control" rows="10"><?= htmlspecialchars($evolucao->conteudo ?? ''); ?></textarea>
                </div>

                <hr class="my-4">

                <h4 class="mb-3">Adicionar Novo Documento</h4>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="descricao_arquivo" class="form-label"><strong>Descrição do Documento</strong></label>
                        <input type="text" name="descricao_arquivo" id="descricao_arquivo" class="form-control" placeholder="Ex: Relatório Médico, Exame de Sangue...">
                    </div>
                    <div class="col-md-6">
                        <label for="arquivo" class="form-label"><strong>Anexar Arquivo (Opcional)</strong></label>
                        <input type="file" name="arquivo" id="arquivo" class="form-control">
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Salvar Alterações</button>
                    <a href="lista_pacientes2.menu.php" class="btn btn-secondary btn-lg">Voltar</a>
                </div>
            </form>

            <hr class="my-4">

            <h4 class="mb-3">Documentos Anexados</h4>
            <?php if (empty($documentos)): ?>
                <p class="text-muted">Nenhum documento encontrado para este paciente.</p>
            <?php else: ?>
                <ul class="list-group">
                    <?php foreach ($documentos as $doc): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="d-block"><?= htmlspecialchars($doc->descricao); ?></strong>
                                <small class="text-muted">
                                    <?= htmlspecialchars($doc->nome_arquivo); ?> -
                                    Enviado em: <?= date('d/m/Y H:i', strtotime($doc->data_upload)); ?>
                                </small>
                            </div>
                            <button type="button" class="btn btn-info btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#documentoModal"
                                data-filepath="<?= htmlspecialchars($doc->caminho_arquivo); ?>"
                                data-filename="<?= htmlspecialchars($doc->nome_arquivo); ?>">
                                <i class="fas fa-eye me-1"></i> Visualizar
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="documentoModal" tabindex="-1" aria-labelledby="documentoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="documentoModalLabel">Visualizar Documento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body text-center p-0">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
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
<?php include 'includes/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const documentoModal = document.getElementById('documentoModal');

        if (documentoModal) {
            documentoModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const filePath = button.getAttribute('data-filepath');
                const fileName = button.getAttribute('data-filename');
                const modalTitle = documentoModal.querySelector('.modal-title');
                const modalBody = documentoModal.querySelector('.modal-body');

                modalTitle.textContent = 'Visualizando: ' + fileName;

                const extension = filePath.split('.').pop().toLowerCase();
                const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                let content = '';

                if (imageExtensions.includes(extension)) {
                    content = `<img src="${filePath}" class="conteudo-modal-imagem" alt="${fileName}">`;
                } else if (extension === 'pdf') {
                    content = `<iframe src="${filePath}" class="conteudo-modal-pdf"></iframe>`;
                } else {
                    content = `<div class="p-4">
                            <h5>Visualização não disponível para este formato.</h5>
                            <p>Arquivo: ${fileName}</p>
                            <a href="${filePath}" class="btn btn-primary" download>
                                <i class="fas fa-download me-2"></i> Baixar Arquivo
                            </a>
                           </div>`;
                }
                modalBody.innerHTML = content;
            });

            documentoModal.addEventListener('hidden.bs.modal', function() {
                documentoModal.querySelector('.modal-body').innerHTML = '';
                documentoModal.querySelector('.modal-title').textContent = 'Visualizar Documento';
            });
        }
    });
</script>