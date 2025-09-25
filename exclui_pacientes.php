<?php
// exclui_pacientes.php
session_start();
require_once 'conexao_db.php'; // Inclui o arquivo de conexão

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Primeiro, buscar o nome da foto para excluí-la do servidor
        $stmt_foto = $pdo->prepare("SELECT foto FROM pacientes WHERE id = ?");
        $stmt_foto->execute([$id]);
        $paciente_foto = $stmt_foto->fetch();

        if ($paciente_foto && $paciente_foto->foto) {
            $foto_path = 'uploads/' . $paciente_foto->foto;
            if (file_exists($foto_path)) {
                unlink($foto_path); // Exclui o arquivo da foto do servidor
            }
        }

        // Em seguida, excluir o registro do paciente do banco de dados
        $stmt_delete = $pdo->prepare("DELETE FROM pacientes WHERE id = ?");
        $stmt_delete->execute([$id]);

        $_SESSION['msg'] = "Paciente excluído com sucesso!";
        header('Location: lista_pacientes.php');
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Erro ao excluir paciente: " . $e->getMessage();
        header('Location: lista_pacientes.php');
        exit();
    } catch (Exception $e) {
        $_SESSION['error'] = "Erro inesperado ao excluir foto/paciente: " . $e->getMessage();
        header('Location: lista_pacientes.php');
        exit();
    }
} else {
    $_SESSION['error'] = "ID do paciente não fornecido para exclusão.";
    header('Location: lista_pacientes.php');
    exit();
}
?>