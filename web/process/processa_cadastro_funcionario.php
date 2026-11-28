<?php


require_once '../config/conexao.php';
verificar_admin(); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha']; 
    $cargo = trim($_POST['cargo']);
    $tipo_usuario = $_POST['tipo_usuario'];
    $salario = $_POST['salario']; 
    
    
    if (empty($nome) || empty($email) || empty($senha) || empty($cargo) || !isset($salario)) {
        die("Erro: Todos os campos são obrigatórios.");
    }
    
    if ($tipo_usuario != 'admin' && $tipo_usuario != 'funcionario') {
        die("Erro: Nível de acesso inválido.");
    }

    
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    
    $pdo->beginTransaction();

    try {
        
        $sql_usuario = "INSERT INTO usuarios (nome, email, senha, tipo_usuario) 
                        VALUES (?, ?, ?, ?)
                        RETURNING idusuarios";
        
        $stmt_usuario = $pdo->prepare($sql_usuario);
        $stmt_usuario->execute([$nome, $email, $senha_hash, $tipo_usuario]);
        
        $id_usuario_criado = $stmt_usuario->fetchColumn(); 

        if (!$id_usuario_criado) {
            throw new Exception("Falha ao criar o registro principal do usuário.");
        }

        
        $sql_func = "INSERT INTO funcionarios (usuarios_idusuarios, cargo, salario) VALUES (?, ?, ?)";
        
        $stmt_func = $pdo->prepare($sql_func);
        $stmt_func->execute([$id_usuario_criado, $cargo, $salario]);

       
        $pdo->commit();

      
        header("Location: ../adminFuncionarios.php?status=novo_sucesso");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        
        if (strpos($e->getMessage(), 'usuarios_email_key') !== false) {
            header("Location: ../admin_novo_funcionario.php?erro=email_em_uso");
            exit();
        }

        header("Location: ../admin_novo_funcionario.php?erro=banco");
        exit();
    }
} else {
    
    header("Location: ../admin_novo_funcionario.php");
    exit();
}
?>