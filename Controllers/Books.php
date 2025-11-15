<?php 
class Books extends Controller{
    public function __construct() {
        session_start();
        parent::__construct();   
    }
    public function index ()
    {
        if (empty($_SESSION['activo'] )) {
            header("location:".base_url);
        }
        $data['authors'] = $this->model->getAuthors();
        $this->views->getView($this, "index", $data);

    }
    public function listar()
    {
        $data = $this->model->getBooks(); 
        for ($i=0; $i < count($data); $i++) { 
            if ($data[$i]['state'] == 1) {
                $data[$i]['state'] = '<span class="badge badge-success">Activo</span>';
                $data[$i]['acciones'] = '<div>
                <button class="btn btn-primary" type="button" onclick="btnEditarBook('. $data[$i]['id_Book'] .');"><i class="fa fa-pencil-square-o"></i></button>
                <button class="btn btn-danger" type="button" onclick="btnEliminarBook('. $data[$i]['id_Book'] .');"><i class="fa fa-ban"></i></button>
                <div/>';
                }else{
                    $data[$i]['estado'] = '<span class="badge badge-danger">Inactivo</span>';
                    $data[$i]['acciones'] = '<div>
                    <button class="btn btn-success" type="button" onclick="btnReingresarBook(' . $data[$i]['id_Book'] . ');"><i class="fa fa-reply-all"></i></button>
                    <div/>';
            }
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function registrar ()
    {
        $name = trim($_POST['name']);
        $author = $_POST['author'];
        $id = $_POST['id'];
        $msg = '';
        if (empty($name)) {
            $msg = 'El campo nombre es requerido.';
        } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚÑñ\s]+$/", $name)) {
            $msg = 'El nombre solo puede contener letras.';
        } else {
            if ($id == "") {
                $data = $this->model->registrarBook($name, $author);
            if ($data == "ok") {
                $msg = "si";
            } elseif ($data == "existe") {
                $msg = "El libro ya existe";
            } else {
                $msg = "Error al registrar el libro";
            }         
        } else {
            $data = $this->model->modificarBook($name, $author, $id);
            if ($data == "modificado") {
                $msg = "modificado";
            } else {
                $msg = "Error al modificar el libro";
            }
        }
    }
    echo json_encode($msg, JSON_UNESCAPED_UNICODE);
    die();
    }
    public function editar(int $id)
    {
        $data = $this->model->editarBook($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();     
    }
    public function eliminar(int $id) 
    {
        $data = $this->model->accionBook(0, $id);
        if ($data == 1) {
            $msg = "ok";
        }else {
            $msg = "Error al eliminar el libro";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function reingresar(int $id) 
    {
        $data = $this->model->accionBook(1, $id);
        if ($data == 1) {
            $msg = "ok";
        }else {
            $msg = "Error al reingresar el libro";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
}
?>