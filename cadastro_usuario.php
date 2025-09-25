<?php
// 1. INCLUSÃO PRIMEIRO DE TUDO - Isso corrige o erro "undefined function".
require_once 'verifica_login.php';

// 2. USANDO A FUNÇÃO CORRETA PARA O SISTEMA DE NÍVEIS.
// A página de cadastro de usuário deve ser acessível apenas pelo nível mais alto.
if (!has_permission_level('admin')) {
    
    // Nega o acesso se o nível do usuário não for, no mínimo, 'admin'.
    $_SESSION['login_error'] = 'Acesso negado. Apenas administradores podem acessar esta página.';
    header('Location: index.php'); // Ou para a página principal que o usuário pode ver
    exit;
}

// Se o código chegou até aqui, o usuário é um administrador.
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Novo Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">


</head>
<body>

<?php include 'includes/header.php'; ?>

    <main class="container my-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h4 mb-4 text-primary">Preencha os dados do novo usuário</h2>

						<?php
						if (isset($_SESSION['feedback'])) {
							$feedback = $_SESSION['feedback'];
							echo "<div class=\"alert alert-{$feedback['type']}\" role=\"alert\">{$feedback['message']}</div>";
							unset($_SESSION['feedback']); // Limpa a mensagem após exibir
						}
						?>
                
                <div id="feedbackMessage" class="alert d-none" role="alert"></div>

                <form id="formCadastroUsuario" method="POST" action="processa_cadastro_usuario.php">
                    <div class="mb-3">
                        <label for="username" class="form-label">*Nome de Usuário:</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                        <div class="invalid-feedback">
                            Por favor, insira um nome de usuário.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email (Opcional):</label>
                        <input type="email" class="form-control" id="email" name="email">
                        <div class="invalid-feedback">
                            Por favor, insira um email válido.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">*Senha:</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <div class="invalid-feedback">
                            Por favor, insira uma senha.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">*Confirmar Senha:</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        <div class="invalid-feedback">
                            Por favor, confirme a senha.
                        </div>
                    </div>
					<div class="mb-3">
						<label for="role" class="form-label">*Nível de Acesso (Role):</label>
						<select class="form-select" id="role" name="role_id" required>
							<option value="">Selecione...</option>
							<?php
								// Inclua aqui seu arquivo de conexão com o banco
								require_once 'db_connection.php'; // Certifique-se que o caminho está correto
					
								try {
									// Prepara e executa a query para buscar as roles
									$stmt = $pdo->query("SELECT id, nome FROM roles ORDER BY nome");
									while ($role = $stmt->fetch(PDO::FETCH_ASSOC)) {
										// Transforma a primeira letra em maiúscula para exibição
										$roleName = ucfirst($role['nome']); 
										echo "<option value=\"{$role['id']}\">{$roleName}</option>";
									}
								} catch (PDOException $e) {
									// Em um cenário real, você poderia logar o erro
									echo '<option value="">Erro ao carregar permissões</option>';
								}
							?>
						</select>
						<div class="invalid-feedback">
							Por favor, selecione o nível de acesso.
						</div>
					</div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary btn-lg">Cadastrar Usuário</button>
                        <button type="reset" class="btn btn-secondary btn-lg">Limpar Formulário</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> Gerenciamento de Pacientes v2.1. Todos os direitos reservados FioriTech Sulutions.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="js/cadastro_usuario_script.js"></script>

</body>
</html>