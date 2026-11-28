<?php


require_once 'config/conexao.php';
verificar_acesso_geral(); 


$pagina_atual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_atual < 1) $pagina_atual = 1;

$todos_pedidos = [];
$historico_completo = [];
$total_paginas = 0;
$relatorio = null;

try {
    // Agora a tela nao faz mais o SELECT direto no banco
    // ela chama o servico SOAP, e o servico e que busca no PostgreSQL
    $client = new SoapClient("soap_clientes/clientes.wsdl",
    ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

    // 1. RELATORIO GERAL: totais, pedidos por status e por pagamento
    $resultado_geral = $client->relatorioGeral();

    // json_decode com true transforma o JSON em array
    $relatorio = json_decode($resultado_geral, true);

    if ($relatorio['erro'] == true) {
        $erro_banco = $relatorio['mensagem'];
    }

    // 2. LISTA DE PEDIDOS: mando a pagina e recebo os pedidos e o historico
    $resultado_pedidos = $client->relatorioPedidos($pagina_atual);
    $dados = json_decode($resultado_pedidos, true);

    if ($dados['erro'] == false) {
        $todos_pedidos = $dados['pedidos'];
        $historico_completo = $dados['historico'];
        $total_paginas = $dados['total_paginas'];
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
    <title>ADM - Gerenciar Pedidos</title>
    
    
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
            <a href="gerenciarPedidos.php" class="navbar-item">GERENCIAR PEDIDOS</a>
            <a href="pedidosPendentes.php" class="navbar-item">PENDENTES</a>
            <a href="adminAgendamentos.php" class="navbar-item">AGENDAMENTOS</a>
            <a href="adminRelatorio.php" class="navbar-item active">RELATORIOS</a>
            <a href="adminFuncionarios.php" class="navbar-item">ADM FUNCIONÁRIOS</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
    </nav>
<main>
    <br><br>
    <section class="cadastro" style="width: 90%; max-width: 1200px;">
        <h1>Gerenciar Todos os Pedidos (Administrador)</h1>
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'excluido_sucesso'): ?>
            <p style="color: red; text-align: center; font-weight: bold; margin-bottom: 15px;">
                Pedido excluído com sucesso!
            </p>
        <?php endif; ?>
        <?php if (isset($_GET['status']) && ($_GET['status'] == 'sucesso' || $_GET['status'] == 'novo_sucesso')): ?>
            <p style="color: green; text-align: center; font-weight: bold; margin-bottom: 15px;">
                Ação concluída com sucesso!
            </p>
        <?php endif; ?>

        <!-- RELATORIO GERAL: os dados vem da operacao relatorioGeral do servico SOAP -->
        <?php if ($relatorio != null && $relatorio['erro'] == false): ?>
            <h2>Relatório Geral</h2>
            <table class="tabela-consulta">
                <thead>
                    <tr>
                        <th>Total de Clientes</th>
                        <th>Total de Pedidos</th>
                        <th>Total de Agendamentos</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $relatorio['total_clientes']; ?></td>
                        <td><?php echo $relatorio['total_pedidos']; ?></td>
                        <td><?php echo $relatorio['total_agendamentos']; ?></td>
                    </tr>
                </tbody>
            </table>
            <br>

            <table class="tabela-consulta">
                <thead>
                    <tr>
                        <th>Status do Serviço</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($relatorio['por_status'] as $linha): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($linha['status']); ?></td>
                            <td><?php echo $linha['quantidade']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <br>

            <table class="tabela-consulta">
                <thead>
                    <tr>
                        <th>Pagamento</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($relatorio['por_pagamento'] as $linha): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($linha['pagamento']); ?></td>
                            <td><?php echo $linha['quantidade']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <br>
        <?php endif; ?>

        <div class="form-filtro">
             <label for="buscaPedido">Filtrar por Nº Pedido:</label>
             <input type="text" id="buscaPedido" placeholder="Digite o número do pedido...">
        </div>
        
        <?php if (isset($erro_banco)): ?>
            <p style="color: red;"><?php echo $erro_banco; ?></p>
        
        <?php elseif (count($todos_pedidos) > 0): ?>
            
            <table class="tabela-consulta">
                <thead>
                    <tr>
                        <th></th>
                        <th>Nº Pedido</th>
                        <th>Cliente</th>
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th>Itens</th>
                        <th>Status Atual</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="tabela-corpo">
                    <?php foreach ($todos_pedidos as $pedido): 
                        $status_servico = $pedido['statusservico'];
                        $status_pagamento = $pedido['statuspagamento'];
                    ?>
                        <tr class="linha-pedido" data-idpedido="<?php echo $pedido['idpedidos']; ?>">
                            
                            <td>
                                <span class="btn-historico" onclick="toggleHistorico(<?php echo $pedido['idpedidos']; ?>)">+</span>
                            </td>
                            <td><?php echo htmlspecialchars($pedido['idpedidos']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['nome_cliente']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['cliente_cpf']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['cliente_telefone']); ?></td>
                            <td><?php echo htmlspecialchars($pedido['itens_do_pedido']); ?></td>
                            
                            <td style="font-weight: bold; color: #003366;">
                                <?php echo htmlspecialchars(ucfirst($status_servico)); ?>
                            </td>
                            
                            <td>
                                <div class="acoes-container">
                                
                                    <?php if ($status_servico != 'Entregue'): ?>
                                        <form action="process/atualizar_status.php" method="POST">
                                            <input type="hidden" name="pagina" value="<?php echo $pagina_atual; ?>">
                                            <input type="hidden" name="id_pedido" value="<?php echo $pedido['idpedidos']; ?>">
                                            <select name="status_novo" class="select-status" onchange="togglePagamento(this, 'status-<?php echo $pedido['idpedidos']; ?>')">
                                                <option value="Pendente" <?php if ($status_servico == 'Pendente') echo 'selected'; ?>>Pendente</option>
                                                <option value="Em Lavagem" <?php if ($status_servico == 'Em Lavagem') echo 'selected'; ?>>Em Lavagem</option>
                                                <option value="Finalizado" <?php if ($status_servico == 'Finalizado') echo 'selected'; ?>>Finalizado</option>
                                                <option value="Entregue">Entregue</option>
                                            </select>
                                            <select name="status_pagamento" class="select-status" 
                                                    id="pagamento-select-status-<?php echo $pedido['idpedidos']; ?>" 
                                                    style="display: none;">
                                                <option value="Pix">Pgto: Pix</option>
                                                <option value="Cartão">Pgto: Cartão</option>
                                                <option value="Dinheiro">Pgto: Dinheiro</option>
                                                <option value="Em aberto" selected>Pgto: Deixar em Aberto</option>
                                            </select>
                                            <button type="submit" class="btn-status">Atualizar</button>
                                        </form>
                                    
                                    <?php else: ?>
                                        <span class="status-concluido">(Serviço Concluído)</span>
                                        
                                        <?php if ($status_pagamento == 'Em aberto'): ?>
                                            <form action="process/atualizar_pagamento.php" method="POST">
                                                <input type="hidden" name="pagina" value="<?php echo $pagina_atual; ?>">
                                                <input type="hidden" name="id_pedido" value="<?php echo $pedido['idpedidos']; ?>">
                                                
                                                <select name="status_pagamento" class="select-status">
                                                    <option value="Em aberto" selected>Em aberto</option>
                                                    <option value="Pix">Pix</option>
                                                    <option value="Cartão">Cartão</option>
                                                    <option value="Dinheiro">Dinheiro</option>
                                                </select>
                                                
                                                <button type="submit" class="btn-status-pagamento">OK</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="status-pago">
                                                (Pgto: <?php echo htmlspecialchars($status_pagamento); ?>)
                                            </span>
                                        <?php endif; ?>
                                        
                                    <?php endif; ?>
                                    
                                    <a href="process/excluirPedido.php?id=<?php echo $pedido['idpedidos']; ?>&pagina=<?php echo $pagina_atual; ?>"
                                       class="btn-excluir" 
                                       onclick="return confirm('Tem certeza que quer excluir o pedido Nº <?php echo $pedido['idpedidos']; ?>? Esta ação não pode ser desfeita.');">
                                       Excluir
                                    </a>
                                </div>
                            </td>
                        </tr>
                        
                        <tr class="historico-detalhe" id="historico-<?php echo $pedido['idpedidos']; ?>">
                            <td colspan="8"> 
                                <table class="tabela-historico">
                                    <thead>
                                        <tr>
                                            <th>Data e Hora</th>
                                            <th>Status Novo</th>
                                            <th>Status Anterior</th>
                                            <th>Responsável</th>
                                            <th>Observação</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (isset($historico_completo[$pedido['idpedidos']])): ?>
                                            <?php foreach ($historico_completo[$pedido['idpedidos']] as $hist): ?>
                                                <tr>
                                                    <td><?php echo date('d/m/Y H:i', strtotime($hist['data_mudanca'])); ?></td>
                                                    <td style="font-weight: bold;"><?php echo htmlspecialchars($hist['status_novo']); ?></td>
                                                    <td><?php echo htmlspecialchars($hist['status_anterior'] ?? '---'); ?></td>
                                                    <td><?php echo htmlspecialchars($hist['nome_funcionario'] ?? 'Sistema/Admin'); ?></td>
                                                    <td><?php echo htmlspecialchars($hist['observacao']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="5">Nenhum histórico encontrado.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php else: ?>
            <p style="text-align: center; margin-top: 20px;">Nenhum pedido encontrado no sistema.</p>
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
<script>
  
    document.getElementById('buscaPedido').addEventListener('keyup', function() {
        var termoBusca = this.value.toLowerCase();
        
        var linhas = document.querySelectorAll('tbody#tabela-corpo tr.linha-pedido');

        linhas.forEach(function(linha) {
            var textoColunaPedido = linha.children[1].textContent.toLowerCase();
            var idPedido = linha.dataset.idpedido;
            var linhaHistorico = document.getElementById('historico-' + idPedido);
            
            if (textoColunaPedido.startsWith(termoBusca)) {
                linha.style.display = ''; 
            } else {
                linha.style.display = 'none'; 
                if (linhaHistorico) {
                    linhaHistorico.style.display = 'none';
                }
            }
        });
    });

    
    function toggleHistorico(id) {
        var linhaDetalhe = document.getElementById('historico-' + id);
        if (linhaDetalhe.style.display === 'table-row') {
            linhaDetalhe.style.display = 'none';
        } else {
            linhaDetalhe.style.display = 'table-row';
        }
    }

    
    function togglePagamento(selectStatus, selectPagamentoId) {
        var status = selectStatus.value;
        
        var selectPagamento = document.getElementById('pagamento-select-' + selectPagamentoId); 
        
        if (status === 'Entregue') {
            selectPagamento.style.display = 'inline-block';
        } else {
            selectPagamento.style.display = 'none';
        }
    }
</script>

</body>
</html>