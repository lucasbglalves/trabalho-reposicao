<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body class="container">

    <h1>Formulário</h1>

    <form method="POST" action="recebe-form.php">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome:</label>
            <input type="text" class="form-control" id="nome" name="nome" required>
        </div>

        <div class="mb-3">
            <label for="semestre" class="form-label">Semestre:</label>
            <input type="number" class="form-control" id="semestre" name="semestre" min="1" max="6" required>
        </div>

        <div class="mb-3">
            <label for="numero" class="form-label">Número de 0 a 10:</label>
            <input type="number" class="form-control" id="numero" name="numero" min="0" max="10" required>
        </div>

        <a href="index.php" class="btn btn-info">VOLTAR</a>
        <button type="reset" class="btn btn-warning">LIMPAR</button>
        <button type="submit" class="btn btn-success">ENVIAR PARA O PHP</button>

    </form>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

</body>

</html>
