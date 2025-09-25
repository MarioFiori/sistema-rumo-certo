<?php
$senha_original = 'supervisor'; // COLOQUE SUA SENHA AQUI
$hash = password_hash($senha_original, PASSWORD_BCRYPT);
echo $hash;
?>