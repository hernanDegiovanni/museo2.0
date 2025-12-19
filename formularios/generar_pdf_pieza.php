<?php
session_start();
require_once "../conexion.php";
require('../fpdf/fpdf.php');

$id = $_POST["id"];

// ================== PIEZA ==================
$sql_pieza = "SELECT * FROM pieza WHERE idPieza = $id";
$result_pieza = mysqli_query($conex, $sql_pieza);

if (!$result_pieza) {
    die("Error en la consulta de pieza");
}

$pieza = mysqli_fetch_array($result_pieza);
$clasificacion = $pieza['clasificacion'];

// ================== CLASIFICACIÓN ==================
switch ($clasificacion) {
    case 'arqueologia':     $tabla = 'arqueologia'; break;
    case 'botanica':        $tabla = 'botanica'; break;
    case 'geologia':        $tabla = 'geologia'; break;
    case 'ictiologia':      $tabla = 'ictiologia'; break;
    case 'oología':         $tabla = 'oología'; break;
    case 'osteologia':      $tabla = 'osteologia'; break;
    case 'paleontologia':   $tabla = 'paleontologia'; break;
    case 'zoologia':        $tabla = 'zoologia'; break;
    default: die("Clasificación no válida");
}

$sql = "SELECT * FROM $tabla WHERE Pieza_idPieza = $id";
$result = mysqli_query($conex, $sql);
$clasificacion_data = mysqli_fetch_array($result);


$campos_visibles = [
    'arqueologia' => [
        'integridad_historica' => 'Integridad histórica',
        'estetica' => 'Estética',
        'material' => 'Material'
    ],
    'botanica' => [
        'division' => 'División',
        'familia' => 'Familia',
        'especie' => 'Especie',
        'orden' => 'Orden',
        'clase' => 'Clase'
    ],
    'geologia' => [
        'tipo_rocas' => 'Tipo de roca'
    ],
    'ictiologia' => [
        'especies' => 'Especies'
    ],
    'oología' => [
        'tipo' => 'Tipo',
        'especie' => 'Especie'
    ],
    'osteologia' => [
        'especie' => 'Especie'
    ],
    'paleontologia' => [
        'era' => 'Era',
        'periodo' => 'Periodo'
    ],
    'zoologia' => [
        'familia' => 'Familia',
        'especie' => 'Especie',
        'orden' => 'Orden',
        'clase' => 'Clase',
        'genero' => 'Género'
    ]
];
// ================== DONANTE ==================
$stmt = $conex->prepare("
    SELECT donante.* 
    FROM pieza 
    INNER JOIN donante ON donante.idDonante = pieza.Donante_idDonante 
    WHERE pieza.idPieza = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$donante = $stmt->get_result()->fetch_array();



// ================== PDF ==================
class PDF extends FPDF {

    function Header() {
        $this->SetFillColor(44,62,80);
        $this->Rect(0,0,210,40,'F');

        $this->SetTextColor(255);
        $this->SetFont('Arial','B',18);
        $this->SetY(12);
        $this->Cell(0,8,utf8_decode('Museo de la Ciudad de San Cristóbal'),0,1,'C');

        $this->SetFont('Arial','',12);
        $this->Cell(0,6,utf8_decode('Detalles de la Pieza'),0,1,'C');
        $this->Ln(10);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(120);
        $this->Cell(0,10,'Página '.$this->PageNo(),0,0,'C');
    }

    function SectionTitle($title) {
        $this->SetFillColor(230,240,250);
        $this->SetFont('Arial','B',13);
        $this->SetTextColor(44,62,80);
        $this->Cell(0,10,utf8_decode($title),0,1,'L',true);
        $this->Ln(2);
    }

    // 🔥 FUNCIÓN CLAVE
    function DataRow($label, $value, $labelWidth = 50) {

        $x = $this->GetX();
        $y = $this->GetY();

        $this->SetFont('Arial','B',10);
        $this->SetTextColor(52,73,94);
        $this->MultiCell($labelWidth,6,utf8_decode($label),0,'L');

        $labelHeight = $this->GetY() - $y;

        $this->SetXY($x + $labelWidth, $y);
        $this->SetFont('Arial','',10);
        $this->SetTextColor(20);
        $this->MultiCell(0,6,utf8_decode($value ?? '-'),0,'L');

        $valueHeight = $this->GetY() - $y;
        $this->SetY($y + max($labelHeight, $valueHeight) + 1);
    }

    function DrawBox($x,$y,$w,$h) {
        $this->SetDrawColor(200);
        $this->Rect($x,$y,$w,$h);
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true,20);

// ================== DATOS PIEZA ==================
$pdf->SectionTitle('Datos de la Pieza');

$y = $pdf->GetY();
$pdf->DrawBox(10, $y-2, 95, 95);

$pdf->SetX(12);
$pdf->DataRow('N° de inventario:', $pieza['num_inventario']);
$pdf->SetX(12);
$pdf->DataRow('Estado de conservación:', $pieza['estado_conservacion']);
$pdf->SetX(12);
$pdf->DataRow('Fecha de ingreso:', $pieza['fecha_ingreso']);
$pdf->SetX(12);
$pdf->DataRow('Fecha de carga:', $pieza['fechaCarga']);
$pdf->SetX(12);
$pdf->DataRow('Cantidad:', $pieza['cantidad_de_piezas']);
$pdf->SetX(12);
$pdf->DataRow('Clasificación:', ucfirst($pieza['clasificacion']));

// Observación
$pdf->SetX(12);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(0,6,utf8_decode('Observación:'),0,1);
$pdf->SetX(12);
$pdf->SetFont('Arial','',9);
$pdf->MultiCell(90,5,utf8_decode($pieza['observacion'] ?? '-'));

// ================== CLASIFICACIÓN ==================
$pdf->SetY($y);
$pdf->SetX(110);
$pdf->DrawBox(110, $y-2, 90, 95);

$pdf->SetX(112);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,6,utf8_decode('Clasificación: '.ucfirst($clasificacion)),0,1);
$pdf->Ln(1);

$pdf->SetFont('Arial','',9);

if (isset($campos_visibles[$clasificacion])) {
    foreach ($campos_visibles[$clasificacion] as $campo => $label) {
        if (!empty($clasificacion_data[$campo])) {
            $pdf->SetX(112);
           $pdf->DataRow($label . ':', $clasificacion_data[$campo], 50);

        }
    }
}

$pdf->SetY($y + 100);

if (isset($clasificacion_data['descripcion']) && !empty($clasificacion_data['descripcion'])) {
    $pdf->Ln(3);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(0, 6, utf8_decode('Descripción de la clasificación:'), 0, 1);
    $pdf->SetFont('Arial', '', 9);
    $pdf->MultiCell(0, 5, utf8_decode($clasificacion_data['descripcion']));
}


// ================== IMAGEN ==================
if (!empty($pieza['archivoimagen']) && file_exists('../imagenes/'.$pieza['archivoimagen'])) {

    $pdf->SectionTitle('Imagen de la Pieza');

    $ruta = '../imagenes/' . $pieza['archivoimagen'];

    // OBTENER TAMAÑO REAL DE LA IMAGEN
    list($w, $h) = getimagesize($ruta);

    // ANCHO DESEADO
    $imgWidth = 80;

    // CALCULAR ALTO PROPORCIONAL
    $ratio = $h / $w;
    $imgHeight = $imgWidth * $ratio;

    // CENTRAR IMAGEN
    $x = (210 - $imgWidth) / 2;
    $y = $pdf->GetY();

    if ($pdf->GetY() + $imgHeight > 260) {
    $pdf->AddPage();
    $y = $pdf->GetY();
        }
    // INSERTAR IMAGEN
    $pdf->Image($ruta, $x, $y, $imgWidth, $imgHeight);

    // MOVER CURSOR DEBAJO DE LA IMAGEN
    $pdf->SetY($y + $imgHeight + 5);
}



// ================== DONANTE ==================
$pdf->SectionTitle('Datos del Donante');
$pdf->DrawBox(10, $pdf->GetY()-2, 190, 25);
$pdf->SetX(12);
$pdf->DataRow('Nombre:', $donante['nombre'].' '.$donante['apellido']);
$pdf->SetX(12);

$fecha = trim($donante['fecha']) ?: '(donante anónimo)';
$pdf->DataRow('Fecha:', $fecha);

// ================== OUTPUT ==================
$pdf->Output('D','Pieza_'.$pieza['num_inventario'].'.pdf');
