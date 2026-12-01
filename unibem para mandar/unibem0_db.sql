CREATE DATABASE IF NOT EXISTS unibem0_db;
use unibem0_db;
create table usuarios (
	id_usuario int auto_increment primary key,
    nome_usuario varchar(255) not null,
    email varchar(100) not null unique,
    senha varchar(255) not null,
    telefone varchar(20) null,
    data_nasc date not null,
    cep varchar(8) not null,
    endereco varchar(255) not null,
    estado enum('AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 
        'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 
        'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'
    ) not null,
    cidade varchar(100) not null,
    foto_perfil varchar(255) null default null 
    );
create table parceiros (
	id_parceiro int auto_increment primary key,
	nome_empresa varchar(255) not null,
	nome_responsavel varchar(255) not null,
	telefone varchar(20),
	endereco varchar(255) not null,
	cnpj varchar(14) not null,
	email varchar(100) not null unique,
	estado enum('AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO') not null,
    cidade varchar(100) not null
);
alter table parceiros add column senha varchar (255) not null;
create table produtos (
	id_produto int auto_increment primary key,
    foto_produto varchar(255) not null,
    nome_produto varchar(255) not null,
    descricao_produto varchar(255) null,
    categoria_produto enum(
    'Higiene', 'Roupas femininas', 'Roupas masculinas', 'Calçados') not null,
    tamanho_produto varchar(10) null,
    cor_produto varchar(100) null,
    tipo_produto varchar(100) not null,
    estado_produto varchar(100) not null,
    quantidade_produto varchar(100) not null,
    localizacao_produto varchar(100) not null,
    doador varchar(100) not null,
    disponibilidade date not null
    );
create table avaliacao (
	id_avaliacao int auto_increment primary key,
    id_usuario int not null,
	comentario varchar(255) null,
    foreign key (id_usuario)
    references usuarios(id_usuario)
    );
create table doacao_cartao (
	id_cartao int auto_increment primary key,
    id_usuario int not null,
    nome_titular varchar(100) not null,
    tipo_cartao enum ('credito', 'debito') not null,
    bandeira varchar(20) null,
    final_cartao char(4) not null,
    mes_validade int not null,
    ano_validade int not null,
    foreign key (id_usuario) references usuarios(id_usuario)
	);
create table doacoes(
	id_doacao int auto_increment primary key,
    id_usuario int not null,
    id_cartao int not null,
    valor decimal(10,2) not null,
    status_transacao enum('pendente', 'aprovada', 'recusada', 'estornada', 'falhou') not null,
    data_doacao timestamp default current_timestamp,
    foreign key (id_usuario) references usuarios(id_usuario),
    foreign key (id_cartao) references doacao_cartao(id_cartao)
    );
    
     alter table produtos add column id_usuario int null;
alter table produtos add column status_produto enum('disponivel','reservado','entregue') not null default 'disponivel';
alter table produtos add foreign key (id_usuario) references usuarios(id_usuario) on delete set null;

-- Itens favoritados
create table favoritos (
	id_favorito int auto_increment primary key,
    id_usuario int not null,
    id_produto int not null,
    unique (id_usuario, id_produto),
    foreign key (id_usuario) references usuarios(id_usuario) on delete cascade,
    foreign key (id_produto) references produtos(id_produto) on delete cascade
    );

-- Solicitações de doação (o "carrinho/compra" do site)
create table solicitacoes (
	id_solicitacao int auto_increment primary key,
    id_usuario int not null,
    id_produto int not null,
    mensagem varchar(255) null,
    status enum('pendente','aceita','recusada','cancelada') not null default 'pendente',
    data_solicitacao timestamp default current_timestamp,
    foreign key (id_usuario) references usuarios(id_usuario) on delete cascade,
    foreign key (id_produto) references produtos(id_produto) on delete cascade
    );