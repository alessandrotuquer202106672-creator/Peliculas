<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peliculas🎦</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <h1>Peliculas🎦</h1>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
        Agregar Pelicula
    </button>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Nueva Pelicula</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?=base_url("agregar_pelicula");?>" method="post">
                        <label for="txt_id" class="form-label">Pelicula ID</label>
                        <input type="number" name="txt_id" id="txt_id" class="form-control">
                        <label for="txt_titulo" class="form-label">Titulo</label>
                        <input type="text" name="txt_titulo" id="txt_titulo" class="form-control">
                        <label for="txt_estreno" class="form-label">Fecha Estreno</label>
                        <input type="date" name="txt_estreno" id="txt_estreno" class="form-control">
                        <label for="txt_duracion" class="form-label">Duración</label>
                        <input type="number" name="txt_duracion" id="txt_duracion" class="form-control">
                        <label for="txt_direcid" class="form-label">Director ID</label>
                        <input type="number" name="txt_direcid" id="txt_direcid" class="form-control">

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
                <th>Dirctor ID</th>
                <th>Titulo</th>
                <th>Fecha Estreno</th>
                <th>Duración</th>
                <th>Director ID</th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
                //recorrer todo el array (tabla ) y cada fila 
                // o registro le da el nombre de $autor
                foreach($datos as $pelicula){

                
            ?>
            <tr>
                <td><?= $pelicula['pelicula_id']; ?></td>
                <td><?= $pelicula['titulo']; ?></td>
                <td><?= $pelicula['fecha_estreno']; ?></td>
                <td><?= $pelicula['duracion_minutos']; ?></td>
                <td><?= $pelicula['director_id']; ?></td>
                <td></td>
                <td></td>
                <td>
                    <a href="<?=base_url ('eliminar_pelicula/').$pelicula['pelicula_id'] ?>" class="btn btn-danger">Eliminar</a>
                    <a href="<?=base_url('buscar_pelicula/').$pelicula['pelicula_id'];?>" class="btn btn-info"><i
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