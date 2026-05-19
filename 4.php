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
            POO - Classe Funcionario
        </h1>
        <br>
    <?php  
    
    require_once "Funcionario.php"; // conecta esse codigo com a classe
    
            $l1 = new Funcionario();
            $l1->nome = "Daniel Chaim";
            $l1->cargo = "Professor";
            $l1->salario = "100.000,000";

            echo "<h2>" . "Nome: {$l1->nome} | Cargo: {$l1->cargo} | Salário: R$ {$l1->salario}" . "</h2>";
    ?>

</body>
</html>