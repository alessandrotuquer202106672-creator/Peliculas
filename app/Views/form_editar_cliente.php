<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row">
            <h1>Editar Cliente</h1>
            <div class="col-4 offset-4">
                <form action="<?=base_url('modificar_cliente')?>" method="post">
                    <label for="txt_id" class="form-label">Cliente ID</label>
                    <input type="number" name="txt_id" id="txt_id" class="form-control"
                        value="<?=$datos['cliente_id'];?>" readonly>
                    <label for="txt_nombre" class="form-label">Nombre</label>
                    <input type="text" name="txt_nombre" id="txt_nombre" class="form-control"
                        value="<?php echo $datos['nombre'];?>">
                    <label for="txt_apellido" class="form-label">Apellido</label>
                    <input type="text" name="txt_apellido" id="txt_apellido" class="form-control"
                        value="<?php echo $datos['apellido'];?>">
                    <label for="txt_fechanac" class="form-label">Fecha Nacimiento</label>
                    <input type="date" name="txt_fechanac" id="txt_fechanac" class="form-control"
                        value="<?php echo $datos['fecha_nacimiento'];?>">
                    <label for="txt_fechasus" class="form-label">Fecha Suscripción</label>
                    <input type="date" name="txt_fechasus" id="txt_fechasus" class="form-control"
                        value="<?php echo $datos['fecha_suscripcion'];?>">
                    <label for="txt_email" class="form-label">Correo Electronico</label>
                    <input type="email" name="txt_email" id="txt_email" class="form-control"
                        value="<?php echo $datos['correo_electronico'];?>">
                    <label for="txt_telefono" class="form-label">Telefono Movil</label>
                    <input type="tel" name="txt_telefono" id="txt_telefono" class="form-control"
                        value="<?php echo $datos['telefono_movil'];?>">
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