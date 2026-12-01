<?php

class Tarefa
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar()
    {
        return $this->pdo->query(
            "SELECT * FROM tarefas ORDER BY id"
        )->fetchAll();
    }

    public function buscar($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM tarefas WHERE id = ?"
        );

        $stmt->execute([$id]);

        $tarefa = $stmt->fetch();

        if (!$tarefa) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "SELECT * FROM projetos WHERE id = ?"
        );

        $stmt->execute([$tarefa['projeto_id']]);

        $tarefa['projeto'] = $stmt->fetch();

        return $tarefa;
    }

    public function criar($titulo, $status, $projetoId)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO tarefas
            (titulo, status, projeto_id)
            VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $titulo, $status, $projetoId
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar(
        $id, $titulo, $status, $projetoId
    ) {
        $stmt = $this->pdo->prepare(
            "UPDATE tarefas
            SET titulo = ?, status = ?, projeto_id = ?
            WHERE id = ?"
        );

        return $stmt->execute([
            $titulo, $status, $projetoId, $id
        ]);
    }

    public function excluir($id)
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM tarefas WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}