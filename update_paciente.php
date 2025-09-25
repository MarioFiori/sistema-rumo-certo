<?php

//update_paciente.php
session_start();
require_once 'conexao_db.php';
require_once 'includes/funcoes.php'; 

// 1. VERIFICAÇÃO INICIAL E DE SEGURANÇA
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Acesso inválido.";
    header('Location: lista_pacientes2.menu.php');
    exit();
}

// Coleta o ID do paciente (crítico para o UPDATE)
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    $_SESSION['error'] = "ID do paciente inválido para atualização.";
    header('Location: lista_pacientes2.menu.php');
    exit();
}

// 2. LÓGICA DE UPLOAD DA NOVA FOTO (se enviada)
$caminho_foto_db = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $foto_antiga = $_POST['foto_antiga'] ?? null;
    $upload_dir = 'uploads/';

    // Deleta a foto antiga se uma nova foi enviada e a antiga existia
    if ($foto_antiga && file_exists($upload_dir . $foto_antiga)) {
        unlink($upload_dir . $foto_antiga);
    }

    $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $unique_filename = "paciente_" . $id . "_" . time() . "." . $file_extension;
    $target_file = $upload_dir . $unique_filename;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
        $caminho_foto_db = $unique_filename; // Nome do novo arquivo para o banco
    } else {
        $_SESSION['error'] = "Ocorreu um erro ao salvar a nova foto.";
        header("Location: altera_pacientes.php?id=" . $id);
        exit();
    }
}

// 3. COLETA E LIMPEZA DOS DADOS DO FORMULÁRIO
try {
    // --- Aba: Dados do Paciente ---
    $unidade_id = $_POST['unidade_id'] ?? null;
    $prontuario = trim($_POST['prontuario'] ?? '');
    $caixa = trim($_POST['caixa'] ?? '');
    $nome_paciente = formatarNomeProprio(trim($_POST['nome_paciente'] ?? ''));
    $nome_mae = formatarNomeProprio(trim($_POST['nome_mae'] ?? ''));
    $nome_pai = formatarNomeProprio(trim($_POST['nome_pai'] ?? ''));
    $data_internacao = $_POST['data_internacao'] ?? null;
    $hora_internacao = $_POST['hora_internacao'] ?? null;
    $regime_internacao = $_POST['regime_internacao'] ?? null;
    $carater_internacao = $_POST['carater_internacao'] ?? null;
    $qtd_dias = empty($_POST['qtd_dias']) ? null : (int)$_POST['qtd_dias'];
    $data_nascimento = empty($_POST['data_nascimento']) ? null  : $_POST['data_nascimento'];
    $escolaridade = $_POST['escolaridade'] ?? null;
	$cpf_paciente = str_replace(['.', '-'], '', $_POST['cpf_paciente'] ?? ''); // Remove máscara
    $rg_paciente = trim($_POST['rg_paciente'] ?? '');
    $nacionalidade = trim($_POST['nacionalidade'] ?? ''); // Corrigido
    $naturalidade = trim($_POST['naturalidade'] ?? ''); // Corrigido
    $uf_pac = trim($_POST['uf_pac'] ?? '');
    $estado_civil_id = $_POST['estado_civil_id'] ?? null;
    $filhos_paciente = $_POST['filhos_paciente'] ?? null;
    $qtd_filhos = empty($_POST['qtd_filhos']) ? null : (int)$_POST['qtd_filhos'];
    $nome_do_conjugue = formatarNomeProprio(trim($_POST['nome_do_conjugue'] ?? ''));
    $cep_conjugue = trim($_POST['cep_conjugue'] ?? '');
    $endereco_conjugue = trim($_POST['endereco_conjugue'] ?? '');
    $bairro_conjugue = trim($_POST['bairro_conjugue'] ?? '');
    $municipio_conjugue = trim($_POST['municipio_conjugue'] ?? '');
    $uf_conjugue = trim($_POST['uf_conjugue'] ?? '');

    // --- Aba: Familiar/Responsável ---
    $nome_familiar_responsavel = formatarNomeProprio(trim($_POST['nome_familiar_responsavel'] ?? ''));
    $parentesco = trim($_POST['parentesco'] ?? '');
    $cpf_familiar_responsavel = trim($_POST['cpf_familiar_responsavel'] ?? '');
    $rg_familiar_responsavel = trim($_POST['rg_familiar_responsavel'] ?? '');
    $tel_familiar_responsavel = trim($_POST['tel_familiar_responsavel'] ?? '');
    $email_responsavel = trim($_POST['email_responsavel'] ?? '');
    $cep_responsavel = trim($_POST['cep_responsavel'] ?? '');
    $endereco_responsavel = formatarNomeProprio(trim($_POST['endereco_responsavel'] ?? ''));
    $numero_responsavel = empty($_POST['numero']) ? null : (int)$_POST['numero']; // Adicionado
    $complemento_responsavel = trim($_POST['complemento'] ?? ''); // Adicionado
    $bairro_responsavel = trim($_POST['bairro_responsavel'] ?? ''); // Corrigido
    $cidade_responsavel = trim($_POST['cidade_responsavel'] ?? ''); // Corrigido
    $uf_responsavel = trim($_POST['uf_responsavel'] ?? '');
    $estado_civil_res = $_POST['estado_civil_res'] ?? null;
    $hd_cid = trim($_POST['hd_cid'] ?? '');
    $medico_responsavel = trim($_POST['medico_responsavel'] ?? '');
    $indicacao_clinica = trim($_POST['indicacao_clinica'] ?? '');

    // --- Aba: Financeiro/Convênio ---
    $plano_saude = $_POST['plano_saude'] ?? null;
    $numero_carteirinha = trim($_POST['numero_carteirinha'] ?? '');
    $data_validade_carteirinha = empty($_POST['data_validade_carteirinha']) ? null : $_POST['data_validade_carteirinha'];
    $numero_cartao_nacional_saude = trim($_POST['numero_cartao_nacional_saude'] ?? '');
    $observacao_clinica = trim($_POST['observacao_clinica'] ?? '');
    $data_atualizacao = date("Y-m-d H:i:s");

    // 4. PREPARAÇÃO DA QUERY SQL
    // A query é construída dinamicamente para atualizar a foto apenas se uma nova for enviada
    $sql = "UPDATE pacientes SET 
                unidade_id = ?, prontuario = ?, caixa = ?, nome_paciente = ?, nome_mae = ?, nome_pai = ?, 
                data_internacao = ?, hora_internacao = ?, regime_internacao = ?, carater_internacao = ?, 
                qtd_dias = ?, data_nascimento = ?, escolaridade = ?, cpf_paciente = ?, rg_paciente = ?, 
                nacionalidade = ?, naturalidade = ?, uf_pac = ?, estado_civil_id = ?, filhos_paciente = ?, 
                qtd_filhos = ?, nome_do_conjugue = ?, cep_conjugue = ?, endereco_conjugue = ?, bairro_conjugue = ?, 
                municipio_conjugue = ?, uf_conjugue = ?, nome_familiar_responsavel = ?, parentesco = ?, 
                cpf_familiar_responsavel = ?, rg_familiar_responsavel = ?, tel_familiar_responsavel = ?, 
                email_responsavel = ?, cep_responsavel = ?, endereco_responsavel = ?, numero = ?, complemento = ?, 
                bairro_responsavel = ?, cidade_responsavel = ?, uf_responsavel = ?, estado_civil_res = ?, hd_cid = ?, 
                medico_responsavel = ?, indicacao_clinica = ?, plano_saude = ?, numero_carteirinha = ?, 
                data_validade_carteirinha = ?, numero_cartao_nacional_saude = ?, observacao_clinica = ?,
                " . ($caminho_foto_db ? "foto = ?, " : "") . "
                data_atualizacao = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    // 5. MONTAGEM DO ARRAY DE PARÂMETROS
    $params = [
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
        $nacionalidade,
        $naturalidade,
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
        $numero_responsavel,
        $complemento_responsavel,
        $bairro_responsavel,
        $cidade_responsavel,
        $uf_responsavel,
        $estado_civil_res,
        $hd_cid,
        $medico_responsavel,
        $indicacao_clinica,
        $plano_saude,
        $numero_carteirinha,
        $data_validade_carteirinha,
        $numero_cartao_nacional_saude,
        $observacao_clinica
    ];

    if ($caminho_foto_db) {
        $params[] = $caminho_foto_db; // Adiciona a nova foto ao array de parâmetros, se ela existir
    }
    $params[] = $data_atualizacao;
    $params[] = $id; // Adiciona o ID para a cláusula WHERE

    // 6. EXECUÇÃO
    $stmt->execute($params);

    // 7. FEEDBACK E REDIRECIONAMENTO
    $_SESSION['msg'] = "Cadastro do paciente atualizado com sucesso!";
    header("Location: altera_pacientes.php?id=" . $id);
    exit();
} catch (PDOException $e) {
    error_log("Erro ao atualizar paciente: " . $e->getMessage());
    $_SESSION['error'] = "Ocorreu um erro ao atualizar o cadastro. Detalhes: " . $e->getMessage();
    header("Location: altera_pacientes.php?id=" . $id);
    exit();
}
