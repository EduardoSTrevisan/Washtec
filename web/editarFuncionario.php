<?php


require_once 'config/conexao.php';
verificar_admin(); 

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erro: ID do funcionário não fornecido.");
}
$id_usuario = $_GET['id'];

if ($id_usuario == $_SESSION['user_id']) {
    die("Erro: Você não pode editar seu próprio perfil por aqui. <a href='adminFuncionarios.php'>Voltar</a>");
}

try {
    $sql = "SELECT u.idusuarios, u.nome, u.email, u.tipo_usuario, f.cargo, f.salario
            FROM usuarios u
            JOIN funcionarios f ON u.idusuarios = f.usuarios_idusuarios
            WHERE u.idusuarios = ?";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_usuario]);
    $funcionario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$funcionario) {
        die("Erro: Funcionário não encontrado.");
    }
} catch (PDOException $e) {
    die("Erro ao buscar funcionário: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>ADM - Editar Funcionário</title>
    
    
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
    <section class="cadastro">
        <h1>Editar Funcionário</h1>
        
       <form action="process/processa_edicao_funcionario.php" method="POST">
            
            <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($funcionario['idusuarios']); ?>">

            <p style="font-size: 1.1em; color: #003366; margin-bottom: 15px; font-weight: bold;">Dados Pessoais</p>
            <div class="grupo">
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($funcionario['nome']); ?>" required>
            </div>
            <div class="grupo">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($funcionario['email']); ?>" required>
            </div>
             <div class="grupo">
                <label for="senha">Nova Senha:</label>
                <input type="password" id="senha" name="senha" placeholder="Deixe em branco para não alterar a senha">
            </div>

            <hr style="margin: 20px 0;">
            
            <p style="font-size: 1.1em; color: #003366; margin-bottom: 15px; font-weight: bold;">Cargo e Permissões</p>
            
            <div class="grupo">
                <label for="cargo">Cargo:</label>
                <input type="text" id="cargo" name="cargo" value="<?php echo htmlspecialchars($funcionario['cargo']); ?>" placeholder="Ex: Atendente, Gerente" required>
            </div>
            
            <div class="grupo">
                <label for="salario">Salário (R$):</label>
                <input type="number" id="salario" name="salario" value="<?php echo htmlspecialchars($funcionario['salario'] ?? '0.00'); ?>" step="0.01" min="0" required>
            </div>

            <div class="grupo">
                <label for="tipo_usuario">Nível de Acesso:</label>
                <select id="tipo_usuario" name="tipo_usuario" required>
                    <option value="funcionario" <?php if ($funcionario['tipo_usuario'] == 'funcionario') echo 'selected'; ?>>
                        Funcionário (Acesso Padrão)
                    </option>
                    <option value="admin" <?php if ($funcionario['tipo_usuario'] == 'admin') echo 'selected'; ?>>
                        Administrador (Acesso Total)
                    </option>
                    <option value="cliente" style="color: red; font-weight: bold;">
                        REBAIXAR PARA CLIENTE (Remove acesso ao painel)
                    </option>
                </select>
            </div>

            <div class="grupo" style="margin-top: 20px;">
                <button type="submit" class="botao-cadastro">Salvar Alterações</button>
                <a href="adminFuncionarios.php" class="botao-cadastro">Voltar</a>
            </div>
        </form>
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