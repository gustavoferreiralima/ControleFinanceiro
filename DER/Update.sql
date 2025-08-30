-- CRUD (Create - Read - Update - Delete)
-- Update: Atualizar.

UPDATE tb_categoria
	SET nome_categoria = 'Faculdade'
WHERE id_categoria = 1;

UPDATE tb_empresa
	SET nome_empresa = 'Unifil',
		telefone_empresa = '4333669900'
WHERE id_empresa = 1;