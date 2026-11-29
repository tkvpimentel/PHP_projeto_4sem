<?php
class Pedido
{
    private int $numero;
    private DateTime $data;
    private float $valorTotal;
    private StatusPedido $status;
    private Usuario $usuario; // "realiza" (Usuario 1 - 0..* Pedido)
    private Carrinho $carrinho; // "gera" (Carrinho gera Pedido)

    public function __construct(int $numero, Usuario $usuario, Carrinho $carrinho)
    {
        $this->numero = $numero;
        $this->data = new DateTime();
        $this->usuario = $usuario;
        $this->carrinho = $carrinho;
        $this->valorTotal = $carrinho->calcularTotal();
        $this->status = StatusPedido::Pendente;
    }

    public function pagar(): void
    {
        $this->status = StatusPedido::Pago;
    }

    public function enviar(): void
    {
        $this->status = StatusPedido::Enviado;
    }

    public function entregar(): void
    {
        $this->status = StatusPedido::Entregue;
    }

    public function cancelar(): void
    {
        $this->status = StatusPedido::Cancelado;
    }

    public function getStatus(): StatusPedido
    {
        return $this->status;
    }

    // acessores de leitura
    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getValorTotal(): float
    {
        return $this->valorTotal;
    }
}
