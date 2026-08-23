<?php
$nome = $_POST['Nome'];
$valor = $_POST['ValorCompra'];
$pagamento = $_POST['Pag'];
$desconto = 0;
if ($pagamento == "deposito") {

    $desconto = 10;

} elseif ($pagamento == "boleto") {

    $desconto = 8;

} elseif ($pagamento == "cartaoCredito") {

    $desconto = 0;

}

$valorDesconto = $valor * ($desconto / 100);
$valorFinal = $valor - $valorDesconto;

if ($pagamento == "deposito") {

    $formaPagamento = "Depósito";

} elseif ($pagamento == "boleto") {

    $formaPagamento = "Boleto";

} else {

    $formaPagamento = "Cartão de crédito";

}

$valorFormatado = number_format($valor, 2, ',', '.');
$descontoFormatado = number_format($valorDesconto, 2, ',', '.');
$valorFinalFormatado = number_format($valorFinal, 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Resultado da Compra</title>

    <link rel="stylesheet"
          href="https://www.w3schools.com/w3css/4/w3.css">

</head>
<body>
 <div class="w3-container w3-brown w3-center w3-padding-32">
        <h1>Madeira e Cia Ltda.</h1>
        <p>Resultado da compra</p>
    </div>
            <h2 class="w3-text-brown">
                Dados da compra
            </h2>
            <p>
                <b>Cliente:</b>
                <?php echo htmlspecialchars($nome); ?>
            </p>

            <p>
                <b>Valor da compra:</b>
                R$ <?php echo $valorFormatado; ?>
            </p>

            <p>
                <b>Forma de pagamento:</b>
                <?php echo $formaPagamento; ?>
            </p>

            <p>
                <b>Desconto:</b>
                <?php echo $desconto; ?>%
            </p>

            <p>
                <b>Valor do desconto:</b>
                R$ <?php echo $descontoFormatado; ?>
            </p>

                <h2>
                    Valor final:
                    R$ <?php echo $valorFinalFormatado; ?>
                </h2>

            </div>

            <a href="madeira.php"class="w3-button w3-brown w3-block">
 Nova compra

            </a>

        </div>

    </div>

</body>
<!--*ajuste: O sistema subtraía um valor fixo em vez de calcular a porcentagem correta do desconto.
Primeiro calcula-se o valor em reais ($valor * ($desconto / 100)) e depois subtrai-se do total.-->
</html>

