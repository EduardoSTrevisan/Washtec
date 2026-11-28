<?php


require_once '../config/conexao.php';
verificar_login(); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    
    $id_usuario = $_SESSION['user_id'];

    
    $tipo_agendamento = $_POST['tipo_agendamento'];
    $data_agendamento = $_POST['data_agendamento'];
    $hora_agendamento = $_POST['hora_agendamento'];
    $observacoes = trim($_POST['observacoes']);
    $id_pedido_associado = $_POST['pedidos_idpedidos'] ?? NULL;
    
    
    $obs_extra = ""; 
    if ($id_pedido_associado == 'todos') {
        
        $obs_extra = "Solicitação de entrega para TODOS os pedidos prontos.";
        
        $id_pedido_associado = NULL;
    } elseif ($id_pedido_associado == 'vazio') {
        $id_pedido_associado = NULL;
    }
    
    
    $observacoes_finais = $observacoes . $obs_extra;
   


    
    if (empty($tipo_agendamento) || empty($data_agendamento) || empty($hora_agendamento)) {
        header("Location: ../agendar.php?erro=campos_vazios");
        exit();
    }

    
    $data_hora_completa = $data_agendamento . ' ' . $hora_agendamento;

   
    try {
        $sql_check = "SELECT COUNT(*) FROM agendamentos WHERE data_agendamento = ? AND (status_agendamento = 'Pendente' OR status_agendamento = 'Confirmado')";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$data_hora_completa]);
        $count = $stmt_check->fetchColumn();

        if ($count > 0) {
            header("Location: ../agendar.php?erro=horario_ocupado");
            exit(); 
        }
    } catch (Exception $e) {
        header("Location: ../agendar.php?erro=banco");
        exit();
    }

    $pdo->beginTransaction();
    try {
       
        $sql_cliente = "SELECT idclientes FROM clientes WHERE usuarios_idusuarios = ?";
        $stmt_cliente = $pdo->prepare($sql_cliente);
        $stmt_cliente->execute([$id_usuario]);
        $id_cliente = $stmt_cliente->fetchColumn();

        if (!$id_cliente) {
            throw new Exception("ID de cliente não encontrado.");
        }

        
        $sql_insert = "INSERT INTO agendamentos 
                        (clientes_idclientes, pedidos_idpedidos, tipo_agendamento, data_agendamento, status_agendamento, observacoes)
                       VALUES
                        (?, ?, ?, ?, 'Pendente', ?)";
        
        $stmt_insert = $pdo->prepare($sql_insert);
        $stmt_insert->execute([
            $id_cliente,
            $id_pedido_associado, 
            $tipo_agendamento,
            $data_hora_completa,
            $observacoes_finais 
        ]);

        
        $pdo->commit();

        
        header("Location: ../Menu.php?status=agendamento_sucesso");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: ../Menu.php?status=agendamento_sucesso");
        exit();
    }
} else {
    header("Location: ../agendar.php");
    exit();
}
?>