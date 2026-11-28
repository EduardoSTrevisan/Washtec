<?php
// 1. Cabeçalhos obrigatórios para a API funcionar com o React Native (CORS e JSON)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// 2. Recebe o JSON que o React Native enviou pelo fetch()
$dados_recebidos = json_decode(file_get_contents("php://input"));

// Verifica se o email e a senha vieram na requisição
if (isset($dados_recebidos->email) && isset($dados_recebidos->senha)) {

    try {
        // 3. A API nao acessa mais o banco direto
        // ela chama o servico SOAP, o MESMO que o site (web) usa para fazer login
        $client = new SoapClient("../soap_clientes/clientes.wsdl",
        ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

        $resultado = $client->login($dados_recebidos->email, $dados_recebidos->senha);

        // 4. O servico ja devolve o JSON pronto (erro, mensagem e usuario)
        // entao eu so repasso ele para o app
        echo $resultado;

    } catch (Exception $e) {
        echo json_encode(["erro" => true, "mensagem" => "Erro no servidor: servico indisponivel."]);
    }

} else {
    echo json_encode(["erro" => true, "mensagem" => "Dados incompletos. Informe e-mail e senha."]);
}
?>
