<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <title>Madeira e Cia Ltda.</title>
</head>

<body>

    <div class="w3-container w3-brown w3-center">
        <h1>Madeira e Cia Ltda.</h1>
        <p>Promoção de Aniversário</p>
    </div>

    <div class="w3-container w3-padding">

        <form action="processamadeira.php" method="POST">

            <label for="Nome">Nome do cliente:</label>

            <input
                class="w3-input w3-border w3-margin-bottom"
                type="text"
                id="Nome"
                name="Nome"
                placeholder="Digite seu nome"
                required
            >

            <label for="ValorCompra">Valor da compra:</label>

            <input
                class="w3-input w3-border w3-margin-bottom"
                type="number"
                id="ValorCompra"
                name="ValorCompra"
                placeholder="Digite o valor da compra"
                step="0.01"
                required
            >

            <label for="Pag">Forma de pagamento:</label>

            <select
                class="w3-select w3-border w3-margin-bottom"
                id="Pag"
                name="Pag"
                required
            >
                <option value="">Selecione uma opção</option>

                <option value="deposito">
                    Depósito
                </option>

                <option value="boleto">
                    Boleto
                </option>

                <option value="cartaoCredito">
                    Cartão de crédito
                </option>
            </select>

            <button
                type="submit"
                >
                Calcular desconto
            </button>

        </form>

        <div class="w3-panel w3-light-grey w3-margin-top">

            <strong>Promoção:</strong><br>

            Depósito: 10% de desconto<br>
            Boleto: 8% de desconto<br>
            Cartão de crédito: sem desconto

        </div>

    </div>

</body>
</html>