<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// Recebe o JSON que o app mandou
$dados = json_decode(file_get_contents("php://input"));

if (isset($dados->nome) && isset($dados->email) && isset($dados->senha) && isset($dados->cpf)) {

    // O app manda quer_entrega como true/false, o servico recebe '1' ou '0'
    $quer_entrega = '1';
    if (isset($dados->quer_entrega) && $dados->quer_entrega == false) {
        $quer_entrega = '0';
    }

    try {
        // A API nao acessa mais o banco direto
        // ela chama o servico SOAP, o MESMO que o site (web) usa para cadastrar
        $client = new SoapClient("../soap_clientes/clientes.wsdl",
        ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

        // O app nao pede cidade no cadastro, entao mando vazio
        $resultado = $client->cadastrarCliente($dados->nome, $dados->email, $dados->senha, $dados->telefone, $dados->cpf, '', $quer_entrega);

        // O servico ja devolve o JSON pronto, eu so repasso para o app
        echo $resultado;

    } catch (Exception $e) {
        echo json_encode(["erro" => true, "mensagem" => "Erro no servidor: servico indisponivel."]);
    }

} else {
    echo json_encode(["erro" => true, "mensagem" => "Dados incompletos enviados pelo aplicativo."]);
}
?>
