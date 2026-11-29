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
        $metodosAceitos = ['pix', 'cartao'];

        $this->aprovado = $valor > 0
            && in_array($this->metodo, $metodosAceitos, true);

        return $this->aprovado;
    }
}
