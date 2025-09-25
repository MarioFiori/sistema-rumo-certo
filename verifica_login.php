<?php
// verifica_login.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_error'] = 'Você precisa fazer login para acessar esta página.';
    header('Location: index.php');
    exit;
}

// Função antiga (opcional, mas bom ter)
function has_permission($required_role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $required_role;
}

// SUA NOVA FUNÇÃO DE NÍVEIS
function has_permission_level($required_role) {
    if (!isset($_SESSION['user_role'])) {
        return false;
    }
    $roles_hierarchy = [
        'user' => 1,
        'gerente' => 2,
        'admin' => 3
    ];
    $user_role = $_SESSION['user_role'];
    if (!isset($roles_hierarchy[$user_role]) || !isset($roles_hierarchy[$required_role])) {
        return false;
    }
    return $roles_hierarchy[$user_role] >= $roles_hierarchy[$required_role];
}
?>