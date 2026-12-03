
<?php

require_once __DIR__ . "/../models/UsuarioModel.php";

function createUsuario($con) {
    $dados = json_decode(file_get_contents("php://input"), true);

    if (!$dados) {
        http_response_code(400);
        echo json_encode(["erro" => "Dados invalidos"]);
        return;
    }

    try {
        inserirUsuario($con, $dados);
        echo json_encode(["mensagem" => "Usuario cadastrado com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel cadastrar o usuario"]);
    }
}

function readUsuario($con) {
    echo json_encode(listarUsuarios($con));
}

function updateUsuario($con) {
    $dados = json_decode(file_get_contents("php://input"), true);

    if (!$dados || empty($dados["id_usuario"])) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o id_usuario e os dados"]);
        return;
    }

    try {
        atualizarUsuario($con, $dados);
        echo json_encode(["mensagem" => "Usuario atualizado com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel atualizar o usuario"]);
    }
}

function deleteUsuario($con) {
    $id = $_GET["id_usuario"] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o id_usuario"]);
        return;
    }

    try {
        excluirUsuario($con, $id);
        echo json_encode(["mensagem" => "Usuario excluido com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel excluir o usuario"]);
    }
}
