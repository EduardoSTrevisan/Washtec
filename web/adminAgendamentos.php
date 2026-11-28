<?php


require_once 'config/conexao.php';
verificar_acesso_geral(); 


$agendamentos = [];
try {
    // Agora a tela nao faz mais o SELECT direto no banco
    // ela chama o servico SOAP, e o servico e que busca no PostgreSQL
    $client = new SoapClient("soap_clientes/clientes.wsdl",
    ["location"=> "http://localhost/WashtecFinal_v55/soap_clientes/server.php"]);

    // Chamo a operacao listarAgendamentos (ela nao precisa de parametro)
    $resultado = $client->listarAgendamentos();

    // O servico devolve um texto JSON
    // json_decode com true transforma o JSON em array, para eu usar $ag['coluna']
    $dados = json_decode($resultado, true);

    if ($dados['erro'] == false) {
        $agendamentos = $dados['agendamentos'];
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
    <title>ADM - Gerenciar Agendamentos</title>
    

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
            <a href="adminAgendamentos.php" class="navbar-item active">AGENDAMENTOS</a>
            <a href="adminRelatorio.php" class="navbar-item">RELATORIOS</a>
            <a href="adminFuncionarios.php" class="navbar-item">ADM FUNCIONÁRIOS</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
    </nav>
<main>
    <br><br>
    <section class="cadastro" style="width: 80%; max-width: 1000px;">
        <h1>Painel ADM: Gerenciar Agendamentos</h1>
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'sucesso'): ?>
            <p style="color: green; text-align: center; font-weight: bold; margin-bottom: 15px;">
                Status do agendamento atualizado com sucesso!
            </p>
        <?php endif; ?>

        <div class="form-filtro">
             <label for="buscaTabela">Busca Rápida:</label>
             <input type="text" id="buscaTabela" placeholder="Digite Nome, Telefone ou Tipo de Atendimento...">
        </div>

        <?php if (isset($erro_banco)): ?>
            <p style="color: red;"><?php echo $erro_banco; ?></p>
        <?php endif; ?>

        <table class="tabela-consulta">
            <thead>
                <tr>
                    <th>Data/Hora</th>
                    <th>Cliente</th>
                    <th>Telefone</th>
                    <th>Tipo</th>
                    <th>Pedido Nº</th>
                    <th>Status</th>
                    <th>Observações</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody id="tabela-corpo">
                <?php if (count($agendamentos) > 0): ?>
                    <?php foreach ($agendamentos as $ag): ?>
                        <tr>
                            <td><?php echo date('d/m/Y \à\s H:i', strtotime($ag['data_agendamento'])); ?></td>
                            <!-- ?? '' = se o campo vier vazio (NULL) do banco, mostra texto vazio. Sem isso o PHP 8 da aviso no htmlspecialchars -->
                            <td><?php echo htmlspecialchars($ag['nome_cliente'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($ag['cliente_telefone'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($ag['tipo_agendamento'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($ag['pedidos_idpedidos'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($ag['status_agendamento'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($ag['observacoes'] ?? ''); ?></td>
                            
                            <td>
                                <div class="acoes-container">
                                    <?php if ($ag['status_agendamento'] == 'Pendente'): ?>
                                        <form action="process/atualizar_status_agendamento.php" method="POST">
                                            <input type="hidden" name="id_agendamento" value="<?php echo $ag['idagendamento']; ?>">
                                            <input type="hidden" name="status_novo" value="Confirmado">
                                            <button type="submit" class="btn-confirmar" title="Confirmar Agendamento">Confirmar</button>
                                        </form>
                                        <form action="process/atualizar_status_agendamento.php" method="POST">
                                            <input type="hidden" name="id_agendamento" value="<?php echo $ag['idagendamento']; ?>">
                                            <input type="hidden" name="status_novo" value="Cancelado">
                                            <button type="submit" class="btn-cancelar" title="Cancelar Agendamento">Cancelar</button>
                                        </form>
                                    <?php else: ?>
                                        (Concluído)
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Nenhum agendamento encontrado.</td>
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
<script src="script.js"></script>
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