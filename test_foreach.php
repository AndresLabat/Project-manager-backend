<?php

$a = 5;
$b = "hola";
$c = true;
$nums = [1,2,3];
$user = ['name'=>'Ana', 'age'=>30];
$nums[] = 4;
$user['city'] = 'Madrid';
$user[] = 0;
$age = null;
$role = 'no';

foreach ($nums as $value) {
    "Valor: $value\n";
}

foreach ($user as $key => $value) {
    "$key => $value\n";
}

// if ($age >= 18) {
//     echo "Eres mayor de edad\n";
// } elseif ($age >= 13) {
//     echo "Eres un adolescente\n";
// }

// if (!$age){
//     echo "No tienes edad\n";
// }

// switch ($role) {
//     case 'admin': 
//         echo "Eres admin\n"; 
//         break;
//     case 'user': 
//         echo "Eres un user plano y simple\n"; 
//         break;
//     default: 
//         echo "No eres nada\n";
//         break;
// }

// echo "Role actual: $role\n";

//   for ($i=0; $i<3; $i++) {
//     echo "Valor: $i\n $role\n";
//   }

foreach ($nums as $n) {
    echo "Valor: $n\n";
    echo "Role actual: $role\n";
    echo "--------------------------------\n";
}
//   function greet(string $name, int $times = 1): string {
//     return str_repeat("Hola $name\n", $times);
// }