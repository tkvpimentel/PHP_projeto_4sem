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

## Versão anterior: fluxo de compra

O trecho abaixo foi retirado da versão inicial do código, no commit
`8863090` (“adição de arquivos de classes e controllers, seguindo o diagrama
de classes sem considerar o SOLID”). Nele, `CompraController` já coordenava a
compra e delegava estoque e persistência aos repositórios:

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

Para ver a versão anterior diretamente no Git:

```bash
git show 8863090:CompraController.php
```

Esta versão já separava algumas responsabilidades em classes, mas o controller
continuava coordenando diretamente estoque, criação do pedido e pagamento.
Esse trecho fica registrado como ponto de partida. Depois de realizar a próxima
refatoração, acrescente aqui o trecho posterior e compare as mudanças reais.

O controller continua coordenando a sequência — essa é sua responsabilidade.
As tarefas específicas são delegadas: estoque em `EstoqueRepository`,
persistência em `PedidoRepository`, total em `Carrinho` e processamento em
`Pagamento`.

## Roteiro de apresentação

1. **0:00–1:00 — Contexto:** explique brevemente o sistema de compra de cartas.
2. **1:00–2:00 — Problema:** concentrar apresentação, estoque, pedido e pagamento
   numa única função dificulta manutenção e revisão.
3. **2:00–4:30 — SOLID:** explique SRP e mostre o trecho anterior registrado
   acima. Depois da refatoração, inclua e compare o trecho posterior.
4. **4:30–6:00 — Demonstração:** execute `php index.php` e mostre uma compra e a
   tentativa de compra sem estoque.
5. **6:00–7:00 — Revisão:** resuma a separação de responsabilidades e abra os
   diagramas/documentação do projeto.
