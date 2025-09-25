<?php
// 1. Inclui o arquivo de conexão PDO.
//    O conteúdo deste arquivo precisa ser alterado para criar uma conexão PDO.
include 'includes/db_connect.php';

// Validação do ID (nenhuma mudança aqui)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID do documento não fornecido ou inválido.");
}

$documento_id = $_GET['id'];
$message = '';

// Usamos um bloco try...catch para tratar erros de banco de dados de forma elegante.
try {
    // 2. Recupera o caminho do arquivo e o ID do paciente.
    $sql_select = "SELECT caminho_arquivo, paciente_id FROM documentos WHERE id = ?";
    $stmt_select = $pdo->prepare($sql_select);

    // Executa a query passando os parâmetros em um array.
    $stmt_select->execute([$documento_id]);

    // Busca o resultado como um array associativo.
    // O método fetch() retorna 'false' se nenhum registro for encontrado.
    $doc = $stmt_select->fetch(PDO::FETCH_ASSOC);

    if ($doc) {
        $caminho_arquivo = $doc['caminho_arquivo'];
        $paciente_id = $doc['paciente_id'];

        // 3. Exclui o registro do banco de dados.
        $sql_delete = "DELETE FROM documentos WHERE id = ?";
        $stmt_delete = $pdo->prepare($sql_delete);

        // Se a execução for bem-sucedida, prossegue.
        if ($stmt_delete->execute([$documento_id])) {
            // 4. Exclui o arquivo do sistema de arquivos.
            if (file_exists($caminho_arquivo)) {
                unlink($caminho_arquivo);
            }
            $message = "Documento excluído com sucesso!";
            
            // 5. Redireciona de volta para a página de documentos do paciente.
            header("Location: documentos.php?id=" . $paciente_id . "&msg=" . urlencode($message));
            exit();
        }
        // Não é necessário um 'else' aqui, pois um erro na execução lançaria uma exceção.

    } else {
        $message = "Documento não encontrado.";
    }

} catch (PDOException $e) {
    // Se qualquer erro de banco de dados ocorrer no bloco 'try', ele será capturado aqui.
    // Em produção, é melhor logar o erro do que exibi-lo para o usuário.
    die("Erro ao interagir com o banco de dados: " . $e->getMessage());
}

// Em caso de erro (ex: documento não encontrado), exibe a mensagem.
// A conexão é fechada automaticamente no final do script, mas pode ser fechada manualmente.
$pdo = null;

if ($message) {
    echo $message;
}
?>