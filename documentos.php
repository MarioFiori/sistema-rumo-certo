<?php
// documentos.php (versão remodelada)

// 1. INICIALIZAÇÃO E SEGURANÇA
require_once 'verifica_login.php'; // Protege a página e inicia a sessão
require_once 'conexao_db.php';     // Conexão PDO

// 2. LÓGICA DE UPLOAD (PROCESSAMENTO DO FORMULÁRIO)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['documento'])) {
    
    $paciente_id = $_POST['paciente_id_hidden'] ?? null; // Pega o ID do paciente do campo oculto
    $descricao = $_POST['descricao'] ?? '';

    // Validação inicial
    if (!$paciente_id) {
        $_SESSION['error'] = 'ID do paciente não foi encontrado no envio.';
        header('Location: lista_pacientes.php');
        exit();
    }
    
    if ($_FILES['documento']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = 'Nenhum arquivo foi enviado ou ocorreu um erro no upload.';
        header("Location: documentos.php?id=" . $paciente_id);
        exit();
    }
    
    $target_dir_base = "upload/"; // Pasta 'upload' na raiz do projeto
    $target_dir_paciente = $target_dir_base . "paciente_" . $paciente_id . "/";

    if (!is_dir($target_dir_paciente)) {
        mkdir($target_dir_paciente, 0755, true);
    }

    $original_file_name = basename($_FILES["documento"]["name"]);
    $file_extension = strtolower(pathinfo($original_file_name, PATHINFO_EXTENSION));
    $unique_file_name = "doc_" . time() . "_" . uniqid() . "." . $file_extension;
    $target_file = $target_dir_paciente . $unique_file_name;
    $file_type = $_FILES["documento"]["type"];
    $file_size = $_FILES["documento"]["size"];
    
    // Validações de segurança e tamanho
    if ($file_size > 20000000) { // 20MB
        $_SESSION['error'] = "Desculpe, seu arquivo é muito grande. Máximo 5MB.";
    } elseif (!in_array($file_extension, ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'])) {
        $_SESSION['error'] = "Desculpe, apenas arquivos PDF, JPG, JPEG, PNG, DOC e DOCX são permitidos.";
    } else {
        // Se todas as validações passaram, tenta mover o arquivo
        if (move_uploaded_file($_FILES["documento"]["tmp_name"], $target_file)) {
            try {
                // Insere os detalhes do arquivo no banco de dados com PDO
                $sql_insert = "INSERT INTO documentos (paciente_id, nome_arquivo, tipo_arquivo, caminho_arquivo, descricao, data_upload) VALUES (?, ?, ?, ?, ?, NOW())";
                $stmt_insert = $pdo->prepare($sql_insert);
                $stmt_insert->execute([$paciente_id, $original_file_name, $file_type, $target_file, $descricao]);
                $_SESSION['msg'] = "O arquivo '" . htmlspecialchars($original_file_name) . "' foi enviado com sucesso!";
            } catch (PDOException $e) {
                $_SESSION['error'] = "Erro ao registrar o arquivo no banco: " . $e->getMessage();
                unlink($target_file); // Remove o arquivo se o registro no BD falhar
            }
        } else {
            $_SESSION['error'] = "Desculpe, houve um erro inesperado ao salvar o arquivo.";
        }
    }
    // Redireciona para a mesma página para evitar reenvio do formulário ao atualizar
    header("Location: documentos.php?id=" . $paciente_id);
    exit();
}

// 3. BUSCA DE DADOS PARA EXIBIÇÃO DA PÁGINA
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID do paciente não fornecido ou inválido.";
    header('Location: lista_pacientes.php');
    exit();
}
$paciente_id = $_GET['id'];
$paciente = null;
$documentos = [];

try {
    // Busca os dados do paciente com PDO
    $stmt_paciente = $pdo->prepare("SELECT nome_paciente FROM pacientes WHERE id = ?");
    $stmt_paciente->execute([$paciente_id]);
    $paciente = $stmt_paciente->fetch(PDO::FETCH_ASSOC);

    if (!$paciente) {
        $_SESSION['error'] = "Paciente não encontrado.";
        header('Location: lista_pacientes.php');
        exit();
    }

    // Busca os documentos do paciente com PDO
    $stmt_docs = $pdo->prepare("SELECT * FROM documentos WHERE paciente_id = ? ORDER BY data_upload DESC");
    $stmt_docs->execute([$paciente_id]);
    $documentos = $stmt_docs->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Tratamento de erro centralizado
    die("Erro ao carregar dados da página: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentos de <?php echo htmlspecialchars($paciente['nome_paciente']); ?></title>
    <link href="vendor/npm-asset/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #D0E2B0; padding-top: 20px; padding-bottom: 20px; }
        .container-main { max-width: 960px; }
        .form-section { background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }

        /* --- CSS ADICIONADO --- */
        /* Para ajustar a imagem dentro do modal */
        .conteudo-modal-imagem {
            max-width: 100%; /* A imagem nunca será mais larga que o corpo do modal */
            height: auto;    /* A altura se ajustará para manter a proporção da imagem */
            display: block;
            margin: 0 auto;  /* Centraliza a imagem */
        }

        /* Para o visualizador de PDF ocupar um bom espaço */
        .conteudo-modal-pdf {
            width: 100%;
            height: 75vh; /* Usa 75% da altura da tela, fica ótimo */
            border: none;
        }
    </style>
</head>
    <style>
        body { background-color: #D0E2B0; padding-top: 20px; padding-bottom: 20px; }
        .container-main { max-width: 960px; }
        .form-section { background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; // Incluindo o menu de navegação padronizado ?>

    <div class="container container-main">
        <div class="form-section">
            <h2 class="text-center">Documentos de: <?php echo htmlspecialchars($paciente['nome_paciente']); ?></h2>
            <hr>

            <?php if(isset($_SESSION['msg'])): ?>
                <div class="alert alert-success" role="alert"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
            <?php endif; ?>
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" role="alert"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <form action="documentos.php" method="post" enctype="multipart/form-data" class="mb-4 p-3 border rounded bg-light">
                <input type="hidden" name="paciente_id_hidden" value="<?php echo $paciente_id; ?>">
                <h4>Fazer Upload de Novo Documento</h4>
                <div class="form-group">
                    <label for="descricao"><strong>Descrição do Documento</strong></label>
                    <input type="text" name="descricao" class="form-control" id="descricao" placeholder="Ex: Laudo Médico 2023, RG Frente, Foto Perfil..." required>
                </div>
                <div class="form-group">
                    <label for="documento"><strong>Selecionar Arquivo</strong></label>
                    <input type="file" class="form-control-file" id="documento" name="documento" required>
                    <small class="form-text text-muted">Formatos permitidos: PDF, JPG, PNG, DOC, DOCX. Tamanho máximo: 5MB.</small>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Enviar Documento</button>
            </form>

            <hr>

            <h4>Documentos Anexados</h4>
            <?php if (!empty($documentos)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-light">
                            <tr>
                                <th>Descrição</th>
                                <th>Nome do Arquivo</th>
                                <th>Data Upload</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($documentos as $doc): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($doc['descricao']); ?></td>
                                    <td><?php echo htmlspecialchars($doc['nome_arquivo']); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($doc['data_upload'])); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-success btn-sm view-document-btn" data-toggle="modal" data-target="#documentoModal" data-filepath="<?php echo htmlspecialchars($doc['caminho_arquivo']); ?>">Visualizar</button>
                                        <a href="excluir_documento.php?id=<?php echo $doc['id']; ?>&paciente_id=<?php echo $paciente_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir este documento?');">Excluir</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">Nenhum documento encontrado para este paciente.</div>
            <?php endif; ?>

            <div class="text-center mt-4">
                 <a href="lista_pacientes2.menu.php" class="btn btn-secondary">Voltar à Lista de Pacientes</a>
            </div>
        </div>
    </div>

    <div class="modal fade" id="documentoModal" tabindex="-1" role="dialog" aria-labelledby="documentoModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="documentoModalLabel">Visualizar Documento</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
          </div>
				<div class="modal-body text-center">
					</div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <script src="vendor/npm-asset/jquery/dist/jquery.slim.min.js"></script>
    <script src="vendor/npm-asset/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="vendor/npm-asset/jquery/dist/jquery.slim.min.js"></script>
<script src="vendor/npm-asset/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script>
// --- SCRIPT DO MODAL ATUALIZADO ---
$(document).ready(function() {
    $('#documentoModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var filePath = button.data('filepath'); // Pega o caminho do arquivo do botão
        var modal = $(this);
        var modalBody = modal.find('.modal-body');

        // Pega a extensão do arquivo em letras minúsculas
        var extension = filePath.split('.').pop().toLowerCase();

        // Lista de extensões de imagem conhecidas
        var imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        var content = ''; // Variável para guardar o HTML que será inserido

        if (imageExtensions.includes(extension)) {
            // Se for uma IMAGEM, cria uma tag <img> com nossa classe CSS
            content = '<img src="' + filePath + '" class="conteudo-modal-imagem" alt="Documento">';
        
        } else if (extension === 'pdf') {
            // Se for um PDF, cria um iframe/embed com nossa classe CSS
            content = '<iframe src="' + filePath + '" class="conteudo-modal-pdf"></iframe>';

        } else {
            // Para outros formatos (doc, docx, etc.), mostra um link de download
            content = '<div class="p-4">' +
                      '<h5>Visualização não disponível para este formato.</h5>' +
                      '<p>Arquivo: ' + filePath.split('/').pop() + '</p>' +
                      '<a href="' + filePath + '" class="btn btn-primary" download>Baixar Arquivo</a>' +
                      '</div>';
        }

        // Insere o HTML criado dentro do corpo do modal
        modalBody.html(content);
    });

    // Limpa o modal quando ele é fechado para não mostrar conteúdo antigo
    $('#documentoModal').on('hidden.bs.modal', function (e) {
        $(this).find('.modal-body').html('');
    });
});
</script>
</body>
</html>