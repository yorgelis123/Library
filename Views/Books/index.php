<?php include "Views/Templates/header.php";?>
<div>
    <h1><i class="fa fa-product-hunt"></i> Libros</h1>
</div>
</div>
<div class="col-lg-6 mb-2">
    <button class="btn btn-info" type="button" onclick="frmBook();" data-toggle="modal" data-target="#nuevoBook"><i class="fa fa-lg fa-plus"></i>Nuevo</button>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="tile">
            <div class="tile-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="tblBooks">
                        <thead class="thead-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Autor</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                    <div id="nuevoBook" class="modal fade" tabindex="-1" role="dialog"
                        aria-labelledby="my-modal-title" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header bg-info">
                                    <h5 class="modal-title" id="title">Nuevo Libre</h5>
                                    <button class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form method="post" id="frmBook" autocomplete="off">
                                    <div class="modal-body bg-white">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="mane">Nombre</label>
                                                    <input type="hidden" id="id" name="id">
                                                    <input id="name" class="form-control" type="text" name="name"
                                                        placeholder="Nombre del Libro">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="author">Autores</label>
                                                    <select id="author" class="form-control" name="author">
                                                        <?php foreach ($data['authors'] as $row) { ?>
                                                        <option value="<?php echo $row['id']; ?>">
                                                            <?php echo $row['name']; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white">
                                        <button class="btn btn-info" type="button" onclick="registrarBook(event);" id="btnAccion">Registrar</button>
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