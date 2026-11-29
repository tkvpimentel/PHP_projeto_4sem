<?php
class CompraController
{
    public function __construct(private CompraService $compraService)
    {
    }

    public function finalizarCompra(
        Usuario $usuario,
        Carrinho $carrinho,
        string $metodoPagamento
    ): Pedido {
        return $this->compraService->finalizarCompra(
            $usuario,
            $carrinho,
            $metodoPagamento
        );
    }
}
