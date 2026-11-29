<?php
class CompraService
{
    public function __construct(
        private EstoqueRepository $estoqueRepository,
        private PedidoRepository $pedidoRepository
    ) {
    }

    public function finalizarCompra(
        Usuario $usuario,
        Carrinho $carrinho,
        string $metodoPagamento
    ): Pedido {
        $itens = $carrinho->getItens();

        if (!$this->estoqueRepository->verificarEstoque($itens)) {
            throw new Exception(
                "Estoque insuficiente para finalizar a compra."
            );
        }

        $numero = count($this->pedidoRepository->listar()) + 1;
        $pedido = new Pedido($numero, $usuario, $carrinho);
        $pagamento = new Pagamento($pedido, $metodoPagamento);

        if ($pagamento->processarPagamento($pedido->getValorTotal())) {
            $pedido->pagar();
            $this->estoqueRepository->baixarEstoque($itens);
            $carrinho->limpar();
        } else {
            $pedido->cancelar();
        }

        $this->pedidoRepository->salvar($pedido);

        return $pedido;
    }
}
