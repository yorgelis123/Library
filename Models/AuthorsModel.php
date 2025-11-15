<?php 
class AuthorsModel extends Query{
    private  $name, $id, $state;
    public function __construct()
    {
       parent::__construct();
    } 
    public function getAuthors()
    {
        $sql = "SELECT * FROM authors";
        $data = $this->selectAll($sql);
        return $data;
    }
    public function registrarAuthor(string $name)
    {
        $this->name = $name;
        $verficar = "SELECT * FROM authors WHERE name = '$this->name'";
        $existe = $this->select($verficar);
        if (empty($existe)) {
            $sql = "INSERT INTO authors(name) VALUES (?)";
            $datos = array ($this->name);
            $data = $this->save($sql, $datos);
            if ($data == 1) {
                $res = "ok";
            }else{
                $res = "error";
            }
        }else {
            $res = "existe";
        }
        return $res;


    }
    public function modificarAuthor(string $name, int $id)
    {
        $this->name = $name;
        $this->id = $id;
            $sql = "UPDATE authors SET name = ? WHERE id = ?";
            $datos = array ($this->name, $this->id);
            $data = $this->save($sql, $datos);
            if ($data == 1) {
                $res = "modificado";
            }else{
                $res = "error";
            }
        return $res;
    }   
    public function editarAuthor(int $id)
    {
        $sql = "SELECT * FROM authors WHERE id = $id";
        $data = $this->select($sql);
        return $data;
    }
    public function accionAuthors(int $state, int $id)
    {
        $this->id = $id;
        $this->state = $state;
        $sql = "UPDATE  authors  SET state = ? WHERE id = ?";
        $datos = array($this->state, $this->id);
        $data = $this->save($sql, $datos);
        return $data;
    }
   

}