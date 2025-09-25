<?php
// Inicia a sessão para podermos usar as variáveis $_SESSION
session_start();

// Inclui o arquivo de conexão com o banco de dados (PDO)
require_once 'db_connection.php'; 

// 1. Validação inicial: verifica se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] !== "POST" || empty($_POST['usuario']) || empty($_POST['senha'])) {
    $_SESSION['error'] = 'Por favor, preencha o usuário e a senha.';
    header("Location: login.php");
    exit;
}

// 2. Pega os dados do formulário
$username = $_POST['usuario'];
$password = $_POST['senha'];

try {
    // 3. Prepara a consulta SQL para buscar o usuário e sua permissão (role)
    // Usamos INNER JOIN para pegar o nome da permissão (ex: 'admin') da tabela 'roles'
    $sql = "SELECT 
                u.id, 
                u.username, 
                u.password, 
                r.nome AS role_name 
            FROM 
                users u
            INNER JOIN 
                roles r ON u.role_id = r.id 
            WHERE 
                u.username = :username";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':username', $username, PDO::PARAM_STR);
    $stmt->execute();
    
    // Busca o usuário no banco
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 4. Verifica se o usuário existe E se a senha está correta
    // A função password_verify compara a senha digitada com o hash salvo no banco
    if ($user && password_verify($password, $user['password'])) {
        
        // 5. Login bem-sucedido: Salva os dados na sessão
        session_regenerate_id(true); // Previne ataques de session fixation
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role_name']; // AQUI ESTÁ A MÁGICA!
        
        // Redireciona para a página principal do sistema
        header("Location: index.php"); 
        exit;
        
    } else {
        // Se o usuário não existe ou a senha está errada
        $_SESSION['error'] = 'Usuário ou senha inválidos.';
        header("Location: login.php");
        exit;
    }

} catch (PDOException $e) {
    // Em caso de erro com o banco de dados
    // Em produção, seria bom logar este erro em vez de exibi-lo
    $_SESSION['error'] = 'Erro no sistema. Tente novamente mais tarde.';
    // error_log('Erro de login: ' . $e->getMessage()); // Exemplo de log
    header("Location: login.php");
    exit;
}