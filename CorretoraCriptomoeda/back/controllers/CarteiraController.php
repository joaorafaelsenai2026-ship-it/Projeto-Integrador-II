
<?php

require_once __DIR__ . "/../models/CarteiraModel.php";

function createCarteira($con) {
    $dados = json_decode(file_get_contents("php://input"), true);

    if (!$dados || empty($dados["id_usuario"]) || empty($dados["id_cripto"])) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o usuario e a criptomoeda"]);
        return;
    }

    try {
        inserirCarteira($con, $dados);
        echo json_encode(["mensagem" => "Carteira cadastrada com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel cadastrar a carteira"]);
    }
}

function readCarteira($con) {
    echo json_encode(listarCarteiras($con));
}

function updateCarteira($con) {
    $dados = json_decode(file_get_contents("php://input"), true);

    if (!$dados || empty($dados["id_carteira"])) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o id_carteira"]);
        return;
    }

    try {
        atualizarCarteira($con, $dados);
        echo json_encode(["mensagem" => "Carteira atualizada com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel atualizar a carteira"]);
    }
}

function deleteCarteira($con) {
    $id = $_GET["id_carteira"] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o id_carteira"]);
        return;
    }

    try {
        excluirCarteira($con, $id);
        echo json_encode(["mensagem" => "Carteira excluida com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel excluir a carteira"]);
    }
}
