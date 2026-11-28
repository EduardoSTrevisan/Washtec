<?php
    // Aqui eu crio o cliente SOAP usando o meu WSDL
    // location e o endereco do server.php que vai responder
    $client = new SoapClient("clientes.wsdl",
    ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

    // Aqui eu chamo a operacao consultarCliente mandando o CPF do cliente
    // o CPF tem que estar igual esta salvo no banco
    $resultado = $client->consultarCliente("000111555");

    // Aqui eu mostro na tela o que o servico devolveu
    echo "Resultado: ".$resultado;
?>
