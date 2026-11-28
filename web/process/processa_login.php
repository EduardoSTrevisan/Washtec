<?php



require_once '../config/conexao.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    try {
        // Agora o login nao consulta mais o banco direto
        // ele chama o servico SOAP, o MESMO que o app usa para fazer login
        $client = new SoapClient("../soap_clientes/clientes.wsdl",
        ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

        // Chamo a operacao login mandando o e-mail e a senha
        $resultado = $client->login($email, $senha);

        // O servico devolve um texto JSON, transformo em array
        $dados = json_decode($resultado, true);

    } catch (Exception $e) {
        // Cai aqui se nao conseguir falar com o servico
        die("Erro ao chamar o servico: " . $e->getMessage());
    }

    if ($dados['erro'] == false) {

        $usuario = $dados['usuario'];

        session_regenerate_id(true);

        // Guarda na sessao quem esta logado
        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['user_name'] = $usuario['nome'];
        $_SESSION['user_type'] = $usuario['tipo'];

        // Se for admin ou funcionario, precisa ter o id de funcionario
        if ($usuario['tipo'] == 'admin' || $usuario['tipo'] == 'funcionario') {

            if ($usuario['id_funcionario']) {
                $_SESSION['id_funcionario'] = $usuario['id_funcionario'];
            } else {
                // Usuario admin/funcionario sem cadastro na tabela funcionarios
                $_SESSION = array();
                session_destroy();

                header("Location: ../login.php?erro=1");
                exit();
            }
        }

        header("Location: ../Menu.php");
        exit();
    } else {
        // E-mail ou senha errados
        header("Location: ../login.php?erro=1");
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>
