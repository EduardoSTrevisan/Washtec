<?php



require_once 'config/conexao.php';


verificar_acesso_geral(); 


$pedidos_pendentes = [];
try {
    $sql = "
        SELECT 
            p.idpedidos,
            u.nome AS cliente_nome,
            u.telefone AS cliente_telefone,
            p.dataFinalizacao AS data_pronto,
            EXTRACT(DAY FROM (NOW() - p.dataFinalizacao)) AS dias_pendente
        FROM 
            pedidos p
        JOIN 
            clientes c ON p.clientes_idclientes = c.idclientes
        JOIN
            usuarios u ON c.usuarios_idusuarios = u.idusuarios
        WHERE 
            p.statusServico = 'Finalizado'
            AND p.dataFinalizacao <= (NOW() - INTERVAL '30 day')
            AND p.dataEntrega IS NULL
        ORDER BY 
            dias_pendente DESC
    ";
    
    $stmt = $pdo->query($sql);
    $pedidos_pendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erro_banco = "Erro ao consultar estoque: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>ADM - Pedidos Pendentes</title>
    
    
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
            <a href="httpsa://wa.me/5519993877242/?text=urlencodedtex"><img src="https://static.wixstatic.com/media/d458d9_43c2f991d4554c5ea7680582036bf175~mv2.png/v1/fill/w_160,h_41,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/cta-botao-whatsapp.png" alt="whatsapp"></a>
        </div>
        <div class="icons">
            <a href="https://www.facebook.com/WashtecMococaOficial"><img src="https://static.wixstatic.com/media/aebe5b6fd55f471a936c72ff2c8289d7.png" alt="facebook"></a>
            <a href="https://www.instagram.com/washtec_mococa/"><img src="https://static.wixstatic.com/media/40898a93cfff4578b1779073137eb1b4.png" alt="instagram"></a>
        </div>
    </header>
    
    <nav>
        <div class="navbar">
            <a href="Menu.php" class="navbar-item">MENU</a>
            <a href="admin_novo_cliente.php" class="navbar-item novo">+ NOVO CLIENTE</a>
            <a href="novoPedido.php" class="navbar-item novo">+ NOVO PEDIDO</a>
            <a href="admCliente.php" class="navbar-item">ADM CLIENTES</a>
            <a href="gerenciarPedidos.php" class="navbar-item">GERENCIAR PEDIDOS</a>
            <a href="pedidosPendentes.php" class="navbar-item active">PENDENTES</a>
            <a href="adminAgendamentos.php" class="navbar-item">AGENDAMENTOS</a>
            <a href="adminRelatorio.php" class="navbar-item">RELATORIOS</a>
            <a href="adminFuncionarios.php" class="navbar-item">ADM FUNCIONÁRIOS</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
    </nav>
<main>
    <br><br>
    <section class="cadastro" style="width: 80%; max-width: 900px;">
        <h1>Painel ADM: Pedidos Prontos Não Retirados</h1>
        <p style="text-align: center; margin-bottom: 20px;">
            Pedidos finalizados há mais de 30 dias e que ainda não foram entregues.
        </p>
        <?php if (isset($erro_banco)): ?>
            <p style="color: red;"><?php echo $erro_banco; ?></p>
        <?php endif; ?>
        <table class="tabela-consulta">
            <thead>
                <tr>
                    <th>Nº Pedido</th>
                    <th>Cliente</th>
                    <th>Telefone</th>
                    <th>Data Pronto</th>
                    <th>Dias Pendente</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($pedidos_pendentes) > 0): ?>
                    <?php foreach ($pedidos_pendentes as $pedido): ?>
                        <tr class="linha-pendente">
                            <td><?php echo htmlspecialchars($pedido['idpedidos']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['cliente_nome']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['cliente_telefone']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($pedido['data_pronto'])); ?></td>
                            <td><?php echo htmlspecialchars($pedido['dias_pendente']); ?> dias</td>
                            
                            <td>
                                <?php
                                $telefone_limpo = preg_replace('/[^0-9]/', '', $pedido['cliente_telefone']);
                                $mensagem_texto = "Olá " . htmlspecialchars($pedido['cliente_nome']) . ", tudo bem? Aqui é da Washtec Mococa! Notamos que seu pedido Nº " . $pedido['idpedidos'] . " já está pronto para retirada há algum tempo. Esperamos por você!";
                                $mensagem_url = urlencode($mensagem_texto);
                                ?>
                                <a href="whatsapp://send?phone=55<?php echo $telefone_limpo; ?>&text=<?php echo $mensagem_url; ?>" 
                                   class="btn-tabela" 
                                   target="_blank">Enviar Lembrete</a>
                            </td>
                            </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">Nenhum pedido pendente há mais de 30 dias.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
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