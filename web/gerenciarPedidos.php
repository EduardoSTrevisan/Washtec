<?php


require_once 'config/conexao.php';
verificar_acesso_geral(); 

$pedidos = [];

try {
    // Agora a tela nao faz mais o SELECT direto no banco
    // ela chama o servico SOAP, e o servico e que busca no PostgreSQL
    $client = new SoapClient("soap_clientes/clientes.wsdl",
    ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

    // Chamo a operacao listarPedidosAtivos (pedidos que ainda nao foram entregues)
    $resultado = $client->listarPedidosAtivos();

    // O servico devolve um texto JSON
    // json_decode com true transforma o JSON em array, para eu usar $pedido['coluna']
    $dados = json_decode($resultado, true);

    if ($dados['erro'] == false) {
        $pedidos = $dados['pedidos'];
    } else {
        $erro_banco = $dados['mensagem'];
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
    <title>ADM - Gerenciar Pedidos Ativos</title>
    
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
            <a href="https://wa.me/5519993877242/?text=urlencodedtex"><img src="https://static.wixstatic.com/media/d458d9_43c2f991d4554c5ea7680582036bf175~mv2.png/v1/fill/w_160,h_41,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/cta-botao-whatsapp.png" alt="whatsapp"></a>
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
            <a href="gerenciarPedidos.php" class="navbar-item active">GERENCIAR PEDIDOS</a>
            <a href="pedidosPendentes.php" class="navbar-item">PENDENTES</a>
            <a href="adminAgendamentos.php" class="navbar-item">AGENDAMENTOS</a>
            <a href="adminRelatorio.php" class="navbar-item">RELATORIOS</a>
            <a href="adminFuncionarios.php" class="navbar-item">ADM FUNCIONÁRIOS</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
    </nav>
<main>
    <br><br>
    <section class="cadastro" style="width: 80%; max-width: 1000px;">
        <h1>Painel ADM: Gerenciar Pedidos Ativos</h1>
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'sucesso' || isset($_GET['status']) && $_GET['status'] == 'novo_sucesso'): ?>
            <p style="color: green; text-align: center; font-weight: bold; margin-bottom: 15px;">
                Ação concluída com sucesso!
            </p>
        <?php endif; ?>

        <div class="form-filtro">
             <label for="buscaTabela">Busca Rápida:</label>
             <input type="text" id="buscaTabela" placeholder="Digite um Nome ou Item...">
        </div>

        <?php if (isset($erro_banco)): ?>
            <p style="color: red;"><?php echo $erro_banco; ?></p>
        <?php endif; ?>

        <table class="tabela-consulta">
            <thead>
                <tr>
                    <th>Nº Pedido</th>
                    <th>Cliente</th>
                    <th>Itens no Pedido</th>
                    <th>Status Atual</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody id="tabela-corpo">
                <?php if (count($pedidos) > 0): ?>
                    <?php foreach ($pedidos as $pedido): 
                        $status = $pedido['statusservico'];
                        $classe_status = 'status-' . str_replace(' ', '-', $status);
                    ?>
                        <tr class="<?php echo $classe_status; ?>">
                            <td><?php echo htmlspecialchars($pedido['idpedidos']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['nome_cliente']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['itens_do_pedido']); ?></td>
                            <td style="font-weight: bold;"><?php echo htmlspecialchars(ucfirst($status)); ?></td>
                            
                            <td>
                                <form action="process/atualizar_status.php" method="POST" class="form-acao-tabela">
                                    <input type="hidden" name="origem" value="gerenciarPedidos">
                                    <input type="hidden" name="id_pedido" value="<?php echo $pedido['idpedidos']; ?>">
                                    
                                    <?php if ($status == 'Pendente'): ?>
                                        <input type="hidden" name="status_novo" value="Em Lavagem">
                                        <button type="submit" class="btn-status">Mover para "Em Lavagem"</button>
                                        
                                    <?php elseif ($status == 'Em Lavagem'): ?>
                                        <input type="hidden" name="status_novo" value="Finalizado">
                                        <button type="submit" class="btn-status">Mover para "Finalizado"</button>
                                        
                                    <?php elseif ($status == 'Finalizado'): ?>
                                        <input type="hidden" name="status_novo" value="Entregue">
                                        <button type="submit" class="btn-status">Marcar como "Entregue"</button>
                                    <?php endif; ?>
                                </form>
                            </td>
                            </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Nenhum pedido ativo encontrado.</td>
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

<script>
    
    document.getElementById('buscaTabela').addEventListener('keyup', function() {
        var termoBusca = this.value.toLowerCase();
        var linhas = document.querySelectorAll('tbody#tabela-corpo tr');

        linhas.forEach(function(linha) {
            if (linha.children.length > 1) { 
                var textoLinha = linha.textContent.toLowerCase();
                if (textoLinha.includes(termoBusca)) {
                    linha.style.display = '';
                } else {
                    linha.style.display = 'none';
                }
            }
        });
    });
    
    
</script>
</body>
</html>