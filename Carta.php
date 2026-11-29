<?php
class Carta
{
    private int $id;
    private string $nome;
    private string $raridade;
    private float $preco;
    private int $estoque;

    public function __construct(int $id, string $nome, string $raridade, float $preco, int $estoque)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->raridade = $raridade;
        $this->preco = $preco;
        $this->estoque = $estoque;
    }

    public function verificarEstoque(int $quantidade): bool
    {
        return $this->estoque >= $quantidade;
    }

    public function baixarEstoque(int $quantidade): void
    {
        $this->estoque -= $quantidade;
    }

    // acessores de leitura
    public function getNome(): string
    {
        return $this->nome;
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    public function getEstoque(): int
    {
        return $this->estoque;
    }
}
