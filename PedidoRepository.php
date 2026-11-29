<?php
class PedidoRepository
{
    private array $pedidos = [];

    public function salvar(Pedido $pedido): int
    {
        $this->pedidos[] = $pedido;

        return $pedido->getNumero();
    }

    public function listar(): array
    {
        return $this->pedidos;
    }
}
