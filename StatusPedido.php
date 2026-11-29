<?php
enum StatusPedido: string
{
    case Pendente = 'Pendente';
    case Pago = 'Pago';
    case Enviado = 'Enviado';
    case Entregue = 'Entregue';
    case Cancelado = 'Cancelado';
}
