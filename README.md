# WashTec – Sistema de Gestão para Lavanderia

Sistema completo (web + mobile) desenvolvido para a **Lavanderia WashTec, de Mococa-SP**, como projeto acadêmico do curso de Sistemas para Internet da **Fatec Mococa**.

🎥 **Vídeo de demonstração:** https://youtu.be/R7MXueM9qs0

## O problema

A WashTec já tinha um sistema interno, mas os clientes dependiam de contato direto para acompanhar pedidos e pedir serviços. O projeto criou um **aplicativo para o cliente** integrado ao **sistema web da lavanderia**, com tudo centralizado em um único banco de dados.

## Funcionalidades

**Sistema web (funcionários e administradores)**
- Login com níveis de acesso: admin, funcionário e cliente
- Cadastro de clientes, funcionários e pedidos
- Acompanhamento do status dos pedidos e dos pagamentos
- Gestão de agendamentos de coleta e entrega
- Relatórios gerais e de pedidos

**Aplicativo mobile (clientes)**
- Cadastro com validação de CPF e login
- Acompanhamento das roupas em cada etapa da lavagem
- Agendamento de coleta e entrega, com busca de endereço pelo CEP
- Histórico de pedidos e avaliação do serviço
- Banco local (SQLite) com **sincronização de agendamentos** com o servidor
- CPF mascarado na tela de perfil (LGPD)

## Tecnologias

| Camada | Tecnologias |
|---|---|
| Web | PHP, HTML, CSS, JavaScript |
| Mobile | React Native (Expo), SQLite |
| Banco de dados | PostgreSQL |
| Integração | Serviço web **SOAP** (WSDL) com 18 operações e **8 APIs JSON** para o app |
| Segurança | Senhas com `password_hash`, PDO, controle de sessão e de permissões |

## Arquitetura

```
 App React Native ──(APIs JSON)──┐
                                 ├──> Serviço SOAP (server.php) ──> PostgreSQL
 Site PHP ───────(cliente SOAP)──┘
```

O site e o aplicativo usam **o mesmo serviço SOAP**, então as regras de negócio ficam em um único lugar.

## Estrutura

```
web/        site em PHP (telas, process/, config/ com as APIs, soap_clientes/)
mobile/     aplicativo React Native
database/   script do banco (estrutura + catálogo de serviços)
```

## Como rodar

1. **Banco:** instale o PostgreSQL e rode `database/INSTALAR_BANCO.bat` (ou importe `database/washtec_schema.sql` em um banco chamado `washtec_v4`).
2. **Web:** copie a pasta `web/` para o servidor (WAMP/XAMPP) com o nome `WashtecFinal_v55`. Coloque a senha do seu PostgreSQL em `web/config/conexao.php` e `web/soap_clientes/server.php` (onde está `SUA_SENHA_AQUI`). Ative as extensões `pdo_pgsql` e `soap` do PHP.
3. **Mobile:** em `mobile/src/config.js`, troque `SEU_IP_AQUI` pelo IP do computador onde o servidor está rodando. Depois rode `npm install` e `npx expo start`. O celular e o computador precisam estar no mesmo Wi-Fi.

## Equipe

Projeto desenvolvido em equipe na Fatec Mococa por Ana Clara Santos, Brenda Oliveira, Eduardo Trevisan, Mateus Baccine e Vitória Maria Souza.
