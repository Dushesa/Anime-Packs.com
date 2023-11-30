<?php
$par1_ip = "192.168.1.110";
$par2_name = "root";
$par3_p = "";
$par4_db = "a120585_db";

$induction = mysqli_connect($par1_ip,$par2_name,$par3_p,$par4_db); 

if ($induction == false)
{
    echo "eror to data connect";
}
?>