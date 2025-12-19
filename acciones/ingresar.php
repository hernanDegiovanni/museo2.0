<?php
session_start();

require_once "../conexion.php";

$error="";



if(!empty($_POST['dni']) && !empty($_POST['clave'])){
	
    

  
        
        
        $dni= $_POST['dni'];
        $clave = $_POST['clave'];
       

           



            $sql="SELECT idUsuario,dni,clave,tipo_de_usuario,nombre,apellido FROM usuario where(dni='$dni') ";

            $result=mysqli_query($conex,$sql);
      

            if (mysqli_num_rows($result)>0){
      
                   $fila=mysqli_fetch_array($result);
                  //die($sql);

               if (password_verify($clave, $fila['clave'])) {
                    if ($fila['tipo_de_usuario']=="gerente"){
               
                          $_SESSION['ids']=$fila['idUsuario'];  // NUEVO  
                          $_SESSION['dnige']=$fila['dni'];
                          $_SESSION['nombreGe']=$fila['nombre'];
                          $_SESSION['apellidoGe']=$fila['apellido'];
                          $_SESSION['tipousu']=$fila['tipo_de_usuario'];               

                          header("Location:../listados/menu.php");

                    }else if($fila['tipo_de_usuario']=="administrador"){

                          $_SESSION['ids']=$fila['idUsuario'];  
                          $_SESSION['dniadmin']=$fila['dni'];
                          $_SESSION['nombreadmin']=$fila['nombre'];
                          $_SESSION['apellidoadmin']=$fila['apellido'];
                          $_SESSION['tipousu']=$fila['tipo_de_usuario'];               
          
                            header("Location:../listados/menu.php");
                          }
                        } else {
                            // Contraseña incorrecta
                            $error = "Contraseña incorrecta.";
                            header("Location: ../index.php?mensaje=" . urlencode($error));
                            exit();
                        }
                    } else {
                        // DNI no encontrado
                        $error = "DNI no encontrado.";
                        header("Location: ../index.php?mensaje=" . urlencode($error));
                        exit();
                    }
                } else {
                    // Faltan datos
                    $error = "Faltan datos, por favor complete todos los campos.";
                    header("Location: ../index.php?mensaje=" . urlencode($error));
                    exit();
                }

?> 

