<?php
 
$contador2 = 1;
$contador = 1;

while($contador2 <=10){
    $contador=0;
    echo "<br>";

    while($contador<=10){
    $resultado = $contador2 * $contador;
    echo " $contador2 x ".$contador." = ".$resultado."<br>";
    $contador++;
    }
    
    $contador2++;
}
 
 
?>