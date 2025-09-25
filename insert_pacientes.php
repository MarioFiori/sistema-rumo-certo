<?php
// insert_pacientes.php
session_start();
require_once 'conexao_db.php'; // Inclui o arquivo de conexão
require_once 'includes/funcoes.php'; 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gravar'])) {
    try {
        // Gerar cod_interno único
        // Embora o banco de dados garanta a unicidade, gerar no PHP antes da inserção
        // evita exceções desnecessárias no DB em caso de colisão (raro, mas possível).
        do {
            $cod_interno = uniqid('HRC', false); // Gera um ID único com prefixo
            $stmt_check_cod = $pdo->prepare("SELECT COUNT(*) FROM pacientes WHERE cod_interno = ?");
            $stmt_check_cod->execute([$cod_interno]);
            $exists = $stmt_check_cod->fetchColumn();
        } while ($exists > 0);

        // Upload da foto (opcional, pode ser mais robusto com validações)
        $foto_nome = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/'; // Crie esta pasta na raiz do seu projeto
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $foto_tmp_name = $_FILES['foto']['tmp_name'];
            $foto_ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto_nome = uniqid() . '.' . $foto_ext; // Nome único para a foto
            $foto_path = $upload_dir . $foto_nome;

            if (!move_uploaded_file($foto_tmp_name, $foto_path)) {
                $_SESSION['error'] = "Erro ao fazer upload da foto.";
                header('Location: cadastro_paciente.php');
                exit();
            }
        }

        // Preparar a consulta SQL para inserção
        $sql = "INSERT INTO pacientes (
                    cod_interno, unidade_id, prontuario, caixa, nome_paciente,
                    regime_internacao, qtd_dias, carater_internacao,escolaridade, cpf_paciente, rg_paciente,
                    data_internacao, hora_internacao, data_nascimento,nome_pai,nome_mae, nacionalidade,naturalidade,uf_pac,
                    estado_civil_id, filhos_paciente, qtd_filhos, nome_do_conjugue, endereco_conjugue,
                    bairro_conjugue,municipio_conjugue,uf_conjugue, cep_conjugue, nome_familiar_responsavel, cpf_familiar_responsavel, rg_familiar_responsavel,
                    tel_familiar_responsavel, endereco_responsavel,numero,complemento, bairro_responsavel,cidade_responsavel, cep_responsavel,uf_responsavel, email_responsavel,
                    parentesco, estado_civil_res, hd_cid, indicacao_clinica, medico_responsavel, plano_saude, numero_carteirinha,
                    data_validade_carteirinha, numero_cartao_nacional_saude, observacao_clinica, foto
                ) VALUES (
                  ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )";

        $stmt = $pdo->prepare($sql);

        // Preencher os parâmetros com os dados do POST
        $stmt->execute([
            $cod_interno,
            $_POST['unidade_id'] ?? null,
            $_POST['prontuario'] ?? null,
            $_POST['caixa'] ?? null,
			formatarNomeProprio($_POST['nome_paciente']),// Campo required no HTML, não deve ser nulo
            $_POST['regime_internacao'] ?? null,
            empty($_POST['qtd_dias']) ? null : $_POST['qtd_dias'],
            $_POST['carater_internacao'] ?? null,
			$_POST['escolaridade'] ?? null,
            str_replace(['.', '-'], '', $_POST['cpf_paciente'] ?? ''), // Remove máscara
            $_POST['rg_paciente'] ?? null,
			$_POST['data_internacao'] ?? null,// Campo required no HTML, não deve ser nulo
            $_POST['hora_internacao'] ?? null,
            empty($_POST['data_nascimento']) ? null : $_POST['data_nascimento'],
			formatarNomeProprio($_POST['nome_pai']) ?? null,
			formatarNomeProprio($_POST['nome_mae']) ?? null,
            $_POST['nacionalidade'] ?? null,
			$_POST['naturalidade'] ?? null,
			$_POST['uf_pac'] ?? null,
            $_POST['estado_civil_id'] ?? null,
            $_POST['filhos_paciente'] ?? null,
			empty($_POST['qtd_filhos']) ? null : $_POST['qtd_filhos'],
			formatarNomeProprio($_POST['nome_do_conjugue']) ?? null,
            $_POST['endereco_conjugue'] ?? null,
            $_POST['bairro_conjugue'] ?? null,
			$_POST['municipio_conjugue'] ?? null,
			$_POST['uf_conjugue'] ?? null,			
            str_replace('-', '', $_POST['cep_conjugue'] ?? ''), // Remove máscara
            formatarNomeProprio($_POST['nome_familiar_responsavel']) ?? null,
            str_replace(['.', '-'], '', $_POST['cpf_familiar_responsavel'] ?? ''), // Remove máscara
            $_POST['rg_familiar_responsavel'] ?? null,
            str_replace(['(', ')', '-', '.'], '', $_POST['tel_familiar_responsavel'] ?? ''), // Remove máscara
            formatarNomeProprio($_POST['endereco_responsavel']) ?? null,
            empty ( $_POST['numero']) ? null : $_POST['numero'],
            $_POST['complemento'] ?? null,
            $_POST['bairro_responsavel'] ?? null,
			$_POST['cidade_responsavel'] ?? null,
            str_replace('-', '', $_POST['cep_responsavel'] ?? ''), // Remove máscara
			$_POST['uf_responsavel'] ?? null,
            $_POST['email_responsavel'] ?? null,
			$_POST['parentesco'] ?? null,
			$_POST['estado_civil_res'] ?? null,
            $_POST['hd_cid'] ?? null,
            $_POST['indicacao_clinica'] ?? null,
            $_POST['medico_responsavel'] ?? null,
            $_POST['plano_saude'] ?? null,
            $_POST['numero_carteirinha'] ?? null,
            empty($_POST['data_validade_carteirinha']) ? null :  $_POST['data_validade_carteirinha'] ?? null,
            $_POST['numero_cartao_nacional_saude'] ?? null,
            $_POST['observacao_clinica'] ?? null,
            $foto_nome // Nome do arquivo da foto
        ]);

        $_SESSION['msg'] = "Paciente cadastrado com sucesso! Código Interno: " . $cod_interno;
        header('Location: lista_pacientes2.menu.php');
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Erro ao cadastrar paciente: " . $e->getMessage();
        // Em ambiente de desenvolvimento, você pode adicionar o erro completo para depuração:
        // $_SESSION['error'] .= " SQL: " . $e->getMessage();
        header('Location: cadastro_paciente.php');
        exit();
    } catch (Exception $e) {
        // Captura outros erros, como de upload
        $_SESSION['error'] = "Erro inesperado: " . $e->getMessage();
        header('Location: cadastro_paciente.php');
        exit();
    }
} else {
    $_SESSION['error'] = "Acesso inválido.";
    header('Location: cadastro_paciente.php');
    exit();
}
?>