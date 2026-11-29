<?php
require_once __DIR__ . '/StatusPedido.php';
require_once __DIR__ . '/Carta.php';
require_once __DIR__ . '/ItemCarrinho.php';
require_once __DIR__ . '/Carrinho.php';
require_once __DIR__ . '/Usuario.php';
require_once __DIR__ . '/Pedido.php';
require_once __DIR__ . '/Pagamento.php';
require_once __DIR__ . '/EstoqueRepository.php';
require_once __DIR__ . '/PedidoRepository.php';
require_once __DIR__ . '/CompraService.php';
require_once __DIR__ . '/CompraController.php';
require_once __DIR__ . '/TelaCarrinho.php';

$carta1 = new Carta(1, "Pikachu", "Comum", 50.00, 10);
$carta2 = new Carta(2, "Charizard", "Rara", 200.00, 2);
$carta3 = new Carta(3, "Bulbasaur", "Comum", 30.00, 5);
$carta4 = new Carta(4, "Mewtwo", "Lendaria", 350.00, 1);
$cartas = [$carta1, $carta2, $carta3, $carta4];

$usuario = new Usuario(
    1,
    "Ash",
    "ash@pokemon.com",
    "1234"
);
$carrinho = $usuario->getCarrinho();

$estoqueRepo = new EstoqueRepository($cartas);
$pedidoRepo = new PedidoRepository();

$compraService = new CompraService(
    $estoqueRepo,
    $pedidoRepo
);
$controller = new CompraController($compraService);
$tela = new TelaCarrinho($controller, $usuario);

echo "=== CARTAS DISPONIVEIS ===\n";
foreach ($cartas as $carta) {
    echo $carta->getNome()
        . " - R$ "
        . $carta->getPreco()
        . " - Estoque: "
        . $carta->getEstoque()
        . "\n";
}

echo "\n=== ADICIONANDO NO CARRINHO ===\n";
$carrinho->adicionarCarta($carta1, 2);
$carrinho->adicionarCarta($carta2, 1);
$carrinho->adicionarCarta($carta3, 1);
$tela->mostrarMensagem(
    "Total do carrinho: R$ " . $carrinho->calcularTotal()
);

echo "\n=== FINALIZANDO COMPRA COM PIX ===\n";
$tela->finalizarCompra($carrinho, "pix");

echo "\n=== ESTOQUE DEPOIS DA COMPRA ===\n";
foreach ($cartas as $carta) {
    echo $carta->getNome() . " - Estoque: " . $carta->getEstoque() . "\n";
}

echo "\n=== TENTANDO COMPRAR SEM ESTOQUE ===\n";
$carrinho->adicionarCarta($carta4, 2);
$tela->finalizarCompra($carrinho, "cartao");

echo "\n=== TENTANDO PAGAR COM BOLETO (RECUSADO) ===\n";
$carrinho->removerCarta($carta4);
$carrinho->adicionarCarta($carta3, 1);
$tela->finalizarCompra($carrinho, "boleto");

echo "\n=== MAQUINA DE ESTADOS DO PEDIDO ===\n";
[$pedidoPago, $pedidoCancelado] = $pedidoRepo->listar();

$tela->mostrarMensagem("Pedido #1: " . $pedidoPago->getStatus()->value);
$pedidoPago->enviar();
$tela->mostrarMensagem("Pedido #1: " . $pedidoPago->getStatus()->value);
$pedidoPago->entregar();
$tela->mostrarMensagem("Pedido #1: " . $pedidoPago->getStatus()->value);

echo "\n=== TENTANDO TRANSICOES INVALIDAS ===\n";
try {
    $pedidoCancelado->enviar();
} catch (Exception $e) {
    $tela->mostrarMensagem($e->getMessage());
}

try {
    $pedidoPago->cancelar();
} catch (Exception $e) {
    $tela->mostrarMensagem($e->getMessage());
}

echo "\n=== FIM DO TESTE ===\n";
