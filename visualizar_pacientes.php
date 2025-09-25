<?php
// visualizar_pacientes.php
session_start();
require_once 'conexao_db.php';
// O seu header.php já tem o DOCTYPE, head, e o menu.
require_once 'includes/header.php';

// --- Lógica para buscar o paciente (sem alterações) ---
$paciente = null;
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
        $stmt->execute([$id]);
        $paciente = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$paciente) {
            $_SESSION['error'] = "Paciente não encontrado.";
            header('Location: lista_pacientes.php');
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Erro ao buscar dados do paciente: " . $e->getMessage();
        header('Location: lista_pacientes.php');
        exit();
    }
} else {
    $_SESSION['error'] = "ID do paciente não fornecido.";
    header('Location: lista_pacientes.php');
    exit();
}

// --- Função Auxiliar (sem alterações) ---
function renderDetailRow($label, $value, $label_cols = 4, $value_cols = 8) {
    $display_value = (!empty($value) || $value === '0') ? htmlspecialchars($value) : '<span class="text-muted">N/A</span>';
    echo "
    <div class='row mb-2'>
        <div class='col-md-{$label_cols}'><strong>{$label}:</strong></div>
        <div class='col-md-{$value_cols}'>{$display_value}</div>
    </div>";
}

// --- Mapeamentos (sem alterações) ---
$unidades = [1 => 'Unidade Masculina', 2 => 'Unidade Feminina', 3 => 'Unidade 3'];
$estados_civis = [1 => 'Casado', 2 => 'Viúvo', 3 => 'Solteiro'];
?>

<div class="container mt-4 mb-4">
    <?php if ($paciente): ?>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Detalhes do Paciente</h4>
                <span class="badge badge-light">Cód. Interno: <?php echo htmlspecialchars($paciente->cod_interno); ?></span>
            </div>
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-md-3 text-center">
                        <?php if ($paciente->foto && file_exists('uploads/' . $paciente->foto)): ?>
                            <img src="uploads/<?php echo htmlspecialchars($paciente->foto); ?>" alt="Foto de <?php echo htmlspecialchars($paciente->nome_paciente); ?>" class="img-fluid rounded shadow-sm" style="max-height: 200px;">
                        <?php else: ?>
                            <img src="https://placehold.co/200x200?text=Sem+Foto" alt="Sem Foto" class="img-fluid rounded">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-9">
                        <h2 class="mb-3"><?php echo htmlspecialchars($paciente->nome_paciente); ?></h2>
                        <?php renderDetailRow('Prontuário', $paciente->prontuario, 3, 9); ?>
                        <?php renderDetailRow('Data de Nascimento', date('d/m/Y', strtotime($paciente->data_nascimento)), 3, 9); ?>
                        <?php renderDetailRow('CPF', $paciente->cpf_paciente, 3, 9); ?>
                        <?php renderDetailRow('RG', $paciente->rg_paciente, 3, 9); ?>
                    </div>
                </div>

					<ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="internacao-tab" data-bs-toggle="tab" data-bs-target="#internacao" type="button" role="tab">Internação</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="pessoal-tab" data-bs-toggle="tab" data-bs-target="#pessoal" type="button" role="tab">Dados Pessoais</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="contato-tab" data-bs-toggle="tab" data-bs-target="#contato" type="button" role="tab">Contato/Responsável</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="financeiro-tab" data-bs-toggle="tab" data-bs-target="#financeiro" type="button" role="tab">Financeiro/Convênio</button>
						</li>
					</ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="internacao" role="tabpanel">
                         <h5 class="mb-3">Informações da Internação</h5>
                        <?php renderDetailRow('Unidade', $unidades[$paciente->unidade_id] ?? null); ?>
                        <?php renderDetailRow('Data da Internação', date('d/m/Y', strtotime($paciente->data_internacao)) . ' às ' . $paciente->hora_internacao); ?>
                        <?php renderDetailRow('Caráter', $paciente->carater_internacao); ?>
                        <?php renderDetailRow('Regime', $paciente->regime_internacao); ?>
                        <?php renderDetailRow('Dias Previstos', $paciente->qtd_dias); ?>
                        <?php renderDetailRow('Caixa', $paciente->caixa); ?>
                        <?php renderDetailRow('Médico Responsável', $paciente->medico_responsavel); ?>
                        <?php renderDetailRow('HD/CID', $paciente->hd_cid); ?>
                        <?php renderDetailRow('Indicação Clínica', nl2br(htmlspecialchars($paciente->indicacao_clinica ?? ''))); ?>
                    </div>
                    <div class="tab-pane fade" id="pessoal" role="tabpanel">
                        <h5 class="mb-3">Dados Pessoais e Familiares</h5>
                        <?php renderDetailRow('Endereço', $paciente->endereco_paciente); ?>
                        <?php renderDetailRow('CEP', $paciente->cep_paciente); ?>
                        <?php renderDetailRow('Estado Civil', $estados_civis[$paciente->estado_civil_id] ?? null); ?>
                        <?php renderDetailRow('Possui Filhos?', $paciente->filhos_paciente); ?>
                        <?php if ($paciente->filhos_paciente == 'Sim'): ?>
                            <?php renderDetailRow('Qtd. Filhos', $paciente->qtd_filhos); ?>
                        <?php endif; ?>
                        
                        <?php if (!empty($paciente->nome_do_conjugue)): ?>
                            <hr>
                            <h6 class="mt-3">Dados do Cônjuge</h6>
                            <?php renderDetailRow('Nome', $paciente->nome_do_conjugue); ?>
                            <?php renderDetailRow('Endereço', $paciente->endereco_conjugue); ?>
                            <?php renderDetailRow('Bairro', $paciente->bairro_conjugue); ?>
                            <?php renderDetailRow('CEP', $paciente->cep_conjugue); ?>
                        <?php endif; ?>
                    </div>
                    <div class="tab-pane fade" id="contato" role="tabpanel">
                        <h5 class="mb-3">Familiar ou Responsável</h5>
                        <?php renderDetailRow('Nome', $paciente->nome_familiar_responsavel); ?>
                        <?php renderDetailRow('CPF', $paciente->cpf_familiar_responsavel); ?>
                        <?php renderDetailRow('RG', $paciente->rg_familiar_responsavel); ?>
                        <?php renderDetailRow('Telefone', $paciente->tel_familiar_responsavel); ?>
                        <?php renderDetailRow('E-mail', $paciente->email_responsavel); ?>
                        <?php renderDetailRow('Endereço', $paciente->endereco_responsavel); ?> 
                        <?php renderDetailRow('Bairro', $paciente->bairro_responsavel); ?>
                        <?php renderDetailRow('CEP', $paciente->cep_responsavel); ?>
                    </div>
                    <div class="tab-pane fade" id="financeiro" role="tabpanel">
                        <h5 class="mb-3">Dados Financeiros e de Convênio</h5>
                        <?php renderDetailRow('Plano de Saúde', $paciente->plano_saude); ?>
                        <?php renderDetailRow('Nº Carteirinha', $paciente->numero_carteirinha); ?>
                        <?php renderDetailRow('Validade', $paciente->data_validade_carteirinha ? date('d/m/Y', strtotime($paciente->data_validade_carteirinha)) : null); ?>
                        <?php renderDetailRow('Cartão Nac. Saúde', $paciente->numero_cartao_nacional_saude); ?>
                        <hr>
                        <?php renderDetailRow('Observações Gerais',(htmlspecialchars($paciente->observacao_clinica ?? ''))); ?>
                    </div>
                </div>
            </div>
            <div class="card-footer text-center bg-light">
                <a href="lista_pacientes2.menu.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
				<?php 
// Primeiro, criamos um array com os cargos permitidos
$cargos_permitidos = ['admin'];

// Depois, verificamos se o cargo do usuário está na lista
if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], $cargos_permitidos)): 
?>
                   <a href="altera_pacientes.php?id=<?php echo $paciente->id; ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
<?php endif; ?>
                <a href="gerar_pdf_paciente.php?id=<?php echo $paciente->id; ?>" class="btn btn-info" target="_blank">
                    <i class="fas fa-file-pdf"></i> Gerar PDF
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger text-center" role="alert">
            <p>Paciente não encontrado ou erro ao carregar os dados.</p>
            <a href="lista_pacientes2.menu.php" class="btn btn-secondary">Voltar para a Lista</a>
        </div>
    <?php endif; ?>
</div>

<?php
// Inclui o rodapé da página com os scripts necessários.
require_once 'includes/footer.php';
?>