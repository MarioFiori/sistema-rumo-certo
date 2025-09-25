<?php
// gerar_recibo.php
session_start();
require_once 'includes/header.php';
?>

<div class="container my-4" style="max-width: 800px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h4 mb-0 text-center">Emitir Novo Recibo</h2>
        </div>
        <div class="card-body p-4">
            
            <?php /* Bloco de mensagens de sessão */ ?>

            <form action="processa_recibo.php" method="post" class="needs-validation" novalidate target="_blank">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="destinatario_nome" class="form-label">Recebi de (Nome Completo):</label>
                        <input type="text" name="destinatario_nome" id="destinatario_nome" class="form-control" required>
                        <div class="invalid-feedback">O nome do destinatário é obrigatório.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="destinatario_cpf" class="form-label">CPF do Destinatário:</label>
                        <input type="text" name="destinatario_cpf" id="destinatario_cpf" class="form-control" placeholder="000.000.000-00">
                        <div id="cpf-status" class="form-text"></div>
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label for="valor" class="form-label">Valor (R$):</label>
                        <input type="number" name="valor" id="valor" class="form-control" step="0.01" placeholder="Ex: 150.50" required>
                         <div class="invalid-feedback">O valor é obrigatório.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Forma de Pagamento:</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="forma_pagamento" id="pag_dinheiro" value="Dinheiro" checked>
                            <label class="form-check-label" for="pag_dinheiro">Dinheiro</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="forma_pagamento" id="pag_pix" value="PIX">
                            <label class="form-check-label" for="pag_pix">PIX</label>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <label for="referente_a" class="form-label">Referente a:</label>
                    <textarea name="referente_a" id="referente_a" class="form-control" rows="3" required></textarea>
                    <div class="invalid-feedback">A descrição da referência é obrigatória.</div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-file-pdf me-2"></i>Gerar Recibo em PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- LÓGICA DE VALIDAÇÃO GERAL DO BOOTSTRAP ---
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

        // --- LÓGICA DAS MÁSCARAS (com CEP) ---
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


        // Aplicando as máscaras
        applyMask(document.querySelector('#destinatario_cpf'), cpfMask);

        // --- LÓGICA DE BUSCA POR CEP (ViaCEP) ---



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

        const cpfInput = document.getElementById('destinatario_cpf');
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

<?php require_once 'includes/footer.php'; ?>

