<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// Recebe o JSON que o app mandou (o agendamento que estava no SQLite)
$dados = json_decode(file_get_contents("php://input"));

if (isset($dados->idusuarios) && isset($dados->tipo_agendamento)) {

    try {
        // A API nao acessa mais o banco direto
        // ela chama o servico SOAP, e o servico e que grava no PostgreSQL
        $client = new SoapClient("../soap_clientes/clientes.wsdl",
        ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

        $resultado = $client->criarAgendamento(
            $dados->idusuarios,
            $dados->tipo_agendamento,
            $dados->data_agendamento,
            $dados->hora_agendamento,
            $dados->observacoes,
            isset($dados->idpedido) ? $dados->idpedido : null
        );

        // O servico ja devolve o JSON pronto, eu so repasso para o app
        echo $resultado;

    } catch (Exception $e) {
        echo json_encode(["erro" => true, "mensagem" => "Erro no servidor: servico indisponivel."]);
    }

} else {
    echo json_encode(["erro" => true, "mensagem" => "Faltam dados."]);
}
?>
