<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salário mínimo</title>
    <style>
        <?php
        require "style.css";
        ?>
    </style>
</head>
<body>
    <?php
    include "header.php";
    ?>
    <form method="POST">
        <label>Salário: </label>
        <input type="number" name="salario" id="salario" placeholder="Digite seu salário">
        <button type="submit" class="btn">Calcular</button>
    </form>
    <div id="resp">
    <?php
        if(isset($_POST["salario"])){
            $salario=$_POST["salario"];
            $salariomin=1621;
            $quantmin=floor($salario/$salariomin);
            $sobra=$salario%$salariomin;

        echo "O seu salário é: <strong>$salario</strong> <br> Ele é igual a <strong>$quantmin</strong> salários minímos <br> E sobra um total de: <strong>$sobra</strong>";
        }
    ?>
    </div>

    
</body>
</html>