<?php
session_start();

require_once 'classes/Usuario.php';
require_once 'classes/Empresario.php';
require_once 'classes/Autenticador.php';

// Verifica sessão
if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit;
}

$auth = unserialize($_SESSION['auth']);
$usuario = $auth->getUsuarioLogado();

// Se não estiver logado
if (!$usuario) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Dashboard</h2>

    <p><strong>Nome:</strong>
        <?php echo htmlspecialchars($usuario->getNome()); ?>
    </p>

    <p><strong>Email:</strong>
        <?php echo htmlspecialchars($usuario->getEmail()); ?>
    </p>

    <p><strong>Negócio:</strong>
        <?php echo htmlspecialchars($usuario->getNomeNegocio()); ?>
    </p>

    <br>

    <form action="logout.php" method="POST">
        <button type="submit">Logout</button>
    </form>
</div>

</body>
</html>