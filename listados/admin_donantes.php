<?php
session_start();

if(!isset($_SESSION['dniadmin'])){
 header("location:../index.php");
 exit;
}

require_once "../conexion.php";

$mensaje = '';
$tipo_mensaje = '';

if(isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = $_SESSION['tipo_mensaje'];
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Donantes - Museo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 5px;
        }
        
        .subtitle {
            color: #666;
        }
        
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .tab {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .tab.active {
            background: #667eea;
            color: white;
        }
        
        .tab:not(.active) {
            background: #e0e0e0;
            color: #333;
        }
        
        .tab:hover:not(.active) {
            background: #d0d0d0;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
        }
        
        .btn-success {
            background: #11ac38ff;
            color: white;
        }
        
        .btn-success:hover {
            background: #059611ff;
        }
        
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc2626;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        
        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .form-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 2px solid #667eea;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .badge-active {
            background: #078b47ff;
            color: #065f46;
        }
        
        .badge-deleted {
            background: #a11212ff;
            color: #991b1b;
        }
    </style>
</head>
 

<body>
    <?php
       include_once('../head.php');
     include_once('../header.php');

   ?>
    <div class="container">
        <div class="header">
            <h1>Sistema de Gestión de Donantes</h1>
            <p class="subtitle">Panel de Administración - Museo</p>
        </div>
        
        <?php if($mensaje): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="tabs">
                <a href="admin_donantes.php?view=active" class="tab <?php echo (!isset($_GET['view']) || $_GET['view'] == 'active') ? 'active' : ''; ?>">
                    👁️ Donantes Activos
                </a>
                <a href="admin_donantes.php?view=deleted" class="tab <?php echo (isset($_GET['view']) && $_GET['view'] == 'deleted') ? 'active' : ''; ?>">
                    🗑️ Donantes Eliminados
                </a>
            </div>
            
            <?php
            $view = isset($_GET['view']) ? $_GET['view'] : 'active';
            
            if($view == 'active') {
                // Obtener donantes activos
                $query = "SELECT * FROM donante WHERE deleted = 0 ORDER BY idDonante DESC";
                $resultado = mysqli_query($conex, $query);
                $donantes = [];
                while($fila = mysqli_fetch_assoc($resultado)) {
                    $donantes[] = $fila;
                }
                ?>
                
                <div class="actions">
                    <h2>Donantes Activos (<?php echo count($donantes); ?>)</h2>
                    <button class="btn btn-primary" onclick="toggleForm()">➕ Nuevo Donante</button>
                </div>

                <div id="formContainer" style="display: none;">
                    <div class="form-container">
                        <h3>Agregar Nuevo Donante</h3>
                        <div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nombre:</label>
                                    <input type="text" id="nombre" required>
                                </div>
                                <div class="form-group">
                                    <label>Apellido:</label>
                                    <input type="text" id="apellido" required>
                                </div>
                                <div class="form-group">
                                    <label>Fecha:</label>
                                    <input type="date" id="fecha" required>
                                </div>
                            </div>
                            <div style="margin-top: 15px;">
                                <button onclick="guardarDonante()" class="btn btn-success">Guardar</button>
                                <button type="button" class="btn" style="background: #6b7280; color: white;" onclick="toggleForm()">Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                function toggleForm() {
                    var form = document.getElementById('formContainer');
                    form.style.display = form.style.display === 'none' ? 'block' : 'none';
                }
                
                function guardarDonante() {
                    var nombre = document.getElementById('nombre').value;
                    var apellido = document.getElementById('apellido').value;
                    var fecha = document.getElementById('fecha').value;
                    
                    if(nombre && apellido && fecha) {
                        window.location.href = 'procesar_donante.php?accion=crear&nombre=' + encodeURIComponent(nombre) + '&apellido=' + encodeURIComponent(apellido) + '&fecha=' + fecha;
                    } else {
                        alert('Por favor complete todos los campos');
                    }
                }
                </script>

                <?php if(count($donantes) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($donantes as $donante): ?>
                                <tr>
                                    <td><?php echo $donante['idDonante']; ?></td>
                                    <td><?php echo htmlspecialchars($donante['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($donante['apellido']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($donante['fecha'])); ?></td>
                                    <td><span class="badge badge-active">Activo</span></td>
                                    <td>
                                        <a href="procesar_donante.php?accion=eliminar&id=<?php echo $donante['idDonante']; ?>" 
                                           class="btn btn-danger"
                                           onclick="return confirm('¿Estás seguro de eliminar este donante?')">
                                            🗑️ Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <p>No hay donantes activos registrados</p>
                    </div>
                <?php endif; ?>
                
                <?php
            } else {
                // Obtener donantes eliminados
                $query = "SELECT * FROM donante WHERE deleted = 1 ORDER BY idDonante DESC";
                $resultado = mysqli_query($conex, $query);
                $donantes_eliminados = [];
                while($fila = mysqli_fetch_assoc($resultado)) {
                    $donantes_eliminados[] = $fila;
                }
                ?>
                
                <div class="actions">
                    <h2>Donantes Eliminados (<?php echo count($donantes_eliminados); ?>)</h2>
                </div>

                <?php if(count($donantes_eliminados) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($donantes_eliminados as $donante): ?>
                                <tr>
                                    <td><?php echo $donante['idDonante']; ?></td>
                                    <td><?php echo htmlspecialchars($donante['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($donante['apellido']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($donante['fecha'])); ?></td>
                                    <td><span class="badge badge-deleted">Eliminado</span></td>
                                    <td>
                                        <a href="procesar_donante.php?accion=recuperar&id=<?php echo $donante['idDonante']; ?>" 
                                           class="btn btn-success"
                                           onclick="return confirm('¿Deseas recuperar este donante?')">
                                            ♻️ Recuperar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <p>No hay donantes eliminados</p>
                    </div>
                <?php endif; ?>
                
                <?php
            }
            ?>
        </div>
    </div>
    <div class="text-center">
          
        <a class="btn btn-success btn-lg mb-2 " href="menu.php"  role="button">Volver</a>
    </div>
</body>
</html>

