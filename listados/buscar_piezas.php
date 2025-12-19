<?php
require_once "../conexion.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT pieza.*, donante.nombre, donante.apellido
        FROM pieza
        INNER JOIN donante ON donante.idDonante = pieza.Donante_idDonante";

if ($q !== '') {
    $q = mysqli_real_escape_string($conex, $q);
    $sql .= " WHERE 
        pieza.num_inventario LIKE '%$q%' OR
        pieza.estado_conservacion LIKE '%$q%' OR
        pieza.clasificacion LIKE '%$q%' OR
        donante.nombre LIKE '%$q%' OR
        donante.apellido LIKE '%$q%'";
}

$result = mysqli_query($conex, $sql);
?>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>N°</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Cantidad</th>
            <th>Clasificación</th>
            <th>Donante</th>
            <th>Imagen</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($fila = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $fila['num_inventario'] ?></td>
                <td><?= $fila['estado_conservacion'] ?></td>
                <td><?= $fila['fecha_ingreso'] ?></td>
                <td><?= $fila['cantidad_de_piezas'] ?></td>
                <td><?= $fila['clasificacion'] ?></td>
                <td><?= $fila['nombre'] . ' ' . $fila['apellido'] ?></td>
                <td>
                                    <?php 
                                if(isset($fila['archivoimagen']) && !empty($fila['archivoimagen']) && file_exists('../imagenes/'.$fila['archivoimagen'])){
                                    echo "<img src='../imagenes/".$fila['archivoimagen']."' alt='Imagen de pieza' class='img-thumbnail' style='max-width: 100px; height: auto;'>";
                                    } else {
                                        echo "<div class='text-center text-muted p-2'>
                                                <small>📷 Sin imagen</small>
                                            </div>";
                                    }
                                    ?>
                                </td>
                            <td>

                                <div class="d-sm-inline-block">
                                    <form action="../formularios/form_editar.php" method="post">
                                    <input type="hidden" name="id" value="<?=$fila['idPieza'];?>">
                                    <button class="btn btn-outline-success btn-sm" type="submit" name="btneditar" id="btneditar">Editar      
                                    </button></form></div>

                                <div class="d-sm-inline-block">
                                    <form action="../formularios/form_eliminar.php" method="post">
                                    <input type="hidden" name="id" value="<?=$fila['idPieza'];?>">
                                    <button class="btn btn-outline-danger btn-sm" type="submit" name="btnborrar" id="btnborrar">Borrar
                                    </button></form></div>
                                
                                <div class="d-sm-inline-block">
                                    <form action="../formularios/detallesLisPI.php" method="post">
                                    <input type="hidden" name="id" value="<?=$fila['idPieza'];?>">
                                    <button class="btn btn-outline-success btn-sm" type="submit" name="btnver" id="btnver">ver
                                    </button></form></div>
                            
                                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="8" class="text-center text-muted">
                No hay resultados
            </td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
