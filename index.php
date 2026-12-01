<?php

require_once 'config/Database.php';
require_once 'models/Projeto.php';
require_once 'models/Tarefa.php';
require_once 'utils/Resposta.php';

function lerJson()
{
    $dados = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (json_last_error() !== JSON_ERROR_NONE
        || !is_array($dados)) {
        Resposta::enviar([
            'erro' => 'JSON inválido.'
        ], 400);
    }

    return $dados;
}

function validarTexto($valor)
{
    return is_string($valor)
        && trim($valor) !== ''
        && mb_strlen($valor) <= 150;
}

try {
    $pdo = Database::conectar();

    $projeto = new Projeto($pdo);
    $tarefa = new Tarefa($pdo);

    $metodo = $_SERVER['REQUEST_METHOD'];

    $rota = trim(
        $_SERVER['PATH_INFO'] ?? '',
        '/'
    );

    $partes = explode('/', $rota);

    $entidade = $partes[0] ?? '';
    $id = $partes[1] ?? null;

    if (!in_array($entidade, ['projetos', 'tarefas'])
        || count($partes) > 2) {
        Resposta::enviar([
            'erro' => 'Rota não encontrada.'
        ], 404);
    }

    if ($id !== null
        && !filter_var($id, FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]])) {
        Resposta::enviar([
            'erro' => 'ID inválido.'
        ], 400);
    }

    $model = $entidade === 'projetos'
        ? $projeto
        : $tarefa;

    // GET: consultar registros

    if ($metodo === 'GET') {
        if ($id === null) {
            Resposta::enviar($model->listar());
        }

        $registro = $model->buscar($id);

        if (!$registro) {
            Resposta::enviar([
                'erro' => 'Registro não encontrado.'
            ], 404);
        }

        Resposta::enviar($registro);
    }

    // POST e PUT: cadastrar ou atualizar

    if ($metodo === 'POST' || $metodo === 'PUT') {

        if ($metodo === 'POST' && $id !== null) {
            Resposta::enviar([
                'erro' => 'Não informe ID no POST.'
            ], 400);
        }

        if ($metodo === 'PUT') {
            if ($id === null) {
                Resposta::enviar([
                    'erro' => 'Informe o ID.'
                ], 400);
            }

            if (!$model->buscar($id)) {
                Resposta::enviar([
                    'erro' => 'Registro não encontrado.'
                ], 404);
            }
        }

        $dados = lerJson();

        if ($entidade === 'projetos') {

            $nome = $dados['nome'] ?? null;

            if (!validarTexto($nome)) {
                Resposta::enviar([
                    'erro' => 'Nome inválido ou obrigatório.'
                ], 400);
            }

            if ($metodo === 'POST') {
                $novoId = $projeto->criar(trim($nome));

                Resposta::enviar(
                    $projeto->buscar($novoId), 201
                );
            }

            $projeto->atualizar($id, trim($nome));

        } else {

            $titulo = $dados['titulo'] ?? null;
            $status = $dados['status'] ?? 'pendente';
            $projetoId = $dados['projeto_id'] ?? null;

            if (!validarTexto($titulo)
                || !in_array(
                    $status,
                    ['pendente', 'concluida'],
                    true
                )
                || !filter_var(
                    $projetoId,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                )) {
                Resposta::enviar([
                    'erro' => 'Dados da tarefa inválidos.'
                ], 400);
            }

            if (!$projeto->buscar($projetoId)) {
                Resposta::enviar([
                    'erro' => 'Projeto informado não existe.'
                ], 400);
            }

            if ($metodo === 'POST') {
                $novoId = $tarefa->criar(
                    trim($titulo),
                    $status,
                    $projetoId
                );

                Resposta::enviar(
                    $tarefa->buscar($novoId), 201
                );
            }

            $tarefa->atualizar(
                $id,
                trim($titulo),
                $status,
                $projetoId
            );
        }

        Resposta::enviar($model->buscar($id), 200);
    }

    // DELETE: excluir registros

    if ($metodo === 'DELETE') {

        if ($id === null) {
            Resposta::enviar([
                'erro' => 'Informe o ID.'
            ], 400);
        }

        if (!$model->buscar($id)) {
            Resposta::enviar([
                'erro' => 'Registro não encontrado.'
            ], 404);
        }

        if ($entidade === 'projetos'
            && $projeto->possuiTarefas($id)) {
            Resposta::enviar([
                'erro' => 'Projeto possui tarefas vinculadas.'
            ], 409);
        }

        $model->excluir($id);

        Resposta::enviar([
            'mensagem' => 'Registro excluído com sucesso.'
        ], 200);
    }

    header('Allow: GET, POST, PUT, DELETE');

    Resposta::enviar([
        'erro' => 'Método não permitido.'
    ], 405);

} catch (PDOException $e) {

    $codigo = $e->errorInfo[1] ?? null;

    if ($codigo == 1451) {
        Resposta::enviar([
            'erro' => 'Existem registros vinculados.'
        ], 409);
    }

    if ($codigo == 1452) {
        Resposta::enviar([
            'erro' => 'Projeto informado não existe.'
        ], 400);
    }

    error_log($e->getMessage());

    Resposta::enviar([
        'erro' => 'Erro interno no banco de dados.'
    ], 500);

} catch (Throwable $e) {

    error_log($e->getMessage());

    Resposta::enviar([
        'erro' => 'Erro interno da aplicação.'
    ], 500);
}