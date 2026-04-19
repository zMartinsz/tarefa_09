<?php
session_start();

require_once 'classes/Usuario.php';
require_once 'classes/Empresario.php';
require_once 'classes/Autenticador.php';

// Inicializa autenticador na sessão
if (!isset($_SESSION['auth'])) {
    $auth = new Autenticador();

    $emp = new Empresario(1, "Martins", "martins@email.com", "123456", "CyberTech");

    $auth->cadastrarUsuario($emp);

    $_SESSION['auth'] = serialize($auth);
} else {
    $auth = unserialize($_SESSION['auth']);
}

// Dados do formulário
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

// Executa login
$resultado = $auth->login($email, $senha);

// Atualiza sessão
$_SESSION['auth'] = serialize($auth);

// Se login OK → dashboard
if ($auth->getUsuarioLogado()) {
    header("Location: dashboard.php");
    exit;
}

// Senão → volta com mensagem
$_SESSION['mensagem'] = $resultado;
header("Location: login.php");
exit;