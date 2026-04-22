

<?php

$num1 = $_POST["num1"];
$num2 = $_POST["num2"];
$operation = $_POST["operation"];
$resultado = 0;

switch ($operation) {
    case "+":
       $resultado = $num1 + $num2;
        break;
    case "-":
         $resultado = $num1 - $num2;
        break;
    case "*":
        $resultado = $num1 * $num2;
        break;

      case "/":
   if($num2 != 0){
   $resultado = $num1 / $num2;
   }


   else{
    $resultado="Conta invalída, divisão por zero";
   }
break;

}

?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Resultado</title>
  <link rel="stylesheet" href="style2.css">
</head>
<body>
 
    <div class="resultado">
    <h1>RESULTADO</h1>
    </div>
    <div class="numero">
    <?php echo $resultado?>
    </div>

    
   <img class= "robozin "src="./robo ed.png" alt="./robo ed.png">




</body>
</html>

