<?php

class Retangulo{
    
    public $largura;
    public $altura;

    public function calcularArea() {
        return ($this->largura * $this->altura);
    }

    public function calcularPerimetro() {
        return ($this->largura + $this->altura)*2;
    }

}

?>