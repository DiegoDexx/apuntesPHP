<?php

function impar($num): bool {
    $esPar = $num % 2 == 0;
    return !$esPar;
}


function fizzBuzz(): void{
    $result = "";

     echo "==== FIZZBUZZ EXERCISE ==== \n";

    for( $i = 1; $i <= 100 ; $i ++){
        $result = ( $i % 3 == 0 && $i % 5 == 0) ? "fizzbuzz" : 
                  ( $i % 3 == 0 ? "fizz" : 
                  ( $i % 5 == 0 ? "buzz" : "no fizzbuzz" ) );

        
       
        echo $i . " -> " . $result . "\n"; 
    }

}

function sumatoriaArray(array $numeros){
    $total = 0;

    for( $j = 0; $j < count($numeros) ; $j++){
         $total += $numeros[$j];
    }

    return  $total;

}

function elMayor(array $numeros){
    $arrayComparacion = [];
   

    for( $j = 0; $j < count($numeros) ; $j++){

        if( count($arrayComparacion) == 0 || $numeros[$j] > $arrayComparacion[0]){
            $arrayComparacion = [ $numeros[$j] ];
        }
    }

    return $arrayComparacion[0];
}

function sumarPares(array $numeros) {
    $arrayPares = [];
    $total = 0;

    for( $i = 0; $i< count( $numeros); $i++){
            if( $numeros[$i] % 2 === 0){
                $arrayPares[] = $numeros[$i];
            }
    }

    for( $j = 0; $j < count($arrayPares); $j++ ) {
        $total += $arrayPares[$j];
    }

    return $total;
}

function reverseWord(string $word){
    $strlenght = strlen($word);
    $cadenaInvertida = "";

    for ($i = $strlenght - 1; $i >= 0; $i--){
        $cadenaInvertida .= $word[$i];
    }

    return $cadenaInvertida;
}

function esPalindroma(string $word){
     $invertida = reverseWord($word);
     $esPalindroma = false;
     $texto = "";
    

     for ( $j = 0; $j < strlen($word); $j++){
         if( $word[$j] != $invertida[$j]){
             $esPalindroma = true;

         }
        
     }

   $texto = $esPalindroma ? "no es palíndroma" : "es palíndroma";

   return $texto;
}

function groupByType(array $data){

$array_reference=[
    "numbers" =>  [],
    "chars" => []
];

    for($i = 0; $i < count($data); $i++){

        (is_numeric($data[$i]) ) ? 
            $array_reference["numbers"][] = $data[$i] :
            $array_reference["chars"][] = $data[$i];
        
        
    }

    return $array_reference;

}



function sortByAge(array $ages, array $names): array {

    $users_length = count($ages); // total de elementos
    $ordenado = [];          // aquí se guardan los mayores en cada pasada


    // Bucle externo: cada vuelta "fija" el mayor que queda al final
    for ($i = 0; $i < $users_length; $i++) {

        // Bucle interno: recorre hasta el último índice sin ordenar
        // El límite disminuye porque el mayor ya quedó al final en cada pasada
        for ($j = 0; $j < $users_length - 1 - $i; $j++) {

            // Intercambio si el actual es mayor que el siguiente
            if ($ages[$j] > $ages[$j + 1]) {
                $temp = $ages[$j];
                $ages[$j] = $ages[$j + 1];
                $ages[$j + 1] = $temp;
            }

            // Esta condición se cumple en la ÚLTIMA iteración del bucle interno
            // En ese momento, el mayor de los que quedan está en $ages[$j + 1]
            if ($j == $users_length - 2 - $i && $names[$j + 1] !== null) {
                // Se guarda el mayor de esta pasada con el nombre correspondiente
              $ordenado[] = [
                    'name' => $names[$j + 1],
                    'age' => $ages[$j + 1]
                ];
                // Se elimina el nombre para no volver a usarlo
                $names[$j + 1] = null;
                
            }
        }
    }

    // Cuando terminan las pasadas, queda el menor al inicio
    // Se añade para completar el orden
    if ($users_length > 0) {
        $ordenado[] = [
            'name' => $names[0],
            'age' => $ages[0]
        ];
    }

    return $ordenado; // Devuelve en orden descendente (mayor -> menor)
}

function triangle($size){  // imprime un triángulo de asteriscos de altura $size
    for($i = 0; $i <= $size; $i++){ 
 
        for ( $j = 1; $j <= $size - $i; $j++ ){ // espacios por filas decreccientes
            echo " ";
        }

        for ( $k = 1 ; $k <= (2 * $i - 1); $k++){ // asteriscos en filas ascendentes
            echo "*";
        }
        
        echo "\n";

    }
}






echo impar(3);
 fizzBuzz(); 
 echo "==== SUMATORIA ==== \n ";
echo sumatoriaArray([23, 10, 5, 1]);
 echo "==== MAYOR ==== \n ";
echo elMayor([4, 10, 5, 78]);
echo "==== SUMATORIA DE PARES ==== \n";
echo sumarPares([2,5,3,4,10]);
echo "\n ==== PALÍNDROMA ==== \n";
echo "hola es palindroma? " . esPalindroma("hola"). "\n";
echo "salas es palindroma? " . esPalindroma("salas");
echo "\n ==== ARRAY AGRUPADO ====\n";
echo "\t ". print_r(groupByType([1, "a", 2, "b", 3, "c"]), true);

    $users=[
        "user1" =>[
            "name"=>"John",
            "surname"=>"Doe",
            "age"=>16
        ],
         "user2" =>[
            "name"=>"Adrian",
            "surname"=>"Doe",
            "age"=>34
        ],
    
        "user3" =>[
            "name"=>"José",
            "surname"=>"Lee",
            "age"=>20
        ],
        "user4" =>[
            "name"=>"Mao",
            "surname"=>"Xinping",
            "age"=>54
        ],
    
    ];
echo "<pre>";
print_r(sortByAge( array_column($users, 'age'), array_column($users, 'name')) );
echo "</pre>";

echo "====== TRIANGULO ===== \n";
triangle(5);

//como compilo o veo el resultado de este archivo?




?>