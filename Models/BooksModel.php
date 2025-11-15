<?php 
class BooksModel extends Query{
    private  $name, $id_Author, 
    $id_categoria, $precio_venta, $id, $estado, $img;
    public function __construct()
    {
       parent::__construct();
    } 
    public function getAuthors()
    {
        $sql = "SELECT * FROM authors WHERE state = 1";
        $data = $this->selectAll($sql);
        return $data;
    }
    public function getBooks()
    {
        $sql = " SELECT b.*, m.id AS id_Author, m.name AS author FROM books b INNER JOIN authors m ON b.id_Author = m.id";
        $data = $this->selectAll($sql);
        return $data;
    }
    
    public function registrarBook(string $name, int $id_Author)
    {
        $this->name = $name;
        $this->id_Author = $id_Author;
        $vericar = "SELECT * FROM books WHERE name = '$this->name'";
        $existe = $this->select($vericar);
        if (empty($existe)) {
            $sql = "INSERT INTO books(name, id_Author) VALUES (?,?)";
            $datos = array($this->name, $this->id_Author);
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
    public function modificarBook(string $name, int $id_Author, int $id)
    {
        
        $this->name = $name;
        $this->id_Author = $id_Author;
        $this->id = $id;
            $sql = "UPDATE books SET name = ?, id_Author = ? WHERE id_Book = ?";
            $datos = array ($this->name, $this->id_Author, $this->id);
            $data = $this->save($sql, $datos);
            if ($data == 1) {
                $res = "modificado";
            }else{
                $res = "error";
            }
            return $res;
        }
    public function editarBook(int $id)
    {
        $sql = "SELECT * FROM books WHERE id_Book = $id";
        $data = $this->select($sql);
        return $data;
    }
    public function accionBook(int $state, int $id)
    {
        $this->id = $id;
        $this->state = $state;
        $sql = "UPDATE  books  SET state = ? WHERE id_Book = ?";
        $datos = array($this->state, $this->id);
        $data = $this->save($sql, $datos);
        return $data;
    }
}
?>