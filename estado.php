<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
</head>
<body>
    <?php

// Recebe o estado escolhido no formulário
$estado = isset($_GET["estado"]) ? $_GET["estado"] : "";

// Estrutura condicional SWITCH
switch ($estado) {

    case "AC":
        echo "<h2>Acre</h2>";
        echo "Capital: Rio Branco";
        break;

    case "AL":
        echo "<h2>Alagoas</h2>";
        echo "Capital: Maceió";
        break;

    case "AP":
        echo "<h2>Amapá</h2>";
        echo "Capital: Macapá";
        break;

    case "AM":
        echo "<h2>Amazonas</h2>";
        echo "Capital: Manaus";
        break;

    case "BA":
        echo "<h2>Bahia</h2>";
        echo "Capital: Salvador";
        break;

    case "CE":
        echo "<h2>Ceará</h2>";
        echo "Capital: Fortaleza";
        break;

    case "DF":
        echo "<h2>Distrito Federal</h2>";
        echo "Capital: Brasília";
        break;

    case "ES":
        echo "<h2>Espírito Santo</h2>";
        echo "Capital: Vitória";
        break;

    case "GO":
        echo "<h2>Goiás</h2>";
        echo "Capital: Goiânia";
        break;

    case "MA":
        echo "<h2>Maranhão</h2>";
        echo "Capital: São Luís";
        break;

    case "MT":
        echo "<h2>Mato Grosso</h2>";
        echo "Capital: Cuiabá";
        break;

    case "MS":
        echo "<h2>Mato Grosso do Sul</h2>";
        echo "Capital: Campo Grande";
        break;

    case "MG":
        echo "<h2>Minas Gerais</h2>";
        echo "Capital: Belo Horizonte";
        break;

    case "PA":
        echo "<h2>Pará</h2>";
        echo "Capital: Belém";
        break;

    case "PB":
        echo "<h2>Paraíba</h2>";
        echo "Capital: João Pessoa";
        break;

    case "PR":
        echo "<h2>Paraná</h2>";
        echo "Capital: Curitiba";
        break;

    case "PE":
        echo "<h2>Pernambuco</h2>";
        echo "Capital: Recife";
        break;

    case "PI":
        echo "<h2>Piauí</h2>";
        echo "Capital: Teresina";
        break;

    case "RJ":
        echo "<h2>Rio de Janeiro</h2>";
        echo "Capital: Rio de Janeiro";
        break;

    case "RN":
        echo "<h2>Rio Grande do Norte</h2>";
        echo "Capital: Natal";
        break;

    case "RS":
        echo "<h2>Rio Grande do Sul</h2>";
        echo "Capital: Porto Alegre";
        break;

    case "RO":
        echo "<h2>Rondônia</h2>";
        echo "Capital: Porto Velho";
        break;

    case "RR":
        echo "<h2>Roraima</h2>";
        echo "Capital: Boa Vista";
        break;

    case "SC":
        echo "<h2>Santa Catarina</h2>";
        echo "Capital: Florianópolis";
        break;

    case "SP":
        echo "<h2>São Paulo</h2>";
        echo "Capital: São Paulo";
        break;

    case "SE":
        echo "<h2>Sergipe</h2>";
        echo "Capital: Aracaju";
        break;

    case "TO":
        echo "<h2>Tocantins</h2>";
        echo "Capital: Palmas";
        break;

    default:
        echo "<h2>Selecione um estado válido.</h2>";
}

?>

<br><br>

<a href="estados.html">Voltar</a>


</body>
</html>

