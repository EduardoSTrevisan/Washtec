<?php


require_once '../config/conexao.php';
verificar_acesso_geral(); 


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    
    if (empty($_POST['id_cliente'])) {
         die("Erro: Cliente não selecionado ou nome inválido. Use a lista de sugestões. <a href='../novoPedido.php'>Voltar</a>");
    }
    
    $id_cliente = $_POST['id_cliente'];
    $id_funcionario = $_SESSION['id_funcionario']; 
    $tipoServico = $_POST['tipoServico'];
    $tipoPeca = $_POST['tipoPeca'];
    $tamanho = $_POST['tamanho'];
    $Pcor = $_POST['Pcor'];
    $Scor = $_POST['Scor'];
    $observacoes_item = $_POST['observacoes']; 
    
   
    if (empty($id_cliente) || empty($tipoPeca)) {
        die("Erro: Cliente e Tipo da Peça são obrigatórios. <a href='../novoPedido.php'>Voltar</a>");
    }
    if (empty($id_funcionario)) {
        die("Erro: ID do funcionário não encontrado na sessão. Faça logout e login novamente. <a href='../novoPedido.php'>Voltar</a>");
    }
    
    
    try {
        // Agora o cadastro nao grava mais direto no banco
        // ele chama o servico SOAP, e o servico e que grava no PostgreSQL
        // (o ../ e porque esse arquivo esta dentro da pasta process)
        $client = new SoapClient("../soap_clientes/clientes.wsdl",
        ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

        // Chamo a operacao cadastrarPedido mandando os dados do formulario
        $resultado = $client->cadastrarPedido($id_cliente, $id_funcionario, $tipoServico, $tipoPeca, $tamanho, $Pcor, $Scor, $observacoes_item);

        // O servico devolve um texto JSON, transformo em array
        $dados = json_decode($resultado, true);

        // Se deu certo volto para a tela de pedidos, se deu erro mostro a mensagem
        if ($dados['erro'] == false) {
            header("Location: ../gerenciarPedidos.php?status=novo_sucesso");
            exit();
        } else {
            die("ERRO AO CADASTRAR O PEDIDO: " . $dados['mensagem']);
        }

    } catch (Exception $e) {
        // Cai aqui se nao conseguir falar com o servico
        die("ERRO AO CHAMAR O SERVICO: " . $e->getMessage());
    }
} else {
   
    header("Location: ../novoPedido.php");
    exit();
}
?>