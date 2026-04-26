<?php
include 'db.php';
header("content-type:text/csv");
header("content-disposition: attachment;filename=menu.csv");

$output=fopen("php://output",'w');
fputcsv($output,array("id","name","Description","price","category","image","user_id"));
$result=$conn->query("select * from menu");
while($row=$result->fetch_assoc())
fputcsv($output,$row);
?>