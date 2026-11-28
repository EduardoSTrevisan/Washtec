<?php


require_once '../config/conexao.php';
verificar_admin(); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    
    $id_usuario = $_POST['id_usuario'];
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $nova_senha = $_POST['senha']; 
    $cargo = trim($_POST['cargo']);
    $tipo_usuario_novo = $_POST['tipo_usuario']; 
    $salario = $_POST['salario']; 

    
    if (empty($id_usuario) || empty($nome) || empty($email) || !isset($salario)) {
        die("Erro: ID, Nome, Email e Salário são obrigatórios.");
    }
    
    if ($id_usuario == $_SESSION['user_id']) {
        die("Erro: Você não pode alterar seu próprio nível de acesso. <a href='../adminFuncionarios.php'>Voltar</a>");
    }

   
    $pdo->beginTransaction();
    try {
        
        
        $sql_usuarios = "UPDATE usuarios SET 
                            nome = ?, 
                            email = ?, 
                            tipo_usuario = ?";
        
        $params_usuarios = [$nome, $email, $tipo_usuario_novo];

        if (!empty($nova_senha)) {
            $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            $sql_usuarios .= ", senha = ?";
            $params_usuarios[] = $senha_hash; 
        }

        $sql_usuarios .= " WHERE idusuarios = ?";
        $params_usuarios[] = $id_usuario; 
        
        $stmt_usuarios = $pdo->prepare($sql_usuarios);
        $stmt_usuarios->execute($params_usuarios);
        
       
        
        if ($tipo_usuario_novo == 'cliente') {
            
            $sql_func = "DELETE FROM funcionarios WHERE usuarios_idusuarios = ?";
            $stmt_func = $pdo->prepare($sql_func);
            $stmt_func->execute([$id_usuario]);
            
        } else {
            
            
            $sql_func = "UPDATE funcionarios SET cargo = ?, salario = ? WHERE usuarios_idusuarios = ?";
            $stmt_func = $pdo->prepare($sql_func);
            $stmt_func->execute([$cargo, $salario, $id_usuario]);
        }

      
        $pdo->commit();

        
        header("Location: ../adminFuncionarios.php?status=sucesso");
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        
        if (strpos($e->getMessage(), 'usuarios_email_key') !== false) {
           die("Erro ao atualizar: O Email informado já está em uso por outro usuário. <a href='../adminFuncionarios.php'>Voltar</a>");
        }
        
        die("Erro ao atualizar funcionário: " . $e->getMessage());
    }
} else {
    header("Location: ../adminFuncionarios.php");
    exit();
}
?>