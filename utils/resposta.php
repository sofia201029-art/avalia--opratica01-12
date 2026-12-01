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
