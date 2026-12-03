
<?php

function inserirCriptomoeda($con, $dados) {
    $sql = "INSERT INTO criptomoedas
    (nome, descricao, data_criacao, data_lancamento, site, valor_max_historico, valor_min_historico)
    VALUES
    (:nome, :descricao, :data_criacao, :data_lancamento, :site, :valor_max_historico, :valor_min_historico)";

    $stmt = $con->prepare($sql);

    return $stmt->execute([
        ":nome" => $dados["nome"],
        ":descricao" => $dados["descricao"] ?? null,
        ":data_criacao" => $dados["data_criacao"] ?? null,
        ":data_lancamento" => $dados["data_lancamento"] ?? null,
        ":site" => $dados["site"] ?? null,
        ":valor_max_historico" => $dados["valor_max_historico"] ?? null,
        ":valor_min_historico" => $dados["valor_min_historico"] ?? null
    ]);
}

function listarCriptomoedas($con) {
    $sql = "SELECT * FROM criptomoedas ORDER BY id_cripto";
    $stmt = $con->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function atualizarCriptomoeda($con, $dados) {
    $sql = "UPDATE criptomoedas SET
        nome = :nome,
        descricao = :descricao,
        data_criacao = :data_criacao,
        data_lancamento = :data_lancamento,
        site = :site,
        valor_max_historico = :valor_max_historico,
        valor_min_historico = :valor_min_historico
        WHERE id_cripto = :id_cripto";

    $stmt = $con->prepare($sql);

    return $stmt->execute([
        ":nome" => $dados["nome"],
        ":descricao" => $dados["descricao"] ?? null,
        ":data_criacao" => $dados["data_criacao"] ?? null,
        ":data_lancamento" => $dados["data_lancamento"] ?? null,
        ":site" => $dados["site"] ?? null,
        ":valor_max_historico" => $dados["valor_max_historico"] ?? null,
        ":valor_min_historico" => $dados["valor_min_historico"] ?? null,
        ":id_cripto" => $dados["id_cripto"]
    ]);
}

function excluirCriptomoeda($con, $id) {
    $sql = "DELETE FROM criptomoedas WHERE id_cripto = :id";
    $stmt = $con->prepare($sql);
    return $stmt->execute([":id" => $id]);
}
