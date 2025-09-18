<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Pelicula</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row">
            <h1>Editar pelicula</h1>
            <div class="col-4 offset-4">
                <form action="<?=base_url('modificar_pelicula')?>" method="post">
                    <label for="txt_id" class="form-label">Pelicula ID</label>
                    <input type="number" name="txt_id" id="txt_id" class="form-control"
                        value="<?=$datos['pelicula_id'];?>" readonly>
                    <label for="txt_titulo" class="form-label">Titulo</label>
                    <input type="text" name="txt_titulo" id="txt_titulo" class="form-control"
                        value="<?php echo $datos['titulo'];?>">
                    <label for="txt_estreno" class="form-label">Fecha Estreno</label>
                    <input type="date" name="txt_estreno" id="txt_estreno" class="form-control"
                        value="<?php echo $datos['fecha_estreno'];?>">
                    <label for="txt_duracion" class="form-label">Duración</label>
                    <input type="number" name="txt_duracion" id="txt_duracion" class="form-control"
                        value="<?php echo $datos['duracion_minutos'];?>">
                    <label for="txt_direcid" class="form-label">Director ID</label>
                    <input type="number" name="txt_direcid" id="txt_direcid" class="form-control"
                        value="<?php echo $datos['director_id'];?>">

                    <button type="submit" class="form-control btn btn-primary mt-2">GUARDAR CAMBIOS</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>