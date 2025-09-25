<?php
// update_paciente.php
session_start();
require_once 'conexao_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    
    $id = $_POST['id'];
	$agora =  date("Y/m/d H:i:s");

    // --- LÓGICA DE UPLOAD DA FOTO ---
    $foto_nome = $_POST['foto_antiga']; // Começa com o valor da foto antiga

    // Verifica se um novo arquivo foi enviado e não teve erros
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $foto_tmp_name = $_FILES['foto']['tmp_name'];
        $foto_ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $novo_foto_nome = uniqid() . '.' . $foto_ext; // Gera novo nome único
        $foto_path = $upload_dir . $novo_foto_nome;

        if (move_uploaded_file($foto_tmp_name, $foto_path)) {
            // Se o upload deu certo, remove a foto antiga (se existir)
            if (!empty($foto_nome) && file_exists($upload_dir . $foto_nome)) {
                unlink($upload_dir . $foto_nome);
            }
            $foto_nome = $novo_foto_nome; // Atualiza o nome da foto para o novo arquivo
        } else {
            $_SESSION['error'] = "Erro ao fazer upload da nova foto.";
            header('Location: alterar_paciente.php?id=' . $id);
            exit();
        }
    }

    try {
        // A query UPDATE com todos os campos. A ordem aqui é importante!
        $sql = "UPDATE pacientes SET 
                    unidade_id=?, prontuario=?, caixa=?, nome_paciente=?, regime_internacao=?, qtd_dias=?, 
                    carater_internacao=?, escolaridade=?, cpf_paciente=?, rg_paciente=?, data_internacao=?, 
                    hora_internacao=?, data_nascimento=?, nome_pai=?, nome_mae=?, nacionalidade=?, 
                    naturalidade=?, uf_pac=?,cep_responsavel=?,endereco_responsavel=?,numero=?,complemento=?,
					estado_civil_id=?, filhos_paciente=?, qtd_filhos=?, nome_do_conjugue=?, endereco_conjugue=?, bairro_conjugue=?, municipio_conjugue=?, 
                    uf_conjugue=?, cep_conjugue=?, nome_familiar_responsavel=?, cpf_familiar_responsavel=?, 
                    rg_familiar_responsavel=?, tel_familiar_responsavel=?, endereco_responsavel=?, 
                    bairro_responsavel=?, cidade_responsavel=?, cep_responsavel=?, uf_responsavel=?, 
                    email_responsavel=?, parentesco=?, estado_civil_res=?, hd_cid=?, 
                    indicacao_clinica=?, medico_responsavel=?, plano_saude=?, numero_carteirinha=?, 
                    data_validade_carteirinha=?, numero_cartao_nacional_saude=?, observacao_clinica=?, data_atualizacao=?, foto=?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        
        // Array com os valores. A ordem deve ser EXATAMENTE a mesma da query.
        $params = [
            $_POST['unidade_id'] ?? null,
            $_POST['prontuario'] ?? null,
            $_POST['caixa'] ?? null,
			strtoupper($_POST['nome_paciente']),
            $_POST['regime_internacao'] ?? null,
            empty($_POST['qtd_dias']) ? null : $_POST['qtd_dias'],
            $_POST['carater_internacao'] ?? null,
            $_POST['escolaridade'] ?? null,
            str_replace(['.', '-'], '', $_POST['cpf_paciente'] ?? ''),
            $_POST['rg_paciente'] ?? null,
            $_POST['data_internacao'] ?? null,
            $_POST['hora_internacao'] ?? null,
            empty($_POST['data_nascimento']) ? null : $_POST['data_nascimento'],
            strtoupper($_POST['nome_pai']) ?? null,
            strtoupper($_POST['nome_mae']) ?? null,
            $_POST['nacionalidade'] ?? null,
            $_POST['naturalidade'] ?? null,
            $_POST['uf_pac'] ?? null,
            $_POST['cep_responsavel'] ?? null,
            $_POST['endereco_responsavel'] ?? null,
			$_POST['numero'] ?? null,
			$_POST['complemento'] ?? null,
            $_POST['estado_civil_id'] ?? null,
            $_POST['filhos_paciente'] ?? null,
            empty($_POST['qtd_filhos']) ? null : $_POST['qtd_filhos'],
            strtoupper($_POST['nome_do_conjugue']) ?? null,
            $_POST['endereco_conjugue'] ?? null,
            $_POST['bairro_conjugue'] ?? null,
            $_POST['municipio_conjugue'] ?? null,
            $_POST['uf_conjugue'] ?? null,
            str_replace('-', '', $_POST['cep_conjugue'] ?? ''),
            $_POST['nome_familiar_responsavel'] ?? null,
            str_replace(['.', '-'], '', $_POST['cpf_familiar_responsavel'] ?? ''),
            $_POST['rg_familiar_responsavel'] ?? null,
            str_replace(['(', ')', '-', '.'], '', $_POST['tel_familiar_responsavel'] ?? ''),
            $_POST['endereco_responsavel'] ?? null,
			$_POST['numero'] ?? null,
			$_POST['complemento'] ?? null,
            $_POST['bairro_responsavel'] ?? null,
            $_POST['cidade_responsavel'] ?? null,
            str_replace('-', '', $_POST['cep_responsavel'] ?? ''),
            $_POST['uf_responsavel'] ?? null,
            $_POST['email_responsavel'] ?? null,
            $_POST['parentesco'] ?? null,
            $_POST['estado_civil_res'] ?? null,
            $_POST['hd_cid'] ?? null,
            $_POST['indicacao_clinica'] ?? null,
            $_POST['medico_responsavel'] ?? null,
            $_POST['plano_saude'] ?? null,
            $_POST['numero_carteirinha'] ?? null,
            empty($_POST['data_validade_carteirinha']) ? null : $_POST['data_validade_carteirinha'],
            $_POST['numero_cartao_nacional_saude'] ?? null,
            $_POST['observacao_clinica'] ?? null,
			$agora,
			$foto_nome,
            $id // O último parâmetro é o ID para a cláusula WHERE
        ];

        $stmt->execute($params);

        $_SESSION['msg'] = "Paciente alterado com sucesso!";
        header('Location: altera_pacientes.php?id=' . $id);
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Erro ao alterar paciente: " . $e->getMessage();
        header('Location: altera_pacientes.php?id=' . $id);
        exit();
    }
} else {
    $_SESSION['error'] = "Acesso inválido.";
    header('Location: lista_pacientes2.menu.php');
    exit();
}
?>