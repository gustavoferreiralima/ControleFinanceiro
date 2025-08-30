<?php

    require_once './DAO/EmpresaDAO.php';

    $objDAO = new EmpresaDAO();
    $empresas = $objDAO->ConsultarEmpresa();

?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include_once '_head.php'; ?>
<body>
    <div id="wrapper">
        <?php
            include_once '_topo.php';
            include_once '_menu.php';
        ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2>Consultar Empresas.</h2>
                        <h5>Aqui você pode consultar todas as suas Empresas cadastradas.</h5>
                        <?php include_once '_msg.php'; ?>
                    </div>
                </div>
                <hr />
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <span>Aqui está o resultado da consulta:</span>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Qtd.</th>
                                        <th>Nome da Empresa</th>
                                        <th>Telefone (WhatsApp)</th>
                                        <th>Endereço</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- <?php foreach($empresas as $itens){ ?>
                                        <tr>
                                            <td><?php echo $itens['nome_empresa'] ?></td>
                                            <td><?= $itens['telefone_empresa'] ?></td>
                                            <td><?= $itens['endereco_empresa'] ?></td>
                                            <td><a href="alterar_empresa.php" class="btn btn-warning">Alterar</a></td>
                                        </tr>
                                    <?php } ?> -->
                                    <?php for($i=0; $i < count($empresas); $i++){ ?>
                                        <tr>
                                            <td><?= $i+1 ?></td>
                                            <td><?= $empresas[$i]['nome_empresa'] ?></td>
                                            <td><?= $empresas[$i]['telefone_empresa'] ?></td>
                                            <td><?= $empresas[$i]['endereco_empresa'] ?></td>
                                            <td><a href="alterar_empresa.php?cod=<?= $empresas[$i]['id_empresa'] ?>" class="btn btn-warning">Alterar</a></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>