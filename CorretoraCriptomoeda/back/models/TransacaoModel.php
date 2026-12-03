
<?php

function inserirTransacao($con, $dados) {
    $sql = "INSERT INTO transacoes
    (id_usuario, id_cripto, tipo, quantidade, valor_unitario, valor_total)
    VALUES
    (:id_usuario, :id_cripto, :tipo, :quantidade, :valor_unitario, :valor_total)";

    $stmt = $con->prepare($sql);

    return $stmt->execute([
        ":id_usuario" => $dados["id_usuario"],
        ":id_cripto" => $dados["id_cripto"],
        ":tipo" => $dados["tipo"],
        ":quantidade" => $dados["quantidade"],
        ":valor_unitario" => $dados["valor_unitario"],
        ":valor_total" => $dados["quantidade"] * $dados["valor_unitario"]
    ]);
}

function listarTransacoes($con) {
    $sql = "SELECT
                transacoes.*,
                usuarios.nome AS nome_usuario,
                criptomoedas.nome AS nome_criptomoeda
            FROM transacoes
            INNER JOIN usuarios
                ON transacoes.id_usuario = usuarios.id_usuario
            INNER JOIN criptomoedas
                ON transacoes.id_cripto = criptomoedas.id_cripto
            ORDER BY transacoes.id_transacao DESC";

    $stmt = $con->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function excluirTransacao($con, $id) {
    $sql = "DELETE FROM transacoes
            WHERE id_transacao = :id";

    $stmt = $con->prepare($sql);
    return $stmt->execute([":id" => $id]);
}
