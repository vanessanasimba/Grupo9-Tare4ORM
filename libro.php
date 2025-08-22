<?php

class Libro {
    public ?int $idlibro;
    public string $titulo;
    public string $autor;
    public string $genero;

    public function __construct(
        string $titulo,
        string $autor,
        string $genero,
    ) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->genero = $genero;
    }


}