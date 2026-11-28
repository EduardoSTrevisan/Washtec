<?php


require_once '../config/conexao.php';
verificar_acesso_geral();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erro: ID do pedido não fornecido.");
}

$id_pedido = $_GET['id'];


$pagina = $_GET['pagina'] ?? 1;


try {
    // Agora a exclusao nao apaga mais direto no banco
    // ela chama o servico SOAP, e o servico e que apaga no PostgreSQL
    $client = new SoapClient("../soap_clientes/clientes.wsdl",
    ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

    // Chamo a operacao excluirPedido mandando o numero do pedido
    $resultado = $client->excluirPedido($id_pedido);

    // O servico devolve um texto JSON, transformo em array
    $dados = json_decode($resultado, true);

    if ($dados['erro'] == false) {
        header("Location: ../adminRelatorio.php?status=excluido_sucesso&pagina=" . $pagina);
        exit();
    } else {
        die("Erro ao excluir o pedido: " . $dados['mensagem']);
    }

} catch (Exception $e) {
    // Cai aqui se nao conseguir falar com o servico
    die("Erro ao chamar o servico: " . $e->getMessage());
}
?>
