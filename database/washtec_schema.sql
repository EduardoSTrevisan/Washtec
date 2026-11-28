--
-- PostgreSQL database dump
--


-- Dumped from database version 18.0
-- Dumped by pg_dump version 18.0

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

ALTER TABLE IF EXISTS ONLY public.tokens_acesso DROP CONSTRAINT IF EXISTS tokens_acesso_usuarios_idusuarios_fkey;
ALTER TABLE IF EXISTS ONLY public.pedidos_historico DROP CONSTRAINT IF EXISTS pedidos_historico_pedidos_idpedidos_fkey;
ALTER TABLE IF EXISTS ONLY public.pedidos_historico DROP CONSTRAINT IF EXISTS pedidos_historico_funcionarios_idfuncionarios_fkey;
ALTER TABLE IF EXISTS ONLY public.pedidos DROP CONSTRAINT IF EXISTS pedidos_funcionarios_idfuncionarios_fkey;
ALTER TABLE IF EXISTS ONLY public.pedidos DROP CONSTRAINT IF EXISTS pedidos_clientes_idclientes_fkey;
ALTER TABLE IF EXISTS ONLY public.itens DROP CONSTRAINT IF EXISTS itens_pedidos_idpedidos_fkey;
ALTER TABLE IF EXISTS ONLY public.funcionarios DROP CONSTRAINT IF EXISTS funcionarios_usuarios_idusuarios_fkey;
ALTER TABLE IF EXISTS ONLY public.clientes DROP CONSTRAINT IF EXISTS clientes_usuarios_idusuarios_fkey;
ALTER TABLE IF EXISTS ONLY public.avaliacoes DROP CONSTRAINT IF EXISTS avaliacoes_pedidos_idpedidos_fkey;
ALTER TABLE IF EXISTS ONLY public.avaliacoes DROP CONSTRAINT IF EXISTS avaliacoes_clientes_idclientes_fkey;
ALTER TABLE IF EXISTS ONLY public.agendamentos DROP CONSTRAINT IF EXISTS agendamentos_clientes_idclientes_fkey;
ALTER TABLE IF EXISTS ONLY public.agendamento_pedidos DROP CONSTRAINT IF EXISTS agendamento_pedidos_idpedidos_fkey;
ALTER TABLE IF EXISTS ONLY public.agendamento_pedidos DROP CONSTRAINT IF EXISTS agendamento_pedidos_idagendamento_fkey;
DROP INDEX IF EXISTS public.idx_tokens_token;
DROP INDEX IF EXISTS public.idx_tokens_expira;
DROP INDEX IF EXISTS public.idx_pedidos_status;
DROP INDEX IF EXISTS public.idx_pedidos_cliente;
DROP INDEX IF EXISTS public.idx_itens_pedido;
DROP INDEX IF EXISTS public.idx_historico_pedido;
DROP INDEX IF EXISTS public.idx_agendamentos_cliente;
ALTER TABLE IF EXISTS ONLY public.usuarios DROP CONSTRAINT IF EXISTS usuarios_pkey;
ALTER TABLE IF EXISTS ONLY public.usuarios DROP CONSTRAINT IF EXISTS usuarios_email_key;
ALTER TABLE IF EXISTS ONLY public.usuarios DROP CONSTRAINT IF EXISTS usuarios_cpf_key;
ALTER TABLE IF EXISTS ONLY public.tokens_acesso DROP CONSTRAINT IF EXISTS tokens_acesso_token_key;
ALTER TABLE IF EXISTS ONLY public.tokens_acesso DROP CONSTRAINT IF EXISTS tokens_acesso_pkey;
ALTER TABLE IF EXISTS ONLY public.pedidos DROP CONSTRAINT IF EXISTS pedidos_pkey;
ALTER TABLE IF EXISTS ONLY public.pedidos_historico DROP CONSTRAINT IF EXISTS pedidos_historico_pkey;
ALTER TABLE IF EXISTS ONLY public.itens DROP CONSTRAINT IF EXISTS itens_pkey;
ALTER TABLE IF EXISTS ONLY public.funcionarios DROP CONSTRAINT IF EXISTS funcionarios_pkey;
ALTER TABLE IF EXISTS ONLY public.clientes DROP CONSTRAINT IF EXISTS clientes_pkey;
ALTER TABLE IF EXISTS ONLY public.catalogo_servicos DROP CONSTRAINT IF EXISTS catalogo_servicos_pkey;
ALTER TABLE IF EXISTS ONLY public.avaliacoes DROP CONSTRAINT IF EXISTS avaliacoes_pkey;
ALTER TABLE IF EXISTS ONLY public.agendamentos DROP CONSTRAINT IF EXISTS agendamentos_pkey;
ALTER TABLE IF EXISTS ONLY public.agendamento_pedidos DROP CONSTRAINT IF EXISTS agendamento_pedidos_pkey;
ALTER TABLE IF EXISTS public.usuarios ALTER COLUMN idusuarios DROP DEFAULT;
ALTER TABLE IF EXISTS public.tokens_acesso ALTER COLUMN idtoken DROP DEFAULT;
ALTER TABLE IF EXISTS public.pedidos_historico ALTER COLUMN idhistorico DROP DEFAULT;
ALTER TABLE IF EXISTS public.pedidos ALTER COLUMN idpedidos DROP DEFAULT;
ALTER TABLE IF EXISTS public.itens ALTER COLUMN iditens DROP DEFAULT;
ALTER TABLE IF EXISTS public.funcionarios ALTER COLUMN idfuncionarios DROP DEFAULT;
ALTER TABLE IF EXISTS public.clientes ALTER COLUMN idclientes DROP DEFAULT;
ALTER TABLE IF EXISTS public.catalogo_servicos ALTER COLUMN idservico DROP DEFAULT;
ALTER TABLE IF EXISTS public.avaliacoes ALTER COLUMN idavaliacao DROP DEFAULT;
ALTER TABLE IF EXISTS public.agendamentos ALTER COLUMN idagendamento DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.usuarios_idusuarios_seq;
DROP TABLE IF EXISTS public.usuarios;
DROP SEQUENCE IF EXISTS public.tokens_acesso_idtoken_seq;
DROP TABLE IF EXISTS public.tokens_acesso;
DROP SEQUENCE IF EXISTS public.pedidos_idpedidos_seq;
DROP SEQUENCE IF EXISTS public.pedidos_historico_idhistorico_seq;
DROP TABLE IF EXISTS public.pedidos_historico;
DROP TABLE IF EXISTS public.pedidos;
DROP SEQUENCE IF EXISTS public.itens_iditens_seq;
DROP TABLE IF EXISTS public.itens;
DROP SEQUENCE IF EXISTS public.funcionarios_idfuncionarios_seq;
DROP TABLE IF EXISTS public.funcionarios;
DROP SEQUENCE IF EXISTS public.clientes_idclientes_seq;
DROP TABLE IF EXISTS public.clientes;
DROP SEQUENCE IF EXISTS public.catalogo_servicos_idservico_seq;
DROP TABLE IF EXISTS public.catalogo_servicos;
DROP SEQUENCE IF EXISTS public.avaliacoes_idavaliacao_seq;
DROP TABLE IF EXISTS public.avaliacoes;
DROP SEQUENCE IF EXISTS public.agendamentos_idagendamento_seq;
DROP TABLE IF EXISTS public.agendamentos;
DROP TABLE IF EXISTS public.agendamento_pedidos;
SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: agendamento_pedidos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.agendamento_pedidos (
    idagendamento integer NOT NULL,
    idpedidos integer NOT NULL
);


--
-- Name: agendamentos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.agendamentos (
    idagendamento integer NOT NULL,
    clientes_idclientes integer NOT NULL,
    pedidos_idpedidos character varying(255),
    tipo_agendamento character varying(50) NOT NULL,
    data_agendamento timestamp without time zone NOT NULL,
    status_agendamento character varying(50) DEFAULT 'Pendente'::character varying,
    observacoes text,
    hora_agendamento character varying(5)
);


--
-- Name: agendamentos_idagendamento_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.agendamentos_idagendamento_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: agendamentos_idagendamento_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.agendamentos_idagendamento_seq OWNED BY public.agendamentos.idagendamento;


--
-- Name: avaliacoes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.avaliacoes (
    idavaliacao integer NOT NULL,
    clientes_idclientes integer NOT NULL,
    pedidos_idpedidos integer,
    nota integer NOT NULL,
    comentario text,
    canal character varying(20) DEFAULT 'mobile'::character varying,
    data_avaliacao timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT avaliacoes_nota_check CHECK (((nota >= 1) AND (nota <= 5)))
);


--
-- Name: avaliacoes_idavaliacao_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.avaliacoes_idavaliacao_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: avaliacoes_idavaliacao_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.avaliacoes_idavaliacao_seq OWNED BY public.avaliacoes.idavaliacao;


--
-- Name: catalogo_servicos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.catalogo_servicos (
    idservico integer NOT NULL,
    titulo character varying(100) NOT NULL,
    descricao character varying(255),
    preco_referencia character varying(60),
    icone character varying(60),
    imagem_url character varying(500),
    ativo boolean DEFAULT true,
    ordem integer DEFAULT 0
);


--
-- Name: catalogo_servicos_idservico_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.catalogo_servicos_idservico_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: catalogo_servicos_idservico_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.catalogo_servicos_idservico_seq OWNED BY public.catalogo_servicos.idservico;


--
-- Name: clientes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.clientes (
    idclientes integer NOT NULL,
    usuarios_idusuarios integer NOT NULL,
    cep character varying(10),
    rua character varying(100),
    numero character varying(10),
    bairro character varying(80),
    cidade character varying(80),
    estado character(2),
    complemento character varying(100),
    quer_entrega boolean DEFAULT true
);


--
-- Name: clientes_idclientes_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.clientes_idclientes_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: clientes_idclientes_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.clientes_idclientes_seq OWNED BY public.clientes.idclientes;


--
-- Name: funcionarios; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.funcionarios (
    idfuncionarios integer NOT NULL,
    usuarios_idusuarios integer NOT NULL,
    cargo character varying(60),
    dataadmissao timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    salario numeric(12,2),
    CONSTRAINT funcionarios_salario_check CHECK ((salario >= (0)::numeric))
);


--
-- Name: funcionarios_idfuncionarios_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.funcionarios_idfuncionarios_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: funcionarios_idfuncionarios_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.funcionarios_idfuncionarios_seq OWNED BY public.funcionarios.idfuncionarios;


--
-- Name: itens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.itens (
    iditens integer NOT NULL,
    pedidos_idpedidos integer NOT NULL,
    tipopeca character varying(100) NOT NULL,
    tiposervico character varying(50),
    tamanho character varying(20),
    pcor character varying(100),
    scor character varying(100),
    observacoes character varying(200)
);


--
-- Name: itens_iditens_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.itens_iditens_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: itens_iditens_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.itens_iditens_seq OWNED BY public.itens.iditens;


--
-- Name: pedidos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pedidos (
    idpedidos integer NOT NULL,
    funcionarios_idfuncionarios integer,
    clientes_idclientes integer NOT NULL,
    datacriacao timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    datainiciolavagem timestamp without time zone,
    datafinalizacao timestamp without time zone,
    dataentrega timestamp without time zone,
    statusservico character varying(50) DEFAULT 'Pendente'::character varying,
    statuspagamento character varying(50) DEFAULT 'Em aberto'::character varying
);


--
-- Name: pedidos_historico; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pedidos_historico (
    idhistorico integer NOT NULL,
    pedidos_idpedidos integer NOT NULL,
    funcionarios_idfuncionarios integer,
    data_mudanca timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    status_anterior character varying(50),
    status_novo character varying(50) NOT NULL,
    observacao text
);


--
-- Name: pedidos_historico_idhistorico_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pedidos_historico_idhistorico_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pedidos_historico_idhistorico_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pedidos_historico_idhistorico_seq OWNED BY public.pedidos_historico.idhistorico;


--
-- Name: pedidos_idpedidos_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.pedidos_idpedidos_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: pedidos_idpedidos_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.pedidos_idpedidos_seq OWNED BY public.pedidos.idpedidos;


--
-- Name: tokens_acesso; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tokens_acesso (
    idtoken integer NOT NULL,
    usuarios_idusuarios integer NOT NULL,
    token character(64) NOT NULL,
    canal character varying(20) DEFAULT 'mobile'::character varying,
    criado_em timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    expira_em timestamp without time zone NOT NULL
);


--
-- Name: tokens_acesso_idtoken_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.tokens_acesso_idtoken_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: tokens_acesso_idtoken_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.tokens_acesso_idtoken_seq OWNED BY public.tokens_acesso.idtoken;


--
-- Name: usuarios; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.usuarios (
    idusuarios integer NOT NULL,
    nome character varying(100) NOT NULL,
    email character varying(120) NOT NULL,
    senha character varying(255) NOT NULL,
    tipo_usuario character varying(20),
    telefone character varying(20),
    cpf character varying(14),
    cidade character varying(150),
    datacadastro timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT usuarios_tipo_usuario_check CHECK (((tipo_usuario)::text = ANY ((ARRAY['cliente'::character varying, 'funcionario'::character varying, 'admin'::character varying])::text[])))
);


--
-- Name: usuarios_idusuarios_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.usuarios_idusuarios_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: usuarios_idusuarios_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.usuarios_idusuarios_seq OWNED BY public.usuarios.idusuarios;


--
-- Name: agendamentos idagendamento; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamentos ALTER COLUMN idagendamento SET DEFAULT nextval('public.agendamentos_idagendamento_seq'::regclass);


--
-- Name: avaliacoes idavaliacao; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.avaliacoes ALTER COLUMN idavaliacao SET DEFAULT nextval('public.avaliacoes_idavaliacao_seq'::regclass);


--
-- Name: catalogo_servicos idservico; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.catalogo_servicos ALTER COLUMN idservico SET DEFAULT nextval('public.catalogo_servicos_idservico_seq'::regclass);


--
-- Name: clientes idclientes; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.clientes ALTER COLUMN idclientes SET DEFAULT nextval('public.clientes_idclientes_seq'::regclass);


--
-- Name: funcionarios idfuncionarios; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.funcionarios ALTER COLUMN idfuncionarios SET DEFAULT nextval('public.funcionarios_idfuncionarios_seq'::regclass);


--
-- Name: itens iditens; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.itens ALTER COLUMN iditens SET DEFAULT nextval('public.itens_iditens_seq'::regclass);


--
-- Name: pedidos idpedidos; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedidos ALTER COLUMN idpedidos SET DEFAULT nextval('public.pedidos_idpedidos_seq'::regclass);


--
-- Name: pedidos_historico idhistorico; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedidos_historico ALTER COLUMN idhistorico SET DEFAULT nextval('public.pedidos_historico_idhistorico_seq'::regclass);


--
-- Name: tokens_acesso idtoken; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tokens_acesso ALTER COLUMN idtoken SET DEFAULT nextval('public.tokens_acesso_idtoken_seq'::regclass);


--
-- Name: usuarios idusuarios; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuarios ALTER COLUMN idusuarios SET DEFAULT nextval('public.usuarios_idusuarios_seq'::regclass);


--
-- Data for Name: agendamento_pedidos; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: agendamentos; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: avaliacoes; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: catalogo_servicos; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.catalogo_servicos VALUES (1, 'Lavagem de Tenis e Calcados', 'Lavagem e higienizacao de todos os tipos de tenis e calcados.', 'A partir de R$ 35,00', 'footsteps-outline', 'https://static.wixstatic.com/media/d458d9_e44d857bb39546a5a902de303aa513aa~mv2.png', true, 5);
INSERT INTO public.catalogo_servicos VALUES (2, 'Lavagem de Edredom', 'Lavagem e higienizacao de edredons, cobertores, colchas, mantas e travesseiros.', 'A partir de R$ 45,00', 'bed-outline', 'https://static.wixstatic.com/media/d458d9_81468c4f14314ed2b12154d762c02624~mv2.jpg', true, 2);
INSERT INTO public.catalogo_servicos VALUES (3, 'Lavagem de Artigos em Couro', 'Lavagem e higienizacao de bolsas, jaquetas e botas em couro.', 'Sob orcamento', 'bag-outline', 'https://static.wixstatic.com/media/d458d9_9a3938d45bfa4a289591148926ad896a~mv2.jpg', true, 6);
INSERT INTO public.catalogo_servicos VALUES (4, 'Lavagem Linha Pet', 'Lavagem e higienizacao de caminhas e colchoes pet.', 'Sob orcamento', 'paw-outline', 'https://static.wixstatic.com/media/d458d9_1f9cd07e443f4eb7bc9f77a48b6c615e~mv2.png', true, 3);
INSERT INTO public.catalogo_servicos VALUES (5, 'Tingimento', 'De ao seu guarda-roupa um novo visual com mais de 10 cores.', 'A partir de R$ 60,00', 'color-palette-outline', NULL, true, 7);
INSERT INTO public.catalogo_servicos VALUES (6, 'Lavagem Linha Kids', 'Lavagem e higienizacao de bichos de pelucia, carrinhos e bebe conforto.', 'Sob orcamento', 'happy-outline', 'https://static.wixstatic.com/media/d458d9_2129d16e476c4b60be6c8571177f4602~mv2.png', true, 4);
INSERT INTO public.catalogo_servicos VALUES (7, 'Lavagem de Tapetes', 'Lavagem e higienizacao de tapetes nacionais e importados.', 'Sob orcamento', 'scan-outline', 'https://static.wixstatic.com/media/d458d9_6884befc6bec4451960531de500e41a3~mv2.png', true, 1);


--
-- Data for Name: clientes; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: funcionarios; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: itens; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: pedidos; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: pedidos_historico; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: tokens_acesso; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: usuarios; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Name: agendamentos_idagendamento_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.agendamentos_idagendamento_seq', 104, true);


--
-- Name: avaliacoes_idavaliacao_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.avaliacoes_idavaliacao_seq', 1, false);


--
-- Name: catalogo_servicos_idservico_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.catalogo_servicos_idservico_seq', 7, true);


--
-- Name: clientes_idclientes_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.clientes_idclientes_seq', 39, true);


--
-- Name: funcionarios_idfuncionarios_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.funcionarios_idfuncionarios_seq', 4, true);


--
-- Name: itens_iditens_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.itens_iditens_seq', 64, true);


--
-- Name: pedidos_historico_idhistorico_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pedidos_historico_idhistorico_seq', 264, true);


--
-- Name: pedidos_idpedidos_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.pedidos_idpedidos_seq', 57, true);


--
-- Name: tokens_acesso_idtoken_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.tokens_acesso_idtoken_seq', 8, true);


--
-- Name: usuarios_idusuarios_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.usuarios_idusuarios_seq', 56, true);


--
-- Name: agendamento_pedidos agendamento_pedidos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamento_pedidos
    ADD CONSTRAINT agendamento_pedidos_pkey PRIMARY KEY (idagendamento, idpedidos);


--
-- Name: agendamentos agendamentos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamentos
    ADD CONSTRAINT agendamentos_pkey PRIMARY KEY (idagendamento);


--
-- Name: avaliacoes avaliacoes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.avaliacoes
    ADD CONSTRAINT avaliacoes_pkey PRIMARY KEY (idavaliacao);


--
-- Name: catalogo_servicos catalogo_servicos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.catalogo_servicos
    ADD CONSTRAINT catalogo_servicos_pkey PRIMARY KEY (idservico);


--
-- Name: clientes clientes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.clientes
    ADD CONSTRAINT clientes_pkey PRIMARY KEY (idclientes);


--
-- Name: funcionarios funcionarios_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.funcionarios
    ADD CONSTRAINT funcionarios_pkey PRIMARY KEY (idfuncionarios);


--
-- Name: itens itens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.itens
    ADD CONSTRAINT itens_pkey PRIMARY KEY (iditens);


--
-- Name: pedidos_historico pedidos_historico_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedidos_historico
    ADD CONSTRAINT pedidos_historico_pkey PRIMARY KEY (idhistorico);


--
-- Name: pedidos pedidos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedidos
    ADD CONSTRAINT pedidos_pkey PRIMARY KEY (idpedidos);


--
-- Name: tokens_acesso tokens_acesso_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tokens_acesso
    ADD CONSTRAINT tokens_acesso_pkey PRIMARY KEY (idtoken);


--
-- Name: tokens_acesso tokens_acesso_token_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tokens_acesso
    ADD CONSTRAINT tokens_acesso_token_key UNIQUE (token);


--
-- Name: usuarios usuarios_cpf_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_cpf_key UNIQUE (cpf);


--
-- Name: usuarios usuarios_email_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_email_key UNIQUE (email);


--
-- Name: usuarios usuarios_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_pkey PRIMARY KEY (idusuarios);


--
-- Name: idx_agendamentos_cliente; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_agendamentos_cliente ON public.agendamentos USING btree (clientes_idclientes);


--
-- Name: idx_historico_pedido; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_historico_pedido ON public.pedidos_historico USING btree (pedidos_idpedidos);


--
-- Name: idx_itens_pedido; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_itens_pedido ON public.itens USING btree (pedidos_idpedidos);


--
-- Name: idx_pedidos_cliente; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_pedidos_cliente ON public.pedidos USING btree (clientes_idclientes);


--
-- Name: idx_pedidos_status; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_pedidos_status ON public.pedidos USING btree (statusservico);


--
-- Name: idx_tokens_expira; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_tokens_expira ON public.tokens_acesso USING btree (expira_em);


--
-- Name: idx_tokens_token; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idx_tokens_token ON public.tokens_acesso USING btree (token);


--
-- Name: agendamento_pedidos agendamento_pedidos_idagendamento_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamento_pedidos
    ADD CONSTRAINT agendamento_pedidos_idagendamento_fkey FOREIGN KEY (idagendamento) REFERENCES public.agendamentos(idagendamento) ON DELETE CASCADE;


--
-- Name: agendamento_pedidos agendamento_pedidos_idpedidos_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamento_pedidos
    ADD CONSTRAINT agendamento_pedidos_idpedidos_fkey FOREIGN KEY (idpedidos) REFERENCES public.pedidos(idpedidos) ON DELETE CASCADE;


--
-- Name: agendamentos agendamentos_clientes_idclientes_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamentos
    ADD CONSTRAINT agendamentos_clientes_idclientes_fkey FOREIGN KEY (clientes_idclientes) REFERENCES public.clientes(idclientes) ON DELETE CASCADE;


--
-- Name: avaliacoes avaliacoes_clientes_idclientes_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.avaliacoes
    ADD CONSTRAINT avaliacoes_clientes_idclientes_fkey FOREIGN KEY (clientes_idclientes) REFERENCES public.clientes(idclientes) ON DELETE CASCADE;


--
-- Name: avaliacoes avaliacoes_pedidos_idpedidos_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.avaliacoes
    ADD CONSTRAINT avaliacoes_pedidos_idpedidos_fkey FOREIGN KEY (pedidos_idpedidos) REFERENCES public.pedidos(idpedidos) ON DELETE SET NULL;


--
-- Name: clientes clientes_usuarios_idusuarios_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.clientes
    ADD CONSTRAINT clientes_usuarios_idusuarios_fkey FOREIGN KEY (usuarios_idusuarios) REFERENCES public.usuarios(idusuarios) ON DELETE CASCADE;


--
-- Name: funcionarios funcionarios_usuarios_idusuarios_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.funcionarios
    ADD CONSTRAINT funcionarios_usuarios_idusuarios_fkey FOREIGN KEY (usuarios_idusuarios) REFERENCES public.usuarios(idusuarios) ON DELETE CASCADE;


--
-- Name: itens itens_pedidos_idpedidos_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.itens
    ADD CONSTRAINT itens_pedidos_idpedidos_fkey FOREIGN KEY (pedidos_idpedidos) REFERENCES public.pedidos(idpedidos) ON DELETE CASCADE;


--
-- Name: pedidos pedidos_clientes_idclientes_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedidos
    ADD CONSTRAINT pedidos_clientes_idclientes_fkey FOREIGN KEY (clientes_idclientes) REFERENCES public.clientes(idclientes) ON DELETE CASCADE;


--
-- Name: pedidos pedidos_funcionarios_idfuncionarios_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedidos
    ADD CONSTRAINT pedidos_funcionarios_idfuncionarios_fkey FOREIGN KEY (funcionarios_idfuncionarios) REFERENCES public.funcionarios(idfuncionarios);


--
-- Name: pedidos_historico pedidos_historico_funcionarios_idfuncionarios_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedidos_historico
    ADD CONSTRAINT pedidos_historico_funcionarios_idfuncionarios_fkey FOREIGN KEY (funcionarios_idfuncionarios) REFERENCES public.funcionarios(idfuncionarios) ON DELETE SET NULL;


--
-- Name: pedidos_historico pedidos_historico_pedidos_idpedidos_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pedidos_historico
    ADD CONSTRAINT pedidos_historico_pedidos_idpedidos_fkey FOREIGN KEY (pedidos_idpedidos) REFERENCES public.pedidos(idpedidos) ON DELETE CASCADE;


--
-- Name: tokens_acesso tokens_acesso_usuarios_idusuarios_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tokens_acesso
    ADD CONSTRAINT tokens_acesso_usuarios_idusuarios_fkey FOREIGN KEY (usuarios_idusuarios) REFERENCES public.usuarios(idusuarios) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--


