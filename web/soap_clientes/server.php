<?php
    // Aqui eu crio o servidor SOAP e passo o meu WSDL,
    // assim ele sabe quais operacoes existem
    $server = new SoapServer("clientes.wsdl");

    // Essa funcao conecta no banco PostgreSQL do projeto
    // (os mesmos dados que a gente usa nas APIs do WashTEC)
    // eu fiz ela separada para nao repetir a conexao em toda operacao
    function conectarBanco(){
        $pdo = new PDO("pgsql:host=localhost;port=5432;dbname=washtec_v4", "postgres", "SUA_SENHA_AQUI");
        // isso faz o PDO avisar quando der erro no SQL, ai cai no catch
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }


    // ============ 1. CONSULTAR CLIENTE ============
    // Essa e a funcao da operacao consultarCliente que esta no WSDL
    // ela recebe o CPF que o cliente mandou
    function consultarCliente($cpf){

        // Aqui eu conecto no banco
        $pdo = conectarBanco();

        // Aqui e o SELECT que busca o cliente pelo CPF
        // o ? e o lugar onde vai entrar o CPF
        $sql = "SELECT nome, email, telefone, cidade FROM usuarios WHERE tipo_usuario = 'cliente' AND cpf = ?";

        // prepare deixa o SQL pronto
        $stmt = $pdo->prepare($sql);

        // execute roda o SQL colocando o CPF no lugar do ?
        $stmt->execute([$cpf]);

        // fetch pega a linha que o banco encontrou
        // FETCH_ASSOC faz eu acessar pelo nome da coluna, tipo $cliente['nome']
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

        // Se achou o cliente, eu devolvo os dados dele em um texto
        if($cliente){
            return "Nome: ".$cliente['nome']." | E-mail: ".$cliente['email']." | Telefone: ".$cliente['telefone']." | Cidade: ".$cliente['cidade'];
        }

        // Se nao achou, devolvo essa mensagem
        return "Cliente nao encontrado";
    }


    // ============ 2. LISTAR AGENDAMENTOS ============
    // Usada na tela adminAgendamentos.php
    // nao recebe nada e devolve todos os agendamentos em JSON
    function listarAgendamentos(){
        try {
            $pdo = conectarBanco();

            // JOIN junta agendamentos -> clientes -> usuarios para pegar o nome e o telefone
            $sql = "SELECT
                        a.idagendamento,
                        a.data_agendamento,
                        a.tipo_agendamento,
                        a.status_agendamento,
                        a.observacoes,
                        u.nome AS nome_cliente,
                        u.telefone AS cliente_telefone,
                        a.pedidos_idpedidos
                    FROM agendamentos a
                    JOIN clientes c ON a.clientes_idclientes = c.idclientes
                    JOIN usuarios u ON c.usuarios_idusuarios = u.idusuarios
                    ORDER BY a.data_agendamento DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            // fetchAll pega todas as linhas
            $agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // json_encode transforma o array do PHP em texto JSON
            return json_encode(["erro" => false, "agendamentos" => $agendamentos]);

        } catch (PDOException $e) {
            // Se der erro, devolvo um JSON de erro
            return json_encode(["erro" => true, "mensagem" => "Erro ao consultar agendamentos: " . $e->getMessage()]);
        }
    }


    // ============ 3. ATUALIZAR STATUS DO AGENDAMENTO ============
    // Usada no process/atualizar_status_agendamento.php
    // recebe o id do agendamento e o status novo (Confirmado ou Cancelado)
    function atualizarStatusAgendamento($id_agendamento, $status_novo){
        try {
            $pdo = conectarBanco();

            $sql = "UPDATE agendamentos SET status_agendamento = ? WHERE idagendamento = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$status_novo, $id_agendamento]);

            return json_encode(["erro" => false, "mensagem" => "Status do agendamento atualizado com sucesso!"]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao atualizar o status do agendamento: " . $e->getMessage()]);
        }
    }


    // ============ 4. RELATORIO GERAL ============
    // Usada na tela adminRelatorio.php (o resumo la em cima)
    // devolve os totais, os pedidos por status e os pedidos por pagamento
    function relatorioGeral(){
        try {
            $pdo = conectarBanco();

            // COUNT(*) conta quantas linhas tem em cada tabela
            // fetchColumn pega so o numero que o COUNT devolveu
            $total_clientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
            $total_pedidos = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
            $total_agendamentos = $pdo->query("SELECT COUNT(*) FROM agendamentos")->fetchColumn();

            // GROUP BY junta os pedidos que tem o mesmo status
            // e o COUNT conta quantos tem em cada grupo
            $sql_status = "SELECT statusServico AS status, COUNT(*) AS quantidade
                           FROM pedidos
                           GROUP BY statusServico
                           ORDER BY quantidade DESC";
            $por_status = $pdo->query($sql_status)->fetchAll(PDO::FETCH_ASSOC);

            // mesma ideia, so que agrupando pelo status do pagamento
            $sql_pagamento = "SELECT statusPagamento AS pagamento, COUNT(*) AS quantidade
                              FROM pedidos
                              GROUP BY statusPagamento
                              ORDER BY quantidade DESC";
            $por_pagamento = $pdo->query($sql_pagamento)->fetchAll(PDO::FETCH_ASSOC);

            return json_encode([
                "erro" => false,
                "total_clientes" => $total_clientes,
                "total_pedidos" => $total_pedidos,
                "total_agendamentos" => $total_agendamentos,
                "por_status" => $por_status,
                "por_pagamento" => $por_pagamento
            ]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao gerar relatorio geral: " . $e->getMessage()]);
        }
    }


    // ============ 5. RELATORIO DE PEDIDOS (COM HISTORICO) ============
    // Usada na tela adminRelatorio.php (a tabela de pedidos)
    // recebe a pagina e devolve 20 pedidos por vez, junto com o historico de cada um
    function relatorioPedidos($pagina){
        try {
            $pdo = conectarBanco();

            // Calcula de qual pedido comeca a pagina
            $limite = 20;
            $offset = ($pagina - 1) * $limite;

            // Conta quantos pedidos tem no total para saber quantas paginas existem
            $total_pedidos = $pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
            $total_paginas = (int)ceil($total_pedidos / $limite);
            if ($total_paginas < 1) $total_paginas = 1;

            // Busca os pedidos da pagina, com o cliente e as pecas juntas
            $sql = "SELECT
                        p.idpedidos, p.statusServico, p.dataCriacao, p.statuspagamento,
                        u.nome AS nome_cliente, u.cpf AS cliente_cpf, u.telefone AS cliente_telefone,
                        STRING_AGG(i.tipoPeca, ', ') AS itens_do_pedido
                    FROM pedidos p
                    JOIN clientes c ON p.clientes_idclientes = c.idclientes
                    JOIN usuarios u ON c.usuarios_idusuarios = u.idusuarios
                    LEFT JOIN itens i ON p.idpedidos = i.pedidos_idpedidos
                    GROUP BY p.idpedidos, u.nome, u.cpf, u.telefone
                    ORDER BY p.dataCriacao DESC
                    LIMIT ? OFFSET ?";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(1, $limite, PDO::PARAM_INT);
            $stmt->bindParam(2, $offset, PDO::PARAM_INT);
            $stmt->execute();
            $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Guarda os ids dos pedidos para buscar o historico so deles
            $pedidos_ids = [];
            foreach ($pedidos as $pedido) {
                $pedidos_ids[] = $pedido['idpedidos'];
            }

            // Busca o historico e separa por pedido
            $historico = [];
            if (count($pedidos_ids) > 0) {
                // monta um ? para cada pedido, tipo: ?,?,?
                $placeholders = implode(',', array_fill(0, count($pedidos_ids), '?'));

                $sql_historico = "SELECT h.*, u.nome AS nome_funcionario
                                  FROM pedidos_historico h
                                  LEFT JOIN funcionarios f ON h.funcionarios_idfuncionarios = f.idfuncionarios
                                  LEFT JOIN usuarios u ON f.usuarios_idusuarios = u.idusuarios
                                  WHERE h.pedidos_idpedidos IN ($placeholders)
                                  ORDER BY h.data_mudanca ASC";

                $stmt_historico = $pdo->prepare($sql_historico);
                $stmt_historico->execute($pedidos_ids);

                while ($row = $stmt_historico->fetch(PDO::FETCH_ASSOC)) {
                    $historico[$row['pedidos_idpedidos']][] = $row;
                }
            }

            return json_encode([
                "erro" => false,
                "total_paginas" => $total_paginas,
                "pedidos" => $pedidos,
                "historico" => $historico
            ]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao consultar pedidos: " . $e->getMessage()]);
        }
    }


    // ============ 6. LISTAR CLIENTES ============
    // Usada na tela novoPedido.php para aparecer a lista de clientes
    function listarClientes(){
        try {
            $pdo = conectarBanco();

            $sql = "SELECT c.idclientes, u.nome
                    FROM clientes c
                    JOIN usuarios u ON c.usuarios_idusuarios = u.idusuarios
                    ORDER BY u.nome ASC";
            $clientes = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

            return json_encode(["erro" => false, "clientes" => $clientes]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao carregar clientes: " . $e->getMessage()]);
        }
    }


    // ============ 7. CADASTRAR PEDIDO ============
    // Usada no process/processa_produto.php (formulario do novoPedido.php)
    // grava o pedido, a peca e o historico
    function cadastrarPedido($id_cliente, $id_funcionario, $tipoServico, $tipoPeca, $tamanho, $Pcor, $Scor, $observacoes){
        $pdo = conectarBanco();

        // beginTransaction: ou grava tudo, ou nao grava nada
        // porque eu vou gravar em 3 tabelas
        $pdo->beginTransaction();
        try {
            // 1. Cria o pedido
            // RETURNING faz o banco devolver o id do pedido que acabou de criar
            $sql_pedido = "INSERT INTO pedidos (funcionarios_idfuncionarios, clientes_idclientes)
                           VALUES (?, ?)
                           RETURNING idpedidos";
            $stmt_pedido = $pdo->prepare($sql_pedido);
            $stmt_pedido->execute([$id_funcionario, $id_cliente]);
            $id_pedido_novo = $stmt_pedido->fetchColumn();

            // 2. Cria a peca ligada a esse pedido
            $sql_item = "INSERT INTO itens (pedidos_idpedidos, tipoPeca, tipoServico, tamanho, Pcor, Scor, observacoes)
                         VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt_item = $pdo->prepare($sql_item);
            $stmt_item->execute([$id_pedido_novo, $tipoPeca, $tipoServico, $tamanho, $Pcor, $Scor, $observacoes]);

            // 3. Grava no historico que o pedido foi criado como Pendente
            $sql_historico = "INSERT INTO pedidos_historico
                                (pedidos_idpedidos, funcionarios_idfuncionarios, status_anterior, status_novo, observacao)
                              VALUES (?, ?, ?, ?, ?)";
            $stmt_historico = $pdo->prepare($sql_historico);
            $stmt_historico->execute([$id_pedido_novo, $id_funcionario, NULL, 'Pendente', 'Pedido criado pelo administrador']);

            // commit confirma as 3 gravacoes
            $pdo->commit();

            return json_encode(["erro" => false, "mensagem" => "Pedido cadastrado com sucesso!", "id_pedido" => $id_pedido_novo]);

        } catch (PDOException $e) {
            // rollBack desfaz tudo se der erro
            $pdo->rollBack();
            return json_encode(["erro" => true, "mensagem" => "Erro ao cadastrar o pedido: " . $e->getMessage()]);
        }
    }


    // ============ 8. LISTAR PEDIDOS ATIVOS ============
    // Usada na tela gerenciarPedidos.php
    // devolve os pedidos que ainda nao foram entregues
    function listarPedidosAtivos(){
        try {
            $pdo = conectarBanco();

            $sql = "SELECT
                        p.idpedidos,
                        u.nome AS nome_cliente,
                        p.statusServico,
                        p.dataCriacao,
                        STRING_AGG(i.tipoPeca, ', ') AS itens_do_pedido
                    FROM pedidos p
                    JOIN clientes c ON p.clientes_idclientes = c.idclientes
                    JOIN usuarios u ON c.usuarios_idusuarios = u.idusuarios
                    LEFT JOIN itens i ON p.idpedidos = i.pedidos_idpedidos
                    WHERE p.statusServico != 'Entregue'
                    GROUP BY p.idpedidos, u.nome
                    ORDER BY p.dataCriacao ASC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return json_encode(["erro" => false, "pedidos" => $pedidos]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao consultar pedidos: " . $e->getMessage()]);
        }
    }


    // ============ 9. ATUALIZAR STATUS DO PEDIDO ============
    // Usada no process/atualizar_status.php (telas gerenciarPedidos e adminRelatorio)
    // muda o status, grava a data da etapa e guarda no historico
    function atualizarStatusPedido($id_pedido, $status_novo, $id_funcionario, $status_pagamento){
        $pdo = conectarBanco();

        // beginTransaction porque eu altero o pedido e gravo no historico
        $pdo->beginTransaction();
        try {
            // 1. Busca o status que o pedido tem agora
            $stmt_antigo = $pdo->prepare("SELECT statusServico FROM pedidos WHERE idpedidos = ?");
            $stmt_antigo->execute([$id_pedido]);
            $status_antigo = $stmt_antigo->fetchColumn();

            // se o fetchColumn devolveu false, o pedido nao existe
            if ($status_antigo === false) {
                $pdo->rollBack();
                return json_encode(["erro" => true, "mensagem" => "Pedido nao encontrado."]);
            }

            // 2. Monta o UPDATE, dependendo do status eu gravo a data daquela etapa
            $sql = "UPDATE pedidos SET statusServico = ?";
            $params = [$status_novo];

            if ($status_novo == 'Em Lavagem') {
                $sql .= ", dataInicioLavagem = NOW()";
            }
            if ($status_novo == 'Finalizado') {
                $sql .= ", dataFinalizacao = NOW()";
            }
            if ($status_novo == 'Entregue') {
                $sql .= ", dataEntrega = NOW()";

                // quando entrega, tambem pode gravar a forma de pagamento
                if (!empty($status_pagamento)) {
                    $sql .= ", statuspagamento = ?";
                    $params[] = $status_pagamento;
                }
            }

            $sql .= " WHERE idpedidos = ?";
            $params[] = $id_pedido;

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            // 3. Grava no historico o status antigo e o novo
            $sql_historico = "INSERT INTO pedidos_historico
                                (pedidos_idpedidos, funcionarios_idfuncionarios, status_anterior, status_novo, observacao)
                              VALUES (?, ?, ?, ?, ?)";
            $stmt_historico = $pdo->prepare($sql_historico);
            $stmt_historico->execute([$id_pedido, $id_funcionario, $status_antigo, $status_novo, 'Status atualizado pelo administrador']);

            $pdo->commit();

            return json_encode(["erro" => false, "mensagem" => "Status atualizado com sucesso!"]);

        } catch (PDOException $e) {
            $pdo->rollBack();
            return json_encode(["erro" => true, "mensagem" => "Erro ao atualizar o status: " . $e->getMessage()]);
        }
    }


    // ============ 10. LOGIN ============
    // Usada pelo WEB (process/processa_login.php) e pelo APP (config/api_login.php)
    // recebe o e-mail e a senha e devolve os dados do usuario
    function login($email, $senha){
        try {
            $pdo = conectarBanco();

            $stmt = $pdo->prepare("SELECT idusuarios, nome, email, senha, tipo_usuario FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Se nao achou o e-mail
            if (!$usuario) {
                return json_encode(["erro" => true, "mensagem" => "E-mail nao encontrado."]);
            }

            // password_verify compara a senha digitada com a senha criptografada do banco
            if (!password_verify($senha, $usuario['senha'])) {
                return json_encode(["erro" => true, "mensagem" => "Senha incorreta."]);
            }

            // Se for admin ou funcionario, busca tambem o id de funcionario
            // (o web precisa dele para gravar quem mexeu nos pedidos)
            $id_funcionario = null;
            if ($usuario['tipo_usuario'] == 'admin' || $usuario['tipo_usuario'] == 'funcionario') {
                $stmt_func = $pdo->prepare("SELECT idfuncionarios FROM funcionarios WHERE usuarios_idusuarios = ?");
                $stmt_func->execute([$usuario['idusuarios']]);
                $id_funcionario = $stmt_func->fetchColumn();
            }

            return json_encode([
                "erro" => false,
                "mensagem" => "Login realizado com sucesso!",
                "usuario" => [
                    "id" => $usuario['idusuarios'],
                    "nome" => $usuario['nome'],
                    "email" => $usuario['email'],
                    "tipo" => $usuario['tipo_usuario'],
                    "id_funcionario" => $id_funcionario
                ]
            ]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro no servidor: " . $e->getMessage()]);
        }
    }


    // ============ 11. CADASTRAR CLIENTE ============
    // Usada pelo WEB (process/processa_cadastro.php) e pelo APP (config/api_cadastro.php)
    // grava o usuario e o cliente
    function cadastrarCliente($nome, $email, $senha, $telefone, $cpf, $cidade, $quer_entrega){
        $pdo = conectarBanco();

        // Confere se o e-mail ja existe
        $stmt = $pdo->prepare("SELECT idusuarios FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return json_encode(["erro" => true, "mensagem" => "Este e-mail ja esta cadastrado."]);
        }

        // Confere se o CPF ja existe
        $stmt = $pdo->prepare("SELECT idusuarios FROM usuarios WHERE cpf = ?");
        $stmt->execute([$cpf]);
        if ($stmt->fetch()) {
            return json_encode(["erro" => true, "mensagem" => "Este CPF ja esta cadastrado."]);
        }

        // beginTransaction porque eu gravo em 2 tabelas (usuarios e clientes)
        $pdo->beginTransaction();
        try {
            // password_hash criptografa a senha antes de gravar
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            // 1. Grava o usuario e pega o id que o banco criou
            $sql_usuario = "INSERT INTO usuarios (nome, email, senha, tipo_usuario, telefone, cpf, cidade)
                            VALUES (?, ?, ?, 'cliente', ?, ?, ?)
                            RETURNING idusuarios";
            $stmt_usuario = $pdo->prepare($sql_usuario);
            $stmt_usuario->execute([$nome, $email, $senha_hash, $telefone, $cpf, $cidade]);
            $id_usuario = $stmt_usuario->fetchColumn();

            // 2. Grava o cliente ligado a esse usuario
            // quer_entrega chega como texto: '1' = quer entrega, '0' = nao quer
            $entrega = 1;
            if ($quer_entrega == '0') {
                $entrega = 0;
            }
            $sql_cliente = "INSERT INTO clientes (usuarios_idusuarios, cidade, quer_entrega) VALUES (?, ?, ?)";
            $stmt_cliente = $pdo->prepare($sql_cliente);
            $stmt_cliente->execute([$id_usuario, $cidade, $entrega]);

            $pdo->commit();

            return json_encode(["erro" => false, "mensagem" => "Cadastro realizado com sucesso!"]);

        } catch (PDOException $e) {
            $pdo->rollBack();
            return json_encode(["erro" => true, "mensagem" => "Erro ao cadastrar: " . $e->getMessage()]);
        }
    }


    // ============ 12. CRIAR AGENDAMENTO ============
    // Usada pelo APP (config/api_criar_agendamento.php),
    // quando ele sincroniza os agendamentos que estavam no SQLite
    function criarAgendamento($idusuarios, $tipo_agendamento, $data_agendamento, $hora_agendamento, $observacoes, $idpedido){
        try {
            $pdo = conectarBanco();

            // Acha o id do cliente a partir do id do usuario
            $stmt_cliente = $pdo->prepare("SELECT idclientes FROM clientes WHERE usuarios_idusuarios = ?");
            $stmt_cliente->execute([$idusuarios]);
            $id_cliente = $stmt_cliente->fetchColumn();

            if (!$id_cliente) {
                return json_encode(["erro" => true, "mensagem" => "Cliente nao encontrado."]);
            }

            // Junta a data com a hora (ex: 2026-11-20 14:30)
            // assim a tela do web mostra o horario certo
            $data_hora = $data_agendamento . ' ' . $hora_agendamento;

            $sql = "INSERT INTO agendamentos (clientes_idclientes, tipo_agendamento, data_agendamento, hora_agendamento, observacoes, pedidos_idpedidos, status_agendamento)
                    VALUES (?, ?, ?, ?, ?, ?, 'Pendente')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente, $tipo_agendamento, $data_hora, $hora_agendamento, $observacoes, $idpedido]);

            return json_encode(["erro" => false, "mensagem" => "Agendamento salvo!"]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao salvar agendamento: " . $e->getMessage()]);
        }
    }


    // ============ 13. EXCLUIR PEDIDO ============
    // Usada no process/excluirPedido.php (botao Excluir da tela adminRelatorio)
    function excluirPedido($id_pedido){
        try {
            $pdo = conectarBanco();

            $stmt = $pdo->prepare("DELETE FROM pedidos WHERE idpedidos = ?");
            $stmt->execute([$id_pedido]);

            return json_encode(["erro" => false, "mensagem" => "Pedido excluido com sucesso!"]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao excluir o pedido: " . $e->getMessage()]);
        }
    }


    // Essa funcao acha o id do cliente a partir do id do usuario logado no app
    // (o app conhece o idusuarios, mas os pedidos e agendamentos usam o idclientes)
    function buscarIdCliente($pdo, $idusuarios){
        $stmt = $pdo->prepare("SELECT idclientes FROM clientes WHERE usuarios_idusuarios = ?");
        $stmt->execute([$idusuarios]);
        return $stmt->fetchColumn();
    }


    // ============ 14. MINHAS ROUPAS ============
    // Usada pelo APP (config/api_minhas_roupas.php)
    // devolve os pedidos do cliente que ainda NAO foram entregues
    function minhasRoupas($idusuarios){
        try {
            $pdo = conectarBanco();

            $id_cliente = buscarIdCliente($pdo, $idusuarios);

            // Se nao achou o cliente, devolve lista vazia (o app mostra "nenhuma roupa")
            if (!$id_cliente) {
                return json_encode(["erro" => false, "pedidos" => []]);
            }

            // string_agg junta as pecas do pedido em um texto so, tipo "Camisa (Lavagem), Calca (Lavagem)"
            $sql = "SELECT
                        p.idpedidos,
                        p.statusServico AS status,
                        to_char(p.dataCriacao, 'DD/MM/YYYY') AS data_formatada,
                        COALESCE(string_agg(i.tipoPeca || ' (' || i.tipoServico || ')', ', '), 'Sem itens cadastrados') AS descricao
                    FROM pedidos p
                    LEFT JOIN itens i ON i.pedidos_idpedidos = p.idpedidos
                    WHERE p.clientes_idclientes = ? AND p.statusServico != 'Entregue'
                    GROUP BY p.idpedidos, p.statusServico, p.dataCriacao
                    ORDER BY p.idpedidos DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente]);

            return json_encode(["erro" => false, "pedidos" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao buscar roupas: " . $e->getMessage()]);
        }
    }


    // ============ 15. HISTORICO DO CLIENTE ============
    // Usada pelo APP (config/api_historico.php)
    // devolve os pedidos do cliente que JA foram entregues
    function historicoCliente($idusuarios){
        try {
            $pdo = conectarBanco();

            $id_cliente = buscarIdCliente($pdo, $idusuarios);
            if (!$id_cliente) {
                return json_encode(["erro" => false, "pedidos" => []]);
            }

            $sql = "SELECT
                        p.idpedidos,
                        p.statusServico AS status,
                        COALESCE(to_char(p.dataEntrega, 'DD/MM/YYYY'), 'Data nao informada') AS data_entrega,
                        COALESCE(string_agg(i.tipoPeca || ' (' || i.tipoServico || ')', ', '), 'Sem itens cadastrados') AS descricao
                    FROM pedidos p
                    LEFT JOIN itens i ON i.pedidos_idpedidos = p.idpedidos
                    WHERE p.clientes_idclientes = ? AND p.statusServico = 'Entregue'
                    GROUP BY p.idpedidos, p.statusServico, p.dataEntrega
                    ORDER BY p.idpedidos DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente]);

            return json_encode(["erro" => false, "pedidos" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao buscar historico: " . $e->getMessage()]);
        }
    }


    // ============ 16. MEUS AGENDAMENTOS ============
    // Usada pelo APP (config/api_meus_agendamentos.php), na tela Home
    // devolve os 3 agendamentos mais recentes do cliente
    function meusAgendamentos($idusuarios){
        try {
            $pdo = conectarBanco();

            $id_cliente = buscarIdCliente($pdo, $idusuarios);
            if (!$id_cliente) {
                return json_encode(["erro" => false, "agendamentos" => []]);
            }

            $sql = "SELECT
                        idagendamento,
                        tipo_agendamento,
                        to_char(data_agendamento, 'DD/MM/YYYY') AS data_formatada,
                        status_agendamento
                    FROM agendamentos
                    WHERE clientes_idclientes = ?
                    ORDER BY data_agendamento DESC
                    LIMIT 3";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente]);

            return json_encode(["erro" => false, "agendamentos" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao buscar agendamentos: " . $e->getMessage()]);
        }
    }


    // ============ 17. PEDIDOS FINALIZADOS ============
    // Usada pelo APP (config/api_pedidos_finalizados.php)
    // devolve os pedidos prontos esperando entrega (aviso da Home e lista do Agendamento)
    function pedidosFinalizados($idusuarios){
        try {
            $pdo = conectarBanco();

            $id_cliente = buscarIdCliente($pdo, $idusuarios);
            if (!$id_cliente) {
                return json_encode(["erro" => true, "pedidos" => []]);
            }

            $sql = "SELECT p.idpedidos,
                           COALESCE(string_agg(i.tipoPeca || ' (Pronto)', ', '), 'Sem itens descritos') AS pecas
                    FROM pedidos p
                    LEFT JOIN itens i ON i.pedidos_idpedidos = p.idpedidos
                    WHERE p.clientes_idclientes = ? AND p.statusServico = 'Finalizado'
                    GROUP BY p.idpedidos";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_cliente]);

            return json_encode(["erro" => false, "pedidos" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);

        } catch (PDOException $e) {
            return json_encode(["erro" => true, "mensagem" => "Erro ao buscar pedidos prontos: " . $e->getMessage()]);
        }
    }


    // ============ 18. EDITAR PERFIL ============
    // Usada pelo APP (config/api_editar_perfil.php)
    // altera nome, telefone, e-mail, senha e se o cliente quer entrega
    function editarPerfil($idusuarios, $nome, $telefone, $email, $senha, $quer_entrega){
        $pdo = conectarBanco();

        // Confere se o e-mail novo ja e de OUTRA pessoa
        $stmt = $pdo->prepare("SELECT idusuarios FROM usuarios WHERE email = ? AND idusuarios != ?");
        $stmt->execute([$email, $idusuarios]);
        if ($stmt->fetch()) {
            return json_encode(["erro" => true, "mensagem" => "Este E-mail ja esta sendo usado por outra conta."]);
        }

        // Se a senha ainda nao esta criptografada (nao comeca com $2y$), criptografa
        $senha_final = $senha;
        if (substr($senha, 0, 4) !== '$2y$') {
            $senha_final = password_hash($senha, PASSWORD_DEFAULT);
        }

        // beginTransaction porque altero 2 tabelas (usuarios e clientes)
        $pdo->beginTransaction();
        try {
            $sql = "UPDATE usuarios SET nome = ?, telefone = ?, email = ?, senha = ? WHERE idusuarios = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $telefone, $email, $senha_final, $idusuarios]);

            // quer_entrega chega como texto: '1' = quer entrega, '0' = nao quer
            $entrega = 1;
            if ($quer_entrega == '0') {
                $entrega = 0;
            }
            $stmt = $pdo->prepare("UPDATE clientes SET quer_entrega = ? WHERE usuarios_idusuarios = ?");
            $stmt->execute([$entrega, $idusuarios]);

            $pdo->commit();

            return json_encode(["erro" => false, "mensagem" => "Perfil atualizado com sucesso!"]);

        } catch (PDOException $e) {
            $pdo->rollBack();
            return json_encode(["erro" => true, "mensagem" => "Erro ao atualizar: " . $e->getMessage()]);
        }
    }


    // Aqui eu falo para o servidor quais funcoes fazem parte do servico
    // (uma para cada operation do WSDL)
    $server->addFunction("consultarCliente");
    $server->addFunction("listarAgendamentos");
    $server->addFunction("atualizarStatusAgendamento");
    $server->addFunction("relatorioGeral");
    $server->addFunction("relatorioPedidos");
    $server->addFunction("listarClientes");
    $server->addFunction("cadastrarPedido");
    $server->addFunction("listarPedidosAtivos");
    $server->addFunction("atualizarStatusPedido");
    $server->addFunction("login");
    $server->addFunction("cadastrarCliente");
    $server->addFunction("criarAgendamento");
    $server->addFunction("excluirPedido");
    $server->addFunction("minhasRoupas");
    $server->addFunction("historicoCliente");
    $server->addFunction("meusAgendamentos");
    $server->addFunction("pedidosFinalizados");
    $server->addFunction("editarPerfil");

    // handle faz o servidor receber o pedido do cliente e mandar a resposta
    $server->handle();
?>
