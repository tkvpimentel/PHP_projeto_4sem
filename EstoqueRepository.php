<?php
class EstoqueRepository
{
    private array $cartas = [];

    public function __construct(array $cartas = [])
    {
        $this->cartas = $cartas;
    }

    public function verificarEstoque(array $itens): bool
    {
        foreach ($itens as $item) {
            if (
                !$item->getCarta()->verificarEstoque(
                    $item->getQuantidade()
                )
            ) {
                return false;
            }
        }

        return true;
    }

    public function baixarEstoque(array $itens): void
    {
        foreach ($itens as $item) {
            $item->getCarta()->baixarEstoque($item->getQuantidade());
        }
    }
}
