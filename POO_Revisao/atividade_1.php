<?php

class Aluno {
    private string $nome;
    private float $nota;

    public function __construct(string $nome, float $nota = 0) {
        $this->nome = $nome;
        $this->nota = $nota;
    }

    public function getStatus(): string {
        if ($this->nota >= 6) {
            return "Aprovado";
        } else {
            return "Reprovado";
        }
    }
}

$aluno1 = new Aluno('Leonardo', 10);
$aluno2 = new Aluno('Gabriel', 1);

echo "<pre>";
print_r($aluno1);
echo "Status: " . $aluno1->getStatus(); 

print_r($aluno2);
echo "Status: " . $aluno2->getStatus();
echo "</pre>";

?>