<?php

class Carro {
    private string $modelo;
    private float $velocidade;

    public function __construct(string $modelo, float $velocidade = 0) {
        $this->modelo = $modelo;
        $this->velocidade = $velocidade;
    }

    public function acelerar(): void {
        $this->velocidade += 10;
    }

    public function frear(): void {
        $this->velocidade = max(0, $this->velocidade - 10);
    }

    public function verVelocidade(): void {
        echo "$this->modelo $this->velocidade km/h";
    }
}

$carro = new Carro("Civic");
$carro->acelerar();
$carro->verVelocidade();
$carro->frear();
$carro->verVelocidade();

?>