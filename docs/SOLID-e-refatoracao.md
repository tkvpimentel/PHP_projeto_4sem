# SOLID e refatoração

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
| `Pagamento` | Processar o pagamento (aprova `pix` e `cartao`, recusa os demais) |
| `Carrinho` | Manter os itens e calcular o total |
| `Pedido` | Manter os dados do pedido e controlar as transições de estado |

O controller recebe a solicitação e a encaminha ao serviço. O serviço coordena
o caso de uso e delega operações específicas às classes responsáveis. Assim,
a tela não precisa conhecer as regras de estoque ou pagamento, e o serviço não
precisa conhecer as regras de estado do pedido: quem decide se uma transição é
permitida é o próprio `Pedido`.

## Antes e depois: separando a coordenação da compra

### Antes

O trecho abaixo foi retirado da versão inicial do código (commit de adição dos
arquivos de classes e controllers, feito seguindo o diagrama de classes sem
considerar o SOLID). Nele, `CompraController` recebia a solicitação e também
coordenava todas as etapas do caso de uso:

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

O problema não é o controller chamar outras classes: coordenar a solicitação é
parte do seu papel. O problema é ele também conter a lógica do caso de uso, que
muda por motivos de regra de negócio, diferentes dos motivos de entrada e
encaminhamento da solicitação.

Essa versão também tinha erros de regra:

- o estoque era baixado **antes** de saber se o pagamento foi aprovado;
- o carrinho era esvaziado mesmo com o pagamento recusado;
- um pagamento recusado não cancelava o pedido, que ficava pendente para sempre.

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

$numero = count($this->pedidoRepository->listar()) + 1;
$pedido = new Pedido($numero, $usuario, $carrinho);
$pagamento = new Pagamento($pedido, $metodoPagamento);

if ($pagamento->processarPagamento($pedido->getValorTotal())) {
    $pedido->pagar();
    $this->estoqueRepository->baixarEstoque($itens);
    $carrinho->limpar();
} else {
    $pedido->cancelar();
}

$this->pedidoRepository->salvar($pedido);
```

Com isso, a regra da compra fica no serviço e segue a mesma ordem do diagrama de
sequência:

- **Pagamento aprovado:** o pedido passa para `Pago`, o estoque é baixado e o carrinho é esvaziado.
- **Pagamento recusado:** o pedido passa para `Cancelado`, o estoque não é alterado e o carrinho é mantido para uma nova tentativa.
- **Estoque insuficiente:** a compra é interrompida antes de criar o pedido.

O serviço continua coordenando as etapas do caso de uso, que é a sua
responsabilidade. As tarefas específicas são delegadas: estoque em
`EstoqueRepository`, persistência em `PedidoRepository`, total em `Carrinho`,
processamento em `Pagamento` e regras de estado em `Pedido`.

### Regras de estado no `Pedido`

Cada método de `Pedido` só muda o status se o estado atual permitir, conforme o
diagrama de máquina de estados:

| Método | Permitido a partir de | Vai para |
|---|---|---|
| `pagar()` | Pendente | Pago |
| `cancelar()` | Pendente ou Pago | Cancelado |
| `enviar()` | Pago | Enviado |
| `entregar()` | Enviado | Entregue |

Qualquer outra transição gera uma exceção, por exemplo:
`Transição inválida: o pedido #2 não pode ir de Cancelado para Enviado.`

### Ver a versão anterior no Git

```bash
git log --oneline
git show <hash-do-commit>:CompraController.php
```

## Roteiro de apresentação

1. **Contexto:** explique brevemente o sistema de compra de cartas.
2. **Problema:** concentrar estoque, pedido e pagamento no controller dificultava a
   manutenção e escondia erros de regra (estoque baixado antes do pagamento).
3. **SOLID:** explique o SRP e compare o `CompraController` anterior, que
   coordenava todo o fluxo, com a divisão atual entre controller e `CompraService`.
4. **Demonstração:** execute `php index.php` e mostre a compra aprovada, a compra
   sem estoque, o pagamento recusado e as transições inválidas sendo barradas.
5. **Revisão:** resuma a separação de responsabilidades e mostre os diagramas e a
   documentação do projeto.
