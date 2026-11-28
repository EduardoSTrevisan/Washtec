<?php 

require_once 'config/conexao.php'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WASHTEC MOCOCA - Serviços</title>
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
            <a href="tipoServico.php" class="navbar-item active">SERVIÇOS</a> <a href="sobrenos.php" class="navbar-item">SOBRE NÓS</a>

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
        <section class="servicos">
            <article class="servicos-item">
                <img src="https://static.wixstatic.com/media/d458d9_6884befc6bec4451960531de500e41a3~mv2.png/v1/crop/x_0,y_24,w_722,h_432/fill/w_217,h_130,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/lavagem_de_tapetes_washtec.png" alt="Lavagem de Tapetes" style="display: block;">
                <h2>Lavagem de Tapetes</h2>
                <p>Lavagem e higienização de tapetes nacionais e importados.</p>
            </article>
            <article class="servicos-item">
                <img src="https://static.wixstatic.com/media/d458d9_81468c4f14314ed2b12154d762c02624~mv2.jpg/v1/crop/x_0,y_39,w_432,h_260/fill/w_215,h_130,al_c,q_80,usm_0.66_1.00_0.01,enc_auto/lavagem_de_edredom_es_washtec.jpg" alt="Lavagem de Edredom" style="display: block;">
                <h2>Lavagem de Edredom</h2>
                <p>Lavagem e higienização de Edredons, cobertores, colchas, mantas e travesseiros.</p>
            </article>
            <article class="servicos-item">
                <img src="https://static.wixstatic.com/media/d458d9_1f9cd07e443f4eb7bc9f77a48b6c615e~mv2.png/v1/crop/x_25,y_0,w_749,h_448/fill/w_217,h_130,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/lavagem_de_pets_washtec.png" alt="Lavagem Linha Pet" style="display: block;">
                <h2>Lavagem Linha Pet</h2>
                <p>Lavagem e Higienização de Caminhas e colchões Pets.</p>
            </article>
            <article class="servicos-item">
                <img src="https://static.wixstatic.com/media/d458d9_2129d16e476c4b60be6c8571177f4602~mv2.png/v1/crop/x_0,y_61,w_800,h_478/fill/w_217,h_130,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/lavagem_de_kids_washtec.png" alt="Lavagem Linha Kids" style="display: block;">
                <h2>Lavagem Linha Kids</h2>
                <p>Lavagem e higienização de Bichos de Pelúcia, Carrinhos e Bebê Conforto.</p>
            </article>
            <article class="servicos-item">
                <img src="https://static.wixstatic.com/media/d458d9_e44d857bb39546a5a902de303aa513aa~mv2.png/v1/crop/x_0,y_47,w_843,h_508/fill/w_215,h_130,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/lavagem_de_tenis_washtec.png" alt="Lavagem Tênis/Calçados" style="display: block;">
                <h2>Lavagem Tênis/Calçados</h2>
                <p>Lavagem e higienização de todos os tipos de Tênis e Calçados.</p>
            </article>
            <article class="servicos-item">
                <img src="https://static.wixstatic.com/media/d458d9_9a3938d45bfa4a289591148926ad896a~mv2.jpg/v1/crop/x_0,y_23,w_650,h_389/fill/w_217,h_130,al_c,q_80,usm_0.66_1.00_0.01,enc_auto/c3c85cd3b605a22029c637910aa31d1d.jpg" alt="Lavagem Artigos em Couro" style="display: block;">
                <h2>Lavagem Artigos em Couro</h2>
                <p>Lavagem e higienização de Bolsas, Jaquetas e Botas em couro.</p>
            </article>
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