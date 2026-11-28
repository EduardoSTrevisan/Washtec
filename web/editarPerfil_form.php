<?php


require_once 'config/conexao.php';
verificar_login();


$id_usuario_logado = $_SESSION['user_id'];


try {
    $sql = "SELECT u.*, c.* FROM usuarios u
            LEFT JOIN clientes c ON u.idusuarios = c.usuarios_idusuarios
            WHERE u.idusuarios = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_usuario_logado]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        die("Erro: Usuário não encontrado.");
    }
} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Editar Meu Perfil - WASHTEC MOCOCA</title>
    
    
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
            <a href="https://www.facebook.com/WashtecMococaOficial"><img src="https://static.wixstatic.com/media/aebe5b6fd55f471a936c72ff2c8289d7.png/v1/fill/w_21,h_21,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/aebe5b6fd5b89d7.png" alt="facebook"></a>
            <a href="https://www.instagram.com/washtec_mococa/"><img src="https://static.wixstatic.com/media/40898a93cfff4578b1779073137eb1b4.png" alt="instagram"></a>
        </div>
    </header>

  <nav>
        <div class="navbar">
            <a href="index.php" class="navbar-item">HOME</a>
            <a href="tipoServico.php" class="navbar-item">SERVIÇOS</a>
            <a href="sobrenos.php" class="navbar-item">SOBRE NÓS</a>
            <a href="Menu.php" class="navbar-item">MENU</a>
            <a href="statusPedido.php" class="navbar-item">MEUS PEDIDOS</a>
            <a href="editarPerfil.php" class="navbar-item">MEU PERFIL</a>
            <a href="editarPerfil_form.php" class="navbar-item active">EDITAR PERFIL</a>
            <a href="agendar.php" class="navbar-item">AGENDAMENTO</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
    </nav>


<main>
    <br><br>
    <section class="cadastro">
        <h1>Editar Meu Perfil</h1>
        
        <form action="process/processa_edicao_perfil.php" method="POST">
            
            <p style="font-size: 1.1em; color: #003366; margin-bottom: 15px; font-weight: bold;">Dados Pessoais</p>
            <div class="grupo">
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($usuario['nome'] ?? ''); ?>" required>
            </div>
            <div class="grupo">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email'] ?? ''); ?>" required>
            </div>
            <div class="grupo">
                <label for="telefone">Telefone:</label>
                <input type="tel" id="telefone" name="telefone" value="<?php echo htmlspecialchars($usuario['telefone'] ?? ''); ?>" required>
            </div>
            <div class="grupo">
                <label for="cpf">CPF (Não pode ser alterado)</label>
                <input type="text" id="cpf" value="<?php echo htmlspecialchars($usuario['cpf'] ?? ''); ?>" class="readonly-input" readonly>
            </div>

            <hr style="margin: 20px 0;">
            
            <p style="font-size: 1.1em; color: #003366; margin-bottom: 15px; font-weight: bold;">Endereço de Coleta/Entrega</p>
            <div class="grupo">
                <label for="cidade_principal">Cidade (Principal):</label>
                <input type="text" id="cidade_principal" name="cidade_principal" value="<?php echo htmlspecialchars($usuario['cidade'] ?? ''); ?>" required>
            </div>
            
            <div class="grupo">
                <label for="cep">CEP:</label>
                <input type="text" id="cep" name="cep" value="<?php echo htmlspecialchars($usuario['cep'] ?? ''); ?>">
            </div>
            <div class="grupo">
                <label for="rua">Rua:</label>
                <input type="text" id="rua" name="rua" value="<?php echo htmlspecialchars($usuario['rua'] ?? ''); ?>">
            </div>
            <div class="grupo">
                <label for="numero">Número:</label>
                <input type="text" id="numero" name="numero" value="<?php echo htmlspecialchars($usuario['numero'] ?? ''); ?>">
            </div>
            <div class="grupo">
                <label for="bairro">Bairro:</label>
                <input type="text" id="bairro" name="bairro" value="<?php echo htmlspecialchars($usuario['bairro'] ?? ''); ?>">
            </div>
            <div class="grupo">
                <label for="estado">Estado (Sigla, ex: SP):</label>
                <input type="text" id="estado" name="estado" maxlength="2" value="<?php echo htmlspecialchars($usuario['estado'] ?? ''); ?>">
            </div>
            <div class="grupo">
                <label for="complemento">Complemento (Apto, Bloco, etc):</label>
                <input type="text" id="complemento" name="complemento" value="<?php echo htmlspecialchars($usuario['complemento'] ?? ''); ?>">
            </div>
            <hr style="margin: 20px 0;">

            <p style="font-size: 1.1em; color: #003366; margin-bottom: 15px; font-weight: bold;">Alterar Senha</p>
            <div class="grupo">
                <label for="senha">Nova Senha:</label>
                <input type="password" id="senha" name="senha" placeholder="Deixe em branco para não alterar">
            </div>

            <div class="grupo" style="margin-top: 20px;">
                <button type="submit" class="botao-cadastro">Salvar Alterações</button>
                <a href="editarPerfil.php" class="botao-cadastro">Voltar (Cancelar)</a>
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