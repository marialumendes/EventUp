<?php require_once "funct.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de login</title>
</head>
<body>
    <form action="" method="post">
        <fieldset>
            <legend>Painel de Login</legend>
            <input type="email" name="email" placeholder="Informe seu email" required>
            <input type="password" name="senha" placeholder="Informe sua senha" required>
            <input type="submit" name="acessar" value="Acessar">
        </fieldset>
    </form>
    
    <?<php
        if (isset($_POST['acessar'])){
            login($connect);
        }
    
    ?>
</body>
</html>