<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrevista</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="content p-5">

        <a class="btn btn-primary mb-5" href="registros.php">Ver Registros</a>

        <form action="validation.php" method="post">
        <div class="mb-3">
            <label for="nome" name="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" name="nome" id="nome" aria-describedby="emailHelp">
        </div>

        <div class="mb-3">
            <label for="email" name="email" class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" id="email">
        </div>

        <div class="mb-3">
            <label for="message" name="message" class="form-label">Message:</label>
            <input type="textarea" name="message" class="form-control" id="message">
        </div>

        <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
