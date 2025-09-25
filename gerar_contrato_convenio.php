<?php
// gerar_contrato_convenio.php
session_start();
require_once 'conexao_db.php';
require_once 'includes/header.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Erro: ID do paciente inválido.");
}
$paciente_id = (int)$_GET['id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt->execute([$paciente_id]);
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$paciente) { die("Erro: Paciente não encontrado."); }
} catch (PDOException $e) {
    die("Erro de banco de dados: " . $e->getMessage());
}
?>

<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h4 mb-0 text-center">Gerar Contrato (Plano de Saúde)</h2>
        </div>
        <div class="card-body p-4">
            <div class="alert alert-info">
                <strong>Paciente:</strong> <?= htmlspecialchars($paciente['nome_paciente']); ?><br>
                <strong>Responsável:</strong> <?= htmlspecialchars($paciente['nome_familiar_responsavel']); ?>
            </div>

            <form action="processa_contrato_convenio.php" method="post" target="_blank">
                <input type="hidden" name="paciente_id" value="<?= $paciente_id; ?>">

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Acomodação</label>
                        <div class="form-check"><input class="form-check-input" type="radio" name="acomodacao" id="acomodacao_ap" value="Apartamento" checked><label class="form-check-label" for="acomodacao_ap">Apartamento</label></div>
                        <div class="form-check"><input class="form-check-input" type="radio" name="acomodacao" id="acomodacao_enf" value="Enfermaria"><label class="form-check-label" for="acomodacao_enf">Enfermaria</label></div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Tipo de Internação</label>
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="tipo_internacao" id="tipo_vol" value="Voluntária" checked><label class="form-check-label" for="tipo_vol">Voluntária</label></div>
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="tipo_internacao" id="tipo_invol" value="Involuntária"><label class="form-check-label" for="tipo_invol">Involuntária</label></div>
                        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="tipo_internacao" id="tipo_jud" value="Judicial"><label class="form-check-label" for="tipo_jud">Judicial</label></div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                     <div class="col-md-4">
                        <label class="form-label fw-bold">Vencimento da Lavanderia</label>
                        <select name="vencimento_lavanderia" class="form-select">
                            <option value="Dia 05">Dia 05</option>
                            <option value="Dia 20">Dia 20</option>
                            <option value="Dia 30">Dia 30</option>
                        </select>
                    </div>
                     <div class="col-md-4">
                        <label for="cidade_contrato" class="form-label fw-bold">Cidade do Contrato</label>
                        <input type="text" name="cidade_contrato" id="cidade_contrato" class="form-control" value="Cabreúva - SP" required>
                    </div>
                     <div class="col-md-4">
                        <label for="data_contrato" class="form-label fw-bold">Data do Contrato</label>
                        <input type="date" name="data_contrato" id="data_contrato" class="form-control" value="<?= date('Y-m-d'); ?>" required>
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

<?php require_once 'includes/footer.php'; ?>