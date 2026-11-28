<?php


require_once '../config/conexao.php';
verificar_acesso_geral(); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

 
    $id_pedido = $_POST['id_pedido'];
    $status_pagamento_novo = $_POST['status_pagamento'];
    $pagina = $_POST['pagina'] ?? 1; 
    $id_funcionario = $_SESSION['id_funcionario']; 

    if (empty($id_pedido) || empty($status_pagamento_novo)) {
        die("Erro: Dados do formulário incompletos.");
    }
    
   
    $pdo->beginTransaction();
    try {
        
        
        $stmt_pgto_antigo = $pdo->prepare("SELECT statuspagamento FROM pedidos WHERE idpedidos = ?");
        $stmt_pgto_antigo->execute([$id_pedido]);
        $pagamento_antigo = $stmt_pgto_antigo->fetchColumn();
        
        if ($pagamento_antigo === false) {
            throw new Exception("Pedido não encontrado.");
        }

        
        $sql = "UPDATE pedidos SET statuspagamento = ? WHERE idpedidos = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$status_pagamento_novo, $id_pedido]);
        
       
        $sql_historico = "INSERT INTO pedidos_historico 
                            (pedidos_idpedidos, funcionarios_idfuncionarios, status_anterior, status_novo, observacao)
                          VALUES 
                            (?, ?, ?, ?, ?)";
        
        $stmt_historico = $pdo->prepare($sql_historico);
        $stmt_historico->execute([
            $id_pedido,
            $id_funcionario,
            $pagamento_antigo,          
            $status_pagamento_novo,     
            'Forma de pagamento atualizada' 
        ]);
        
       
        $pdo->commit();
        
        
        header("Location: ../adminRelatorio.php?status=sucesso&pagina=" . $pagina);
        exit();

    } catch (Exception $e) { 
        $pdo->rollBack();
        die("Erro ao atualizar pagamento: " . $e->getMessage());
    }
} else {
   
    header("Location: ../adminRelatorio.php");
    exit();
}
?>