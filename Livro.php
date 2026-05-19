<?php
class Livro{

    public $titulo;
    public $autor;
    public $numeroPaginas;
    public $preco;

    public function imprimir(){
        return "{$this->titulo} de  {$this->autor} {$this->numeroPaginas} páginas | R$ {$this->preco}";
    }
}
?>