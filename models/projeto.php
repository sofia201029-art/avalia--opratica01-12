<?php

class Projeto
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar()
    {
        $sql = "SELECT * FROM projetos ORDER BY id";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscar($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM projetos WHERE id = ?"
        );

        $stmt->execute([$id]);

        $projeto = $stmt->fetch();

        if (!$projeto) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "SELECT * FROM tarefas WHERE projeto_id = ?"
        );

        $stmt->execute([$id]);

        $projeto['tarefas'] = $stmt->fetchAll();

        return $projeto;
    }

    public function criar($nome)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO projetos (nome) VALUES (?)"
        );

        $stmt->execute([$nome]);

        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar($id, $nome)
    {
        $stmt = $this->pdo->prepare(
            "UPDATE projetos SET nome = ? WHERE id = ?"
        );

        return $stmt->execute([$nome, $id]);
    }

    public function excluir($id)
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM projetos WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }

    public function possuiTarefas($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM tarefas WHERE projeto_id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }
}