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

function ler(string $pergunta): string
{
    echo $pergunta;
    $linha = fgets(STDIN);

    return $linha === false ? '0' : trim($linha);
}

function dinheiro(float $valor): string
{
    return "R$ " . number_format($valor, 2, ',', '.');
}

$cartas = [
    1 => new Carta(1, "Pikachu", "Comum", 50.00, 10),
    2 => new Carta(2, "Charizard", "Rara", 200.00, 2),
    3 => new Carta(3, "Bulbasaur", "Comum", 30.00, 5),
    4 => new Carta(4, "Mewtwo", "Lendaria", 350.00, 1),
];

$usuario = new Usuario(1, "Ash", "ash@pokemon.com", "1234");
$carrinho = $usuario->getCarrinho();

$estoqueRepo = new EstoqueRepository(array_values($cartas));
$pedidoRepo = new PedidoRepository();
$compraService = new CompraService($estoqueRepo, $pedidoRepo);
$controller = new CompraController($compraService);
$tela = new TelaCarrinho($controller, $usuario);

$tela->mostrarMensagem("Bem-vindo à Loja de Cartas, " . $usuario->getNome() . "!");

while (true) {
    echo "\n=== MENU ===\n";
    echo "1 - Ver cartas\n";
    echo "2 - Adicionar carta ao carrinho\n";
    echo "3 - Remover carta do carrinho\n";
    echo "4 - Ver carrinho\n";
    echo "5 - Finalizar compra\n";
    echo "6 - Ver pedidos\n";
    echo "7 - Alterar status de um pedido\n";
    echo "0 - Sair\n";

    $opcao = ler("Escolha: ");
    echo "\n";

    switch ($opcao) {
        case '1':
            echo "=== CARTAS DISPONIVEIS ===\n";
            foreach ($cartas as $id => $carta) {
                echo $id . " - " . $carta->getNome()
                    . " - " . dinheiro($carta->getPreco())
                    . " - Estoque: " . $carta->getEstoque() . "\n";
            }
            break;

        case '2':
            $id = (int) ler("Número da carta: ");
            if (!isset($cartas[$id])) {
                $tela->mostrarMensagem("Carta não encontrada.");
                break;
            }

            $quantidade = (int) ler("Quantidade: ");
            if ($quantidade <= 0) {
                $tela->mostrarMensagem("Quantidade inválida.");
                break;
            }

            $carrinho->adicionarCarta($cartas[$id], $quantidade);
            $tela->mostrarMensagem(
                $quantidade . "x " . $cartas[$id]->getNome() . " adicionada(s) ao carrinho."
            );
            break;

        case '3':
            $id = (int) ler("Número da carta a remover: ");
            if (!isset($cartas[$id])) {
                $tela->mostrarMensagem("Carta não encontrada.");
                break;
            }

            $carrinho->removerCarta($cartas[$id]);
            $tela->mostrarMensagem($cartas[$id]->getNome() . " removida do carrinho.");
            break;

        case '4':
            $itens = $carrinho->getItens();
            if (count($itens) === 0) {
                $tela->mostrarMensagem("O carrinho está vazio.");
                break;
            }

            echo "=== CARRINHO ===\n";
            foreach ($itens as $item) {
                echo $item->getQuantidade() . "x " . $item->getCarta()->getNome()
                    . " - " . dinheiro($item->calcularSubtotal()) . "\n";
            }
            echo "Total: " . dinheiro($carrinho->calcularTotal()) . "\n";
            break;

        case '5':
            if (count($carrinho->getItens()) === 0) {
                $tela->mostrarMensagem("O carrinho está vazio.");
                break;
            }

            $metodo = strtolower(ler("Forma de pagamento (pix, cartao, boleto): "));
            $tela->finalizarCompra($carrinho, $metodo);
            break;

        case '6':
            $pedidos = $pedidoRepo->listar();
            if (count($pedidos) === 0) {
                $tela->mostrarMensagem("Nenhum pedido realizado.");
                break;
            }

            echo "=== PEDIDOS ===\n";
            foreach ($pedidos as $pedido) {
                echo "Pedido #" . $pedido->getNumero()
                    . " - " . dinheiro($pedido->getValorTotal())
                    . " - Status: " . $pedido->getStatus()->value . "\n";
            }
            break;

        case '7':
            $pedidoEscolhido = null;
            $numero = (int) ler("Número do pedido: ");
            foreach ($pedidoRepo->listar() as $pedido) {
                if ($pedido->getNumero() === $numero) {
                    $pedidoEscolhido = $pedido;
                }
            }

            if ($pedidoEscolhido === null) {
                $tela->mostrarMensagem("Pedido não encontrado.");
                break;
            }

            echo "Status atual: " . $pedidoEscolhido->getStatus()->value . "\n";
            echo "1 - Enviar\n";
            echo "2 - Entregar\n";
            echo "3 - Cancelar\n";
            $acao = ler("Ação: ");

            try {
                match ($acao) {
                    '1' => $pedidoEscolhido->enviar(),
                    '2' => $pedidoEscolhido->entregar(),
                    '3' => $pedidoEscolhido->cancelar(),
                    default => throw new Exception("Ação inválida."),
                };
                $tela->mostrarMensagem(
                    "Pedido #" . $pedidoEscolhido->getNumero()
                    . " agora está: " . $pedidoEscolhido->getStatus()->value
                );
            } catch (Exception $e) {
                $tela->mostrarMensagem($e->getMessage());
            }
            break;

        case '0':
            $tela->mostrarMensagem("Até logo!");
            exit;

        default:
            $tela->mostrarMensagem("Opção inválida.");
    }
}
