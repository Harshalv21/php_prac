<?php
include 'db.php';
require 'vendor/autoload.php';
$result=$conn->query("select * from menu");

$pdf=new TCPDF();
$pdf->AddPage();
$pdf->SetFont('times','I',14);
$pdf->Cell(0,10,'menu',0,1,'C');

$html='<table>
    <tr>
      <td>Id</td>
      <td>Name</td>
      <td>Description</td>
      <td>Price</td>
      <td>Category</td>
      <td>User Id</td>
    </tr>';
    while($row=$result->fetch_assoc()){
      $html.= '<tr>
      <td>'. $row['id'] .'</td>
      <td>'. $row['name'] .'</td>
      <td>'. $row['Description'] .'</td>
      <td>'. $row['price'] .'</td>
      <td>'. $row['category'] .'</td>
      <td>'. $row['user_id'] .'</td>
    </tr>';
    }
    $html .='</html>';

    $pdf->writeHtml($html,true,false,true,false,"");
    $pdf->output('menu.pdf','D');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <table>
    <tr>
      <td>Id</td>
      <td>Name</td>
      <td>Description</td>
      <td>Price</td>
      <td>Category</td>
      <td>User Id</td>
    </tr>

    <tr>
      <td>'. $row['id'] .'</td>
      <td>'. $row['name'] .'</td>
      <td>'. $row['Description'] .'</td>
      <td>'. $row['price'] .'</td>
      <td>'. $row['category'] .'</td>
      <td>'. $row['user_id'] .'</td>
    </tr>

  </table>
</body>
</html>