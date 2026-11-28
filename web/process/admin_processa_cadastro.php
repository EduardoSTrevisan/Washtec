<?php


require_once '../config/conexao.php';
verificar_acesso_geral(); 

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

    
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

   
    $pdo->beginTransaction();

    try {
        
        $sql_usuario = "INSERT INTO usuarios (nome, email, senha, tipo_usuario, telefone, cpf, cidade) 
                        VALUES (?, ?, ?, 'cliente', ?, ?, ?)
                        RETURNING idusuarios";
        
        $stmt_usuario = $pdo->prepare($sql_usuario);
        $stmt_usuario->execute([$nome, $email, $senha_hash, $telefone, $cpf, $cidade]);
        
        $id_usuario_criado = $stmt_usuario->fetchColumn(); 

        if (!$id_usuario_criado) {
            throw new Exception("Falha ao criar o registro principal do usuário.");
        }

       

        
        $sql_cliente = "INSERT INTO clientes (usuarios_idusuarios, cidade) 
                        VALUES (?, ?)
                        RETURNING idclientes";
        
        $stmt_cliente = $pdo->prepare($sql_cliente);
        $stmt_cliente->execute([$id_usuario_criado, $cidade]);

        $id_cliente_criado = $stmt_cliente->fetchColumn();

        if (!$id_cliente_criado) {
            throw new Exception("Falha ao criar o registro do cliente.");
        }

        
        $pdo->commit();

        
        header("Location: ../novoPedido.php?novo_cliente_id=" . $id_cliente_criado);
        exit();

        

    } catch (Exception $e) {
        
        $pdo->rollBack();
        
        
        if (strpos($e->getMessage(), 'usuarios_email_key') !== false) {
            header("Location: ../admin_novo_cliente.php?erro=email_em_uso");
            exit();
        }
        if (strpos($e->getMessage(), 'usuarios_cpf_key') !== false) {
             header("Location: ../admin_novo_cliente.php?erro=cpf_em_uso");
             exit();
        }

        header("Location: ../admin_novo_cliente.php?erro=banco");
        exit();
    }
} else {
    
    header("Location: ../admin_novo_cliente.php");
    exit();
}
?>