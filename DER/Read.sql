-- CRUD (Create - Read - Update - Delete)
-- Read: Consulta.

SELECT * FROM tb_usuario;

SELECT * FROM tb_categoria;

SELECT * FROM tb_empresa;

SELECT * FROM tb_conta;

SELECT * FROM tb_movimento;

SELECT * FROM tb_categoria WHERE id_usuario = 1;

SELECT * FROM tb_empresa WHERE id_usuario = 1;

SELECT * FROM tb_conta WHERE id_usuario = 1;

SELECT nome_usuario, nome_categoria, nome_empresa, saldo_conta
	FROM tb_usuario
INNER JOIN tb_categoria
	ON tb_categoria.id_usuario = tb_usuario.id_usuario
INNER JOIN tb_empresa
	ON tb_empresa.id_usuario = tb_usuario.id_usuario
INNER JOIN tb_conta
	ON tb_conta.id_usuario = tb_usuario.id_usuario;
    
SELECT nome_usuario, nome_categoria, nome_empresa, saldo_conta
	FROM tb_usuario
INNER JOIN tb_categoria
	ON tb_categoria.id_usuario = tb_usuario.id_usuario
INNER JOIN tb_empresa
	ON tb_empresa.id_usuario = tb_usuario.id_usuario
INNER JOIN tb_conta
	ON tb_conta.id_usuario = tb_usuario.id_usuario
WHERE tb_usuario.id_usuario = 1; 

-- Where: Filtro de Dados.
-- Inner Join: Busca de multiplos dados em multiplas Tabelas!
-- Filtro para Movimentos Financeiros do Tipo 1 (Entrada).
select * from tb_movimento where tipo_movimento = 1;

-- Filtro para Movimentos Financeiros do Tipo 2 (Saída).
select * from tb_movimento where tipo_movimento = 2;

select nome_usuario from tb_usuario where nome_usuario like '%a%';

select nome_usuario from tb_usuario where nome_usuario like '%d%';

select nome_usuario from tb_usuario where nome_usuario like '%b%';

select data_cadastro, data_movimento
	from tb_usuario
inner join tb_movimento
	on tb_movimento.id_usuario = tb_usuario.id_usuario
where data_movimento between '2023-01-01' and '2024-02-20';
    
select nome_categoria, data_movimento
	from tb_categoria
inner join tb_movimento
	on tb_movimento.id_categoria = tb_categoria.id_categoria;
    
select nome_usuario, email_usuario, banco_conta, saldo_conta, numero_conta
	from tb_usuario
inner join tb_conta
	on tb_conta.id_usuario = tb_usuario.id_usuario;
    
select distinct nome_usuario, email_usuario, senha_usuario, data_cadastro, nome_categoria, 
			nome_empresa, telefone_empresa, endereco_empresa,
			banco_conta, agencia_conta, numero_conta, saldo_conta, 
			tipo_movimento, data_movimento, valor_movimento, obs_movimento
	from tb_usuario
inner join tb_categoria
	on tb_categoria.id_usuario = tb_usuario.id_usuario
inner join tb_empresa
	on tb_empresa.id_usuario = tb_usuario.id_usuario
inner join tb_conta
	on tb_conta.id_usuario = tb_usuario.id_usuario
inner join tb_movimento
	on tb_movimento.id_usuario = tb_usuario.id_usuario;
    
select * from tb_usuario, tb_categoria, tb_empresa, tb_conta, tb_movimento;