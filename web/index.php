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
    <title>WASHTEC MOCOCA - Home</title>
    
    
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
            <a href="https://www.instagram.com/washtec_mococa/"><img src="https://static.wixstatic.com/media/40898a93cfff4578b1779073137eb1b4.png/v1/fill/w_21,h_21,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/40898a93cfff4578b1779073137eb1b4.png" alt="instagram"></a>
        </div>
    </header>
<nav>
    <div class="navbar">
        <a href="index.php" class="navbar-item active">HOME</a>
        <a href="tipoServico.php" class="navbar-item">SERVIÇOS</a>
        <a href="sobreNos.php" class="navbar-item">SOBRE NÓS</a>

        <?php if (isset($_SESSION['user_id'])):  ?>
            
            <a href="Menu.php" class="navbar-item">MENU</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>

        <?php else:  ?>

            <a href="cadastro.php" class="navbar-item">CADASTRO</a>
            <a href="login.php" class="navbar-item">LOGIN</a>

        <?php endif; ?>
    </div>
</nav>
<main>
    <br><br>
    <article class="sobre-texto">
        <img class="sobre-img" src="imagem/FrenteWashtecMococa.png" alt="Imagem da Washtec Mococa">
        <h1 class="h1-sobre">Washtec Mococa - A Sua Melhor Lavanderia Mocoquense</h1>
        <p>A Washtec Mococa foi fundada em 2016 na cidade de Mococa, onde iniciou suas atividades com tingimento de roupas usadas e beneficiamento de jeans. O sucesso e desenvolvimento da empresa fizeram com que novos serviços fossem agregados.</p>
        <br>
        <p class="p-sobre">Sucesso e competência que deram bons resultados...</p>
        <br>
        <p class="p-sobre">Conquistou espaço no mercado Mocoquense...</p>
    </article>

    <section class="mapa">
        <iframe 
        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d275.2707566598821!2d-47.00137837607399!3d-21.4692032658881!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94b7b953f731eb69%3A0x2c7c30924b0af6cc!2sWashtec%20Mococa%20Lavanderia%20e%20Tingimento!5e1!3m2!1spt-BR!2sbr!4v1731743952275!5m2!1spt-BR!2sbr"
        class="mapa-iframe" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </section>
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