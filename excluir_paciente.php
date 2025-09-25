<?php
// excluir_paciente.php

// 1. INICIALIZAÇÃO E SEGURANÇA
require_once 'verifica_login.php'; // Garante que apenas usuários logados podem acessar
require_once 'conexao_db.php';     // Conexão PDO

// 2. VALIDAÇÃO DO ID
// Verifica se o ID foi passado, é numérico e maior que zero.
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])) {
    $_SESSION['error'] = "ID do paciente inválido ou não fornecido.";
    header('Location: lista_pacientes.php');
    exit();
}

$id_paciente = $_GET['id'];

try {
    // 3. INICIA A TRANSAÇÃO
    // Isso garante que todas as operações sejam bem-sucedidas, ou nenhuma será.
    $pdo->beginTransaction();

    // 4. ENCONTRA E APAGA OS ARQUIVOS FÍSICOS
    // Primeiro, selecionamos todos os documentos associados ao paciente.
    $stmt_select_docs = $pdo->prepare("SELECT caminho_arquivo FROM documentos WHERE paciente_id = ?");
    $stmt_select_docs->execute([$id_paciente]);
    $documentos = $stmt_select_docs->fetchAll(PDO::FETCH_ASSOC);

    // Itera sobre os resultados e apaga cada arquivo físico do servidor.
    foreach ($documentos as $doc) {
        if (file_exists($doc['caminho_arquivo'])) {
            unlink($doc['caminho_arquivo']);
        }
    }

    // 5. APAGA OS REGISTROS DA TABELA 'documentos'
    // Esta etapa é crucial. Mesmo que os arquivos físicos se foram, os registros no banco precisam ser removidos.
    $stmt_delete_docs = $pdo->prepare("DELETE FROM documentos WHERE paciente_id = ?");
    $stmt_delete_docs->execute([$id_paciente]);

    // 6. APAGA O REGISTRO DO PACIENTE
    // Agora que os dados relacionados foram limpos, podemos apagar o paciente.
    $stmt_delete_paciente = $pdo->prepare("DELETE FROM pacientes WHERE id = ?");
    $stmt_delete_paciente->execute([$id_paciente]);

    // Se chegou até aqui, todas as operações foram um sucesso.
    // 7. CONFIRMA A TRANSAÇÃO (EFETIVA AS MUDANÇAS)
    $pdo->commit();

    $_SESSION['msg'] = "Paciente e todos os seus dados associados foram excluídos com sucesso.";

} catch (PDOException $e) {
    // 8. DESFAZ TUDO EM CASO DE ERRO
    // Se qualquer uma das operações acima falhar, o PDO lançará uma exceção.
    $pdo->rollBack();
    $_SESSION['error'] = "Erro ao excluir o paciente: " . $e->getMessage();
}

// 9. REDIRECIONA DE VOLTA PARA A LISTA
header('Location: lista_pacientes2.menu.php');
exit();
?>