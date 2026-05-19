<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 3</title>
</head>
<body>
    
    <main class="container mt-5">
        <h1 "display-3 text-center">
            POO - Classe Retângulo
        </h1>
        <br>
    <?php  
    
    require_once "Retangulo.php"; // conecta esse codigo com a classe
    
            $l1 = new Retangulo();
            $l1->largura = 3.0;
            $l1->altura = 5.0;

            $l2 = new Retangulo();
            $l2->largura = 8.5;
            $l2->altura = 5.5;

            echo "<h2>" . "Retângulo 1: {$l1->largura}cm X {$l1->altura}cm | Área: " . $l1->calcularArea() . " | Perímetro: " . $l1->calcularPerimetro() . "</h2>";

            echo "<h2>" . "Retângulo 2: {$l2->largura}cm X {$l2->altura}cm | Área: " . $l2->calcularArea() . " | Perímetro: " . $l2->calcularPerimetro() . "</h2>";
    ?>

</body>
</html>