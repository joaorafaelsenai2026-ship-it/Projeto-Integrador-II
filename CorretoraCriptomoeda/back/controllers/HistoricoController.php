
<?php

require_once __DIR__ . "/../models/HistoricoModel.php";

function createHistorico($con) {
    $dados = json_decode(file_get_contents("php://input"), true);

    if (
        !$dados ||
        empty($dados["id_cripto"]) ||
        !isset($dados["valor_atual"]) ||
        $dados["valor_atual"] <= 0
    ) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe a criptomoeda e um valor valido"]);
        return;
    }

    try {
        inserirHistorico($con, $dados);
        echo json_encode(["mensagem" => "Historico cadastrado com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel cadastrar o historico"]);
    }
}

function readHistorico($con) {
    echo json_encode(listarHistorico($con));
}

function deleteHistorico($con) {
    $id = $_GET["id_preco"] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o id_preco"]);
        return;
    }

    try {
        excluirHistorico($con, $id);
        echo json_encode(["mensagem" => "Historico excluido com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel excluir o historico"]);
    }
}
