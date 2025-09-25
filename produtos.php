<?php
session_start();
require_once 'verifica_login.php';
require_once 'conexao_db.php';
require_once 'includes/header.php';
require_once 'includes/options.php';

// --- LÓGICA DE PROCESSAMENTO (ADICIONAR/EDITAR/EXCLUIR) ---

$mensagem = '';
$produto_edicao = null;

// Processar formulário (Adicionar ou Atualizar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salvar_produto'])) {
    $produto_id = filter_input(INPUT_POST, 'produto_id', FILTER_VALIDATE_INT);
    $nome_produto = trim($_POST['nome_produto']);
    $descricao = trim($_POST['descricao']);
    $ean = trim($_POST['ean']);
    $categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
    $estoque_minimo = filter_input(INPUT_POST, 'estoque_minimo', FILTER_VALIDATE_INT);

    if (empty($nome_produto) || !$categoria_id) {
        $mensagem = '<div class="alert alert-danger">Nome do produto e categoria são obrigatórios.</div>';
    } else {
        try {
            if ($produto_id) {
                // Atualizar produto existente
                $sql = "UPDATE produtos SET nome_produto = ?, descricao = ?, ean = ?, categoria_id = ?, estoque_minimo = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nome_produto, $descricao, $ean, $categoria_id, $estoque_minimo, $produto_id]);
                $_SESSION['msg'] = "Produto atualizado com sucesso!";
            } else {
                // Inserir novo produto
                $sql = "INSERT INTO produtos (nome_produto, descricao, ean, categoria_id, estoque_minimo) VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nome_produto, $descricao, $ean, $categoria_id, $estoque_minimo]);
                $_SESSION['msg'] = "Produto adicionado com sucesso!";
            }
            header("Location: produtos.php");
            exit();
        } catch (PDOException $e) {
            $mensagem = '<div class="alert alert-danger">Erro ao salvar produto: ' . $e->getMessage() . '</div>';
        }
    }
}

// Lógica para Excluir
if (isset($_GET['excluir']) && filter_var($_GET['excluir'], FILTER_VALIDATE_INT)) {
    $id_excluir = (int)$_GET['excluir'];
    try {
        $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
        $stmt->execute([$id_excluir]);
        $_SESSION['msg'] = "Produto excluído com sucesso!";
        header("Location: produtos.php");
        exit();
    } catch (PDOException $e) {
        $mensagem = '<div class="alert alert-danger">Erro ao excluir produto. Verifique se ele não possui movimentos de estoque registrados.</div>';
    }
}

// Lógica para Editar (preparar o formulário)
if (isset($_GET['editar']) && filter_var($_GET['editar'], FILTER_VALIDATE_INT)) {
    $id_editar = (int)$_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$id_editar]);
    $produto_edicao = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- LÓGICA DE EXIBIÇÃO ---
try {
    // Busca categorias para o dropdown do formulário
    $categorias = $pdo->query("SELECT id, nome_categoria FROM categorias ORDER BY nome_categoria ASC")->fetchAll(PDO::FETCH_ASSOC);
    
    // Busca produtos para a tabela, juntando com o nome da categoria
    $sql_produtos = "SELECT p.*, c.nome_categoria FROM produtos p 
                     LEFT JOIN categorias c ON p.categoria_id = c.id 
                     ORDER BY p.nome_produto ASC";
    $produtos = $pdo->query($sql_produtos)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}
?>

<div class="container-fluid my-4">
    <div class="row">
        <!-- Coluna do Formulário -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="h5 mb-0"><?= $produto_edicao ? 'Editar Produto' : 'Adicionar Novo Produto'; ?></h4>
                </div>
                <div class="card-body">
                    <?= $mensagem; ?>
                    <form action="produtos.php" method="post">
                        <input type="hidden" name="produto_id" value="<?= htmlspecialchars($produto_edicao['id'] ?? '') ?>">
                        <div class="mb-3">
                            <label for="nome_produto" class="form-label">Nome do Produto</label>
                            <input type="text" name="nome_produto" id="nome_produto" class="form-control" value="<?= htmlspecialchars($produto_edicao['nome_produto'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="categoria_id" class="form-label">Categoria</label>
                            <select name="categoria_id" id="categoria_id" class="form-select" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($categorias as $categoria): ?>
                                    <option value="<?= $categoria['id'] ?>" <?= (($produto_edicao['categoria_id'] ?? '') == $categoria['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($categoria['nome_categoria']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição (Opcional)</label>
                            <textarea name="descricao" id="descricao" class="form-control" rows="3"><?= htmlspecialchars($produto_edicao['descricao'] ?? '') ?></textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label for="ean" class="form-label">EAN / Cód. Barras</label>
                                <input type="text" name="ean" id="ean" class="form-control" value="<?= htmlspecialchars($produto_edicao['ean'] ?? '') ?>">
                            </div>
                            <div class="col-md-5">
                                <label for="estoque_minimo" class="form-label">Estoque Mínimo</label>
                                <input type="number" name="estoque_minimo" id="estoque_minimo" class="form-control" value="<?= htmlspecialchars($produto_edicao['estoque_minimo'] ?? '0') ?>">
                            </div>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="salvar_produto" class="btn btn-primary"><?= $produto_edicao ? 'Salvar Alterações' : 'Adicionar Produto'; ?></button>
                            <?php if ($produto_edicao): ?>
                                <a href="produtos.php" class="btn btn-secondary">Cancelar Edição</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Coluna da Tabela -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="h5 mb-0">Produtos Registrados</h4>
                </div>
                <div class="card-body">
                    <?php 
                    if (isset($_SESSION['msg'])) {
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $_SESSION['msg'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
                        unset($_SESSION['msg']);
                    }
                    ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th>Estoque Atual</th>
                                    <th>Estoque Mínimo</th>
                                    <th class="text-end">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($produtos)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Nenhum produto registrado.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($produtos as $produto): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($produto['nome_produto']); ?></td>
                                            <td><?= htmlspecialchars($produto['nome_categoria'] ?? 'Sem categoria'); ?></td>
                                            <td>
                                                <span class="badge <?= $produto['estoque_atual'] <= $produto['estoque_minimo'] ? 'bg-danger' : 'bg-success' ?>">
                                                    <?= $produto['estoque_atual']; ?>
                                                </span>
                                            </td>
                                            <td><?= $produto['estoque_minimo']; ?></td>
                                            <td class="text-end">
                                                <a href="produtos.php?editar=<?= $produto['id']; ?>" class="btn btn-warning btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                                                <a href="produtos.php?excluir=<?= $produto['id']; ?>" class="btn btn-danger btn-sm" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir este produto?');"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
