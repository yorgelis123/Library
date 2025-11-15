<?php 
class UsersModel extends Query{
    private  $name, $user, $password, $id, $state;
    public function __construct()
    {
       parent::__construct();
    } 
    public function getUser(string $user, string $password)
    {
        $sql = "SELECT * FROM users WHERE user = '$user' AND password ='$password'";
        $data = $this->select($sql);
        return $data;
    }
    public function getUsers()
    {
        $sql = "SELECT * FROM users";
        $data = $this->selectAll($sql);
        return $data;
    }
    public function registrarUser(string $name, string $user, string $password)
    {
        $this->name = $name;
        $this->user = $user;
        $this->password = $password;
        $vericar = "SELECT * FROM users WHERE user = '$this->user'";
        $existe = $this->select($vericar);
        if (empty($existe)) {
            $sql = "INSERT INTO users (name, user, password) VALUES (?,?,?)";
            $datos = array($this->name, $this->user, $this->password);
            $data = $this->save($sql, $datos);
            if ($data == 1) {
                $res = "ok";
            }else{
                $res = "error";
            }
        }else{
            $res = "existe";
        }
        return $res;
    }
    public function modificarUser(string $name, string $user, int $id)
    {
        $this->name = $name;
        $this->user = $user;
        $this->id = $id;
        $sql = "UPDATE users SET name = ?, user = ?, WHERE id_User = ?";
        $datos = array ($this->name, $this->user, $this->id);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "modificado";
        }else{
            $res = "error";
        }
        return $res;
    }
    public function editarUser(int $id)
    {
        $sql = "SELECT * FROM users WHERE id_User = $id";
        $data = $this->select($sql);
        return $data;
    }
    public function accionUser(int $state, int $id)
    {
        $this->id = $id;
        $this->state = $state;
        $sql = "UPDATE  users  SET state = ? WHERE id_User = ?";
        $datos = array($this->state, $this->id);
        $data = $this->save($sql, $datos);
        return $data;
    }
    
}
?>