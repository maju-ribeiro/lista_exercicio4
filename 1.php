<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 1</title>
</head>
<body>
    
    <main class="container mt-5">
        <h1 "display-3 text-center">
            POO - Livro
        </h1>


        <?php
            require_once "Livro.php";

            $l1 = new Livro();
            $l1->titulo = "Crepúsculo";
            $l1->autor = "Stephenie Meyer";
            $l1->numeroPaginas = 355;
            $l1->preco = 60.00;

            echo "<p> {$l1->titulo} de  {$l1->autor} {$l1->numeroPaginas} páginas | R$ {$l1->preco} </p>";

            echo "<h1>" . $l1->imprimir() . "</h1>";
        ?>

    </main>

</body>
</html>