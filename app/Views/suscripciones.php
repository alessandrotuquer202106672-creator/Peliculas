<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suscripciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <h1>Suscripciones</h1>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
        Agregar Suscripción
    </button>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Nueva Suscripción</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?=base_url("agregar_suscripcion");?>" method="post">
                        <label for="txt_id" class="form-label">Suscripción ID</label>
                        <input type="number" name="txt_id" id="txt_id" class="form-control">
                        <label for="txt_clienteid" class="form-label">Cliente ID</label>
                        <input type="number" name="txt_clienteid" id="txt_clienteid" class="form-control">
                        <label for="txt_peliculaid" class="form-label">Pelicula ID</label>
                        <input type="number" name="txt_peliculaid" id="txt_peliculaid" class="form-control">
                        <label for="txt_fechasus" class="form-label">Fecha suscripción</label>
                        <input type="date" name="txt_fechasus" id="txt_fechasus" class="form-control">
                        <label for="txt_fechafinal" class="form-label">Fecha Finalización</label>
                        <input type="date" name="txt_fechafinal" id="txt_fechafinal" class="form-control">
                        <label for="txt_precio" class="form-label">Precio</label>
                        <input type="numer" name="txt_precio" id="txt_precio" class="form-control">
                        
                        <button type="submit" class="form-control btn btn-primary mt-2">Guardar</button>
                        

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>

                </div>
            </div>
        </div>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Suscripción ID</th>
                <th>Cliente ID</th>
                <th>Pelicula ID</th>
                <th>Fecha suscripción</th>
                <th>Fecha finalización</th>
                <th>Precio</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
                //recorrer todo el array (tabla ) y cada fila 
                // o registro le da el nombre de $autor
                foreach($datos as $suscripcion){

                
            ?>
            <tr>
                <td><?= $suscripcion['suscripcion_id']; ?></td>
                <td><?= $suscripcion['cliente_id']; ?></td>
                <td><?= $suscripcion['pelicula_id']; ?></td>
                <td><?= $suscripcion['fecha_suscripcion']; ?></td>
                <td><?= $suscripcion['fecha_finalizacion']; ?></td>
                <td><?= $suscripcion['precio']; ?></td>
                <td></td>
                <td>
                    <a href="<?=base_url ('eliminar_suscripcion/').$suscripcion['suscripcion_id'] ?>"
                        class="btn btn-danger">Eliminar</a>
                    <a href="<?=base_url('buscar_suscripcion/').$suscripcion['suscripcion_id'];?>" class="btn btn-info"><i
                            class="bi bi-pencil-square"></i> </a>

                </td>
            </tr>
            <?php
                } // fin del ciclo
            ?>
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
</body>

</html>