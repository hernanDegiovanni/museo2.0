<!-- ============================================
     seguimiento_piezas.php
     ============================================ -->
<?php
session_start();
require_once "../conexion.php";

if(!isset($_SESSION['dniadmin'])){
    header("location:../index.php");
    exit;
}

// Obtener filtros
$filtro_usuario = isset($_GET['usuario']) ? intval($_GET['usuario']) : 0;
$filtro_fecha_desde = isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : '';
$filtro_fecha_hasta = isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : '';
$filtro_clasificacion = isset($_GET['clasificacion']) ? $_GET['clasificacion'] : '';

// Construir consulta con filtros
$where_conditions = [];
$where_conditions[] = "1=1"; // Condición base

if($filtro_usuario > 0) {
    $where_conditions[] = "p.idUsuario = $filtro_usuario";
}

if($filtro_fecha_desde != '') {
    $where_conditions[] = "DATE(p.fechaCarga) >= '$filtro_fecha_desde'";
}

if($filtro_fecha_hasta != '') {
    $where_conditions[] = "DATE(p.fechaCarga) <= '$filtro_fecha_hasta'";
}

if($filtro_clasificacion != '') {
    $clasificacion_escape = mysqli_real_escape_string($conex, $filtro_clasificacion);
    $where_conditions[] = "p.clasificacion LIKE '%$clasificacion_escape%'";
}

$where_sql = implode(" AND ", $where_conditions);

// Consulta principal con JOIN para obtener datos del usuario
$query_piezas = "
    SELECT 
        p.idPieza,
        p.num_inventario,
        p.clasificacion,
        p.fechaCarga,
        p.idUsuario,
        u.nombre,
        u.apellido,
        u.dni,
        u.tipo_de_usuario
    FROM pieza p
    LEFT JOIN usuario u ON p.idUsuario = u.idUsuario
    WHERE $where_sql
    ORDER BY p.fechaCarga DESC
";

$resultado_piezas = mysqli_query($conex, $query_piezas);
$piezas = [];
while($fila = mysqli_fetch_assoc($resultado_piezas)) {
    $piezas[] = $fila;
}

// Obtener lista de usuarios para el filtro
$query_usuarios = "SELECT idUsuario, nombre, apellido, tipo_de_usuario FROM usuario ORDER BY nombre, apellido";
$resultado_usuarios = mysqli_query($conex, $query_usuarios);
$usuarios = [];
while($fila = mysqli_fetch_assoc($resultado_usuarios)) {
    $usuarios[] = $fila;
}

// Obtener estadísticas
$query_stats = "
    SELECT 
        COUNT(*) as total_piezas,
        COUNT(DISTINCT p.idUsuario) as usuarios_activos,
        COUNT(DISTINCT DATE(p.fechaCarga)) as dias_con_carga
    FROM pieza p
    WHERE $where_sql
";
$resultado_stats = mysqli_query($conex, $query_stats);
$stats = mysqli_fetch_assoc($resultado_stats);

// Estadísticas por usuario
$query_por_usuario = "
    SELECT 
        u.nombre,
        u.apellido,
        u.tipo_de_usuario,
        COUNT(p.idPieza) as cantidad_piezas,
        MIN(p.fechaCarga) as primera_carga,
        MAX(p.fechaCarga) as ultima_carga
    FROM pieza p
    LEFT JOIN usuario u ON p.idUsuario = u.idUsuario
    WHERE $where_sql
    GROUP BY p.idUsuario, u.nombre, u.apellido, u.tipo_de_usuario
    ORDER BY cantidad_piezas DESC
";
$resultado_por_usuario = mysqli_query($conex, $query_por_usuario);
$stats_usuarios = [];
while($fila = mysqli_fetch_assoc($resultado_por_usuario)) {
    $stats_usuarios[] = $fila;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de Carga de Piezas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
         background-color: #5aaf52bd;
   
        }
        
        .container {
            max-width: 1400px;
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .stat-value {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .filters {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .filters h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        
        input:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
            position: sticky;
            top: 0;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-admin {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .badge-gerente {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .table-container {
            overflow-x: auto;
            max-height: 600px;
            overflow-y: auto;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filter-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .export-btn {
            background: #10b981;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .export-btn:hover {
            background: #059669;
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
            <h1>📊 Seguimiento de Carga de Piezas</h1>
            <p class="subtitle">Panel de Control - Museo de Ciencias</p>
        </div>
        
        <!-- Estadísticas Generales -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo number_format($stats['total_piezas']); ?></div>
                <div class="stat-label">Total de Piezas</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="stat-value"><?php echo $stats['usuarios_activos']; ?></div>
                <div class="stat-label">Usuarios Activos</div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="stat-value"><?php echo $stats['dias_con_carga']; ?></div>
                <div class="stat-label">Días con Carga</div>
            </div>
        </div>
        
        <!-- Filtros -->
        <div class="card">
            <div class="filters">
                <h3>🔍 Filtros de Búsqueda</h3>
                <div>
                    <div class="filter-row">
                        <div class="form-group">
                            <label>Usuario:</label>
                            <select id="filtro_usuario">
                                <option value="0">Todos los usuarios</option>
                                <?php foreach($usuarios as $usuario): ?>
                                    <option value="<?php echo $usuario['idUsuario']; ?>" 
                                        <?php echo ($filtro_usuario == $usuario['idUsuario']) ? 'selected' : ''; ?>>
                                        <?php echo $usuario['nombre'] . ' ' . $usuario['apellido'] . ' (' . $usuario['tipo_de_usuario'] . ')'; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Fecha Desde:</label>
                            <input type="date" id="fecha_desde" value="<?php echo $filtro_fecha_desde; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Fecha Hasta:</label>
                            <input type="date" id="fecha_hasta" value="<?php echo $filtro_fecha_hasta; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Clasificación:</label>
                            <input type="text" id="clasificacion" placeholder="Buscar clasificación..." 
                                value="<?php echo htmlspecialchars($filtro_clasificacion); ?>">
                        </div>
                    </div>
                    
                    <div class="filter-buttons">
                        <button onclick="aplicarFiltros()" class="btn btn-primary">Aplicar Filtros</button>
                        <button onclick="limpiarFiltros()" class="btn btn-secondary">Limpiar</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Estadísticas por Usuario -->
        <?php if(count($stats_usuarios) > 0): ?>
        <div class="card">
            <div class="section-title">
                👥 Estadísticas por Usuario
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Tipo</th>
                            <th>Piezas Cargadas</th>
                            <th>Primera Carga</th>
                            <th>Última Carga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($stats_usuarios as $stat): ?>
                            <tr>
                                <td><strong><?php echo $stat['nombre'] . ' ' . $stat['apellido']; ?></strong></td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower($stat['tipo_de_usuario']); ?>">
                                        <?php echo ucfirst($stat['tipo_de_usuario']); ?>
                                    </span>
                                </td>
                                <td><strong><?php echo $stat['cantidad_piezas']; ?></strong> piezas</td>
                                <td><?php echo date('d/m/Y H:i', strtotime($stat['primera_carga'])); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($stat['ultima_carga'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Listado de Piezas -->
        <div class="card">
            <div class="section-title">
                📦 Listado de Piezas Cargadas
                <span style="font-size: 14px; color: #666; font-weight: normal;">
                    (<?php echo count($piezas); ?> resultados)
                </span>
            </div>
            
            <?php if(count($piezas) > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Pieza</th>
                                <th>Nº Inventario</th>
                                <th>Clasificación</th>
                                <th>Cargado Por</th>
                                <th>Tipo Usuario</th>
                                <th>DNI</th>
                                <th>Fecha de Carga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($piezas as $pieza): ?>
                                <tr>
                                    <td><strong>#<?php echo $pieza['idPieza']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($pieza['num_inventario']); ?></td>
                                    <td><?php echo htmlspecialchars($pieza['clasificacion']); ?></td>
                                    <td>
                                        <strong>
                                            <?php 
                                            if($pieza['nombre']) {
                                                echo $pieza['nombre'] . ' ' . $pieza['apellido'];
                                            } else {
                                                echo '<em>Usuario no encontrado</em>';
                                            }
                                            ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <?php if($pieza['tipo_de_usuario']): ?>
                                            <span class="badge badge-<?php echo strtolower($pieza['tipo_de_usuario']); ?>">
                                                <?php echo ucfirst($pieza['tipo_de_usuario']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge" style="background: #e5e7eb; color: #6b7280;">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $pieza['dni'] ? $pieza['dni'] : '-'; ?></td>
                                    <td><?php echo date('d/m/Y H:i:s', strtotime($pieza['fechaCarga'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>No se encontraron piezas con los filtros aplicados</p>
                </div>
            <?php endif; ?>

            
        </div>
     
    </div>
    
    <script>
        function aplicarFiltros() {
            const usuario = document.getElementById('filtro_usuario').value;
            const fechaDesde = document.getElementById('fecha_desde').value;
            const fechaHasta = document.getElementById('fecha_hasta').value;
            const clasificacion = document.getElementById('clasificacion').value;
            
            let url = 'seguimiento_piezas.php?';
            const params = [];
            
            if(usuario != '0') params.push('usuario=' + usuario);
            if(fechaDesde) params.push('fecha_desde=' + fechaDesde);
            if(fechaHasta) params.push('fecha_hasta=' + fechaHasta);
            if(clasificacion) params.push('clasificacion=' + encodeURIComponent(clasificacion));
            
            window.location.href = url + params.join('&');
        }
        
        function limpiarFiltros() {
            window.location.href = 'seguimiento_piezas.php';
        }
        
        // Permitir filtrar con Enter
        document.getElementById('clasificacion').addEventListener('keypress', function(e) {
            if(e.key === 'Enter') {
                aplicarFiltros();
            }
        });
    </script>
  
   <div class="text-center">
          
        <a class="btn btn-success btn-lg mb-2 " href="menu.php"  role="button">Volver</a>
    </div>
</body> 
 
</html>