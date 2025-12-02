<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contador</title>
</head>
<body>
    <form method="post" action="">
    <input type="text" name="numfinal">Insira um número:</input><br><br>
    <input type="submit" value="CONTAR"></input>

    </form>   
</body>
</html>

<?php
 if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $numfinal = $_POST["numfinal"];

    $contador ="1";
   while($contador<= $numfinal){
    echo "$contador<br>";
    $contador ++;
   }
}

?>