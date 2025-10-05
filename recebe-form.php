<?php
// $_POST guarda os dados quando enviados por POST
// $_SERVER guarda dados do servidor e da requisição
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nome = $_POST["nome"];

    $semestre = $_POST["semestre"];

    $faltando = 6 - $_POST["semestre"];

    $numero = $_POST["numero"];

    $x1 = $_POST["numero"] * 1;

    $x2 = $_POST["numero"] * 2;

    $x3 = $_POST["numero"] * 3;

    $x4 = $_POST["numero"] * 4;

    $x5 = $_POST["numero"] * 5;

    $x6 = $_POST["numero"] * 6;

    $x7 = $_POST["numero"] * 7;

    $x8 = $_POST["numero"] * 8;

    $x9 = $_POST["numero"] * 9;

    $x10 = $_POST["numero"] * 10;
} else {
     echo "<p style='color: red;'>Não veio nada por POST!</p>";
}
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="card">

        <h1>Resultado do Formulário</h1>

        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title">Olá <br><?= $nome ?></h5>
                <p class="card-text"><b>Você está no semestre: </b> <?= $semestre ?></p>
                <p class="card-text"><b>Faltam: </b> <?= $faltando ?></p>
                <p class="card-text"><b>Número escolhido: </b> <?= $numero ?></p>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Número</th>
                    <th scope="col"></th>
                    <th scope="col">Multiplicador</th>
                    <th scope="col">Tabuada</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">1</th>
                    <td><?= $x1 ?></td>
                </tr>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">2</th>
                    <td><?= $x2 ?></td>
                </tr>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">3</th>
                    <td><?= $x3 ?></td>
                </tr>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">4</th>
                    <td><?= $x4 ?></td>
                </tr>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">5</th>
                    <td><?= $x5 ?></td>
                </tr>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">6</th>
                    <td><?= $x6 ?></td>
                </tr>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">7</th>
                    <td><?= $x7 ?></td>
                </tr>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">8</th>
                    <td><?= $x8 ?></td>
                </tr>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">9</th>
                    <td><?= $x9 ?></td>
                </tr>
                <tr>
                    <td><?= $numero ?></td>
                    <td>x</td>
                    <th scope="row">10</th>
                    <td><?= $x10 ?></td>
                </tr>

            </tbody>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>