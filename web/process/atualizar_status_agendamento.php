<?php


require_once '../config/conexao.php';
verificar_acesso_geral(); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    
    $id_agendamento = $_POST['id_agendamento'];
    $status_novo = $_POST['status_novo'];

    if (empty($id_agendamento) || empty($status_novo)) {
        die("Erro: Dados do formulário incompletos.");
    }

    try {
        // Agora a atualizacao nao mexe mais direto no banco
        // ela chama o servico SOAP, e o servico e que altera no PostgreSQL
        // (o ../ e porque esse arquivo esta dentro da pasta process)
        $client = new SoapClient("../soap_clientes/clientes.wsdl",
        ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

        // Chamo a operacao atualizarStatusAgendamento (Confirmado ou Cancelado)
        $resultado = $client->atualizarStatusAgendamento($id_agendamento, $status_novo);

        // O servico devolve um texto JSON, transformo em array
        $dados = json_decode($resultado, true);

        if ($dados['erro'] == false) {
            header("Location: ../adminAgendamentos.php?status=sucesso");
            exit();
        } else {
            die("Erro ao atualizar o status do agendamento: " . $dados['mensagem']);
        }

    } catch (Exception $e) {
        // Cai aqui se nao conseguir falar com o servico
        die("Erro ao chamar o servico: ". $e->getMessage());
    }

} else {
    
    header("Location: ../adminAgendamentos.php");
    exit();
}
?>