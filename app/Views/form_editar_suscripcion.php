<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Suscripción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row">
            <h1>Editar suscripcion</h1>
            <div class="col-4 offset-4">
                <form action="<?=base_url('modificar_suscripcion')?>" method="post">
                    <label for="txt_id" class="form-label">Suscripción ID</label>
                    <input type="number" name="txt_id" id="txt_id" class="form-control"
                        value="<?=$datos['suscripcion_id'];?>" readonly>
                    <label for="txt_clienteid" class="form-label">Cliente ID</label>
                    <input type="number" name="txt_clienteid" id="txt_clienteid" class="form-control"
                        value="<?php echo $datos['cliente_id'];?>">
                    <label for="txt_peliculaid" class="form-label">Pelicula ID</label>
                    <input type="number" name="txt_peliculaid" id="txt_peliculaid" class="form-control"
                        value="<?php echo $datos['pelicula_id'];?>">
                    <label for="txt_fechasus" class="form-label">Fecha Suscripción</label>
                    <input type="date" name="txt_fechasus" id="txt_fechasus" class="form-control"
                        value="<?php echo $datos['fecha_suscripcion'];?>">
                    <label for="txt_fechafinal" class="form-label">Fecha Finalización</label>
                    <input type="date" name="txt_fechafinal" id="txt_fechafinal" class="form-control"
                        value="<?php echo $datos['fecha_finalizacion'];?>">
                    <label for="txt_precio" class="form-label">Precio</label>
                    <input type="number" name="txt_precio" id="txt_precio" class="form-control"
                        value="<?php echo $datos['precio'];?>">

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