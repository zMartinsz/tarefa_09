<?php
session_start();

require_once 'classes/Usuario.php';
require_once 'classes/Empresario.php';
require_once 'classes/Autenticador.php';

if (!isset($_SESSION['auth'])) {
    echo "Nenhuma sessão encontrada.";
    exit;
}

$auth = unserialize($_SESSION['auth']);
$usuario = $auth->getUsuarioLogado();

if (!$usuario) {
    echo "Usuário não está logado.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Área Logada</title>
</head>
<body>

<h2>Bem-vindo!</h2>

<p><?php echo htmlspecialchars($usuario->exibirDados()); ?></p>

<a href="login.php">Voltar</a>

</body>
</html>