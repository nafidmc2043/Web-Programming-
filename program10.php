<?php

$a=array("Binshad"=>54,"shamas"=>50,"Rishan"=>7,"sara"=>8);
echo"<h1> Array before sorting </h1><br>";

print_r($a);
echo"<br";
asort($a);

echo "<br><h1> array after ascending sorting </h1> <br>";
print_r($a);
echo"<br>";
ksort($a);
echo"<br><h1> Array after descending sorting </h1> <br>";
print_r($a);

?>
