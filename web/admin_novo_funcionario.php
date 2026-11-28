<?php
// admin_novo_funcionario.php (CORRIGIDO com Salário)

require_once 'config/conexao.php';
verificar_admin(); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>ADM - Novo Funcionário</title>
    
    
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
        <h1>Cadastrar Novo Funcionário</h1>
        
        <form action="process/processa_cadastro_funcionario.php" method="POST">
            
            <div class="grupo">
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome" placeholder="Nome completo do funcionário" required>
            </div>
            <div class="grupo">
                <label for="email">Email (Login):</label>
                <input type="email" id="email" name="email" placeholder="email@washtec.com" required>
            </div>
             <div class="grupo">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" placeholder="Crie uma senha (ex: 123456)" required>
            </div>
            <div class="grupo">
                <label for="cargo">Cargo:</label>
                <input type="text" id="cargo" name="cargo" placeholder="Ex: Atendente, Gerente" required>
            </div>
            
            <div class="grupo">
                <label for="salario">Salário (R$):</label>
                <input type="number" id="salario" name="salario" placeholder="Ex: 1500.00" value="0.00" step="0.01" min="0" required>
            </div>
            
            <div class="grupo">
                <label for="tipo_usuario">Nível de Acesso:</label>
                <select id="tipo_usuario" name="tipo_usuario" required>
                    <option value="funcionario">Funcionário (Acesso Padrão)</option>
                    <option value="admin">Administrador (Acesso Total)</option>
                </select>
            </div>

            <div class="grupo">
                <button type="submit" class="botao-cadastro">Cadastrar Funcionário</button>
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