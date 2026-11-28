<?php

require_once 'config/conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>WASHTEC MOCOCA - Cadastro</title>
    
    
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

        <?php if (isset($_SESSION['user_id'])):  ?>
            
            <a href="Menu.php" class="navbar-item">MENU</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>

        <?php else:  ?>

            <a href="cadastro.php" class="navbar-item active">CADASTRO</a> <a href="login.php" class="navbar-item">LOGIN</a>

        <?php endif; ?>
    </div>
</nav>
<main>
    <br><br>
    <section class="cadastro">
        <h1>Cadastro Completo</h1>
        <form action="process/processa_cadastro.php" method="post">
            <div class="grupo">
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="nome" placeholder="Escreva aqui o seu nome completo" required>
            </div>
            <div class="grupo">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Escreva aqui o seu e-mail" required>
            </div>
            <div class="grupo">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" placeholder="Crie uma senha forte" required>
            </div>
            <div class="grupo">
                <label for="telefone">Telefone:</label>
                <input type="tel" id="telefone" name="telefone" placeholder="Coloque seu telefone exemplo:(19)3656-6512" required>
            </div>
            <div class="grupo">
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" placeholder="Coloque o seu CPF somente os números com digito" required>
            </div>
            
            <div class="grupo">
                <label for="cidade">Cidade:</label>
                <input type="text" id="cidade" name="cidade" placeholder="Coloque aqui a sua Cidade" required>
            </div>

            <div class="grupo">
                <label for="opcao">Já conhecê nosso serviço?</label>
                <select id="opcao" name="opcao" required>
                    <option value="sim">Sim</option>
                    <option value="nao">Não</option>
                </select>
            </div>
            <div class="grupo">
                <button type="submit" class="botao-cadastro">Cadastrar</button>
                <a href="index.php" class="botao-cadastro">Voltar</a> </div>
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
<script>
    
    document.addEventListener("DOMContentLoaded", function() {
        
        
        const params = new URLSearchParams(window.location.search);
        const erro = params.get('erro');
        let mensagemAlerta = '';

        
        if (erro === 'email_em_uso') {
            mensagemAlerta = 'ERRO: O Email informado já está em uso. Por favor, tente outro.';
        } else if (erro === 'cpf_em_uso') {
            mensagemAlerta = 'ERRO: O CPF informado já está em uso.';
        } else if (erro === 'banco') {
            mensagemAlerta = 'ERRO: Ocorreu um problema ao processar seu cadastro. Tente novamente mais tarde.';
        }

        
        if (mensagemAlerta) {
            alert(mensagemAlerta);
            
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    });
</script>
</body>
</html>