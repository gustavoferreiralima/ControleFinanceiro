<?php

    require_once 'Conexao.php';
    require_once 'UtilDAO.php';

    class CategoriaDAO extends Conexao{
        public function CadastrarCategoria($nomeCat){
            if($nomeCat == ''){
                return 0;
            }else{
                // return 1;

                // 1º Passo: Criar uma Variável que receba a Conexão da Classe Conexão!
                $conexao = parent::retornarConexao();

                // 2º Passo: Vamos construir o Script SQL que sera executado no Banco de Dados pelo PDO!
                $comando_sql = 'INSERT INTO tb_categoria(nome_categoria, id_usuario) VALUES(?, ?)';

                // 3º Passo: Criar um Objeto com todos os recursos do PDO para ser exectado nos processos seguintes!
                $sql = new PDOStatement();

                // 4º Passo: Vamos preparar o Script SQL para ser executado pelo PDO!
                $sql = $conexao->prepare($comando_sql);

                // 5º Passo: Vamos validar, identificar o dado de cadastro da Categoria e quem esta realziando o Cadastro.
                $sql->bindValue(1, $nomeCat);
                $sql->bindValue(2, UtilDAO::UsuarioLogado());

                // 6º Passo: Vamos realizar a tentativa de execução do que foi proramado!
                try{
                    // 7º Passo: Realiza a tentativa de execução do código!
                    $sql->execute();
                    return 1;
                }catch(Exception $ex){
                    // 8º Passo: Pega o erro gerado na Tentativa de execução e faz o devido tratamento!
                    echo $ex->getMessage();
                    return -1;
                }
            }
        }

        public function ConsultarCategoria(){
            $conexao = parent::retornarConexao();

            $comando_sql = 'SELECT id_categoria, nome_categoria FROM tb_categoria WHERE id_usuario = ?;';

            $sql = new PDOStatement();

            $sql = $conexao->prepare($comando_sql);

            $sql->bindValue(1, UtilDAO::UsuarioLogado());

            $sql->setFetchMode(PDO::FETCH_ASSOC);

            $sql->execute();

            return $sql->fetchAll();
        }

        public function DetalharCategoria($idCategoria){
            if($idCategoria == ''){
                return 0;
            }else{
                $conexao = parent::retornarConexao();

                $comando_sql = 'SELECT id_categoria, nome_categoria FROM tb_categoria WHERE id_categoria = ? AND id_usuario = ?';

                $sql = new PDOStatement();

                $sql = $conexao->prepare($comando_sql);

                $sql->bindValue(1, $idCategoria);
                $sql->bindValue(2, UtilDAO::UsuarioLogado());

                $sql->setFetchMode(PDO::FETCH_ASSOC);

                $sql->execute();

                return $sql->fetchAll();
            }
        }

        public function AlterarCategoria($nomeCat, $idCategoria){
            if($nomeCat == '' || $idCategoria == ''){
                return 0;
            }else{
                // return 1;

                $conexao = parent::retornarConexao();

                $comando_sql = 'UPDATE tb_categoria SET nome_categoria = ? WHERE id_categoria = ? AND id_usuario = ?';

                $sql = new PDOStatement();

                $sql = $conexao->prepare($comando_sql);

                $sql->bindValue(1, $nomeCat);
                $sql->bindValue(2, $idCategoria);
                $sql->bindValue(3, UtilDAO::UsuarioLogado());

                try{
                    $sql->execute();
                    return 1;
                }catch(Exception $ex){
                    echo $ex->getMessage();
                    return -1;
                }
            }
        }

        public function ExcluirCategoria($idCategoria){
            if($idCategoria == ''){
                return 0;
            }else{
                $conexao = parent::retornarConexao();

                $comando_sql = 'DELETE FROM tb_categoria WHERE id_categoria = ? AND id_usuario = ?;';

                $sql = new PDOStatement();

                $sql = $conexao->prepare($comando_sql);

                $sql->bindValue(1, $idCategoria);
                $sql->bindValue(2, UtilDAO::UsuarioLogado());

                try{
                    $sql->execute();
                    return 1;
                }catch(Exception $ex){
                    echo $ex->getMessage();
                    return -4;
                }
            }
        }
    }