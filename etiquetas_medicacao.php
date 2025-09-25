<?php
session_start();
require_once 'conexao_db.php';
require_once 'includes/header.php';

try {
    // Busca apenas pacientes com status 'Ativo' (supondo que status_id = 1 seja Ativo)
    $stmt = $pdo->query("SELECT id, nome_paciente, cod_interno FROM pacientes WHERE status_id = 1 ORDER BY nome_paciente ASC");
    $pacientes_ativos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar pacientes: " . $e->getMessage());
}
?>

<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="h5 mb-0"><i class="fas fa-tags me-2"></i>Gerador de Etiquetas para Medicação</h4>
        </div>
        <div class="card-body">
            <form action="gerar_etiquetas_pdf.php" method="post" target="_blank">
                <p class="text-muted">Selecione os pacientes para os quais deseja gerar as etiquetas de medicação. As etiquetas serão geradas no formato 3x10 para folhas A4.</p>
                
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark sticky-top">
                            <tr>
                                <th style="width: 50px;" class="text-center">
                                    <input class="form-check-input" type="checkbox" id="selecionar-todos">
                                </th>
                                <th>Nome do Paciente</th>
                                <th>Cód. Interno</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pacientes_ativos as $paciente): ?>
                                <tr>
                                    <td class="text-center">
                                        <input class="form-check-input" type="checkbox" name="paciente_ids[]" value="<?= $paciente['id'] ?>">
                                    </td>
                                    <td><?= htmlspecialchars($paciente['nome_paciente']) ?></td>
                                    <td><?= htmlspecialchars($paciente['cod_interno']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-file-pdf me-2"></i>Gerar Etiquetas Selecionadas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Pequeno script para o checkbox "Selecionar Todos" funcionar
document.getElementById('selecionar-todos').addEventListener('change', function(e) {
    const isChecked = e.target.checked;
    document.querySelectorAll('input[name="paciente_ids[]"]').forEach(checkbox => {
        checkbox.checked = isChecked;
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
