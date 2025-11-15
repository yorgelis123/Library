<?php 
class Users extends Controller{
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
    public function listar()
    {
        $data = $this->model->getUsers();
        for ($i = 0; $i < count($data); $i++) { 
            // Verificación del estado del usuario
            if ($data[$i]['state'] == 1) {
                $data[$i]['state'] = '<span class="badge badge-success">Activo</span>';
            } else {
                $data[$i]['state'] = '<span class="badge badge-danger">Inactivo</span>';
            }
            
            // Botones de acción
            $data[$i]['acciones'] = '<div>
                <button class="btn btn-primary" type="button" onclick="btnEditarUser('. $data[$i]['id_User'] .');"><i class="fa fa-pencil-square-o"></i></button>
                <button class="btn btn-danger" type="button" onclick="btnEliminarUser('. $data[$i]['id_User'] .');"><i class="fa fa-ban"></i></button>
                <button class="btn btn-success" type="button" onclick="btnReingresarUser(' . $data[$i]['id_User'] . ');"><i class="fa fa-reply-all"></i></button>
            </div>';
        }
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }
    /**Validar Login */
    public function validar() 
    {
        if (empty($_POST['user']) || empty($_POST['password'])) {
            $msg = "Todo los campos son requeridos";

        }else{
            $user = $_POST['user'];
            $password = $_POST['password'];
            $hash = hash("SHA256", $password);
            $data = $this->model->getUser($user, $hash);
            if ($data) {
                $_SESSION['id_User'] = $data['id_User'];
                $_SESSION['name'] = $data['name'];
                $_SESSION['user'] = $data['user'];
                $_SESSION['activo'] = true;
                $msg = "ok";
            }else{
                $msg = "Usuario o Contraseña Incorrecta";
            }
        }
       echo json_encode($msg, JSON_UNESCAPED_UNICODE);
       die();
    } 
    public function registrar() 
    {
        $name = $_POST['name'];
        $user = $_POST['user'];
        $password = $_POST['password'];
        $confirmar = $_POST['confirmar'];
        $id = $_POST['id'];
        $hash = hash("SHA256", $password);
        if (empty($name) ||  empty($user)) {
            $msg = "Todos los campos son requeridos";
        }else {
            if ($id == "") {
                # code...
                if ($password != $confirmar) {
                    $msg = "Las contraseñas no coinciden";
                }else{
                    $data = $this->model->registrarUser($name, $user, $hash);
                    if ($data == "ok") {
                        $msg = "si";
                    }else if ($data == "existe") {
                        $msg = "El usuario ya existe";
                    }else {
                        $msg = "Error al registrar usuario";
                    }
                }
            } else{
                $data = $this->model->modificarUser($name, $user, $id);
                if ($data == "modificado") {
                    $msg = "modificado";
                } else {
                    $msg = "Error al modificar el usuario";
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function editar(int $id)
    {
        $data = $this->model->editarUser($id);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();     
    }
    public function eliminar(int $id) 
    {
        $data = $this->model->accionUser(0, $id);
        if ($data == 1) {
            $msg = "ok";
        }else {
            $msg = "Error al eliminar el usuario";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function reingresar(int $id) 
    {
        $data = $this->model->accionUser(1, $id);
        if ($data == 1) {
            $msg = "ok";
        }else {
            $msg = "Error al reingresar el usuario";
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function salir()
    {
        session_destroy();
        header("location:".base_url);
    }
  

 
}
?>