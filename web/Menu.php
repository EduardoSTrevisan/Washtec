<?php



require_once 'config/conexao.php';


verificar_login(); 


$nome_usuario = htmlspecialchars($_SESSION['user_name']);
$tipo_usuario = $_SESSION['user_type'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Painel de Controle - WASHTEC MOCOCA</title>
    
    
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
<?php if ($tipo_usuario == 'admin' || $tipo_usuario == 'funcionario'): ?>
    <nav>
        <div class="navbar">
            <a href="index.php" class="navbar-item">HOME</a>
            <a href="Menu.php" class="navbar-item active">MENU</a>
            <a href="admin_novo_cliente.php" class="navbar-item novo">+ NOVO CLIENTE</a>
            <a href="novoPedido.php" class="navbar-item novo">+ NOVO PEDIDO</a>
            <a href="admCliente.php" class="navbar-item">ADM CLIENTES</a>
            <a href="gerenciarPedidos.php" class="navbar-item">GERENCIAR PEDIDOS</a>
            <a href="pedidosPendentes.php" class="navbar-item">PENDENTES</a>
            <a href="adminAgendamentos.php" class="navbar-item">AGENDAMENTOS</a>
            <a href="adminRelatorio.php" class="navbar-item">RELATORIOS</a>
            <a href="adminFuncionarios.php" class="navbar-item">ADM FUNCIONÁRIOS</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
    </nav>
<?php else:  ?>
    <nav>
        <div class="navbar">
            <a href="index.php" class="navbar-item">HOME</a>
            <a href="tipoServico.php" class="navbar-item">SERVIÇOS</a>
            <a href="sobrenos.php" class="navbar-item">SOBRE NÓS</a>
            <a href="Menu.php" class="navbar-item active">MENU</a> <a href="agendar.php" class="navbar-item">AGENDAMENTO</a>
            <a href="statusPedido.php" class="navbar-item">MEUS PEDIDOS</a>
            <a href="editarPerfil.php" class="navbar-item">MEU PERFIL</a>
            <a href="meusAgendamentos.php" class="navbar-item">MEUS AGENDAMENTOS</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
    </nav>
<?php endif; ?>
<main>
    <br><br>
    <h2 style="text-align: center; color: #003366; margin-bottom: 20px;">
        Olá, <?php echo $nome_usuario; ?>! Bem-vindo(a) ao seu painel.
    </h2>
    
    <?php if (isset($_GET['erro']) && $_GET['erro'] == 'permissao'): ?>
        <p style="color: red; text-align: center; font-weight: bold; margin-bottom: 15px;">
            Você não tem permissão para acessar essa área!
        </p>
    <?php endif; ?>
    <?php if (isset($_GET['status']) && $_GET['status'] == 'perfil_sucesso'): ?>
        <p style="color: green; text-align: center; font-weight: bold; margin-bottom: 15px;">
            Perfil atualizado com sucesso!
        </p>
    <?php endif; ?>
    <?php if (isset($_GET['status']) && $_GET['status'] == 'agendamento_sucesso'): ?>
        <p style="color: green; text-align: center; font-weight: bold; margin-bottom: 15px;">
            Agendamento solicitado com sucesso! Aguarde nossa confirmação.
        </p>
    <?php endif; ?>


    <section class="principal-card">
        
        <?php if ($tipo_usuario == 'admin' || $tipo_usuario == 'funcionario'): ?>
            
            <a href="adminRelatorio.php" class="card-link">
                <article class="card">
                    <img src="https://static.wixstatic.com/media/d458d9_d179c9b9eecb4e8ba9690ed1df344e77~mv2.png" alt="Gerenciar Pedidos">
                    <h2>Gerenciar Pedidos</h2>
                    <p>Atualize o status e veja o histórico dos pedidos.</p>
                </article>
            </a>
            
            <a href="adminAgendamentos.php" class="card-link">
                <article class="card-escuro">
                    <img src="https://static.wixstatic.com/media/d458d9_6c07d413f33144a58caf3c53cf695a7c~mv2.png" alt="Agendamentos">
                    <h2>Ver Agendamentos</h2>
                    <p>Veja e confirme as solicitações de coleta/entrega.</p>
                </article>
            </a>

            <a href="admin_novo_cliente.php" class="card-link">
                <article class="card">
                    <img src="https://static.wixstatic.com/media/d458d9_f5034044b5cc42dd82461b6bba8d67ea~mv2.png" alt="Novo Cliente">
                    <h2>Novo Cliente</h2>
                    <p>Cadastre um novo cliente no sistema.</p>
                </article>
            </a>

            <a href="novoPedido.php" class="card-link">
                <article class="card-escuro">
                    <img src="https://static.wixstatic.com/media/d458d9_2a1fd94ea695472ab923ac908d43ba9c~mv2.png" alt="Novo Pedido">
                    <h2>Novo Pedido</h2>
                    <p>Cadastrar um novo pedido para um cliente.</p>
                </article>
            </a>

            <a href="admCliente.php" class="card-link">
                <article class="card">
                    <img src="https://static.wixstatic.com/media/d458d9_f5034044b5cc42dd82461b6bba8d67ea~mv2.png" alt="ADM Clientes">
                    <h2>ADM Clientes</h2>
                    <p>Veja e edite a lista de clientes cadastrados.</p>
                </article>
            </a>
            
            <a href="pedidosPendentes.php" class="card-link">
                <article class="card-escuro">
                    <img src="https://static.wixstatic.com/media/d458d9_d179c9b9eecb4e8ba9690ed1df344e77~mv2.png" alt="Pendentes">
                    <h2>Pedidos Pendentes</h2>
                    <p>Veja pedidos esquecidos há mais de 30 dias.</p>
                </article>
            </a>
        
        <?php endif; ?>
        
        <?php if ($tipo_usuario == 'cliente'): ?>
        
        <a href="statusPedido.php" class="card-link">
            <article class="card-escuro">
                <img src="https://static.wixstatic.com/media/d458d9_6c07d413f33144a58caf3c53cf695a7c~mv2.png" alt="Meus Pedidos">
                <h2>Meus Pedidos</h2>
                <p>Veja o status de todos os seus pedidos de lavagem.</p>
            </article>
        </a>

        <a href="editarPerfil.php" class="card-link">
            <article class="card">
                <img src="https://static.wixstatic.com/media/d458d9_f5034044b5cc42dd82461b6bba8d67ea~mv2.png" alt="Meu Perfil">
                <h2>Meu Perfil</h2>
                <p>Atualize seus dados cadastrais e sua senha.</p>
            </article>
        </a>

        <a href="agendar.php" class="card-link">
            <article class="card-escuro">
                <img src="https://static.wixstatic.com/media/d458d9_d179c9b9eecb4e8ba9690ed1df344e77~mv2.png" alt="Agendamento">
                <h2>Solicitar Atendimento</h2>
                <p>Solicite a Coleta ou Entrega dos seus produtos.</p>
            </article>
        </a>
        
        <a href="meusAgendamentos.php" class="card-link">
            <article class="card">
                <img src="https://static.wixstatic.com/media/d458d9_2a1fd94ea695472ab923ac908d43ba9c~mv2.png" alt="Meus Agendamentos">
                <h2>Meus Agendamentos</h2>
                <p>Veja o histórico das suas solicitações.</p>
            </article>
        </a>
        
        <?php endif; ?>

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
        const status = params.get('status');
        let mensagemAlerta = '';

       
        if (erro === 'permissao') {
            mensagemAlerta = 'ACESSO NEGADO: Você não tem permissão para acessar esta página.';
        }

        

        
        if (mensagemAlerta) {
            alert(mensagemAlerta);
            
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    });
</script>
</body>
</html>