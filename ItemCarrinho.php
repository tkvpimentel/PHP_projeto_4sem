<?php
class ItemCarrinho
{
    private Carta $carta;
    private int $quantidade;
    private float $subTotal;

    public function __construct(Carta $carta, int $quantidade)
    {
        $this->carta = $carta;
        $this->quantidade = $quantidade;
        $this->calcularSubtotal();
    }

    public function calcularSubtotal(): float
    {
        $this->subTotal = $this->carta->getPreco() * $this->quantidade;

        return $this->subTotal;
    }

    // acessores da associação com Carta
    public function getCarta(): Carta
    {
        return $this->carta;
    }

    public function getQuantidade(): int
    {
        return $this->quantidade;
    }
}
