<?php

//insert_pacientes.php
session_start();
require_once 'conexao_db.php';

// 1. VERIFICAÇÃO INICIAL
// Garante que o script só seja acessado via método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Acesso inválido.";
    header('Location: lista_pacientes2.menu.php');
    exit();
}

// 2. LÓGICA DE UPLOAD DA FOTO (se enviada)
$caminho_foto_db = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    // Implemente aqui a sua função de upload robusta (handleFileUpload) que criamos antes
    // Por simplicidade, aqui está uma versão básica:
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $unique_filename = "paciente_" . time() . "_" . bin2hex(random_bytes(8)) . "." . $file_extension;
    $target_file = $upload_dir . $unique_filename;

    // Adicione validações de tipo e tamanho de arquivo aqui antes de mover
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
        $caminho_foto_db = $unique_filename; // Salva apenas o nome do arquivo no banco
    } else {
        $_SESSION['error'] = "Ocorreu um erro ao salvar a foto.";
        header('Location: cadastro_paciente.php');
        exit();
    }
}

// 3. COLETA E LIMPEZA DOS DADOS DO FORMULÁRIO
try {
    // O operador '?? null' define o valor como nulo se o campo não for enviado,
    // o que é ideal para colunas de banco de dados que permitem nulos.
    // Use trim() para campos de texto para remover espaços em branco.

    // --- Aba: Dados do Paciente ---
    $unidade_id = $_POST['unidade_id'] ?? null;
    $prontuario = trim($_POST['prontuario'] ?? '');
    $caixa = trim($_POST['caixa'] ?? '');
    $nome_paciente = trim($_POST['nome_paciente'] ?? '');
    $nome_mae = trim($_POST['nome_mae'] ?? '');
    $nome_pai = trim($_POST['nome_pai'] ?? '');
    $data_internacao = $_POST['data_internacao'] ?? null;
    $hora_internacao = $_POST['hora_internacao'] ?? null;
    $regime_internacao = $_POST['regime_internacao'] ?? null;
    $carater_internacao = $_POST['carater_internacao'] ?? null;
    $qtd_dias = empty($_POST['qtd_dias']) ? null : $_POST['qtd_dias'];
    $data_nascimento = empty ($_POST['data_nascimento']) ? null :  $_POST['data_nascimento'];
    $escolaridade = $_POST['escolaridade'] ?? null;
    $cpf_paciente = trim($_POST['cpf_paciente'] ?? '');
    $rg_paciente = trim($_POST['rg_paciente'] ?? '');
    $nacionalidade_pac = trim($_POST['nacionalidade_pac'] ?? '');
    $naturalidade_pac = trim($_POST['naturalidade_pac'] ?? '');
    $uf_pac = trim($_POST['uf_pac'] ?? '');
    $estado_civil_id = $_POST['estado_civil_id'] ?? null;
    $filhos_paciente = $_POST['filhos_paciente'] ?? null;
    $qtd_filhos = empty($_POST['qtd_filhos']) ? null : $_POST['qtd_filhos'];
    $nome_do_conjugue = trim($_POST['nome_do_conjugue'] ?? '');
    $cep_conjugue = trim($_POST['cep_conjugue'] ?? '');
    $endereco_conjugue = trim($_POST['endereco_conjugue'] ?? '');
    $bairro_conjugue = trim($_POST['bairro_conjugue'] ?? '');
    $municipio_conjugue = trim($_POST['municipio_conjugue'] ?? '');
    $uf_conjugue = trim($_POST['uf_conjugue'] ?? '');

    // --- Aba: Familiar/Responsável ---
    $nome_familiar_responsavel = trim($_POST['nome_familiar_responsavel'] ?? '');
    $parentesco = trim($_POST['parentesco'] ?? '');
    $cpf_familiar_responsavel = trim($_POST['cpf_familiar_responsavel'] ?? '');
    $rg_familiar_responsavel = trim($_POST['rg_familiar_responsavel'] ?? '');
    $tel_familiar_responsavel = trim($_POST['tel_familiar_responsavel'] ?? '');
    $email_responsavel = trim($_POST['email_responsavel'] ?? '');
    $cep_responsavel = trim($_POST['cep_responsavel'] ?? '');
    $endereco_responsavel = trim($_POST['endereco_responsavel'] ?? '');
    $bairro_responsavel = trim($_POST['bairro_responsavel'] ?? '');
    $cidade_responsavel = trim($_POST['cidade_responsavel'] ?? '');
    $uf_responsavel = trim($_POST['uf_responsavel'] ?? '');
    $hd_cid = trim($_POST['hd_cid'] ?? '');
    $medico_responsavel = trim($_POST['medico_responsavel'] ?? '');
    $indicacao_clinica = trim($_POST['indicacao_clinica'] ?? '');

    // --- Aba: Financeiro/Convênio ---
    $plano_saude = $_POST['plano_saude'] ?? null;
    $numero_carteirinha = trim($_POST['numero_carteirinha'] ?? '');
    $data_validade_carteirinha = empty ($_POST['data_validade_carteirinha']) ? null : $_POST['data_validade_carteirinha'];
    $numero_cartao_nacional_saude = trim($_POST['numero_cartao_nacional_saude'] ?? '');
    $observacao_clinica = trim($_POST['observacao_clinica'] ?? '');

    // 4. PREPARAÇÃO DA QUERY SQL
    // A lista de colunas deve corresponder EXATAMENTE à sua tabela no banco
    $sql = "INSERT INTO pacientes (
                unidade_id, prontuario, caixa, nome_paciente, nome_mae, nome_pai, data_internacao, hora_internacao,
                regime_internacao, carater_internacao, qtd_dias, data_nascimento, escolaridade, cpf_paciente,
                rg_paciente, nacionalidade_pac, naturalidade_pac, uf_pac, estado_civil_id, filhos_paciente,
                qtd_filhos, nome_do_conjugue, cep_conjugue, endereco_conjugue, bairro_conjugue, municipio_conjugue,
                uf_conjugue, nome_familiar_responsavel, parentesco, cpf_familiar_responsavel, rg_familiar_responsavel,
                tel_familiar_responsavel, email_responsavel, cep_responsavel, endereco_responsavel, bairro_responsavel,
                cidade_responsavel, uf_responsavel, hd_cid, medico_responsavel, indicacao_clinica,
                plano_saude, numero_carteirinha, data_validade_carteirinha, numero_cartao_nacional_saude,
                observacao_clinica, foto, data_cadastro, data_atualizacao
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW()
            )";

    $stmt = $pdo->prepare($sql);

    // 5. EXECUÇÃO SEGURA COM PREPARED STATEMENTS
    // A ordem das variáveis aqui deve ser a mesma dos '?' na query acima
    $stmt->execute([
        $unidade_id,
        $prontuario,
        $caixa,
        $nome_paciente,
        $nome_mae,
        $nome_pai,
        $data_internacao,
        $hora_internacao,
        $regime_internacao,
        $carater_internacao,
        $qtd_dias,
        $data_nascimento,
        $escolaridade,
        $cpf_paciente,
        $rg_paciente,
        $nacionalidade_pac,
        $naturalidade_pac,
        $uf_pac,
        $estado_civil_id,
        $filhos_paciente,
        $qtd_filhos,
        $nome_do_conjugue,
        $cep_conjugue,
        $endereco_conjugue,
        $bairro_conjugue,
        $municipio_conjugue,
        $uf_conjugue,
        $nome_familiar_responsavel,
        $parentesco,
        $cpf_familiar_responsavel,
        $rg_familiar_responsavel,
        $tel_familiar_responsavel,
        $email_responsavel,
        $cep_responsavel,
        $endereco_responsavel,
        $bairro_responsavel,
        $cidade_responsavel,
        $uf_responsavel,
        $hd_cid,
        $medico_responsavel,
        $indicacao_clinica,
        $plano_saude,
        $numero_carteirinha,
        $data_validade_carteirinha,
        $numero_cartao_nacional_saude,
        $observacao_clinica,
        $caminho_foto_db
    ]);

    // 6. FEEDBACK E REDIRECIONAMENTO
    $_SESSION['msg'] = "Paciente '" . htmlspecialchars($nome_paciente) . "' cadastrado com sucesso!";
    header('Location: lista_pacientes2.menu.php');
    exit();
} catch (PDOException $e) {
    error_log("Erro ao inserir paciente: " . $e->getMessage()); // Loga o erro real para o desenvolvedor
    $_SESSION['error'] = "Ocorreu um erro ao cadastrar o paciente. Por favor, tente novamente."; // Mensagem amigável para o usuário
    header('Location: cadastro_paciente.php');
    exit();
}
