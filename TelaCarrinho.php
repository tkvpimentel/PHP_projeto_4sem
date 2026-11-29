<?php
class TelaCarrinho
{
    private CompraController $compraController;
    private Usuario $usuario;

    public function __construct(CompraController $compraController, Usuario $usuario)
    {
        $this->compraController = $compraController;
        $this->usuario = $usuario;
    }

    public function finalizarCompra(
        Carrinho $carrinho,
        string $metodoPagamento
    ): void {
        try {
            $pedido = $this->compraController->finalizarCompra(
                $this->usuario,
                $carrinho,
                $metodoPagamento
            );

            if ($pedido->getStatus() === StatusPedido::Cancelado) {
                $this->mostrarMensagem(
                    "Compra negada: pagamento recusado. Pedido #"
                    . $pedido->getNumero()
                    . " - Status: "
                    . $pedido->getStatus()->value
                );
                return;
            }

            $this->mostrarMensagem(
                "Compra finalizada! Pedido #"
                . $pedido->getNumero()
                . " - Valor: R$ "
                . number_format($pedido->getValorTotal(), 2, ',', '.')
                . " - Status: "
                . $pedido->getStatus()->value
            );
        } catch (Exception $e) {
            $this->mostrarMensagem(
                "Erro na compra: " . $e->getMessage()
            );
        }
    }

    public function mostrarMensagem(string $texto): void
    {
        echo $texto . "\n";
    }
}
