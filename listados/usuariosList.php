<?php


require_once "../conexion.php";
session_start();

if(!isset($_SESSION['dniadmin'])){
 header("location:../index.php");
}
$sql="SELECT * FROM usuario";

$result=mysqli_query($conex,$sql);

 ?>


 <!DOCTYPE html>
 <html lang="es">
 
 <body>        
 <?php
          include_once('../head.php');
          include_once('../header.php');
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

  

 
    <section class=" listado">
     
    <div class="container text-center">
        <div class="text-center mt-5 mb-3 border border-secondary"><h3>Listado de usuarios</h3></div>

        
        
        <table class="table table-striped table-hover border border-secondary">
           
            <thead>
                <tr>
                <th scope="col">nombre y apellido</th>
                <th scope="col">email</th>
                <th scope="col">fecha alta </th>
                <th scope="col">dni</th>
                <th scope="col">tipo</th>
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
                    
               <td><?=$fila['nombre'] . ' ' . $fila['apellido']; ?></td>
               <td><?=$fila["email"] ?></td>
               <td><?=$fila["fecha_alta"]; ?></td>
               <td><?=$fila["dni"]; ?></td>
               <td><?=$fila["tipo_de_usuario"];?></td>
              

               <td>
               <div class="d-sm-inline-block"><form action="../formularios/form_editarUsu.php" method="post">
		          <input type="hidden" name="idUsuario" value="<?php echo $fila['idUsuario'];?>">
		          <button class="btn btn-outline-success btn-sm" type="submit" name="btneditar" id="btneditar">Editar</button></form></div>
               <div class="d-sm-inline-block"><form action="../formularios/form_eliUsu.php" method="post">
		          <input type="hidden" name="idUsuario" value="<?php echo $fila['idUsuario'];?>">
		          <button class="btn btn-outline-danger btn-sm" type="submit" name="btnborrar" id="btnborrar">Borrar</button></form></div>
                
                </td>
            </tr>
                

            <?php
            }
            ?>         
            
            </tbody>
      
       </table></div>
	   <?php
	     }else{

          echo "</table></div>";
          echo "<div class='container text-center lead my-3 py-3'><div class='alert alert-danger my-5 py-4'><p><em>No existen productos! </em><a href='index.php' class='text-primary lead ms-2'>Volver</a></p></div></div>";
         }
	   ?>  
    
    
    </section>    
    <?php
        include_once('../footer.php');
     ?>
   <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
 </body> 

 </html>




 