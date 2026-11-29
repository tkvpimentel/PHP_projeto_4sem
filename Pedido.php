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
        $this->mudarStatus(StatusPedido::Pago, [StatusPedido::Pendente]);
    }

    public function enviar(): void
    {
        $this->mudarStatus(StatusPedido::Enviado, [StatusPedido::Pago]);
    }

    public function entregar(): void
    {
        $this->mudarStatus(StatusPedido::Entregue, [StatusPedido::Enviado]);
    }

    public function cancelar(): void
    {
        $this->mudarStatus(
            StatusPedido::Cancelado,
            [StatusPedido::Pendente, StatusPedido::Pago]
        );
    }

    private function mudarStatus(StatusPedido $novoStatus, array $statusPermitidos): void
    {
        if (!in_array($this->status, $statusPermitidos, true)) {
            throw new Exception(
                "Transição inválida: o pedido #" . $this->numero
                . " não pode ir de " . $this->status->value
                . " para " . $novoStatus->value . "."
            );
        }

        $this->status = $novoStatus;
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
