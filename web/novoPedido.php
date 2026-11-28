<?php



require_once 'config/conexao.php';


verificar_acesso_geral();


$id_cliente_preselecionado = $_GET['novo_cliente_id'] ?? null;
$nome_preselecionado = ""; 


$lista_clientes = [];
try {
    // Agora a tela nao faz mais o SELECT direto no banco
    // ela chama o servico SOAP, e o servico e que busca no PostgreSQL
    $client = new SoapClient("soap_clientes/clientes.wsdl",
    ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

    // Chamo a operacao listarClientes para montar a lista de clientes
    $resultado = $client->listarClientes();

    // O servico devolve um texto JSON
    // json_decode com true transforma o JSON em array, para eu usar $cliente['nome']
    $dados = json_decode($resultado, true);

    if ($dados['erro'] == false) {
        $lista_clientes = $dados['clientes'];
    } else {
        $erro_banco = $dados['mensagem'];
    }


    if ($id_cliente_preselecionado) {
        foreach ($lista_clientes as $cliente) {
            if ($cliente['idclientes'] == $id_cliente_preselecionado) {
                $nome_preselecionado = htmlspecialchars($cliente['nome']);
                break; 
            }
        }
    }
    

} catch (Exception $e) {
    // Cai aqui se nao conseguir falar com o servico
    $erro_banco = "Erro ao chamar o servico: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>ADM - Novo Pedido</title>
    
    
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
            <a href="novoPedido.php" class="navbar-item novo active">+ NOVO PEDIDO</a>
            <a href="admCliente.php" class="navbar-item">ADM CLIENTES</a>
            <a href="gerenciarPedidos.php" class="navbar-item">GERENCIAR PEDIDOS</a>
            <a href="pedidosPendentes.php" class="navbar-item">PENDENTES</a>
            <a href="adminAgendamentos.php" class="navbar-item">AGENDAMENTOS</a>
            <a href="adminRelatorio.php" class="navbar-item">RELATORIOS</a>
            <a href="adminFuncionarios.php" class="navbar-item">ADM FUNCIONÁRIOS</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
    </nav>
<main>
    <br><br>
    <section class="cadastro">
        <h1>Novo Pedido (Administrador)</h1>
        
        <?php if ($id_cliente_preselecionado): ?>
            <p style="color: green; text-align: center; font-weight: bold; margin-bottom: 15px;">
                Novo cliente cadastrado com sucesso! Selecionamos ele para você.
            </p>
        <?php endif; ?>
        
        <form action="process/processa_produto.php" method="POST">
            
            <div class="grupo">
                <label for="cliente_nome">Cliente:</label>
                <input type="text" id="cliente_nome" list="lista-clientes" 
                       placeholder="Comece a digitar o nome do cliente..." 
                       value="<?php echo $nome_preselecionado; ?>" 
                       required>
                
                <datalist id="lista-clientes">
                    <?php foreach ($lista_clientes as $cliente): ?>
                        <option value="<?php echo htmlspecialchars($cliente['nome']); ?>">
                    <?php endforeach; ?>
                </datalist>

                <input type="hidden" name="id_cliente" id="id_cliente_hidden" 
                       value="<?php echo $id_cliente_preselecionado ?? ''; ?>">
            </div>
            <div class="grupo">
                <label for="tipoServico">Tipo de Serviço?</label>
                <select id="tipoServico" name="tipoServico" required>
                    <option value="Lavagem">Lavagem</option>
                    <option value="Tingimento">Tingimento</option>
                </select>
            </div>
            <div class="grupo">
                <label for="tipoPeca">Tipo da peça:</label>
                <input type="text" id="tipoPeca" name="tipoPeca" placeholder="Ex: Calça Jeans, Edredom" required>
            </div>
            <div class="grupo">
                <label for="tamanho">Tamanho:</label>
                <input type="text" id="tamanho" name="tamanho" placeholder="Ex: M, G, Casal, Solteiro" required>
            </div>
            <div class="grupo">
                <label for="Pcor">Cor Principal:</label>
                <input type="text" id="Pcor" name="Pcor" placeholder="Cor da peça" required>
            </div>
            <div class="grupo">
                <label for="Scor">Segunda Cor (se houver):</label>
                <input type="text" id="Scor" name="Scor" placeholder="Cor secundária ou 'N/A'">
            </div>
            <div class="grupo">
                <label for="observacoes">Observações:</label>
                <textarea id="observacoes" name="observacoes" rows="4" placeholder="Ex: Mancha de vinho, rasgado no bolso..."></textarea>
            </div>

            <div class="grupo">
                <button type="submit" class="botao-cadastro">Cadastrar Pedido</button>
                <a href="Menu.php" class="botao-cadastro">Voltar</a>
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

<script>
    
    var clienteMap = {};
    <?php foreach ($lista_clientes as $cliente): ?>
        
        clienteMap["<?php echo htmlspecialchars($cliente['nome'], ENT_QUOTES); ?>"] = "<?php echo $cliente['idclientes']; ?>";
    <?php endforeach; ?>

    
    document.getElementById('cliente_nome').addEventListener('input', function() {
        var nomeDigitado = this.value;
        var idCliente = clienteMap[nomeDigitado]; 
        var hiddenInput = document.getElementById('id_cliente_hidden');

        if (idCliente) {
            
            
            hiddenInput.value = idCliente;
        } else {
            
            hiddenInput.value = "";
        }
    });
</script>
</body>
</html>