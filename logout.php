<?php
session_start();

// Destrói tudo
session_unset();
session_destroy();

// Redireciona
header("Location: login.php");
exit;