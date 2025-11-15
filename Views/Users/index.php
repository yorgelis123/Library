<?php include "Views/Templates/header.php";?>
<div>
    <h1><i class="fa fa-user"></i> Usuarios</h1>
</div>
</div>
<div class="col-lg-6 mb-2">
    <button class="btn btn-info" type="button" onclick="frmUser();" data-toggle="modal" data-target="#nuevoUser"><i
            class="fa fa-lg fa-plus"></i>Nuevo Usuario</button>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="tile">
            <div class="tile-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="tblUsers">
                        <thead class="thead-dark">
                            <tr>
                                <th>Id</th>
                                <th>Nombre</th>
                                <th>Usuario</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                    <div id="nuevoUser" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="my-modal-title"
                        aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header bg-info">
                                    <h5 class="modal-title" id="title">Nuevo Usuario</h5>
                                    <button class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form method="post" id="frmUser" autocomplete="off">
                                    <div class="modal-body bg-white">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name">Nombre</label>
                                                <input type="hidden" id="id" name="id">
                                                <input id="name" class="form-control" type="text" name="name" placeholder="Ingrese Nombre">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="user">Usuario</label>
                                                <input id="user" class="form-control" type="text" name="user" placeholder="Ingrese Usuario">
                                            </div>
                                        </div>
                                        <div class="row" id="claves">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="password">Contraseña</label>
                                                    <input id="password" class="form-control" type="password" name="password" placeholder="Contraseña">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="confirmar">Confirmar Contraseña</label>
                                                    <input id="confirmar" class="form-control" type="password" name="confirmar" placeholder="Confirmar contraseña">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white">
                                        <button class="btn btn-info" type="button" onclick="registrarUser(event);" id="btnAccion">Registrar</button>
                                        <button class="btn btn-danger" type="button" data-dismiss="modal">Cancelar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "Views/Templates/footer.php";?>