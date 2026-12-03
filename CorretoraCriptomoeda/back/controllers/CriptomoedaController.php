
<?php

require_once __DIR__ . "/../models/CriptomoedaModel.php";

function createCriptomoeda($con) {
    $dados = json_decode(file_get_contents("php://input"), true);

    if (!$dados || empty($dados["nome"])) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o nome da criptomoeda"]);
        return;
    }

    try {
        inserirCriptomoeda($con, $dados);
        echo json_encode(["mensagem" => "Criptomoeda cadastrada com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel cadastrar a criptomoeda"]);
    }
}

function readCriptomoeda($con) {
    echo json_encode(listarCriptomoedas($con));
}

function updateCriptomoeda($con) {
    $dados = json_decode(file_get_contents("php://input"), true);

    if (!$dados || empty($dados["id_cripto"]) || empty($dados["nome"])) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o id_cripto e o nome"]);
        return;
    }

    try {
        atualizarCriptomoeda($con, $dados);
        echo json_encode(["mensagem" => "Criptomoeda atualizada com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel atualizar a criptomoeda"]);
    }
}

function deleteCriptomoeda($con) {
    $id = $_GET["id_cripto"] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o id_cripto"]);
        return;
    }

    try {
        excluirCriptomoeda($con, $id);
        echo json_encode(["mensagem" => "Criptomoeda excluida com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel excluir a criptomoeda"]);
    }
}
