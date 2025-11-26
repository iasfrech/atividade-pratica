<?php
session_start();

if (!$_SESSION['logado']) {
    header("Location: public/formLogin.php");
    exit;
}

require "../app/functions.php";

$dataFile = "../app/data.json";
$itens = loadJson($dataFile);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Usuario</title>
</head>
<body>
    <a href="../index.php">Início</a><br>
    <a href="formCadastro.php">Cadastrar Usuario</a>

    <h1>Listagem de Usuario Cadastrados</h1>

    <table border="1">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Senha</th>
            </tr>
        </thead>

        <tbody>
        <?php
            foreach($itens as $item):
               ?>
                <tr>
                    <td><?= $item['nome'] ?></td>
                    <td><?= $item['descricao'] ?></td>
                </tr>   
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>