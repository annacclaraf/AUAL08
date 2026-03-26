<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="pt-br">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercícios de Revisão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="row">
              <div class="row">
            <div class="col-4">

                <div class="card shadow">
                    <div class="card-body">
                        <form action="recebeDados1.php" method="POST">
                            <h1>Sistema de Pedidos com Adicionais</h1>
                            <div class="mb-3">
                                <label for="campoNome" class="form-label">Insira o seu nome:
                                </label>
                                <input type="text" class="form-control" id="campoNome" name="txtNome">
                            </div>
                            <h1>Escolhas seus adicionais:</h1>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="bacon" id="checkBacon" name="adicionais[]">
                                <label class="form-check-label" for="checkBacon">
                                    Bacon: R$ 3,00
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="cheddar" id="checkCheddar" name="adicionais[]">
                                <label class="form-check-label" for="checkCheddar">
                                    Cheddar Cremoso: R$ 2,50
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Cebola" id="checkCebola" name="adicionais[]">
                                <label class="form-check-label" for="checkCebola">
                                    Cebola Caramelizada: R$ 2,00
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Ham" id="checkHam" name="adicionais[]">
                                <label class="form-check-label" for="checkHam">
                                    Hambúrguer Extra: R$ 5,00
                                </label>
                            </div>
                            <div class="row text-center p-4  vstack gap-3">
                               
                                <button type="submit" class="btn btn-danger">Enviar</button>
                                 <button type="reset" class="btn btn-warning">Limpar Dados</button>
                            </div>
                            
                        </form>
                                
                    </div>
                    
                </div>
                






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>