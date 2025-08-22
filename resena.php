<?php
class Resena {
     public ?int $idresena;
     public ?int $idlibro;
     public int $calificacion;
     public string $comentario;
     public string $usuario;

     public function __construct(
        ?int $idresena,
        ?int $idlibro,
        int $calificacion,
        string $comentario,
        string $usuario
     ) {
        $this->idresena = $idresena;
        $this->idlibro = $idlibro;
        $this->calificacion = $calificacion;
        $this->comentario = $comentario;
        $this->usuario = $usuario;
     }
}