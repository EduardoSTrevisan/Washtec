<?php


require_once '../config/conexao.php';
verificar_login(); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

   
    $id_usuario = $_SESSION['user_id'];

    
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $cidade_principal = trim($_POST['cidade_principal']);
    $nova_senha = $_POST['senha']; 

   
    $cep = trim($_POST['cep']);
    $rua = trim($_POST['rua']);
    $numero = trim($_POST['numero']);
    $bairro = trim($_POST['bairro']);
    $estado = trim($_POST['estado']);
    $complemento = trim($_POST['complemento']);

    
    $pdo->beginTransaction();
    try {
        
        
        $sql_usuarios = "UPDATE usuarios SET 
                            nome = ?, 
                            email = ?, 
                            telefone = ?, 
                            cidade = ?";
        
        $params_usuarios = [$nome, $email, $telefone, $cidade_principal];

        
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

        
        header("Location: ../Menu.php?status=perfil_sucesso");
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        
        
        
        if (strpos($e->getMessage(), 'usuarios_email_key') !== false) {
            die("Erro ao atualizar: O Email informado já está em uso por outro usuário. <a href='../editarPerfil_form.php'>Voltar</a>");
        }
        

        die("Erro ao atualizar perfil: " . $e->getMessage());
    }
} else {
    header("Location: ../editarPerfil.php");
    exit();
}
?>