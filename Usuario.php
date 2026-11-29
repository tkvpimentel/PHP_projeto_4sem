<?php
class Usuario
{
    private int $id;
    private string $nome;
    private string $email;
    private string $senha;
    private Carrinho $carrinho;

    public function __construct(int $id, string $nome, string $email, string $senha)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
        $this->carrinho = new Carrinho();
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    // acessor da associação "possui" (Usuario 1 - 1 Carrinho)
    public function getCarrinho(): Carrinho
    {
        return $this->carrinho;
    }
}
