<?php
class Carrinho
{
    private float $valorTotal = 0;
    private array $itens = [];

    public function adicionarCarta(Carta $carta, int $quantidade): void
    {
        $this->itens[] = new ItemCarrinho($carta, $quantidade);
        $this->calcularTotal();
    }

    public function removerCarta(Carta $carta): void
    {
        $this->itens = array_values(array_filter(
            $this->itens,
            fn(ItemCarrinho $item) => $item->getCarta() !== $carta
        ));
        $this->calcularTotal();
    }

    public function calcularTotal(): float
    {
        $total = 0;

        foreach ($this->itens as $item) {
            $total += $item->calcularSubtotal();
        }

        $this->valorTotal = $total;

        return $this->valorTotal;
    }

    public function getItens(): array
    {
        return $this->itens;
    }

    public function limpar(): void
    {
        $this->itens = [];
        $this->valorTotal = 0;
    }
}
