<?php
session_start();
require_once 'conexao_db.php';
require_once 'includes/header.php';

// Lógica para iniciar ou continuar um inventário
$inventario_id = null;
$inventario_em_andamento = false;

// Procura por um inventário com status 'Em Andamento'
$stmt = $pdo->query("SELECT id FROM inventarios WHERE status = 'Em Andamento' ORDER BY data_inicio DESC LIMIT 1");
$inventario_existente = $stmt->fetch(PDO::FETCH_ASSOC);

if ($inventario_existente) {
    $inventario_id = $inventario_existente['id'];
    $inventario_em_andamento = true;
}

// Lógica de POST para iniciar um novo inventário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['iniciar_inventario'])) {
    $responsavel = $_POST['responsavel'] ?? 'Não identificado';
    $stmt = $pdo->prepare("INSERT INTO inventarios (responsavel, status) VALUES (?, 'Em Andamento')");
    $stmt->execute([$responsavel]);
    header('Location: inventario.php'); // Redireciona para atualizar a página
    exit();
}
?>

<div class="container my-4">

    <?php if (!$inventario_em_andamento): ?>
        <!-- Tela para Iniciar um Novo Inventário -->
        <div class="card shadow-sm text-center p-5">
            <div class="card-body">
                <h1 class="card-title">Nenhum Inventário em Andamento</h1>
                <p class="lead text-muted">Para começar a contagem de stock, inicie um novo inventário.</p>
                <form method="POST" action="inventario.php">
                    <div class="input-group w-50 mx-auto mt-4">
                        <input type="text" name="responsavel" class="form-control" placeholder="Nome do Responsável" required>
                        <button class="btn btn-success" type="submit" name="iniciar_inventario">
                            <i class="fas fa-play me-2"></i>Iniciar Novo Inventário
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <!-- Tela Principal de Contagem de Stock -->
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="h5 mb-0"><i class="fas fa-clipboard-check me-2"></i>Inventário em Andamento (ID: <?= $inventario_id ?>)</h4>
                <a href="relatorio_inventario.php?id=<?= $inventario_id ?>" class="btn btn-light btn-sm" target="_blank"><i class="fas fa-print me-2"></i>Ver Relatório Parcial</a>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-7">
                        <label for="ean-input" class="form-label"><strong>1. Ler Código de Barras (EAN)</strong></label>
                        <div class="input-group">
                             <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                            <input type="text" id="ean-input" class="form-control form-control-lg" placeholder="Aguardando leitura do produto...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="quantidade-input" class="form-label"><strong>2. Inserir Quantidade Contada</strong></label>
                        <input type="number" id="quantidade-input" class="form-control form-control-lg" min="0" disabled>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button id="add-item-btn" class="btn btn-primary btn-lg" disabled><i class="fas fa-plus me-2"></i>Adicionar</button>
                    </div>
                </div>
                <div id="product-info" class="mt-2 text-muted"></div>
                <hr class="my-4">
                
                <h5 class="mb-3">Itens Contados Nesta Sessão</h5>
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-striped table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Produto</th>
                                <th>EAN</th>
                                <th class="text-center">Stock Sistema</th>
                                <th class="text-center">Stock Contado</th>
                                <th class="text-center">Diferença</th>
                                <th class="text-center">Ação</th>
                            </tr>
                        </thead>
                        <tbody id="inventory-table-body">
                           <!-- Linhas serão adicionadas aqui via JavaScript -->
                           <tr id="empty-row">
                                <td colspan="6" class="text-center text-muted p-4">Nenhum item contado ainda.</td>
                           </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-end">
                <form action="processa_inventario.php" method="POST" id="form-finalizar">
                    <input type="hidden" name="inventario_id" value="<?= $inventario_id ?>">
                    <!-- Inputs para os dados dos itens serão adicionados aqui via JavaScript -->
                    <button type="submit" name="finalizar_inventario" class="btn btn-success btn-lg">
                        <i class="fas fa-check-circle me-2"></i>Finalizar e Salvar Inventário
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Todo o JavaScript para a interatividade da página
document.addEventListener('DOMContentLoaded', () => {
    if (!document.getElementById('ean-input')) return; // Só executa o script se estiver na tela de contagem

    const eanInput = document.getElementById('ean-input');
    const quantidadeInput = document.getElementById('quantidade-input');
    const addItemBtn = document.getElementById('add-item-btn');
    const productInfo = document.getElementById('product-info');
    const inventoryTableBody = document.getElementById('inventory-table-body');
    const emptyRow = document.getElementById('empty-row');
    const formFinalizar = document.getElementById('form-finalizar');

    let currentProduct = null;
    let countedItems = {}; // Usamos um objeto para evitar duplicados na tabela

    const resetForm = () => {
        eanInput.value = '';
        quantidadeInput.value = '';
        quantidadeInput.disabled = true;
        addItemBtn.disabled = true;
        productInfo.textContent = 'Aguardando leitura do produto...';
        currentProduct = null;
        eanInput.focus();
    };

    eanInput.addEventListener('change', async () => {
        const ean = eanInput.value.trim();
        if (!ean) return;

        try {
            const response = await fetch(`api/buscar_produto_ean.php?ean=${ean}`);
            const product = await response.json();

            if (product && !product.error) {
                currentProduct = product;
                productInfo.innerHTML = `<strong>Produto:</strong> ${product.nome_produto} | <strong>Stock Atual:</strong> ${product.estoque_atual}`;
                quantidadeInput.disabled = false;
                addItemBtn.disabled = false;
                quantidadeInput.focus();
            } else {
                productInfo.textContent = 'Produto não encontrado.';
                currentProduct = null;
                quantidadeInput.disabled = true;
                addItemBtn.disabled = true;
            }
        } catch (error) {
            console.error('Erro ao buscar produto:', error);
            productInfo.textContent = 'Erro de comunicação com o servidor.';
        }
    });

    addItemBtn.addEventListener('click', () => {
        if (!currentProduct || quantidadeInput.value === '') return;
        
        const quantidadeContada = parseInt(quantidadeInput.value, 10);
        if (isNaN(quantidadeContada) || quantidadeContada < 0) {
            alert('Por favor, insira uma quantidade válida.');
            return;
        }

        if (countedItems[currentProduct.id]) {
            alert('Este produto já foi contado. Para alterar, remova-o da lista e adicione novamente.');
            return;
        }

        if (emptyRow) emptyRow.remove();

        const diferenca = quantidadeContada - currentProduct.estoque_atual;
        const newRow = document.createElement('tr');
        newRow.dataset.produtoId = currentProduct.id;
        newRow.innerHTML = `
            <td>${currentProduct.nome_produto}</td>
            <td>${currentProduct.ean}</td>
            <td class="text-center">${currentProduct.estoque_atual}</td>
            <td class="text-center fw-bold">${quantidadeContada}</td>
            <td class="text-center ${diferenca === 0 ? '' : (diferenca > 0 ? 'text-success' : 'text-danger')}">${diferenca > 0 ? '+' : ''}${diferenca}</td>
            <td class="text-center">
                <button class="btn btn-danger btn-sm" onclick="removerItem(this, ${currentProduct.id})">Remover</button>
            </td>
        `;
        inventoryTableBody.appendChild(newRow);

        // Adiciona os dados como inputs hidden no formulário de finalização
        formFinalizar.insertAdjacentHTML('beforeend', `
            <input type="hidden" name="produtos[${currentProduct.id}][produto_id]" value="${currentProduct.id}">
            <input type="hidden" name="produtos[${currentProduct.id}][estoque_sistema]" value="${currentProduct.estoque_atual}">
            <input type="hidden" name="produtos[${currentProduct.id}][estoque_contado]" value="${quantidadeContada}">
        `);

        countedItems[currentProduct.id] = true;
        resetForm();
    });

    window.removerItem = (button, produtoId) => {
        button.closest('tr').remove();
        delete countedItems[produtoId];
        
        // Remove os inputs hidden correspondentes
        const inputsToRemove = formFinalizar.querySelectorAll(`input[name^="produtos[${produtoId}]"]`);
        inputsToRemove.forEach(input => input.remove());

        if (inventoryTableBody.children.length === 0 && emptyRow) {
            inventoryTableBody.appendChild(emptyRow);
        }
    };
});
</script>
