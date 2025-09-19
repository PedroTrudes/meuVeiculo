<?php
include("./veiculo.php");

class Carro extends Veiculo {
    protected int $portas;
    protected int $litrosPortamalas;
    protected int $quantidadeDeLugares;
    
    public function __construct(int $ano, string $modelo, string $categoria, string $marca, int $rodagem, int $valor, int $cavalos, string $cor, string $combustivel , int $portas, int $litrosPortamalas, int $quantidadeDeLugares)
    {
        parent::__construct($ano, $modelo, $categoria, $marca, $rodagem, $valor, $cavalos, $cor, $combustivel);
        $this->portas = $portas;
        $this->litrosPortamalas = $litrosPortamalas;
        $this->quantidadeDeLugares = $quantidadeDeLugares;
        
    }
    
    public function exibirInformacoes()
    {   
        echo parent::exibirInformacoes();
        echo "<h1>Carro<br>";
        echo "Quantas portas: " . $this->portas . "<br>" . 
        "Quantos litros no porta malas: " . $this->litrosPortamalas . "<br>" . 
        "Lugares: " . $this->quantidadeDeLugares . "<br></h1>";
    }

    public function toArray()
    {
        $car = parent::toArray();
        $car["Portas"] = $this->portas;
        $car["Tamanho Porta malas"] = $this->litrosPortamalas;
        $car["Lugares"] = $this->quantidadeDeLugares;
        return $car;
    }
}

$civic = new Carro(2020, "Civic", "Sedã", "Honda", 45000, 78000, 159, "Prata", "Flex", 4, 500, 5);

$civic->exibirInformacoes();

echo "<span>" . var_dump($civic->toArray()) . "</span>";
