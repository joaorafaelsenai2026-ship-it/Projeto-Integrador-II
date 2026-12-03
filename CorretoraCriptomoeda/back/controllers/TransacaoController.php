
<?php

require_once __DIR__ . "/../models/TransacaoModel.php";

function createTransacao($con) {
    $dados = json_decode(file_get_contents("php://input"), true);

    if (
        !$dados ||
        empty($dados["id_usuario"]) ||
        empty($dados["id_cripto"]) ||
        empty($dados["tipo"]) ||
        empty($dados["quantidade"]) ||
        empty($dados["valor_unitario"])
    ) {
        http_response_code(400);
        echo json_encode(["erro" => "Preencha todos os campos"]);
        return;
    }

    if (!in_array($dados["tipo"], ["COMPRA", "VENDA"])) {
        http_response_code(400);
        echo json_encode(["erro" => "Tipo deve ser COMPRA ou VENDA"]);
        return;
    }

    try {
        inserirTransacao($con, $dados);
        echo json_encode(["mensagem" => "Transacao cadastrada com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel cadastrar a transacao"]);
    }
}

function readTransacao($con) {
    echo json_encode(listarTransacoes($con));
}

function deleteTransacao($con) {
    $id = $_GET["id_transacao"] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(["erro" => "Informe o id_transacao"]);
        return;
    }

    try {
        excluirTransacao($con, $id);
        echo json_encode(["mensagem" => "Transacao excluida com sucesso!"]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(["erro" => "Nao foi possivel excluir a transacao"]);
    }
}
