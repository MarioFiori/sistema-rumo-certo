<?php
session_start();
require_once 'conexao_db.php';

// 1. VERIFICA SE O MÉTODO DE REQUISIÇÃO É POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Acesso inválido.";
    header('Location: lista_pacientes2.menu.php');
    exit();
}

// 2. COLETA E VALIDA OS DADOS DO FORMULÁRIO
$evolucao_id = filter_input(INPUT_POST, 'evolucao_id', FILTER_VALIDATE_INT);
$paciente_id = filter_input(INPUT_POST, 'paciente_id', FILTER_VALIDATE_INT); // <-- NOVO: Pega o ID do paciente
$unidade_id = filter_input(INPUT_POST, 'unidade_id', FILTER_VALIDATE_INT);
$status_id = filter_input(INPUT_POST, 'status_id', FILTER_VALIDATE_INT);
$conteudo = trim($_POST['conteudo'] ?? '');
$terapeuta = trim($_POST['terapeuta'] ?? '');
$psicologo = trim($_POST['psicologo'] ?? '');
$prev_alta = trim($_POST['prev_alta'] ?? '');
$data_atualizacao = date("Y-m-d H:i:s"); // Formato padrão do SQL

// Validação crítica: os IDs devem existir
if (!$evolucao_id || !$paciente_id) {
    $_SESSION['error'] = "Erro: IDs inválidos para a atualização.";
    header('Location: lista_pacientes2.menu.php');
    exit();
}

try {
    // =======================================================================
    // INÍCIO DA TRANSAÇÃO: Garante que ambas as tabelas sejam atualizadas
    // =======================================================================
    $pdo->beginTransaction();

    // 3. ATUALIZA A TABELA 'evolucao_atividades_paciente'
    $sql_evolucao = "UPDATE evolucao_atividades_paciente SET 
                        unidade_id = :unidade_id, 
                        conteudo = :conteudo, 
                        terapeuta = :terapeuta, 
                        psicologo = :psicologo, 
                        prev_alta = :prev_alta,
                        status_id = :status_id,
                        data_atualizacao = :data_atualizacao
                     WHERE id = :evolucao_id";

    $stmt_evolucao = $pdo->prepare($sql_evolucao);
    $stmt_evolucao->execute([
        ':unidade_id' => $unidade_id,
        ':conteudo' => $conteudo,
        ':terapeuta' => $terapeuta,
        ':psicologo' => $psicologo,
        ':prev_alta' => $prev_alta,
        ':status_id' => $status_id,
        ':data_atualizacao' => $data_atualizacao,
        ':evolucao_id' => $evolucao_id
    ]);

    // 4. ATUALIZA A TABELA 'pacientes'
    $sql_paciente = "UPDATE pacientes SET
                        unidade_id = :unidade_id, 
                        status_id = :status_id,
                        data_atualizacao = :data_atualizacao
                     WHERE id = :paciente_id";
    
    $stmt_paciente = $pdo->prepare($sql_paciente);
    $stmt_paciente->execute([
        ':unidade_id' => $unidade_id,
        ':status_id' => $status_id,
        ':data_atualizacao' => $data_atualizacao,
        ':paciente_id' => $paciente_id
    ]);

    // Se ambas as consultas foram bem-sucedidas, confirma as alterações
    $pdo->commit();
    // =======================================================================
    // FIM DA TRANSAÇÃO
    // =======================================================================

    $_SESSION['msg'] = "Evolução e status do paciente atualizados com sucesso!";

    // 5. PROCESSA O UPLOAD DO ARQUIVO (se enviado)
    if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === UPLOAD_ERR_OK) {
        $descricao_arquivo = trim($_POST['descricao_arquivo'] ?? '');
        if (empty($descricao_arquivo)) {
            $_SESSION['error'] = "Para enviar um arquivo, a descrição é obrigatória.";
        } else {
            // Lógica de upload (pode ser movida para uma função no futuro)
            $target_dir = "upload/";
            if (!is_dir($target_dir)) { mkdir($target_dir, 0755, true); }
            
            $original_filename = basename($_FILES["arquivo"]["name"]);
            $safe_filename = "paciente_" . $paciente_id . "_" . time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", $original_filename);
            $target_file = $target_dir . $safe_filename;

            if (move_uploaded_file($_FILES["arquivo"]["tmp_name"], $target_file)) {
                $sql_insert_doc = "INSERT INTO documentos (paciente_id, nome_arquivo, caminho_arquivo, data_upload, tipo_arquivo, descricao) VALUES (?, ?, ?, NOW(), ?, ?)";
                $stmt_insert = $pdo->prepare($sql_insert_doc);
                $stmt_insert->execute([$paciente_id, $original_filename, $target_file, $_FILES["arquivo"]["type"], $descricao_arquivo]);
                $_SESSION['msg'] .= " Novo documento enviado com sucesso.";
            } else {
                $_SESSION['error'] = "Desculpe, houve um erro ao mover o arquivo enviado.";
            }
        }
    }
    
} catch (PDOException $e) {
    // Se qualquer erro ocorrer, desfaz TODAS as alterações da transação
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro em update_atividades_paciente.php: " . $e->getMessage());
    $_SESSION['error'] = "Ocorreu um erro de banco de dados. Nenhuma alteração foi salva.";
}

// 6. REDIRECIONA DE VOLTA PARA A PÁGINA DE MANUTENÇÃO
header("Location: manutencao_paciente.php?id=" . $evolucao_id);
exit();