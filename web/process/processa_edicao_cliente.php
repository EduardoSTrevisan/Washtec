<?php


require_once '../config/conexao.php';
verificar_acesso_geral(); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    
    $id_usuario = $_POST['id_usuario'];

   
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $cpf = trim($_POST['cpf']);
    $cidade_principal = trim($_POST['cidade_principal']);
    $nova_senha = $_POST['senha']; 

    
    $cep = trim($_POST['cep']);
    $rua = trim($_POST['rua']);
    $numero = trim($_POST['numero']);
    $bairro = trim($_POST['bairro']);
    $estado = trim($_POST['estado']);
    $complemento = trim($_POST['complemento']);

    
    if (empty($id_usuario) || empty($nome) || empty($email) || empty($cpf)) {
        die("Erro: ID, Nome, Email e CPF são obrigatórios.");
    }

    
    $pdo->beginTransaction();
    try {
        
        
        $sql_usuarios = "UPDATE usuarios SET 
                            nome = ?, 
                            email = ?, 
                            telefone = ?, 
                            cpf = ?, 
                            cidade = ?"; 
        
        $params_usuarios = [$nome, $email, $telefone, $cpf, $cidade_principal];

       
        if (!empty($nova_senha)) {
            $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            $sql_usuarios .= ", senha = ?";
            $params_usuarios[] = $senha_hash; 
        }

        $sql_usuarios .= " WHERE idusuarios = ?";
        $params_usuarios[] = $id_usuario; 
        
        $stmt_usuarios = $pdo->prepare($sql_usuarios);
        $stmt_usuarios->execute($params_usuarios);
        
        
        $sql_clientes = "UPDATE clientes SET
                            cep = ?,
                            rua = ?,
                            numero = ?,
                            bairro = ?,
                            cidade = ?, 
                            estado = ?,
                            complemento = ?
                         WHERE usuarios_idusuarios = ?";
        
        $params_clientes = [
            $cep, $rua, $numero, $bairro, 
            $cidade_principal, $estado, $complemento, 
            $id_usuario 
        ];

        $stmt_clientes = $pdo->prepare($sql_clientes);
        $stmt_clientes->execute($params_clientes);

        
        $pdo->commit();

        
        header("Location: ../admCliente.php?status=editado_sucesso");
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        
        
        if (strpos($e->getMessage(), 'usuarios_email_key') !== false) {
            die("Erro ao atualizar: O Email informado já está em uso por outro usuário. <a href='../admCliente.php'>Voltar</a>");
        }
        if (strpos($e->getMessage(), 'usuarios_cpf_key') !== false) {
             die("Erro ao atualizar: O CPF informado já está em uso por outro usuário. <a href='../admCliente.php'>Voltar</a>");
        }
        
        
        die("Erro ao atualizar cliente: " . $e->getMessage());
    }
} else {
    header("Location: ../admCliente.php");
    exit();
}
?>