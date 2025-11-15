<?php 
class Authors extends Controller{
    public function __construct() {
        session_start();
        if (empty($_SESSION['activo'] )) {
            header("location:".base_url);
        }
        parent::__construct();   
    }
    public function index ()
    {
        $this->views->getView($this, "index");  
    }
    public function listar ()
    {
        $data = $this->model->getAuthors();
        for ($i=0; $i < count($data); $i++) { 
            if ($data[$i]['state'] == 1) {
                $data[$i]['state'] = '<span class="badge badge-success">Activo</span>';
                $data[$i]['acciones'] = '<div>
                <button class="btn btn-primary" type="button" onclick="btnEditarAuthor('. $data[$i]['id'] .');"><i class="fa fa-pencil-square-o"></i></button>
                <button class="btn btn-danger" type="button" onclick="btnEliminarAuthor('. $data[$i]['id'] .');"><i class="fa fa-ban"></i></button>
                <div/>';
                }else{
                    $data[$i]['state'] = '<span class="badge badge-danger">Inactivo</span>';
                    $data[$i]['acciones'] = '<div>
                    <button class="btn btn-success" type="button" onclick="btnReingresarAuthor(' . $data[$i]['id'] . ');"><i class="fa fa-reply-all"></i></button>
                    <div/>';
            }
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function registrar ()
    {
        $name = trim($_POST['name']);
        $id = $_POST['id'];
        $msg = '';
    
        if (empty($name)) {
            $msg = 'El campo nombre es requerido.';
        } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚÑñ\s]+$/", $name)) {
            $msg = 'El nombre solo puede contener letras.';
        } else {
            if ($id == "") {
                $data = $this->model->registrarAuthor($name);
            if ($data == "ok") {
                $msg = "si";
            } elseif ($data == "existe") {
                $msg = "El autor ya existe";
            } else {
                $msg = "Error al registrar el autor";
            }         
        } else {
            $data = $this->model->modificarAuthor($name, $id);
            if ($data == "modificado") {
                $msg = "modificado";
            } else {
                $msg = "Error al modificar el autor";
            }
        }
        }
       echo json_encode($msg, JSON_UNESCAPED_UNICODE);
       die();
    }
    public function editar(int $id)
    {
        $data = $this->model->editarAuthor($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();   
    }
    public function eliminar(int $id) 
    {
        $data = $this->model->accionAuthors(0, $id);
        if ($data == 1) {
            $msg = "ok";
        }else {
            $msg = "Error al eliminar el autor";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function reingresar(int $id) 
    {
        $data = $this->model->accionAuthors(1, $id);
        if ($data == 1) {
            $msg = "ok";
        }else {
            $msg = "Error al reingresar el autor";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
}
?>