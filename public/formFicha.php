<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha de Usuario</title>
    
</head>
<body>
    
    <h1>Ficha de usuario</h1>

    <form action="ficha.php" method="post" onsubmit="return validar()">
        <input type="text" name="username" placeholder="Nome do Usuario"><br><br>
        <input type="password" name="password" placeholder="Senha"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
    <script src="js/validacao.js"></script>
</body>
</html>