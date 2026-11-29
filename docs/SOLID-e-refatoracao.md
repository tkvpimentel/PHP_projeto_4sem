# SOLID para apresentação (7 minutos)

## Princípio escolhido: Responsabilidade Única (SRP)

Uma classe deve ter um motivo principal para mudar. Isso não significa colocar
cada linha em uma classe diferente: significa separar responsabilidades que
mudam por motivos diferentes.

Neste projeto:

| Classe | Responsabilidade |
|---|---|
| `TelaCarrinho` | Apresentar mensagens e iniciar a ação solicitada |
| `CompraController` | Coordenar o fluxo de finalização da compra |
| `EstoqueRepository` | Consultar e atualizar o estoque |
| `PedidoRepository` | Guardar e listar pedidos |
| `Pagamento` | Processar o pagamento |
| `Carrinho` | Manter os itens e calcular o total |
| `Pedido` | Manter os dados e o estado do pedido |

O controller coordena o caso de uso, mas delega as operações específicas às
classes responsáveis por elas. Assim, a regra de estoque não precisa ser
duplicada na tela ou no pedido, e a apresentação não precisa conhecer como o
pagamento é processado.

## Antes e depois: responsabilidades separadas

O trecho **antes** abaixo é um exemplo didático de como seria concentrar todo
o fluxo em uma única função. Não é uma cópia de uma versão antiga do projeto:

```php
function finalizarCompra(
    Usuario $usuario,
    Carrinho $carrinho,
    array $cartas,
    array &$pedidos
): void {
    echo "Finalizando compra..." . PHP_EOL;

    foreach ($carrinho->getItens() as $item) {
        if (!$item->getCarta()->verificarEstoque($item->getQuantidade())) {
            echo "Estoque insuficiente." . PHP_EOL;
            return;
        }
    }

    foreach ($carrinho->getItens() as $item) {
        $item->getCarta()->baixarEstoque($item->getQuantidade());
    }

    $pedido = new Pedido(count($pedidos) + 1, $usuario, $carrinho);
    $pedidos[] = $pedido;

    $pagamento = new Pagamento($pedido, "pix");
    if ($pagamento->processarPagamento($pedido->getValorTotal())) {
        $pedido->pagar();
    }

    $carrinho->limpar();
}
```

Nesse exemplo, a mesma função apresenta mensagens, confere e baixa estoque,
cria e guarda pedidos e processa pagamento. Mudanças em qualquer uma dessas
regras exigiriam editar essa função.

**Depois:** o projeto distribui essas tarefas por classes. Estes trechos são
do código atual:

`TelaCarrinho.php` delega a compra ao controller e apresenta o resultado:

```php
$pedido = $this->compraController->finalizarCompra(
    $this->usuario,
    $carrinho,
    $metodoPagamento
);

$this->mostrarMensagem(
    "Compra finalizada! Pedido #" . $pedido->getNumero()
);
```

`CompraController.php` coordena o caso de uso e delega operações específicas:

```php
if (!$this->estoqueRepository->verificarEstoque($itens)) {
    throw new Exception("Estoque insuficiente para finalizar a compra.");
}

$this->estoqueRepository->baixarEstoque($itens);

$pedido = new Pedido($numero, $usuario, $carrinho);
$this->pedidoRepository->salvar($pedido);

$pagamento = new Pagamento($pedido, $metodoPagamento);
if ($pagamento->processarPagamento($pedido->getValorTotal())) {
    $pedido->pagar();
}
```

O controller ainda coordena a sequência — essa é sua responsabilidade. A
diferença é que a verificação/baixa de estoque fica em
`EstoqueRepository::verificarEstoque()` e `baixarEstoque()`, a persistência em
`PedidoRepository`, o cálculo do total em `Carrinho::calcularTotal()` e o
processamento em `Pagamento::processarPagamento()`.

Assim, cada classe tem um motivo mais específico para mudar, em vez de reunir
toda a lógica e a apresentação em uma única função.

## Roteiro de apresentação

1. **0:00–1:00 — Contexto:** explique brevemente o sistema de compra de cartas.
2. **1:00–2:00 — Problema:** concentrar apresentação, estoque, pedido e pagamento
   numa única função dificulta manutenção e revisão.
3. **2:00–4:30 — SOLID:** compare os exemplos didático e atual; explique SRP e
   mostre as responsabilidades das classes no editor.
4. **4:30–6:00 — Demonstração:** execute `php index.php` e mostre uma compra e a
   tentativa de compra sem estoque.
5. **6:00–7:00 — Revisão:** resuma a separação de responsabilidades e abra os
   diagramas/documentação do projeto.
