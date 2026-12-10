<?php
/**MODULO
 * @param string $numStr
 * @return int $suma
 */
function sumaDigitos($numero){
    $suma = 0;
    $numStr = $numero;

    for($i = 0; $i < strlen($numStr); $i++){
        $suma += (int)$numStr[$i];
    }

    return $suma;
}
//PROGRAMA //
// int $num , $sum//
echo"ingrse un numero entero de cuatro digitos: ";
$num =trim(fgets(STDIN));
if( strlen($num) != 4 || !is_numeric($num)){
    echo"debe ingresar un numero de cuatro digitos:";
}else {
    $sum = sumaDigitos($num);
}
echo"la suma de los digitos es: ".$sum;
?>
