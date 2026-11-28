<?php


require_once 'config/conexao.php';
verificar_login(); 

$tipo_usuario = $_SESSION['user_type'];
$id_usuario_logado = $_SESSION['user_id'];


$pedidos_prontos = [];
try {
    $sql_pedidos = "
        SELECT p.idpedidos, STRING_AGG(i.tipoPeca, ', ') AS itens_do_pedido
        FROM pedidos p
        JOIN clientes c ON p.clientes_idclientes = c.idclientes
        LEFT JOIN itens i ON p.idpedidos = i.pedidos_idpedidos
        WHERE c.usuarios_idusuarios = ? AND p.statusServico = 'Finalizado'
        GROUP BY p.idpedidos
        ORDER BY p.dataFinalizacao DESC
    ";
    $stmt_pedidos = $pdo->prepare($sql_pedidos);
    $stmt_pedidos->execute([$id_usuario_logado]);
    $pedidos_prontos = $stmt_pedidos->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erro_banco = "Erro ao buscar pedidos prontos: " . $e->getMessage();
}


$horarios_reservados = [];
try {
    $sql_horarios = "
        SELECT data_agendamento, tipo_agendamento 
        FROM agendamentos 
        WHERE data_agendamento >= CURRENT_DATE 
          AND (status_agendamento = 'Pendente' OR status_agendamento = 'Confirmado')
        ORDER BY data_agendamento ASC
        LIMIT 20
    ";
    $stmt_horarios = $pdo->query($sql_horarios);
    $horarios_reservados = $stmt_horarios->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erro_banco_horarios = "Erro ao buscar horários: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Solicitar Agendamento - WASHTEC MOCOCA</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>
    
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
            <a href="sobrenos.php" class="navbar-item">SOBRE NÓS</a>
            <a href="Menu.php" class="navbar-item">MENU</a>
            <a href="agendar.php" class="navbar-item active">AGENDAMENTO</a>
            <a href="statusPedido.php" class="navbar-item">MEUS PEDIDOS</a>
            <a href="editarPerfil.php" class="navbar-item">MEU PERFIL</a>
            <a href="meusAgendamentos.php" class="navbar-item">MEUS AGENDAMENTOS</a>
            <a href="process/logout.php" class="navbar-item sair">SAIR</a>
        </div>
</nav>

<main>
    <br><br>
    <section class="cadastro" style="max-width: 500px;">
        <h1>Solicitar Atendimento</h1>
        
        <div class="horarios-reservados">
            <h3>Horários já solicitados (Evite estes):</h3>
            <?php if (count($horarios_reservados) > 0): ?>
                <ul>
                    <?php foreach ($horarios_reservados as $horario): ?>
                        <li>
                            <strong><?php echo date('d/m/Y \à\s H:i', strtotime($horario['data_agendamento'])); ?></strong>
                            (<?php echo htmlspecialchars($horario['tipo_agendamento']); ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Nenhum horário solicitado por enquanto para os próximos dias.</p>
            <?php endif; ?>
        </div>
        
        <?php if (count($pedidos_prontos) > 0): ?>
            <div class="pedidos-prontos">
                <h3>Você tem pedidos prontos para retirar!</h3>
                <ul>
                    <?php foreach ($pedidos_prontos as $pedido): ?>
                        <li>
                            <strong>Pedido Nº <?php echo $pedido['idpedidos']; ?>:</strong>
                            (<?php echo htmlspecialchars($pedido['itens_do_pedido']); ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form action="process/processa_agendamento.php" method="POST">
            
            <div class="grupo">
                <label style="margin-bottom: 10px; display: block; font-weight: bold; color: #003366;">Qual o tipo de solicitação?</label>
                <div class="grupo-radio-opcoes">
                    <div class="radio-item">
                        <input type="radio" id="tipo_loja" name="tipo_agendamento" value="Atendimento na Loja" required>
                        <label for="tipo_loja">Vou até a loja (Deixar roupas/Retirar)</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="tipo_coleta" name="tipo_agendamento" value="Coleta">
                        <label for="tipo_coleta">Solicitar Coleta (Buscar roupas)</label>
                    </div>
                    <div class="radio-item">
                        <input type="radio" id="tipo_entrega" name="tipo_agendamento" value="Entrega">
                        <label for="tipo_entrega">Solicitar Entrega (Trazer roupas prontas)</label>
                    </div>
                </div>
            </div>

            <?php if (count($pedidos_prontos) > 0): ?>
            <div class="grupo">
                <label for="pedidos_idpedidos" style="font-weight: bold; color: #003366;">Qual pedido você quer que a gente entregue? (Opcional)</label>
                <select id="pedidos_idpedidos" name="pedidos_idpedidos" class="input-datetime">
                    <option value="vazio">-- Não é para um pedido específico --</option>
                    <option value="todos">** TODOS OS PEDIDOS PRONTOS **</option>
                    <?php foreach ($pedidos_prontos as $pedido): ?>
                        <option value="<?php echo $pedido['idpedidos']; ?>">
                            Pedido Nº <?php echo $pedido['idpedidos']; ?> (<?php echo htmlspecialchars($pedido['itens_do_pedido']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="grupo">
                <label for="calendario" style="font-weight: bold; color: #003366;">Escolha o dia:</label>
                <input type="text" id="calendario" name="data_agendamento" class="input-flatpickr" placeholder="Clique para escolher a data..." required>
            </div>
            
            <div class="grupo">
                <label for="relogio" style="font-weight: bold; color: #003366;">Escolha o horário:</label>
                <input type="text" id="relogio" name="hora_agendamento" class="input-flatpickr" placeholder="Clique para escolher a hora..." required>
            </div>
            <div class="grupo">
                <label for="observacoes" style="font-weight: bold; color: #003366;">Observações (opcional):</label>
                <textarea id="observacoes" name="observacoes" rows="4" placeholder="Ex: Pedido Nº 5 e Nº 6. Deixar na portaria..." style="width: calc(100% - 22px); padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1em;"></textarea>
            </div>

            <div class="grupo" style="margin-top: 20px;">
                <button type="submit" class="botao-cadastro">Solicitar Agendamento</button>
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
    
    <script src="script.js"></script> <script>
        
        document.addEventListener("DOMContentLoaded", function() {
            
            
            flatpickr.localize(flatpickr.l10ns.pt);

           
            flatpickr("#calendario", {
                dateFormat: "Y-m-d", 
                minDate: "today",    
                altInput: true,      
                altFormat: "d/m/Y",  
            });

            
            flatpickr("#relogio", {
                enableTime: true,   
                noCalendar: true,   
                dateFormat: "H:i",  
                time_24hr: true,    
            });

            
            const params = new URLSearchParams(window.location.search);
            const erro = params.get('erro');

            if (erro) {
                let mensagemAlerta = '';
                
                if (erro === 'horario_ocupado') {
                    mensagemAlerta = 'ERRO: Esse horário já foi solicitado.\n\nPor favor, verifique a lista "Evite estes" e escolha um novo horário.';
                } else if (erro === 'campos_vazios') {
                    mensagemAlerta = 'ERRO: Tipo de solicitação, data e hora são obrigatórios.';
                } else if (erro === 'banco') {
                    mensagemAlerta = 'ERRO: Ocorreu um problema ao salvar seu agendamento. Tente novamente mais tarde.';
                }

                if (mensagemAlerta) {
                    alert(mensagemAlerta);
                    
                    window.history.replaceState({}, document.title, window.location.pathname);
                }
            }
            
        });
    </script>
    </body>
</html>