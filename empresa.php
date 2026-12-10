<?php
//PROGRAMA//
// int $suma,$cantSueldo//
// FLOAT $sueldo,$promSueldo//
//string $rta//
$cantEmpleado = 0;
$sum = 0;
do {
    echo "ingrese un sueldo: ";
    $sueldo = trim(fgets(STDIN));
    if($sueldo > 0){
        $sum += $sueldo;
        $cantEmpleado++;
    }
    echo "desea ingresar sueldo?(s/n): ";
    $rta = trim(fgets(STDIN));
} while ($rta == "s");
if($cantEmpleado > 0){
    $promSueldo = $sum / $cantEmpleado;
    
} else {
    echo "No se ingresaron sueldos validos.\n";
}
$promSueldo = $sum / $cantEmpleado;
echo"el promedio de los sueldos ingresados en la empresa es : ".$promSueldo."\n";
?>