<?php
require('html_table.php');
require '../.././constants/db_config.php';
require '../constants/check-login.php';

if ($user_online == "true") {
if ($myrole == "employee") {
}else{
header("location:../");		
}
}else{
header("location:../");	
}

$conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT * FROM tbl_users WHERE member_no = '$myid'");
$stmt->execute();
$result = $stmt->fetchAll();

foreach($result as $row)
{
$mygender = $row['gender'];
$myemail = $row['email'];
$mycountry = $row['country'];
$mycity = $row['city'];
$mystreet = $row['street'];
$myzip = $row['zip'];

}

$pdf=new PDF_HTML_Table();
$pdf->AddPage();
$pdf->SetTitle(''.$myfname.' '.$mylname.' CV');
$pdf->SetFont('Arial','B',25);
$pdf->SetDrawColor(79,129,188);
$pdf->SetFillColor(79,129,188);
$pdf->SetTextColor(255,255,255);


$pdf->Ln(30);

$pdf->SetFont('Arial','B',20);
$pdf->SetDrawColor(255,255,255);
$pdf->SetFillColor(252,51,5);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,9,'AGENCIA DE EMPLEO YAVIRAC',0,0,'C',true);

$pdf->Ln(9);

$pdf->SetFont('Arial','B',15);
$pdf->SetDrawColor(255,255,255);
$pdf->SetFillColor(252,51,5);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,9,'CERTIFICADO DE REGISTRO',0,0,'C',true);

$pdf->Ln(20);

$pdf->SetTitle(''.$myfname.' '.$mylname.' CV');
$pdf->SetFont('Arial','B',25);
$pdf->SetDrawColor(0,99,168);
$pdf->SetFillColor(0,99,168);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(0,10,''.$myfname.' '.$mylname.'',1,1,'C',true);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,9,''.$mytitle.'',1,1,'C',true);


$pdf->Ln(90);

$pdf->SetFont('Arial','B',20);
$pdf->SetDrawColor(255,255,255);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,9,'USTED SE HA REGISTRADO DE MANERA EXITOSA!!!',0,0,'C',true);

$pdf->Ln(74);

$pdf->SetFont('Arial','B',9);
$pdf->SetDrawColor(255,255,255);
$pdf->SetFillColor(255,255,255);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(80,9,'Nota de descargo: La informacion contenida en este documento es responsabilidad unica del titular. Cualquier alteracion de',1,1,'L',true);
$pdf->Cell(80,1,'dicha informacion puede ocasionar sanciones.',1,1,'L',true);

$stmt = $conn->prepare("SELECT * FROM tbl_referees WHERE member_no = '$myid'");
$stmt->execute();
$result = $stmt->fetchAll();

foreach($result as $row)
{
   

}


$pdf->Output(''.$myfname.' '.$mylname.' registro.pdf', 'I');
?>