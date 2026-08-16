<?php
$nomeCompleto = $_POST['nomeCompleto'];
$idade = $_POST['idade'];
$profissao = $_POST['profissao'];
$salarioPretendido = $_POST['salarioPretendido'];
$experienciaAnterior = $_POST['experienciaAnterior'];

echo "Dados do candidato:<br>";
echo "Nome completo: ".$nomeCompleto.". <br>";
echo "Idade: ".$idade.". <br>";
echo "Profissão: ".$profissao.". <br>";
echo "Pretensão salarial: ".$salarioPretendido.". <br>";
echo "Experiências anteriores: ".$experienciaAnterior.". <br><br>";
echo "Prezado(a), ".$nomeCompleto."! O seu cadastro foi realizado com sucesso. Registramos sua profissão de ".$profissao." e suas experiências anteriores: ".$experienciaAnterior.".";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <title>Dados enviados com sucesso!</title>
</head>
<body class="w3-container">
    <br>
    <a href="http://localhost/Agenda2/cadastro.html">
        <button style="cursor: pointer;" type="button">Voltar ao formulário</button>
    </a>
</body>
</html>
