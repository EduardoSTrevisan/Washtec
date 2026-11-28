<?php



require_once 'config/conexao.php';


verificar_login(); 


$id_cliente_logado = $_SESSION['user_id'];
$pedidos_do_cliente = []; 

try {
    
    $sql = "
        SELECT 
            p.idpedidos,
            p.statusServico,
            p.dataCriacao,
            STRING_AGG(i.tipoPeca, ', ') AS itens_do_pedido
        FROM 
            pedidos p
        JOIN 
            clientes c ON p.clientes_idclientes = c.idclientes
        LEFT JOIN 
            itens i ON p.idpedidos = i.pedidos_idpedidos
        WHERE
            c.usuarios_idusuarios = ?  -- <-- Busca pelo ID de usuário do cliente logado
        GROUP BY
            p.idpedidos
        ORDER BY 
            p.dataCriacao DESC;
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_cliente_logado]);
    $pedidos_do_cliente = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erro_banco = "Erro ao consultar pedidos: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Meus Pedidos - WASHTEC MOCOCA</title>
    
    
</head>
<body>
     <header class="baner">
        <div class="logo">
            <a href="index.php">
                <img src="https://static.wixstatic.com/media/d458d9_869e84d902d64c54bf5ecf2af31c5143~mv2.png/v1/fill/w_281,h_76,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/washtec-2016-site.png" alt="logo washtec">
            </a>
        </div>
        <h5>Líder Na Cidade de Mococa Em lavanderia</h5>
        <div class="whatsapp">
            <a href="https://wa.me/5519993877242/?text=urlencodedtex"><img src="https://static.wixstatic.com/media/d458d9_43c2f991d4554c5ea7680582036bf175~mv2.png/v1/fill/w_160,h_41,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/cta-botao-whatsapp.png" alt="whatsapp"></a>
        </div>
        <div class="icons">
            <a href="https://www.facebook.com/WashtecMococaOficial"><img src="https://static.wixstatic.com/media/aebe5b6fd55f471a936c72ff2c8289d7.png/v1/fill/w_21,h_21,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/aebe5b6fd5b89d7.png" alt="facebook"></a>
            <a href="https://www.instagram.com/washtec_mococa/"><img src="https://static.wixstatic.com/media/40898a93cfff4578b1779073137eb1b4.png/v1/fill/w_21,h_21,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/40898a93cfff4578b1779073137eb1b4.png" alt="instagram"></a>
        </div>
    </header>
    <nav>
                <div class="navbar">
                <a href="index.php" class="navbar-item">HOME</a>
                <a href="tipoServico.php" class="navbar-item">SERVIÇOS</a>
                <a href="sobrenos.php" class="navbar-item">SOBRE NÓS</a>
                <a href="Menu.php" class="navbar-item">MENU</a>
                <a href="agendar.php" class="navbar-item">AGENDAMENTO</a>
                <a href="statusPedido.php" class="navbar-item active">MEUS PEDIDOS</a>
                <a href="editarPerfil.php" class="navbar-item">MEU PERFIL</a>
                <a href="meusAgendamentos.php" class="navbar-item">MEUS AGENDAMENTOS</a>
                <a href="process/logout.php" class="navbar-item sair">SAIR</a>
            </div>
    </nav>
<main>
    <br><br>
    <section class="cadastro" style="width: 90%; max-width: 800px;">
        <h1>Meus Pedidos</h1>
        
        <?php if (isset($erro_banco)): ?>
            <p style="color: red;"><?php echo $erro_banco; ?></p>
        
        <?php elseif (count($pedidos_do_cliente) > 0): ?>
            <table class="tabela-consulta">
                <thead>
                    <tr>
                        <th>Nº Pedido</th>
                        <th>Itens</th>
                        <th>Data do Pedido</th>
                        <th>Status Atual</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos_do_cliente as $pedido): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($pedido['idpedidos']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['itens_do_pedido']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($pedido['datacriacao'])); ?></td>
                            <td style="font-weight: bold; color: #003366;">
                                <?php echo htmlspecialchars(ucfirst($pedido['statusservico'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; margin-top: 20px;">Você ainda não cadastrou nenhum pedido.</p>
        <?php endif; ?>

    </section>
    <br><br>
</main>

<footer>
    <div class="footer-content">
        <address>
            <h5 class="cor-letra">Rua Carmo Taliberti, 558 - Centro | Mococa - SP | CEP: 13730-010 <br>
                WASHTEC MOCOCA 56.049.833/0001-00
            </h5>
        </address>
        <div class="contact">
            <h5 class="cor-letra">Tel: (19) 3656-6512 (Fixo) | (19) 99387-7242 (Whatsapp)</h5>
        </div>
        <div class="social-media">
            <a href="https://www.facebook.com/WashtecMococaOficial"><img src="https://static.wixstatic.com/media/23fd2a2be53141ed810f4d3dcdcd01fa.png" alt="Facebook Icon"></a>
            <a href="https://www.instagram.com/washtec_mococa/"><img src="https://static.wixstatic.com/media/81af6121f84c41a5b4391d7d37fce12a.png" alt="Instagram Icon"></a>
            <a class="logofooter"><img src="https://static.wixstatic.com/media/d458d9_12e4960723b74a589cd4f6b8e83bc2f3~mv2.png" alt="Grupo Empresarial Washtec Logo"></a>
        </div>
    </div>
</footer>
<script src="script.js"></script>
</body>
</html>