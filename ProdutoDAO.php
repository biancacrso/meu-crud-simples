<?php

require_once "Produto.php";

class ProdutoDAO
{
    private $conexao;

    public function __construct()
    {

        $host = "localhost";
        $banco = "crud_simples";
        $usuario = "root";
        $senha = "";

        try {
            $this->conexao = new PDO(
                "mysql:host=$host;dbname=$banco;charset=utf8",
                $usuario,
                $senha
            );
            $this->conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro ao conectar com o banco de dados: " . $e->getMessage());
        }
    }

    public function listar()
    {
        $sql = "SELECT * FROM produtos ORDER BY id DESC";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM produtos WHERE id = :id";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(":id", $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar(Produto $produto)
    {
        $sql = "INSERT INTO produtos (nome, preco, quantidade)
                VALUES (:nome, :preco, :quantidade)";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(":nome", $produto->getNome());
        $stmt->bindValue(":preco", $produto->getPreco());
        $stmt->bindValue(":quantidade", $produto->getQuantidade());

        $stmt->execute();
    }

    public function atualizar(Produto $produto)
    {
        $sql = "UPDATE produtos
                SET nome = :nome, preco = :preco, quantidade = :quantidade
                WHERE id = :id";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(":nome", $produto->getNome());
        $stmt->bindValue(":preco", $produto->getPreco());
        $stmt->bindValue(":quantidade", $produto->getQuantidade());
        $stmt->bindValue(":id", $produto->getId());

        $stmt->execute();
    }

    public function excluir($id)
    {
        $sql = "DELETE FROM produtos WHERE id = :id";
        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(":id", $id);

        $stmt->execute();
    }
}
