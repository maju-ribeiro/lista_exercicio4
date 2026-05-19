<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 2</title>
</head>
<body>
    
    <main class="container mt-5">
        <h1 "display-3 text-center">
            POO - Classe Aluno
        </h1>
        <br>
    <?php  
    
    require_once "Aluno.php"; // conecta esse codigo com a classe
    
            $l1 = new Aluno();
            $l1->nome = "Ana";
            $l1->matricula = "0001";
            $l1->nota1 = 7.5;
            $l1->nota2 = 4.5;

            $l2 = new Aluno();
            $l2->nome = "Fernando";
            $l2->matricula = "0002";
            $l2->nota1 = 9.0;
            $l2->nota2 = 2.5;

            echo "<h2>" . "Aluno: {$l1->nome} | Média: " . $l1->calcularMedia() . "</h2>";
            echo "<h2>" . "Aluno: {$l2->nome} | Média: " . $l2->calcularMedia() . "</h2>";
    ?>

</body>
</html>