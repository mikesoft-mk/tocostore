<?php
require_once("../config/connection.php");
require_once("./fpdf/fpdf.php");
$conn = Connection::getConnection();
// Recibir fechas del formulario
// Recibir fechas del formulario
$buscarprod = $_POST['buscarprod'] ?? null;
// Consulta con placeholders
$sql = "SELECT p.idproducto, p.nombreproducto, p.precioproducto, p.stock, p.idproveedor, pv.nombresprov, p.idcategoria, c.nombrecategoria FROM producto p INNER JOIN proveedor pv ON p.idproveedor = pv.idproveedor INNER JOIN categoria c ON p.idcategoria = c.idcategoria WHERE nombreproducto LIKE :buscarprod";

// Preparar
$stmt = $conn->prepare($sql);

// Ejecutar pasando los parámetros
$stmt->execute([
    ':buscarprod' => "%$buscarprod%"
]);

$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pdf = new FPDF("L","mm","Letter");
$pdf->AliasNbPages();
$pdf->AddPage();

// --- Cinta de fondo ---
$pdf->SetFillColor(227,41,0); // azul claro
$pdf->Rect(10, 8, 260, 20, 'F'); // rectángulo (x,y,ancho,alto,'F' = filled)

// --- Logo ---
$pdf->Image('../../public/images/carrito-de-compras.png', 12, 10, 15); // logo en la esquina

// --- Texto al lado del logo ---
$pdf->SetFont("Arial","B",18);
$pdf->SetTextColor(0,51,102); // azul oscuro
$pdf->SetXY(30, 12); // mover cursor al lado del logo
$pdf->Cell(0,10,"Tienda TocoStore",0,1,"L");
$pdf->Cell(0,25,"Reporte de Ventas",0,0,"L");

// --- Línea decorativa debajo ---
$pdf->SetDrawColor(0,51,102);
$pdf->SetLineWidth(1);
$pdf->Line(10, 30, 270, 30);

$pdf->Ln(20);


// Encabezados de tabla
$pdf->SetFont("Arial","B",10);
$pdf->SetFillColor(230,230,230); // gris claro
$pdf->Cell(10,8,"ID",1,0,"C",true); 
$pdf->Cell(80,8,"Nombre del Prod.",1,0,"C",true); 
$pdf->Cell(25,8,"Precio X Unid.",1,0,"C",true); 
$pdf->Cell(25,8,"Stock",1,0,"C",true); 
$pdf->Cell(25,8,"Id Proveedor",1,0,"C",true);
$pdf->Cell(30,8,"Name Proveedor",1,0,"C",true); 
$pdf->Cell(25,8,"Id Categoria",1,0,"C",true); 
$pdf->Cell(30,8,"Name Categoria",1,1,"C",true);  

$pdf->SetFont("Arial","",11);
//$totalGeneral = 0;
// Datos
$pdf->SetFont("Arial","",9);
foreach ($resultado as $fila) { 
    $pdf->Cell(10,8,$fila['idproducto'],1,0,"C"); 
    $pdf->Cell(80,8,$fila['nombreproducto'],1,0,"C"); 
    $pdf->Cell(25,8,$fila['precioproducto'],1,0,"C"); 
    $pdf->Cell(25,8,$fila['stock'],1,0,"C"); 
    $pdf->Cell(25,8,$fila['idproveedor'],1,0,"C");
    $pdf->Cell(30,8,$fila['nombresprov'],1,0,"C");
    $pdf->Cell(25,8,$fila['idproveedor'],1,0,"C");
    $pdf->Cell(30,8,$fila['nombrecategoria'],1,1,"C");


         // acumular total
   // $totalGeneral += $fila['totalventa'];
}
/*$pdf->Ln(10);
$pdf->SetFont("Arial","B",12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,"TOTAL GENERAL DE VENTAS: ".$totalGeneral,0,1,"R");*/
// Pie de página
$pdf->SetY(-15); 
$pdf->SetFont("Arial","I",10); 
$pdf->SetTextColor(100);
$pdf->Cell(0,10,"Pagina ".$pdf->PageNo()."/{nb}",0,0,"C"); 

$pdf->Output(); 
?>