<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <h1>Clientes</h1>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
        Agregar Cliente
    </button>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Nuevo Cliente</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?=base_url("agregar_cliente");?>" method="post">
                        <label for="txt_id" class="form-label">Cliente Id</label>
                        <input type="number" name="txt_id" id="txt_id" class="form-control">
                        <label for="txt_nombre" class="form-label">Nombre</label>
                        <input type="text" name="txt_nombre" id="txt_nombre" class="form-control">
                        <label for="txt_apellido" class="form-label">Apellido</label>
                        <input type="text" name="txt_apellido" id="txt_apellido" class="form-control">
                        <label for="txt_fechanac" class="form-label">Fecha Nacimiento</label>
                        <input type="date" name="txt_fechanac" id="txt_fechanac" class="form-control">
                        <label for="txt_fechasus" class="form-label">Fecha Suscripción</label>
                        <input type="date" name="txt_fechasus" id="txt_fechasus" class="form-control">
                        <label for="txt_email" class="form-label">Correo Electronico</label>
                        <input type="email" name="txt_email" id="txt_email" class="form-control">
                        <label for="txt_telefono" class="form-label">Telefono</label>
                        <input type="tel" name="txt_telefono" id="txt_telefono" class="form-control">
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
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Fecha Nacimiento</th>
                <th>Fecha Suscripción</th>
                <th>Correo Electronico</th>
                <th>Telefono</th>
            </tr>
        </thead>
        <tbody>
            <?php
                //recorrer todo el array (tabla ) y cada fila 
                // o registro le da el nombre de $autor
                foreach($datos as $cliente){

                
            ?>
            <tr>
                <td><?= $cliente['cliente_id']; ?></td>
                <td><?= $cliente['nombre']; ?></td>
                <td><?= $cliente['apellido']; ?></td>
                <td><?= $cliente['fecha_nacimiento']; ?></td>
                <td><?= $cliente['fecha_suscripcion']; ?></td>
                <td><?= $cliente['correo_electronico']; ?></td>
                <td><?= $cliente['telefono_movil']; ?></td>
                <td>
                    <a href="<?=base_url ('eliminar_cliente/').$cliente['cliente_id'] ?>"
                        class="btn btn-danger">Eliminar</a>
                    <a href="<?=base_url('buscar_cliente/').$cliente['cliente_id'];?>" class="btn btn-info"><i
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