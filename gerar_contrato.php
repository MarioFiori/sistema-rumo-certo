<?php
// gerar_contrato.php
session_start();
require_once 'conexao_db.php';
require_once 'includes/header.php';

// Valida o ID do paciente vindo da URL
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Erro: ID do paciente inválido.");
}
$paciente_id = (int)$_GET['id'];

// Busca os dados do paciente que já temos no banco
try {
    $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt->execute([$paciente_id]);
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$paciente) {
        die("Erro: Paciente não encontrado.");
    }
} catch (PDOException $e) {
    die("Erro de banco de dados: " . $e->getMessage());
}


?>

<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h4 mb-0 text-center">Gerar Contrato de Internação</h2>
        </div>
        <div class="card-body p-4">
            <div class="alert alert-info">
                <strong>Paciente:</strong> <?= htmlspecialchars($paciente['nome_paciente']); ?><br>
                <strong>Responsável:</strong> <?= htmlspecialchars($paciente['nome_familiar_responsavel']); ?>
            </div>

            <p>Preencha os campos abaixo que são específicos deste contrato. Os demais dados serão buscados automaticamente do cadastro.</p>

            <form action="processa_contrato.php" method="post" target="_blank">
                <input type="hidden" name="paciente_id" value="<?= $paciente_id; ?>">

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="periodo_tratamento" class="form-label">Período Mínimo do Tratamento</label>
                        <input name="periodo_tratamento" type="text" required class="form-control" id="periodo_tratamento" placeholder="Ex: 3 meses" value="4 (quatro) meses">
                    </div>
                    <div class="col-md-6">
                        <label for="valor_diaria" class="form-label">Valor da Diária (R$)</label>
                        <input type="text" name="valor_diaria" id="valor_diaria" class="form-control" placeholder="Ex: 300,00" required>
                    </div>
                </div>
                
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="cidade_contrato" class="form-label">Cidade do Contrato</label>
                        <input type="text" name="cidade_contrato" id="cidade_contrato" class="form-control" value="Cabreúva-SP" required>
                    </div>
                     <div class="col-md-6">
                        <label for="data_contrato" class="form-label">Data do Contrato</label>
                        <input type="date" name="data_contrato" id="data_contrato" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <hr class="my-4">
                <h5 class="mb-3">Testemunhas (Opcional)</h5>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="nome_testemunha_1" class="form-label">Nome da Testemunha 1</label>
                        <input type="text" name="nome_testemunha_1" id="nome_testemunha_1" class="form-control">
                    </div>
                     <div class="col-md-6">
                        <label for="rg_testemunha_1" class="form-label">RG da Testemunha 1</label>
                        <input type="text" name="rg_testemunha_1" id="rg_testemunha_1" class="form-control">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="nome_testemunha_2" class="form-label">Nome da Testemunha 2</label>
                        <input type="text" name="nome_testemunha_2" id="nome_testemunha_2" class="form-control">
                    </div>
                     <div class="col-md-6">
                        <label for="rg_testemunha_2" class="form-label">RG da Testemunha 2</label>
                        <input type="text" name="rg_testemunha_2" id="rg_testemunha_2" class="form-control">
                    </div>
                </div>
                 <div class="row g-3 mb-3">
                      <div class="col-mb-3">
                        <label for="anexo_I" class="form-label">Anexo I</label>
                        <textarea name="anexo_I" rows="10" class="form-control" id="anexo_I">
Em face dos serviços prestados o(a) Contratante/Responsável pagará a Contratada a quantia total de R$ 26.000,00 (vinte e seis mil reais),
 sendo a 1ª parcela à vista de R$ 6.500,00 (seis mil e quinhentos reais) mais 03 (três) parcelas mensais e consecutivas de R$ 6.500,00 (seis mil e quinhentos reais) 
na sede da contratada (em moeda corrente, cheques, cartão de débito, crédito ou mediante emissão de boleto bancário ou depósito bancário).

Parágrafo único. Ficam mantidas todas as diretrizes do contrato de prestação de serviços anexo a este instrumento, especialmente as descritas nos itens IV. Das Obrigações dos Contratantes e V. Dos Valores Devidos e do Modo de Pagamento.
                        </textarea>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <a href="lista_pacientes2.menu.php" class="btn btn-secondary">Voltar</a>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-file-pdf me-2"></i>Gerar Contrato em PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>