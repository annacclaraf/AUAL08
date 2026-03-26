<?php
$name = $_POST['txtNome'];
$valor = 20;
$valorfinal = 0;
$adicionais = $_POST['adicionais'] ?? [];

for ($i = 0; $i < count($adicionais); $i++) {

    if ($adicionais[$i] == "bacon") {
        $valorfinal += 3.00;
    }

    else if ($adicionais[$i] == "cheddar") {
        $valorfinal += 2.50;
    }

    else if ($adicionais[$i] == "Cebolacar") {
        $valorfinal += 2.00;
    }

    else if ($adicionais[$i] == "Hamb") {
        $valorfinal +=  5.00;
    }
}
$valorfinal += $valor;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
   
</head>

<body>

    <div class="d-flex p-2 mx-auto p-2 row text-center" style="width: 200px;">
        <div class="card shadow ">
            <div class="card-body">
                <div class="res">
                    <?php echo "Nome do Cliente:"?>
                    <?php echo $name?>
                    <br>

                    
                    <?php echo "Valor a pagar: " ?>
                    <?php echo number_format($valorfinal, 2, ',', '.'); ?>
                    <br>
                   
                    <br>
                    <br>
                    <a href="index.php">
                        <button type="button" class="btn btn-primary">Voltar</button>
                    </a>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
       

</body>

</html>