<?php
// alterar_paciente.php
session_start();
require_once 'conexao_db.php';
require_once 'includes/header.php';
require_once 'includes/options.php'; // Inclui os arrays de opções

function is_selected($valor_da_opcao, $valor_do_banco)
{
    return ($valor_da_opcao ?? '') == ($valor_do_banco ?? '') ? 'selected' : '';
}

$versao_pagina = "3.0 - Layout Unificado + Funções";

// --- LÓGICA PARA BUSCAR O PACIENTE ---
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    $_SESSION['error'] = "ID do paciente inválido.";
    header('Location: lista_pacientes2.menu.php');
    exit();
}
$id = (int)$_GET['id'];
try {
    $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt->execute([$id]);
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$paciente) {
        $_SESSION['error'] = "Paciente não encontrado.";
        header('Location: lista_pacientes2.menu.php');
        exit();
    }
} catch (PDOException $e) {
    die("Erro ao buscar dados do paciente: " . $e->getMessage());
}
?>

<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h2 class="h4 mb-0 text-center">Alterar Cadastro do Paciente</h2>
        </div>
        <div class="card-body p-4">
            <?php
            // Exibe mensagens de sucesso ou erro da sessão de forma segura e dispensável
            if (isset($_SESSION['msg'])) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                echo '  <strong>Sucesso!</strong> ' . htmlspecialchars($_SESSION['msg']);
                echo '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>';
                echo '</div>';
                unset($_SESSION['msg']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                echo '  <strong>Erro:</strong> ' . htmlspecialchars($_SESSION['error']);
                echo '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>';
                echo '</div>';
                unset($_SESSION['error']);
            }
            ?>

            <form id="formAlteracao" action="update_paciente.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                <input type="hidden" name="id" value="<?= htmlspecialchars($paciente['id']) ?>">
                <input type="hidden" name="foto_antiga" value="<?= htmlspecialchars($paciente['foto'] ?? '') ?>">

                <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation"><button class="nav-link active" id="paciente-tab" data-bs-toggle="tab" data-bs-target="#dados-paciente" type="button" role="tab">Dados do Paciente</button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="familiar-tab" data-bs-toggle="tab" data-bs-target="#dados-familiar" type="button" role="tab">Familiar/Responsável</button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="financeiro-tab" data-bs-toggle="tab" data-bs-target="#dados-financeiro" type="button" role="tab">Financeiro/Convênio</button></li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="dados-paciente" role="tabpanel">
                        <div class="row g-3 mb-3">
                            <div class="col-md-3"><label for="unidade_id" class="form-label-destacado">Unidade</label><select name="unidade_id" id="unidade_id" class="form-select"><?php foreach ($unidades_options as $opt_id => $nome) echo "<option value='{$opt_id}' " . is_selected($opt_id, $paciente['unidade_id']) . ">" . htmlspecialchars($nome) . "</option>"; ?></select></div>
                            <div class="col-md-3"><label for="prontuario" class="form-label-destacado">Prontuário</label><input name="prontuario" type="text" id="prontuario" class="form-control" value="<?= htmlspecialchars($paciente['prontuario'] ?? '') ?>"></div>
                            <div class="col-md-3"><label for="caixa" class="form-label-destacado">Caixa</label><input name="caixa" type="text" id="caixa" class="form-control" value="<?= htmlspecialchars($paciente['caixa'] ?? '') ?>"></div>
                            <div class="col-md-3"><label class="form-label-destacado">Cód. Interno</label>
                                <p class="form-control-plaintext"><strong><?= htmlspecialchars($paciente['cod_interno']) ?></strong></p>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-12"><label for="nome_paciente" class="form-label-destacado">Nome Completo</label><input name="nome_paciente" type="text" id="nome_paciente" class="form-control" value="<?= htmlspecialchars($paciente['nome_paciente'] ?? '') ?>" required>
                                <div class="invalid-feedback">O nome é obrigatório.</div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="nome_mae" class="form-label-destacado">Nome da Mãe</label><input name="nome_mae" type="text" id="nome_mae" class="form-control" value="<?= htmlspecialchars($paciente['nome_mae'] ?? '') ?>"></div>
                            <div class="col-md-6"><label for="nome_pai" class="form-label-destacado">Nome do Pai</label><input name="nome_pai" type="text" id="nome_pai" class="form-control" value="<?= htmlspecialchars($paciente['nome_pai'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="data_internacao" class="form-label-destacado">Data de Internação</label><input type="date" name="data_internacao" id="data_internacao" class="form-control" value="<?= htmlspecialchars($paciente['data_internacao'] ?? '') ?>" required>
                                <div class="invalid-feedback">A data é obrigatória.</div>
                            </div>
                            <div class="col-md-6"><label for="hora_internacao" class="form-label-destacado">Hora</label><input type="time" name="hora_internacao" id="hora_internacao" class="form-control" value="<?= htmlspecialchars($paciente['hora_internacao'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4"><label for="regime_internacao" class="form-label-destacado">Regime</label><select name="regime_internacao" id="regime_internacao" class="form-select">
                                    <option value="Hospitalar" <?= is_selected('Hospitalar', $paciente['regime_internacao']) ?>>Hospitalar</option>
                                    <option value="Hospital-Dia" <?= is_selected('Hospital-Dia', $paciente['regime_internacao']) ?>>Hospital-Dia</option>
                                </select></div>
                            <div class="col-md-4"><label for="carater_internacao" class="form-label-destacado">Caráter</label><select name="carater_internacao" id="carater_internacao" class="form-select">
                                    <option value="Urgencia/Emergencia Psiquiatrica" <?= is_selected('Urgencia/Emergencia Psiquiatrica', $paciente['carater_internacao']) ?>>Urgência/Emergência</option>
                                    <option value="Eletiva Psiquiatrica" <?= is_selected('Eletiva Psiquiatrica', $paciente['carater_internacao']) ?>>Eletiva</option>
                                </select></div>
                            <div class="col-md-4"><label for="qtd_dias" class="form-label-destacado">Qtd. Dias</label><input name="qtd_dias" type="number" id="qtd_dias" class="form-control" value="<?= htmlspecialchars($paciente['qtd_dias'] ?? '') ?>"></div>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3">Dados Pessoais</h5>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="data_nascimento" class="form-label-destacado">Data de Nascimento</label><input type="date" name="data_nascimento" id="data_nascimento" class="form-control" value="<?= htmlspecialchars($paciente['data_nascimento'] ?? '') ?>"></div>
                            <div class="col-md-6"><label for="escolaridade" class="form-label-destacado">Escolaridade</label><select name="escolaridade" id="escolaridade" class="form-select"><?php foreach ($escolaridade_options as $valor => $nome) echo "<option value='{$valor}' " . is_selected($valor, $paciente['escolaridade']) . ">" . htmlspecialchars($nome) . "</option>"; ?></select></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="cpf_paciente" class="form-label-destacado">CPF</label><input type="text" name="cpf_paciente" id="cpf_paciente" class="form-control" placeholder="000.000.000-00"  value="<?= htmlspecialchars($paciente['cpf_paciente'] ?? '') ?>">
                                <div id="cpf-status" class="form-text"></div>
                            </div>
                            <div class="col-md-6"><label for="rg_paciente" class="form-label-destacado">RG</label><input type="text" name="rg_paciente" id="rg_paciente" class="form-control" value="<?= htmlspecialchars($paciente['rg_paciente'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4"><label for="nacionalidade_pac" class="form-label-destacado">Nacionalidade</label><input name="nacionalidade" type="text" id="nacionalidade" class="form-control" value="<?= htmlspecialchars($paciente['nacionalidade'] ?? '') ?>"></div>
                            <div class="col-md-4"><label for="naturalidade_pac" class="form-label-destacado">Naturalidade</label><input name="naturalidade" type="text" id="naturalidade" class="form-control" value="<?= htmlspecialchars($paciente['naturalidade'] ?? '') ?>"></div>
                            <div class="col-md-4"><label for="uf_pac" class="form-label-destacado">UF</label><input name="uf_pac" type="text" id="uf_pac" class="form-control" value="<?= htmlspecialchars($paciente['uf_pac'] ?? '') ?>"></div>
                        </div>

                        <hr class="my-3">
                        <h6 class="mb-3">Endereço para Correspondência</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-3"><label for="cep" class="form-label-destacado">CEP</label><input type="text" name="cep_paciente" id="cep" class="form-control" value="<?= htmlspecialchars($paciente['cep_paciente'] ?? '') ?>">
                                <div id="cep-feedback" class="form-text"></div>
                            </div>
                            <div class="col-md-5"><label for="logradouro" class="form-label-destacado">Endereço (Rua, Av.)</label><input type="text" name="endereco_paciente" id="logradouro" class="form-control" value="<?= htmlspecialchars($paciente['endereco_paciente'] ?? '') ?>"></div>
                            <div class="col-md-2"><label for="numero" class="form-label-destacado">Numero</label><input type="text" name="numero" id="numero" class="form-control" value="<?= htmlspecialchars($paciente['numero'] ?? '') ?>"></div>
                            <div class="col-md-2"><label for="complemento" class="form-label-destacado">Complemento</label><input type="text" name="complemento" id="complemento" class="form-control" placeholder="ex: Casa,APTO"  value="<?= htmlspecialchars($paciente['complemento'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-5"><label for="bairro" class="form-label-destacado">Bairro</label><input type="text" name="bairro_paciente" id="bairro" class="form-control" value="<?= htmlspecialchars($paciente['bairro_paciente'] ?? '') ?>"></div>
                            <div class="col-md-5"><label for="cidade" class="form-label-destacado">Cidade</label><input type="text" name="cidade_paciente" id="cidade" class="form-control" value="<?= htmlspecialchars($paciente['cidade_paciente'] ?? '') ?>"></div>
                            <div class="col-md-2"><label for="uf" class="form-label-destacado">Estado (UF)</label><input type="text" name="uf_paciente" id="uf" class="form-control" value="<?= htmlspecialchars($paciente['uf_paciente'] ?? '') ?>"></div>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3">Informações Familiares</h5>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4"><label for="estado_civil_id" class="form-label-destacado">Estado Civil</label><select name="estado_civil_id" id="estado_civil_id" class="form-select"><?php foreach ($estados_civis_options as $opt_id => $nome) echo "<option value='{$opt_id}' " . is_selected($opt_id, $paciente['estado_civil_id']) . ">" . htmlspecialchars($nome) . "</option>"; ?></select></div>
                            <div class="col-md-4"><label for="filhos_paciente" class="form-label-destacado">Possui Filhos?</label><select name="filhos_paciente" id="filhos_paciente" class="form-select">
                                    <option value="NÃO" <?= is_selected('NÃO', $paciente['filhos_paciente']) ?>>Não</option>
                                    <option value="SIM" <?= is_selected('SIM', $paciente['filhos_paciente']) ?>>Sim</option>
                                </select></div>
                            <div class="col-md-4"><label for="qtd_filhos" class="form-label-destacado">Quantos?</label><input type="number" name="qtd_filhos" id="qtd_filhos" class="form-control" value="<?= htmlspecialchars($paciente['qtd_filhos'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-12"><label for="nome_do_conjugue" class="form-label-destacado">Nome do Cônjuge</label><input name="nome_do_conjugue" type="text" id="nome_do_conjugue" class="form-control" value="<?= htmlspecialchars($paciente['nome_do_conjugue'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-3"><label for="cep_conjugue" class="form-label-destacado">CEP Cônjuge</label><input type="text" name="cep_conjugue" id="cep_conjugue" class="form-control" value="<?= htmlspecialchars($paciente['cep_conjugue'] ?? '') ?>"></div>
                            <div class="col-md-9"><label for="endereco_conjugue" class="form-label-destacado">Endereço Cônjuge</label><input name="endereco_conjugue" type="text" id="endereco_conjugue" class="form-control" value="<?= htmlspecialchars($paciente['endereco_conjugue'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4"><label for="bairro_conjugue" class="form-label-destacado">Bairro</label><input type="text" name="bairro_conjugue" id="bairro_conjugue" class="form-control" value="<?= htmlspecialchars($paciente['bairro_conjugue'] ?? '') ?>"></div>
                            <div class="col-md-4"><label for="municipio_conjugue" class="form-label-destacado">Município</label><input type="text" name="municipio_conjugue" id="municipio_conjugue" class="form-control" value="<?= htmlspecialchars($paciente['municipio_conjugue'] ?? '') ?>"></div>
                            <div class="col-md-4"><label for="uf_conjugue" class="form-label-destacado">UF</label><input type="text" name="uf_conjugue" id="uf_conjugue" class="form-control" value="<?= htmlspecialchars($paciente['uf_conjugue'] ?? '') ?>"></div>
                        </div>
                        <hr class="my-4">
                        <h5 class="mb-3">Informações Clínicas</h5>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="hd_cid" class="form-label-destacado">HD CID-Diagnóstico</label><input type="text" name="hd_cid" id="hd_cid" class="form-control" value="<?= htmlspecialchars($paciente['hd_cid'] ?? '') ?>"></div>
                            <div class="col-md-6"><label for="medico_responsavel" class="form-label-destacado">Médico Responsável</label><input name="medico_responsavel" type="text" id="medico_responsavel" class="form-control" value="<?= htmlspecialchars($paciente['medico_responsavel'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-12"><label for="indicacao_clinica" class="form-label-destacado">Indicação Clínica</label><textarea name="indicacao_clinica" id="indicacao_clinica" class="form-control" rows="4"><?= htmlspecialchars($paciente['indicacao_clinica'] ?? '') ?></textarea></div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="dados-familiar" role="tabpanel">
                        <div class="row g-3 mb-3">
                            <div class="col-md-8"><label for="nome_familiar_responsavel" class="form-label-destacado">Nome do Familiar/Responsável</label><input name="nome_familiar_responsavel" type="text" id="nome_familiar_responsavel" class="form-control" value="<?= htmlspecialchars($paciente['nome_familiar_responsavel'] ?? '') ?>" required>
                                <div class="invalid-feedback">O nome é obrigatório.</div>
                            </div>
                            <div class="col-md-4"><label for="parentesco" class="form-label-destacado">Parentesco</label><input name="parentesco" type="text" id="parentesco" class="form-control" value="<?= htmlspecialchars($paciente['parentesco'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="cpf_familiar_responsavel" class="form-label-destacado">CPF do Responsável</label><input type="text" name="cpf_familiar_responsavel" id="cpf_familiar_responsavel" class="form-control"  placeholder="000.000.000-00" value="<?= htmlspecialchars($paciente['cpf_familiar_responsavel'] ?? '') ?>"></div>
                            <div class="col-md-6"><label for="rg_familiar_responsavel" class="form-label-destacado">RG do Responsável</label><input type="text" name="rg_familiar_responsavel" id="rg_familiar_responsavel" class="form-control" value="<?= htmlspecialchars($paciente['rg_familiar_responsavel'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="tel_familiar_responsavel" class="form-label-destacado">Telefone</label><input type="text" name="tel_familiar_responsavel" id="tel_familiar_responsavel" class="form-control" value="<?= htmlspecialchars($paciente['tel_familiar_responsavel'] ?? '') ?>" required>
                                <div class="invalid-feedback">O telefone é obrigatório.</div>
                            </div>
                            <div class="col-md-6"><label for="email_familiar_responsavel" class="form-label-destacado">E-mail</label><input name="email_familiar_responsavel" type="email" id="email_familiar_responsavel" class="form-control" value="<?= htmlspecialchars($paciente['email_familiar_responsavel'] ?? '') ?>">
                                <div class="invalid-feedback">E-mail inválido.</div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="estado_civil_res" class="form-label-destacado">Estado Civil do Responsável</label><select name="estado_civil_res" id="estado_civil_res" class="form-select"><?php foreach ($estados_civis_options as $opt_id => $nome) echo "<option value='{$opt_id}' " . is_selected($opt_id, $paciente['estado_civil_res']) . ">" . htmlspecialchars($nome) . "</option>"; ?></select></div>
                        </div>
                         <div class="row g-3 mb-3">
                            <div class="col-md-3"><label for="cep_familiar_responsavel" class="form-label-destacado">CEP</label><input name="cep_familiar_responsavel" type="text" id="cep_familiar_responsavel" class="form-control" placeholder="00000-000" value="<?= htmlspecialchars($paciente['cep_familiar_responsavel'] ?? '') ?>"></div>
                            <div class="col-9"><label for="endereco_familiar_responsavel" class="form-label-destacado">Endereço do Responsável</label><input name="endereco_familiar_responsavel" type="text" id="endereco_familiar_responsavel" class="form-control" value="<?= htmlspecialchars($paciente['endereco_familiar_responsavel'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4"><label for="bairro_contato" class="form-label-destacado">Bairro</label><input type="text" name="bairro_contato" id="bairro_contato" class="form-control" value="<?= htmlspecialchars($paciente['bairro_contato'] ?? '') ?>"></div>
                            <div class="col-md-4"><label for="municipio_contato" class="form-label-destacado">Cidade</label><input type="text" name="municipio_contato" id="municipio_contato" class="form-control" value="<?= htmlspecialchars($paciente['municipio_contato'] ?? '') ?>"></div>
                            <div class="col-md-2"><label for="uf_familiar" class="form-label-destacado">UF</label><input name="uf_familiar" type="text" id="uf_familiar" class="form-control" value="<?= htmlspecialchars($paciente['uf_familiar'] ?? '') ?>"></div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="dados-financeiro" role="tabpanel">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="plano_saude" class="form-label-destacado">Plano de Saúde</label><select name="plano_saude" id="plano_saude" class="form-select"><?php foreach ($plano_de_saude_options as $valor => $nome) echo "<option value='{$valor}' " . is_selected($valor, $paciente['plano_saude']) . ">" . htmlspecialchars($nome) . "</option>"; ?></select></div>
                            <div class="col-md-6"><label for="numero_carteirinha" class="form-label-destacado">Número da Carteirinha</label><input name="numero_carteirinha" type="text" id="numero_carteirinha" class="form-control" value="<?= htmlspecialchars($paciente['numero_carteirinha'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><label for="data_validade_carteirinha" class="form-label-destacado">Validade Carteirinha</label><input type="date" name="data_validade_carteirinha" id="data_validade_carteirinha" class="form-control" value="<?= htmlspecialchars($paciente['data_validade_carteirinha'] ?? '') ?>"></div>
                            <div class="col-md-6"><label for="numero_cartao_nacional_saude" class="form-label-destacado">Cartão Nacional de Saúde</label><input name="numero_cartao_nacional_saude" type="text" id="numero_cartao_nacional_saude" class="form-control" value="<?= htmlspecialchars($paciente['numero_cartao_nacional_saude'] ?? '') ?>"></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-12"><label for="observacao_clinica" class="form-label-destacado">Observações Gerais</label><textarea name="observacao_clinica" id="observacao_clinica" class="form-control" rows="4"><?= htmlspecialchars($paciente['observacao_clinica'] ?? '') ?></textarea></div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-12"><label for="foto" class="form-label-destacado">Alterar Foto do Paciente</label><input type="file" name="foto" id="foto" accept="image/*" class="form-control"><?php if (!empty($paciente['foto']) && file_exists('uploads/' . $paciente['foto'])): ?><div class="mt-2">
                                        <p class="mb-1">Foto Atual:</p><img src="uploads/<?= htmlspecialchars($paciente['foto']) ?>" alt="Foto Atual" class="img-thumbnail" width="150">
                                    </div><?php endif; ?></div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" name="gravar" class="btn btn-warning me-2">Salvar Alterações</button>
                    <a href="lista_pacientes2.menu.php" class="btn btn-secondary">Cancelar e Voltar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- LÓGICA DE VALIDAÇÃO DO BOOTSTRAP ---
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });

        // --- LÓGICA DAS MÁSCARAS ---
        const applyMask = (element, maskFunction) => {
            if (element) {
                element.addEventListener('input', event => {
                    event.target.value = maskFunction(event.target.value);
                });
            }
        };
        const cpfMask = value => value.replace(/\D/g, '').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        const cepMask = value => value.replace(/\D/g, '').replace(/^(\d{5})(\d)/, '$1-$2');
        const phoneMask = value => {
            let v = value.replace(/\D/g, '');
            v = v.replace(/^(\d{2})(\d)/g, '($1) $2');
            v = v.replace(/(\d)(\d{4})$/, '$1-$2');
            return v;
        };

        applyMask(document.querySelector('#cpf_paciente'), cpfMask);
        applyMask(document.querySelector('#cpf_familiar_responsavel'), cpfMask);
        applyMask(document.querySelector('#cep'), cepMask);
        applyMask(document.querySelector('#cep_conjugue'), cepMask);
        applyMask(document.querySelector('#cep_familiar_responsavel'), cepMask);
        applyMask(document.querySelector('#tel_familiar_responsavel'), phoneMask);

        // --- LÓGICA DE BUSCA POR CEP (ViaCEP) ---
        const cepInput = document.getElementById('cep');
        if (cepInput) {
            cepInput.addEventListener('blur', function() {
                const cep = this.value.replace(/\D/g, '');
                if (cep.length === 8) {
                    const logradouroInput = document.getElementById('logradouro');
                    const bairroInput = document.getElementById('bairro');
                    const cidadeInput = document.getElementById('cidade');
                    const ufInput = document.getElementById('uf');
                    const cepFeedback = document.getElementById('cep-feedback');
                    cepFeedback.textContent = 'Buscando endereço...';

                    fetch(`https://viacep.com.br/ws/${cep}/json/`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.erro) {
                                cepFeedback.textContent = 'CEP não encontrado.';
                            } else {
                                cepFeedback.textContent = '';
                                logradouroInput.value = data.logradouro;
                                bairroInput.value = data.bairro;
                                cidadeInput.value = data.localidade;
                                ufInput.value = data.uf;
                            }
                        })
                        .catch(error => {
                            cepFeedback.textContent = 'Erro ao buscar CEP.';
                        });
                } else {
                    document.getElementById('cep-feedback').textContent = '';
                }
            });
        }

        // ==========================================================
        // INÍCIO DA VALIDAÇÃO DE CPF MATEMÁTICA (LOCAL)
        // ==========================================================

        /**
         * Função que valida o CPF matematicamente (dígitos verificadores).
         * Retorna true se válido, false se inválido.
         */
        function validaCPF(cpf) {
            cpf = cpf.replace(/[^\d]+/g, '');
            if (cpf === '' || cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;

            let soma = 0;
            let resto;

            for (let i = 1; i <= 9; i++) soma += parseInt(cpf.substring(i - 1, i)) * (11 - i);
            resto = (soma * 10) % 11;
            if (resto === 10 || resto === 11) resto = 0;
            if (resto !== parseInt(cpf.substring(9, 10))) return false;

            soma = 0;
            for (let i = 1; i <= 10; i++) soma += parseInt(cpf.substring(i - 1, i)) * (12 - i);
            resto = (soma * 10) % 11;
            if (resto === 10 || resto === 11) resto = 0;
            if (resto !== parseInt(cpf.substring(10, 11))) return false;

            return true;
        }

        const cpfInput = document.getElementById('cpf_paciente');
        if (cpfInput) {
            const cpfStatus = document.getElementById('cpf-status');
            cpfInput.addEventListener('blur', function() {
                const cpfLimpo = this.value.replace(/\D/g, '');

                if (cpfLimpo.length === 0) {
                    cpfStatus.textContent = ''; // Limpa se o campo estiver vazio
                    return;
                }

                // Apenas a validação matemática é chamada
                if (validaCPF(cpfLimpo)) {
                    cpfStatus.textContent = 'CPF matematicamente válido.';
                    cpfStatus.className = 'form-text text-success';
                } else {
                    cpfStatus.textContent = 'CPF inválido. Verifique a digitação.';
                    cpfStatus.className = 'form-text text-danger';
                }
            });
        }
    });
</script>

<div class="container text-center mt-4">
    <small class="text-muted">Versão: <?= htmlspecialchars($versao_pagina); ?> | Última Atualização: <?= date("d/m/Y H:i", filemtime(__FILE__)); ?></small>
</div>

<?php
require_once 'includes/footer.php';
?>