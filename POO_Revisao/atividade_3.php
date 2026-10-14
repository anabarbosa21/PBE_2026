<?php
class Filme {
    private $titulo;
    private $genero;
    private $duracao;
    private $assistido;

    public function __construct($titulo, $genero, $duracao) {
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->duracao = $duracao;
        $this->assistido = false;
    }

    public function marcarComoAssistido() {
        $this->assistido = true;
    }

    public function exibirInformacoes() {
        echo "Título: " . $this->titulo . "<br>";
        echo "Gênero: " . $this->genero . "<br>";
        echo "Duração: " . $this->duracao . "<br>";
        echo "Status: " . $this->foiAssistido() . "<br><hr>";
    }

    public function foiAssistido() {
        if ($this->assistido) {
            return "Você não assistiu.";
        } else {
            return "Você já assistiu.";
        }
    }
}

$filme1 = new Filme("Matriz", "Ficção Científica", "1h 45min");
$filme1->marcarComoAssistido();

$filme2 = new Filme("Harry potter", "Ficção", "200 min ");

$filme1->exibirInformacoes();


$filme2->exibirInformacoes();
?>