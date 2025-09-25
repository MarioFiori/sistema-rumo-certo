<?php
session_start();
require_once 'db_connection.php'; // Sua conexão PDO

// Validação básica dos dados recebidos
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['username']) || empty($_POST['password']) || empty($_POST['role_id'])) {
    $_SESSION['feedback'] = ['type' => 'danger', 'message' => 'Erro: Dados inválidos.'];
    header('Location: cadastro_usuario.php');
    exit;
}

if ($_POST['password'] !== $_POST['confirm_password']) {
    $_SESSION['feedback'] = ['type' => 'danger', 'message' => 'Erro: As senhas não coincidem.'];
    header('Location: cadastro_usuario.php');
    exit;
}

// Dados do formulário
$username = $_POST['username'];
$email = !empty($_POST['email']) ? $_POST['email'] : null;
$role_id = $_POST['role_id'];

// NUNCA armazene senhas em texto puro! Use password_hash().
$hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

try {
    // Usar prepared statements para evitar SQL Injection
    $sql = "INSERT INTO users (username, email, password, role_id) VALUES (:username, :email, :password, :role_id)";
    $stmt = $pdo->prepare($sql);

    // Bind dos parâmetros
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':password', $hashed_password, PDO::PARAM_STR);
    $stmt->bindParam(':role_id', $role_id, PDO::PARAM_INT);

    // Executa a query
    if ($stmt->execute()) {
        $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Usuário cadastrado com sucesso!'];
    } else {
        $_SESSION['feedback'] = ['type' => 'danger', 'message' => 'Erro ao cadastrar usuário.'];
    }

} catch (PDOException $e) {
    // Verifica se o erro é de duplicidade (código 23000)
    if ($e->getCode() == 23000) {
        $_SESSION['feedback'] = ['type' => 'danger', 'message' => 'Erro: Nome de usuário ou email já existe.'];
    } else {
        // Para outros erros
        $_SESSION['feedback'] = ['type' => 'danger', 'message' => 'Erro no banco de dados: ' . $e->getMessage()];
    }
}

// Redireciona de volta para o formulário de cadastro
header('Location: cadastro_usuario.php');
exit;