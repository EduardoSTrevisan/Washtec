<?php



require_once 'config/conexao.php';
verificar_login(); 


$id_usuario_logado = $_SESSION['user_id'];
$agendamentos = []; 

try {
    
    $sql = "
        SELECT 
            a.data_agendamento,
            a.tipo_agendamento,
            a.status_agendamento,
            a.observacoes,
            a.pedidos_idpedidos AS idpedidos -- o numero do pedido ja fica no agendamento (texto, ex: '29, 33')
        FROM
            agendamentos a
        JOIN
            clientes c ON a.clientes_idclientes = c.idclientes
        WHERE
            c.usuarios_idusuarios = ?  -- <-- Filtra pelo ID do usuário logado
        ORDER BY 
            a.data_agendamento DESC;
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_usuario_logado]);
    $agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erro_banco = "Erro ao consultar seus agendamentos: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Meus Agendamentos - WASHTEC MOCOCA</title>
    
    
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
            <a href="index.php" class="navbar-item">HOME</a>
            <a href="tipoServico.php" class="navbar-item">SERVIÇOS</a>
            <a href="sobrenos.php" class="navbar-item">SOBRE NÓS</a>
            <a href="Menu.php" class="navbar-item">MENU</a>
            <a href="agendar.php" class="navbar-item">AGENDAMENTO</a>
            <a href="statusPedido.php" class="navbar-item">MEUS PEDIDOS</a>
            <a href="editarPerfil.php" class="navbar-item">MEU PERFIL</a>
            <a href="meusAgendamentos.php" class="navbar-item active">MEUS AGENDAMENTOS</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
</nav>
<main>
    <br><br>
    <section class="cadastro" style="width: 90%; max-width: 900px;">
        <h1>Meus Agendamentos</h1>
        
        <?php if (isset($erro_banco)): ?>
            <p style="color: red;"><?php echo $erro_banco; ?></p>
        
        <?php elseif (count($agendamentos) > 0): ?>
            <table class="tabela-consulta">
                <thead>
                    <tr>
                        <th>Data e Hora</th>
                        <th>Tipo de Solicitação</th>
                        <th>Status</th>
                        <th>Pedido N°</th>
                        <th>Observações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($agendamentos as $ag): ?>
                        <tr>
                            <td><?php echo date('d/m/Y \à\s H:i', strtotime($ag['data_agendamento'])); ?></td>
                            <td><?php echo htmlspecialchars($ag['tipo_agendamento']); ?></td>
                            <td>
                                <?php 
                                    $status = $ag['status_agendamento'];
                                    $status_class = 'status-' . $status;
                                ?>
                                <strong class="<?php echo $status_class; ?>">
                                    <?php echo htmlspecialchars($status); ?>
                                </strong>
                            </td>
                            <td><?php echo htmlspecialchars($ag['idpedidos'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($ag['observacoes']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; margin-top: 20px;">Você ainda não fez nenhuma solicitação de agendamento.</p>
        <?php endif; ?>

        <div class="grupo" style="margin-top: 20px;">
             <a href="Menu.php" class="botao-cadastro">Voltar ao Menu</a>
        </div>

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