<?php

class Veiculo {
    protected int $ano;
    protected string $modelo;
    protected string $categoria;
    protected string$marca;
    protected int $rodagem;
    protected int $valor;
    protected int $cavalos;
    protected string $cor;
    protected string $combustivel;

    public function __construct(int $ano, string $modelo, string $categoria, string $marca, int $rodagem, int $valor, int $cavalos, string $cor, string $combustivel)
    {
        $this->ano = $ano;
        $this->modelo = $modelo;
        $this->categoria = $categoria;
        $this->marca = $marca;
        $this->rodagem = $rodagem;
        $this->valor = $valor;
        $this->cavalos = $cavalos;
        $this->cor = $cor;
        $this->combustivel = $combustivel;
    }

    public function exibirInformacoes()
    {
        echo "<h1>Exibir veiculo<h1><br><br>";
        echo "Ano: " . $this->ano . "<br>" . 
        "Modelo: " . $this->modelo . "<br>" .
        "Categoria: " . $this->categoria . "<br>" .
        "Marca: " . $this->marca . "<br>" . 
        "KM: " . $this->rodagem . "<br>" .
        "Valor: " . $this->valor . "<br>" . 
        "Potencia: " . $this->cavalos . "<br>" .
        "Cor: " . $this->cor . "<br>" .
        "Combustivel: " . $this->combustivel . "<br>";
    }

    public function toArray()
    {
        return [
            "Ano" => $this->ano,
            "Modelo" => $this->modelo,
            "Categoria" => $this->categoria,
            "Marca" => $this->marca,
            "KM" => $this->rodagem,
            "Valor" => $this->valor,
            "Potencia" => $this->cavalos,
            "Cor" => $this->cor,
            "Combustivel" => $this->combustivel

        ];
    }
}

$novoVeiculo = new Veiculo(2010, "Civic", "SUV", "Honda", 1222, 87000, 152, "Branco", "Flex");

echo "<h3>Ficha do carro<h3><br>";
echo $novoVeiculo->exibirInformacoes();
var_dump($novoVeiculo->toArray());