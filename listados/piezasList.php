<?php

require_once "retriction.php";
 require_once "../conexion.php";

 $registrosPorPagina = 10;

$pagina = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($pagina < 1) $pagina = 1;

$offset = ($pagina - 1) * $registrosPorPagina;

$sqlTotal = "SELECT COUNT(*) as total FROM pieza";
$resultTotal = mysqli_query($conex, $sqlTotal);
$filaTotal = mysqli_fetch_assoc($resultTotal);

$totalRegistros = $filaTotal['total'];
$totalPaginas = ceil($totalRegistros / $registrosPorPagina);


$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT pieza.*, donante.nombre, donante.apellido
        FROM pieza
        INNER JOIN donante ON donante.idDonante = pieza.Donante_idDonante
        LIMIT $registrosPorPagina OFFSET $offset";


$result = mysqli_query($conex, $sql);


   $result=mysqli_query($conex,$sql);

 ?>

<html>
 <body> 
 <?php
      include_once('../head.php');
      include_once('../header.php');

if(isset($_SESSION['dniadmin']))  {
  $userId = $_SESSION['ids'];
  ?>
  <div class="container text-center listado">
        <div class="header">
            <h1>Sistema de Gestión </h1>
            <p class="subtitle">Panel de Administración - Museo</p>
        </div>
  </div>
  <section class="container text-center listado">
        <h2> Gestion de Piezas  </h2>
        <a class="btn btn-success btn-lg mb-2 " href="piezasList.php"     role="button">Piezas</a>
        <a class="btn btn-success btn-lg mb-2 " href="../formularios/form_agregar.php"  role="button">Agregar Pieza</a>
         <a class="btn btn-success btn-lg mb-2 " href="../formularios/eventos.php"  role="button">Cargar Evento</a>
        
  
</section>

<section class="container text-center listado">
        
        <h2> gestion de usuarios</h2>
        
       <a class="btn btn-success btn-lg mb-2 " href="usuariosList.php"  role="button">Usuarios</a>
       <a class="btn btn-success btn-lg mb-2 " href="../formularios/form_registro.php"  role="button">Agregar Usuario</a>
        <form method="POST" action="../formularios/form_editarUsu.php" style="display:inline;">
            <input type="hidden" name="idUsuario" value="<?php echo $userId; ?>">
            <button type="submit" class="btn btn-success btn-lg mb-2">Editar usuario</button>
            
        </form>
         <a class="btn btn-success btn-lg mb-2 " href=" seguimiento_piezas.php"  role="button">Seguimiento</a>
        <a class="btn btn-success btn-lg mb-2 " href=" admin_donantes.php"  role="button">donantes</a>
  
</section>


<?php
}else if(isset($_SESSION['dnige'])){
    $userId = $_SESSION['ids'];
?>

<div class="container text-center listado">
        <div class="header">
            <h1>Sistema de Gestión </h1>
            <p class="subtitle">Panel de gerente - Museo</p>
        </div>
  </div>
<section class="container text-center listado">
    
    
        
        <h2> Gestion de Piezas </h2>
     
        <a class="btn btn-success btn-lg mb-2 " href="piezasList.php" role="button">Piezas</a>
            
        <a class="btn btn-success btn-lg mb-2 " href="../formularios/form_agregar.php"     role="button">Agregar Pieza</a>
        
   
</section>
<section class="container text-center listado">
        
        <h2>usuario</h2>
        <form method="POST" action="../formularios/form_editarUsu.php" style="display:inline;">
            <input type="hidden" name="idUsuario" value="<?php echo $userId; ?>">
            <button type="submit" class="btn btn-success btn-lg mb-2">Editar usuario</button>
            
        </form>
    <a class="btn btn-success btn-lg mb-2 " href="../formularios/eventos.php"  role="button">Cargar Evento</a>
</section>
<?php

}

?>
    <section>
     
    <div class="container text-center listado" >
        <div class="text-center mt-5 mb-3 border border-secondary"><h3>Listado de piezas</h3></div>


                <div class="container-fluid mb-3">
                    <input 
                        type="search"
                        id="buscador"
                        class="form-control w-25 ms-auto"
                        placeholder="Buscar pieza..."
                        autocomplete="off"
                    >
                </div>


    <div id="tablaResultados">
        
            <table class="table table-striped table-hover">
            
                <thead>
                    <tr>
                    <th scope="col">N° </th>
                    <th scope="col">Estado</th>
                    <th scope="col">Fecha de Ingreso</th>
                    <th scope="col">Cantidad</th>
                    <th scope="col">Clasificación</th>
                    <th scope="col">Donante</th>
                    <th scope="col" >imagen</th>
                
                    <th scope="col">Acción</th>
                    </tr>
                </thead>
                <?php
                if (mysqli_num_rows($result)>0){
                ?>
            
                <tbody>

                    
                        <?php

                        While ($fila=mysqli_fetch_array($result)){

                        ?>
                        <tr>
                            
                            <td><?=$fila['num_inventario']; ?></td>
                            <td><?=$fila['estado_conservacion']; ?></td>
                            <td><?=$fila['fecha_ingreso']; ?></td>
                            <td><?=$fila['cantidad_de_piezas']; ?></td>
                            <td><?=$fila['clasificacion']; ?></td>
                            <td><?=$fila['nombre'] . ' ' . $fila['apellido']; ?></td>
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
                        <?php
                }
                ?>  
            </tbody>
        </table>
    </div>
<nav>
<ul class="pagination justify-content-center mt-3">

    <!-- Anterior -->
    <li class="page-item <?= ($pagina <= 1) ? 'disabled' : '' ?>">
        <a class="page-link" href="?page=<?= $pagina - 1 ?>">Anterior</a>
    </li>

    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <li class="page-item <?= ($pagina == $i) ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>">
                <?= $i ?>
            </a>
        </li>
    <?php endfor; ?>

    <!-- Siguiente -->
    <li class="page-item <?= ($pagina >= $totalPaginas) ? 'disabled' : '' ?>">
        <a class="page-link" href="?page=<?= $pagina + 1 ?>">Siguiente</a>
    </li>

</ul>
</nav>

    </div>
	  
    <?php
	     }else{

          echo "</table></div>";
          echo "<div class='container text-center lead my-3 py-3'><div class='alert alert-danger my-5 py-4'><p><em>No existen piezaz! </em><a href='index.php' class='text-primary lead ms-2'>Volver</a></p></div></div>";
         }
         
	   ?>  
    
    
    </section>    
    <?php
     include_once('../footer.php');
    ?>
   <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
     <script>
                const buscador = document.getElementById('buscador');
                const tabla = document.getElementById('tablaResultados');

                buscador.addEventListener('keyup', () => {
                    const q = buscador.value;

                    fetch(`buscar_piezas.php?q=${encodeURIComponent(q)}`)
                        .then(res => res.text())
                        .then(html => {
                            tabla.innerHTML = html;
                        });
                });
    </script>

 </body> 


 </html>



