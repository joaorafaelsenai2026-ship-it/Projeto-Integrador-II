
<?php

function inserirHistorico($con, $dados) {
    $sql = "INSERT INTO historico_precos
    (id_cripto, data_hora, valor_atual)
    VALUES
    (:id_cripto, :data_hora, :valor_atual)";

    $stmt = $con->prepare($sql);

    return $stmt->execute([
        ":id_cripto" => $dados["id_cripto"],
        ":data_hora" => $dados["data_hora"] ?? date("Y-m-d H:i:s"),
        ":valor_atual" => $dados["valor_atual"]
    ]);
}

function listarHistorico($con) {
    $sql = "SELECT
                historico_precos.*,
                criptomoedas.nome AS nome_criptomoeda
            FROM historico_precos
            INNER JOIN criptomoedas
                ON historico_precos.id_cripto = criptomoedas.id_cripto
            ORDER BY historico_precos.data_hora DESC";

    $stmt = $con->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function excluirHistorico($con, $id) {
    $sql = "DELETE FROM historico_precos
            WHERE id_preco = :id";

    $stmt = $con->prepare($sql);
    return $stmt->execute([":id" => $id]);
}
