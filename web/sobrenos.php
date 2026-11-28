<?php 

require_once 'config/conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WASHTEC MOCOCA - Sobre Nós</title>
    <link rel="stylesheet" href="estilo.css">
    
    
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
            <a href="sobrenos.php" class="navbar-item active">SOBRE NÓS</a> <?php if (isset($_SESSION['user_id'])):  ?>
                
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
            <img class="sobre-img" src="https://static.wixstatic.com/media/d458d9_e96ec74cbdc841e1892feba623d12b62~mv2.png/v1/fill/w_613,h_425,al_c,lg_1,q_85,enc_auto/washtec_passos.png" alt="Imagem da Washtec">
            <h1 class="h1-sobre">Washtec - A Sua Lavanderia Industrial</h1>
            <p>A Washtec foi fundada em 1984 na cidade de Passos-MG, onde iniciou suas atividades com tingimento industrial de roupas usadas e beneficiamento de jeans. O sucesso e desenvolvimento da empresa fizeram com que novos serviços fossem agregados.</p>
            <br>
            <p class="p-sobre">Sucesso e competência que deram bons resultados, levando a empresa a expandir mais uma vez, e através de um sistema moderno e eficiente passou a lavar e higienizar com antiácaro e bactericidas bichos de pelúcia, edredons e todos os tipos de tapetes, nacionais e importados, o que deu a Washtec o título de empresa que mais lava tapetes no Brasil, e com isso impulsionou novos investimentos no setor para oferecer ao cliente também os serviços de conserto e restauração dos tapetes.</p>
            <br>
            <p class="p-sobre">Conquistou espaço no mercado brasileiro através de suas mais de 230 franquias espalhadas pelo país, conquistando o 17º lugar no ranking das empresas franqueadoras. Experiência que possibilitou a Washtec a formatação de um novo conceito que hoje é comercializado pela empresa como “sistema de parcerias”, em 03 opções diferentes para terceirização dos serviços de forma mais fácil e acessível.</p>
        </article>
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
                <a href="https://www.facebook.com/WashtecMococaOficial">
                    <img src="https://static.wixstatic.com/media/23fd2a2be53141ed810f4d3dcdcd01fa.png" alt="Facebook Icon">
                </a>
                <a href="https://www.instagram.com/washtec_mococa/">
                    <img src="https://static.wixstatic.com/media/81af6121f84c41a5b4391d7d37fce12a.png" alt="Instagram Icon">
                </a>
                <a class="logofooter">
                    <img src="https://static.wixstatic.com/media/d458d9_12e4960723b74a589cd4f6b8e83bc2f3~mv2.png" alt="Grupo Empresarial Washtec Logo">
                </a>
            </div>
        </div>
    </footer>
    <script src="script.js"></script>
    </body>
</html>