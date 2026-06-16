<!-- Operadores Aritméticos -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/_css/estilo.css">
    <title>Teste de PHP</title>
</head>
<body>
    <div>
    <?php

    $numero1 = 10;
    $numero2 = 20;
    $soma = $numero1 + $numero2;

    echo "A soma de $numero1 e $numero2 é igual a $soma <br>";
    echo "A soma dos dois números é: ". $numero1 + $numero2."<br>";    // Concatenacão usando .
    echo "A multiplicação entre os dois números é: ". $numero1 * $numero2."<br>";
    echo "A divisao entre os dois números é: ". $numero2 / $numero1."<br>";
    echo "O módulo dos dois números é: ". $numero2 % $numero1;

    ?>
    </div>
</body>
</html>


















