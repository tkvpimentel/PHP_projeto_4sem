<?php
class Pagamento
{
    private string $metodo;
    private bool $aprovado = false;
    private Pedido $pedido; // associação Pedido 1 - 1 Pagamento

    public function __construct(Pedido $pedido, string $metodo)
    {
        $this->pedido = $pedido;
        $this->metodo = $metodo;
    }

    public function processarPagamento(float $valor): bool
    {
        $this->aprovado = $valor > 0;

        return $this->aprovado;
    }
}
