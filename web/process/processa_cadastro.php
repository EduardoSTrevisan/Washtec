<?php

require_once '../config/conexao.php';



if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $telefone = trim($_POST['telefone']);
    $cpf = trim($_POST['cpf']);
    $cidade = trim($_POST['cidade']);


    if (empty($nome) || empty($email) || empty($senha) || empty($cpf)) {
        die("Erro: Nome, email, senha e CPF são obrigatórios.");
    }

    try {
        // Agora o cadastro nao grava mais direto no banco
        // ele chama o servico SOAP, o MESMO que o app usa para cadastrar
        $client = new SoapClient("../soap_clientes/clientes.wsdl",
        ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

        // Chamo a operacao cadastrarCliente
        // o ultimo '1' e o quer_entrega (no web o padrao e querer entrega)
        $resultado = $client->cadastrarCliente($nome, $email, $senha, $telefone, $cpf, $cidade, '1');

        // O servico devolve um texto JSON, transformo em array
        $dados = json_decode($resultado, true);

    } catch (Exception $e) {
        // Cai aqui se nao conseguir falar com o servico
        header("Location: ../cadastro.php?erro=banco");
        exit();
    }

    if ($dados['erro'] == false) {
        header("Location: ../login.php?status=sucesso");
        exit();
    }

    // Se deu erro, eu vejo qual foi para mostrar a mensagem certa na tela
    if ($dados['mensagem'] == "Este e-mail ja esta cadastrado.") {
        header("Location: ../cadastro.php?erro=email_em_uso");
        exit();
    }
    if ($dados['mensagem'] == "Este CPF ja esta cadastrado.") {
        header("Location: ../cadastro.php?erro=cpf_em_uso");
        exit();
    }

    header("Location: ../cadastro.php?erro=banco");
    exit();

} else {

    header("Location: ../cadastro.php");
    exit();
}
?>
