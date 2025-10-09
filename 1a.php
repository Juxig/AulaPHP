<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php
if(isset($_REQUEST["abc"])){
    $nome = $_REQUEST["cliente"];
    $sexo = $_REQUEST["sexo"];
    $valorcompra = $_REQUEST["valorcompra"];

    if ($sexo === "F"){
        $desconto = 20;
    }
    else{
        $desconto = 5;
    }
    $valtotal = $valorcompra-(($desconto/100)*$valorcompra);
}

echo "Nome do cliente $nome, sexo $sexo, valor da compra $valorcompra, desconto de $desconto% e o valor total descontado: $valtotal"
?>
    
</body>
</html>