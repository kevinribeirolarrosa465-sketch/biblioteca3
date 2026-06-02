<?php
Class Libros {
    public $Libros:;
    public $Genero;
    public $Categoria;

    public function __construct($Libros,$Genero, $Categoria) {
        $this->Libros = $Libros;
        $this->Genero = $Genero;
        $this->Categoria = $Categoria;
        
    }
    public function mostrar_Libros() {
        return "Aqui estan los libros disponibles el dia de hoy" . $this->Libros;
    }
    public function mostrar_Genero() {
        return "Generos de todo tipo, Infantil, drama, historias, aventuras, etc" . $this->Genero;
    }
    public function mostrar_Cetegoria() {
        return "Categorias variadas" . $this->Categoria;
    }
}