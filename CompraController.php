<?php
class CompraController
{
    private EstoqueRepository $estoqueRepository;
    private PedidoRepository $pedidoRepository;

    public function __construct(EstoqueRepository $estoqueRepository, PedidoRepository $pedidoRepository)
    {
        $this->estoqueRepository = $estoqueRepository;
        $this->pedidoRepository = $pedidoRepository;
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

        $this->estoqueRepository->baixarEstoque($itens);

        $numero = count($this->pedidoRepository->listar()) + 1;
        $pedido = new Pedido($numero, $usuario, $carrinho);
        $this->pedidoRepository->salvar($pedido);

        $pagamento = new Pagamento($pedido, $metodoPagamento);
        if ($pagamento->processarPagamento($pedido->getValorTotal())) {
            $pedido->pagar();
        }

        $carrinho->limpar();

        return $pedido;
    }
}
