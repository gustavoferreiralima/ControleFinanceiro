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
                        <h2>Realizar Movimentações Financeiras (Fluxo de Caixa).</h2>
                        <h5>Aqui você pode realizar suas Movimentações Financeiras.</h5>
                    </div>
                </div>
                <hr />
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Selecione o Tipo do Movimento:</label>
                        <select class="form-control">
                            <option value="">Selecione</option>
                            <option value="1">Entrada</option>
                            <option value="2">Saída</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Selecione uma Data:</label>
                        <input type="date" class="form-control"/>
                    </div>
                    <div class="form-group">
                        <label>Digite o Valor (R$):</label>
                        <input type="text" class="form-control" placeholder="Digite o Valor aqui..."/>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Selecione a Categoria:</label>
                        <select class="form-control">
                            <option value="">Selecione</option>
                            <option value="1">Teste</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Selecione a Empresa:</label>
                        <select class="form-control">
                            <option value="">Selecione</option>
                            <option value="1">Teste</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Selecione a Conta Bancária:</label>
                        <select class="form-control">
                            <option value="">Selecione</option>
                            <option value="1">Teste</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <label>Digite uma Observação (Opcional):</label>
                        <textarea class="form-control" rows="5" placeholder="Digite sua Observação aqui..."></textarea>
                    </div>
                    <button class="btn btn-success">Realizar Movimento</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>