# SOLID para apresentação (7 minutos)

## Princípio escolhido: S — Single Responsibility Principle (Princípio da Responsabilidade Única)

O **S** da sigla SOLID vem de *Single Responsibility Principle*. Esse princípio
orienta que cada classe tenha um motivo principal para mudar. Isso não significa colocar
cada linha em uma classe diferente: significa separar responsabilidades que
mudam por motivos diferentes.

Neste projeto:

| Classe | Responsabilidade |
|---|---|
| `TelaCarrinho` | Apresentar mensagens e iniciar a ação solicitada |
| `CompraController` | Receber a solicitação e encaminhá-la ao serviço |
| `CompraService` | Coordenar as regras do caso de uso de compra |
| `EstoqueRepository` | Consultar e atualizar o estoque |
| `PedidoRepository` | Guardar e listar pedidos |
| `Pagamento` | Processar o pagamento |
| `Carrinho` | Manter os itens e calcular o total |
| `Pedido` | Manter os dados e o estado do pedido |

O controller recebe a solicitação e a encaminha ao serviço. O serviço coordena
o caso de uso e delega operações específicas às classes responsáveis. Assim,
a tela não precisa conhecer as regras de estoque ou pagamento.

## Antes e depois: separando a coordenação da compra

O trecho abaixo foi retirado da versão inicial do código,“adição de arquivos de classes e controllers, seguindo o diagrama
de classes sem considerar o SOLID”). Nele, `CompraController` recebia a
solicitação e também coordenava todas as etapas do caso de uso:

```php
public function finalizarCompra(Usuario $usuario, Carrinho $carrinho, string $metodoPagamento): Pedido
{
    $itens = $carrinho->getItens();

    if (!$this->estoqueRepository->verificarEstoque($itens)) {
        throw new Exception("Estoque insuficiente para finalizar a compra.");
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
```

O problema não é o controller chamar outras classes: coordenar a solicitação é parte do seu papel. O acoplamento maior está em ele também possuir a lógica do caso de uso, que pode mudar por regras de negócio diferentes das regras de entrada/encaminhamento da solicitação.

### Depois

O controller agora só encaminha a solicitação ao serviço:

```php
class CompraController
{
    public function __construct(private CompraService $compraService)
    {
    }

    public function finalizarCompra(
        Usuario $usuario,
        Carrinho $carrinho,
        string $metodoPagamento
    ): Pedido {
        return $this->compraService->finalizarCompra(
            $usuario,
            $carrinho,
            $metodoPagamento
        );
    }
}
```

`CompraService` concentra a coordenação das regras do caso de uso:

```php
$itens = $carrinho->getItens();

if (!$this->estoqueRepository->verificarEstoque($itens)) {
    throw new Exception("Estoque insuficiente para finalizar a compra.");
}

$pedido = new Pedido($numero, $usuario, $carrinho);
$pagamento = new Pagamento($pedido, $metodoPagamento);

if ($pagamento->processarPagamento($pedido->getValorTotal())) {
    $this->estoqueRepository->baixarEstoque($itens);
    $pedido->pagar();
    $carrinho->limpar();
}

$this->pedidoRepository->salvar($pedido);
```

Com isso, a regra da compra fica no serviço. O estoque só é baixado depois do pagamento aprovado; se houver recusa, o pedido permanece pendente e o carrinho é mantido para nova tentativa.

Para ver a versão anterior diretamente no Git:

O serviço continua coordenando as etapas do caso de uso — essa é sua responsabilidade. As tarefas específicas são delegadas: estoque em `EstoqueRepository`, persistência em `PedidoRepository`, total em `Carrinho` e processamento em `Pagamento`.

## Roteiro de apresentação

1. **0:00–1:00 — Contexto:** explique brevemente o sistema de compra de cartas.
2. **1:00–2:00 — Problema:** concentrar apresentação, estoque, pedido e pagamento
   numa única função dificulta manutenção e revisão.
3. **2:00–4:30 — SOLID:** explique SRP e compare o `CompraController` anterior,
   que coordenava todo o fluxo, com a divisão atual entre controller e
   `CompraService`.
4. **4:30–6:00 — Demonstração:** execute `php index.php` e mostre uma compra e a
   tentativa de compra sem estoque.
5. **6:00–7:00 — Revisão:** resuma a separação de responsabilidades e abra os
   diagramas/documentação do projeto.
