<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// Home e Agendamento do app: pedidos prontos esperando entrega

// Recebe o JSON que o app mandou (o id do usuario logado)
$dados = json_decode(file_get_contents("php://input"));

if (isset($dados->idusuarios)) {

    try {
        // A API nao acessa mais o banco direto
        // ela chama o servico SOAP, e o servico e que busca no PostgreSQL
        $client = new SoapClient("../soap_clientes/clientes.wsdl",
        ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

        $resultado = $client->pedidosFinalizados($dados->idusuarios);

        // O servico ja devolve o JSON pronto, eu so repasso para o app
        echo $resultado;

    } catch (Exception $e) {
        echo json_encode(["erro" => true, "mensagem" => "Erro no servidor: servico indisponivel."]);
    }

} else {
    echo json_encode(["erro" => true, "mensagem" => "Usuario nao identificado."]);
}
?>
