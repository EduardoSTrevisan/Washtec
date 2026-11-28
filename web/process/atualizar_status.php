<?php


require_once '../config/conexao.php';
verificar_acesso_geral();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    
    $id_pedido = $_POST['id_pedido'];
    $status_novo = $_POST['status_novo'];
    $id_funcionario = $_SESSION['id_funcionario']; 
    
    $status_pagamento = $_POST['status_pagamento'] ?? null;
    $pagina = $_POST['pagina'] ?? 1; 
    
   
    $origem = $_POST['origem'] ?? 'adminRelatorio'; 
   

    if (empty($id_pedido) || empty($status_novo)) {
        die("Erro: Dados do formulário incompletos.");
    }

   
    try {
        // Agora a atualizacao nao mexe mais direto no banco
        // ela chama o servico SOAP, e o servico e que altera no PostgreSQL
        // (o ../ e porque esse arquivo esta dentro da pasta process)
        $client = new SoapClient("../soap_clientes/clientes.wsdl",
        ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

        // Chamo a operacao atualizarStatusPedido
        $resultado = $client->atualizarStatusPedido($id_pedido, $status_novo, $id_funcionario, $status_pagamento);

        // O servico devolve um texto JSON, transformo em array
        $dados = json_decode($resultado, true);

        // Se o servico devolveu erro, mostro a mensagem e paro
        if ($dados['erro'] == true) {
            die("Erro ao atualizar o status: " . $dados['mensagem']);
        }

        // Se deu certo, volto para a tela de onde veio
        if ($origem == 'gerenciarPedidos') {
            header("Location: ../gerenciarPedidos.php?status=sucesso");
        } else {
           header("Location: ../adminRelatorio.php?status=sucesso&pagina=" . $pagina);
        }
        exit();
    

    } catch (Exception $e) {
        // Cai aqui se nao conseguir falar com o servico
        die("Erro ao chamar o servico: ". $e->getMessage());
    }

} else {
    
    header("Location: ../adminRelatorio.php");
    exit();
}
?>