-- CRUD (Create - Read - Update - Delete)
-- Create: Cadastrar.

INSERT INTO tb_usuario
(nome_usuario, email_usuario, senha_usuario, data_cadastro)
VALUES
('Ana Maria', 'ana.maria@gmail.com', 'ana321', '2025-03-12');

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Mercado', 1);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('UNOPAR', '4333110022', 'Rua Comercial N10', 1);

INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('Itau', 720, 45850, 6500, 1);

INSERT INTO tb_movimento
(tipo_movimento, data_movimento, valor_movimento, obs_movimento, id_categoria, id_empresa, id_conta, id_usuario)
VALUES
(1, '2025-04-09', 1520, null, 1, 1, 1, 1);