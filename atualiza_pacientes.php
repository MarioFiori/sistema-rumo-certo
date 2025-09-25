<?php
// atualiza_pacientes.php
session_start();
require_once 'conexao_db.php'; // Inclui o arquivo de conexão

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar'])) {
    $id = $_POST['id'] ?? null;

    if (!$id) {
        $_SESSION['error'] = "ID do paciente não fornecido para atualização.";
        header('Location: lista_pacientes.php');
        exit();
    }

    try {
        $foto_nome = $_POST['foto_existente'] ?? null; // Mantém a foto existente por padrão

        // Processar nova foto se uma for enviada
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/'; // Pasta para uploads
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            // Excluir foto antiga se existir e for diferente da nova
            if ($foto_nome && file_exists($upload_dir . $foto_nome)) {
                unlink($upload_dir . $foto_nome);
            }

            $foto_tmp_name = $_FILES['foto']['tmp_name'];
            $foto_ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto_nome = uniqid() . '.' . $foto_ext; // Nome único para a nova foto
            $foto_path = $upload_dir . $foto_nome;

            if (!move_uploaded_file($foto_tmp_name, $foto_path)) {
                $_SESSION['error'] = "Erro ao fazer upload da nova foto.";
                header('Location: altera_pacientes.php?id=' . $id);
                exit();
            }
        }

        // Preparar a consulta SQL para atualização
        // Importante: NÃO ATUALIZE o 'cod_interno' se ele for gerado automaticamente e for sua chave única.
        // Ele já está sendo passado como hidden input.
		$agora = date('Y/m/d H:i');
        $sql = "UPDATE pacientes SET
                    unidade_id = ?, prontuario = ?, caixa = ?, nome_paciente = ?,
                    regime_internacao = ?, qtd_dias = ?, carater_internacao = ?, cpf_paciente = ?, rg_paciente = ?,
                    data_internacao = ?, hora_internacao = ?, data_nascimento = ?, endereco_paciente = ?, cep_paciente = ?,
                    estado_civil_id = ?, filhos_paciente = ?, qtd_filhos = ?, nome_do_conjugue = ?, endereco_conjugue = ?,
                    bairro_conjugue = ?, cep_conjugue = ?, nome_familiar_responsavel = ?, cpf_familiar_responsavel = ?, rg_familiar_responsavel = ?,
                    tel_familiar_responsavel = ?, endereco_familiar_responsavel = ?, bairro_contato = ?, cep_familiar_responsavel = ?, email_familiar_responsavel = ?,
                    hd_cid = ?, indicacao_clinica = ?, medico_responsavel = ?, plano_saude = ?, numero_carteirinha = ?,
                    data_validade_carteirinha = ?, numero_cartao_nacional_saude = ?, observacao_clinica = ?,data_atualizacao = ?, foto = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        // Preencher os parâmetros com os dados do POST
        $stmt->execute([
            $_POST['unidade_id'] ?? null,
            $_POST['prontuario'] ?? null,
            $_POST['caixa'] ?? null,
            $_POST['nome_paciente'],
            $_POST['regime_internacao'] ?? null,
			empty($_POST['qtd_dias']) ? null : $_POST['qtd_dias'],
            $_POST['carater_internacao'] ?? null,
            str_replace(['.', '-'], '', $_POST['cpf_paciente'] ?? ''),
            $_POST['rg_paciente'] ?? null,
            $_POST['data_internacao'],
            $_POST['hora_internacao'] ?? null,
			empty($_POST['data_nascimento']) ? null : $_POST['data_nascimento'],
            $_POST['endereco_paciente'] ?? null,
            str_replace('-', '', $_POST['cep_paciente'] ?? ''),
            $_POST['estado_civil_id'] ?? null,
            $_POST['filhos_paciente'] ?? null,
			empty($_POST['qtd_filhos']) ? null : $_POST['qtd_filhos'],
            $_POST['nome_do_conjugue'] ?? null,
            $_POST['endereco_conjugue'] ?? null,
            $_POST['bairro_conjugue'] ?? null,
            str_replace('-', '', $_POST['cep_conjugue'] ?? ''),
            $_POST['nome_familiar_responsavel'] ?? null,
            str_replace(['.', '-'], '', $_POST['cpf_familiar_responsavel'] ?? ''),
            $_POST['rg_familiar_responsavel'] ?? null,
            str_replace(['(', ')', '-', '.'], '', $_POST['tel_familiar_responsavel'] ?? ''),
            $_POST['endereco_familiar_responsavel'] ?? null,
            $_POST['bairro_contato'] ?? null,
            str_replace('-', '', $_POST['cep_familiar_responsavel'] ?? ''),
            $_POST['email_familiar_responsavel'] ?? null,
            $_POST['hd_cid'] ?? null,
            $_POST['indicacao_clinica'] ?? null,
            $_POST['medico_responsavel'] ?? null,
            $_POST['plano_saude'] ?? null,
            $_POST['numero_carteirinha'] ?? null,
			empty($_POST['data_validade_carteirinha']) ? null :  $_POST['data_validade_carteirinha'] ?? null,
            $_POST['numero_cartao_nacional_saude'] ?? null,
            $_POST['observacao_clinica'] ?? null,
			$agora,
            $foto_nome, // Nome do arquivo da foto (nova ou existente)
            $id // ID do paciente para a cláusula WHERE
        ]);

        $_SESSION['msg'] = "Paciente atualizado com sucesso!";
         header('Location: altera_pacientes.php?id=' . $id);
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Erro ao atualizar paciente: " . $e->getMessage();
        header('Location: altera_pacientes.php?id=' . $id);
        exit();
    } catch (Exception $e) {
        $_SESSION['error'] = "Erro inesperado: " . $e->getMessage();
        header('Location: altera_pacientes.php?id=' . $id);
        exit();
    }
} else {
    $_SESSION['error'] = "Acesso inválido.";
    header('Location: lista_pacientes.php');
    exit();
}
?>