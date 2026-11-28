<?php


require_once 'config/conexao.php';
verificar_admin(); 

$funcionarios = [];
try {
   
    $sql = "SELECT u.idusuarios, u.nome, u.email, u.tipo_usuario, f.cargo
            FROM usuarios u
            JOIN funcionarios f ON u.idusuarios = f.usuarios_idusuarios
            ORDER BY u.nome ASC";
    
    $stmt = $pdo->query($sql);
    $funcionarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erro_banco = "Erro ao consultar funcionários: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>ADM - Funcionários</title>
    
    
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
            <a href="adminRelatorio.php" class="navbar-item">GERENCIAR PEDIDOS</a>
            <a href="pedidosPendentes.php" class="navbar-item">PENDENTES</a>
            <a href="adminAgendamentos.php" class="navbar-item">AGENDAMENTOS</a>
            <a href="adminRelatorio.php" class="navbar-item">RELATORIOS</a>
            <a href="adminFuncionarios.php" class="navbar-item active">ADM FUNCIONÁRIOS</a>
            <a href="admin_novo_funcionario.php" class="navbar-item novo">+ NOVO FUNCIONÁRIO</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
    </nav>
<main>
    <br><br>
    <section class="cadastro" style="width: 80%; max-width: 900px;">
        <h1>Painel ADM: Consultar Funcionários</h1>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'sucesso'): ?>
            <p style="color: green; text-align: center; font-weight: bold; margin-bottom: 15px;">
                Funcionário atualizado com sucesso!
            </p>
        <?php endif; ?>

        <?php if (isset($erro_banco)): ?>
            <p style="color: red;"><?php echo $erro_banco; ?></p>
        <?php endif; ?>

        <table class="tabela-consulta">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Cargo</th>
                    <th>Nível de Acesso</th>
                    <th>Ações</th> 
                </tr>
            </thead>
            <tbody>
                <?php if (count($funcionarios) > 0): ?>
                    <?php foreach ($funcionarios as $func): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($func['nome']); ?></td>
                            <td><?php echo htmlspecialchars($func['email']); ?></td>
                            <td><?php echo htmlspecialchars($func['cargo']); ?></td>
                            <td style="font-weight: bold;"><?php echo htmlspecialchars(ucfirst($func['tipo_usuario'])); ?></td>
                            <td>
                                <?php if ($func['idusuarios'] != $_SESSION['user_id']): ?>
                                    <a href="editarFuncionario.php?id=<?php echo $func['idusuarios']; ?>" class="btn-modificar">Modificar</a>
                                <?php else: ?>
                                    (Você)
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Nenhum funcionário (além de você) cadastrado.</td>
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