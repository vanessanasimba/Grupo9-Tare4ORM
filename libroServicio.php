<?php
require_once "Database.php";
require_once "libro.php";

class libroServicio{
    private $conn;

    public function __construct() {
        $this->conn = ConexionDatabase::conexion();
    }

   // Agregar un libro
    public function agregarLibro(Libro $libro) {
        $sql = "INSERT INTO libro (titulo, autor, genero) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$libro->titulo, $libro->autor, $libro->genero]);
        $libro->idlibro = $this->conn->lastInsertId();
        return 
        
        $libro->idlibro;
    }

      // Agregar una reseña
    public function agregarResena(Resena $resena) {
        $sql = "INSERT INTO resena (idlibro, calificacion, comentario, usuario) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$resena->idlibro, $resena->usuario, $resena->comentario, $resena->calificacion]);
        $resena->idresena = $this->conn->lastInsertId();
        return $resena->idlibro;
    }

    public function obtenerLibrosConResenas() {
        $sql = "SELECT l.idlibro, l.titulo, l.autor, l.anio_publicacion, 
                       r.id_resena, r.usuario, r.comentario, r.calificacion 
                FROM libro l 
                LEFT JOIN resena r ON l.id_libro = r.id_libro
                ORDER BY l.id_libro";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

     public function obtenerLibros() {
        $sql = "SELECT l.idlibro, l.titulo, l.autor, l.genero 
                FROM libro l 
                ORDER BY l.idlibro";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}