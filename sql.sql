CREATE DATABASE financas

USE financas;

CREATE TABLE tb_usuarios (
    cd_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nm_usuario VARCHAR(105) NOT NULL,
    ds_cpf CHAR(11) NOT NULL UNIQUE,
    ds_telefone VARCHAR(20),
    dt_nascimento DATE,
    ds_senha VARCHAR(255) NOT NULL,
    ds_email VARCHAR(255) NOT NULL UNIQUE,
    ds_foto VARCHAR(255),
    ds_status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    ds_conta ENUM('admin', 'funcionario', 'gerente') DEFAULT 'funcionario',
    dt_criado DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tb_categorias (
    cd_categoria INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    ds_nome VARCHAR(255) NOT NULL,
    ds_tipo ENUM('receita', 'despesa') NOT NULL,
    ds_status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario)
        ON DELETE CASCADE
);

CREATE TABLE tb_cartoes (
    cd_cartao INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    ds_nome VARCHAR(100) NOT NULL,
    ds_bandeira VARCHAR(50) NOT NULL,
    nr_final CHAR(4) NOT NULL,
    vl_limite DECIMAL(12,2) NOT NULL,
    vl_fatura_atual DECIMAL(12,2) DEFAULT 0,
    nr_dia_vencimento INT NOT NULL,
    nr_dia_fechamento INT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario)
        ON DELETE CASCADE
);

CREATE TABLE tb_transacoes (
    cd_transacao INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_categoria INT NOT NULL,
    ds_transacao VARCHAR(255) NOT NULL,
    ds_tipo ENUM('receita', 'despesa') NOT NULL,
    vl_transacao DECIMAL(12,2) NOT NULL,
    dt_transacao DATE NOT NULL,
    ds_forma_pagamento VARCHAR(30) DEFAULT 'dinheiro',
    id_cartao INT DEFAULT NULL,
    dt_criado DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario)
        ON DELETE CASCADE,
    FOREIGN KEY (id_categoria) REFERENCES tb_categorias(cd_categoria),
    FOREIGN KEY (id_cartao) REFERENCES tb_cartoes(cd_cartao)
        ON DELETE SET NULL
);

CREATE TABLE tb_metas (
    cd_meta INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    ds_nome VARCHAR(255) NOT NULL,
    vl_atual DECIMAL(12,2) NOT NULL DEFAULT 0,
    vl_meta DECIMAL(12,2) NOT NULL,
    dt_limite DATE NOT NULL,
    ds_concluido TINYINT(1) DEFAULT 0,
    FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario)
        ON DELETE CASCADE
);

CREATE TABLE tb_orcamentos (
    cd_orcamento INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_categoria INT NOT NULL,
    vl_limite DECIMAL(12,2) NOT NULL,
    nr_mes INT NOT NULL,
    nr_ano INT NOT NULL,
    UNIQUE (id_usuario, id_categoria, nr_mes, nr_ano),
    FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario)
        ON DELETE CASCADE,
    FOREIGN KEY (id_categoria) REFERENCES tb_categorias(cd_categoria)
);
