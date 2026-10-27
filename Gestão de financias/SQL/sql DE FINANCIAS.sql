CREATE DATABASE financias;
USE financias;


CREATE TABLE tb_usuarios (
    cd_usuario INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    nm_usuario VARCHAR(105) NOT NULL,
    ds_cpf CHAR(11) UNIQUE NOT NULL,
    ds_telefone VARCHAR(20) NOT NULL,
    dt_nascimento DATE NOT NULL,
    ds_senha VARCHAR(255) NOT NULL,
    ds_email VARCHAR(255) NOT NULL,
    ds_status ENUM('ativo', 'inativo') NOT NULL,
    dt_criado DATETIME NOT NULL
);


CREATE TABLE tb_categorias (
    cd_categoria INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    id_usuario INT NOT NULL,
    ds_nome VARCHAR(255) NOT NULL,
    ds_tipo VARCHAR(100) NOT NULL,
    ds_status ENUM('ativo', 'inativo') NOT NULL,
    CONSTRAINT fk_categorias_usuario 
        FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario)
);

CREATE TABLE tb_metas (
    cd_meta INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    id_usuario INT NOT NULL,
    ds_nome VARCHAR(255) NOT NULL,
    vl_atual DECIMAL(12,2) NOT NULL,
    vl_meta DECIMAL(12,2) NOT NULL,
    dt_limite DATE NOT NULL,
    ds_concluido TINYINT(1) DEFAULT 0,
    CONSTRAINT fk_metas_usuario 
        FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario)
);

CREATE TABLE tb_orcamentos (
    cd_orcamento INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    id_usuario INT NOT NULL,
    id_categoria INT NOT NULL,
    vl_limite DECIMAL(12,2) NOT NULL,
    dt_mes DATE NOT NULL,
    dt_ano DATE NOT NULL,
    UNIQUE KEY uk_orcamento (id_usuario, id_categoria, dt_mes, dt_ano),
    CONSTRAINT fk_orcamentos_usuario 
        FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario),
    CONSTRAINT fk_orcamentos_categoria 
        FOREIGN KEY (id_categoria) REFERENCES tb_categorias(cd_categoria)
);

CREATE TABLE tb_transacoes (
    cd_transacao INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    id_usuario INT NOT NULL,
    id_categoria INT NOT NULL,
    ds_transacao VARCHAR(255) NOT NULL,
    ds_tipo ENUM('receita', 'despesa') NOT NULL,
    vl_transacao DECIMAL(12,2) NOT NULL,
    dt_transacao DATE NOT NULL,
    dt_criado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_transacoes_usuario 
        FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario),
    CONSTRAINT fk_transacoes_categoria 
        FOREIGN KEY (id_categoria) REFERENCES tb_categorias(cd_categoria)
);

CREATE TABLE tb_recorrencias (
    cd_recorrencia INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    id_transacao INT NOT NULL,
    ds_recorrencia VARCHAR(255) NOT NULL,
    vl_valor DECIMAL(12,2) NOT NULL,
    ds_tipo VARCHAR(20) NOT NULL,
    dt_inicio DATE NOT NULL,
    dt_fim DATE,
    ds_periodicidade VARCHAR(25) NOT NULL,
    CONSTRAINT fk_recorrencias_transacao 
        FOREIGN KEY (id_transacao) REFERENCES tb_transacoes(cd_transacao)
);

CREATE TABLE tb_cartoes (
    cd_cartao INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    id_usuario INT NOT NULL,
    id_categoria INT,
    id_transacao INT,
    ds_nome VARCHAR(100) NOT NULL,
    vl_limite DECIMAL(12,2) NOT NULL,
    dt_vencimento DATE NOT NULL,
    CONSTRAINT fk_cartoes_usuario 
        FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(cd_usuario),
    CONSTRAINT fk_cartoes_categoria 
        FOREIGN KEY (id_categoria) REFERENCES tb_categorias(cd_categoria),
    CONSTRAINT fk_cartoes_transacao 
        FOREIGN KEY (id_transacao) REFERENCES tb_transacoes(cd_transacao)
);