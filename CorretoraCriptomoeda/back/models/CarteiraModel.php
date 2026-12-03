
<?php

function inserirCarteira($con, $dados) {
    $sql = "INSERT INTO carteiras
    (id_usuario, id_cripto, quantidade, valor_medio)
    VALUES
    (:id_usuario, :id_cripto, :quantidade, :valor_medio)";

    $stmt = $con->prepare($sql);

    return $stmt->execute([
        ":id_usuario" => $dados["id_usuario"],
        ":id_cripto" => $dados["id_cripto"],
        ":quantidade" => $dados["quantidade"] ?? 0,
        ":valor_medio" => $dados["valor_medio"] ?? 0
    ]);
}

function listarCarteiras($con) {
    $sql = "SELECT 
                carteiras.*,
                usuarios.nome AS nome_usuario,
                criptomoedas.nome AS nome_criptomoeda
            FROM carteiras
            INNER JOIN usuarios
                ON carteiras.id_usuario = usuarios.id_usuario
            INNER JOIN criptomoedas
                ON carteiras.id_cripto = criptomoedas.id_cripto
            ORDER BY carteiras.id_carteira";

    $stmt = $con->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function atualizarCarteira($con, $dados) {
    $sql = "UPDATE carteiras SET
                quantidade = :quantidade,
                valor_medio = :valor_medio
            WHERE id_carteira = :id_carteira";

    $stmt = $con->prepare($sql);

    return $stmt->execute([
        ":quantidade" => $dados["quantidade"],
        ":valor_medio" => $dados["valor_medio"],
        ":id_carteira" => $dados["id_carteira"]
    ]);
}

function excluirCarteira($con, $id) {
    $sql = "DELETE FROM carteiras
            WHERE id_carteira = :id";

    $stmt = $con->prepare($sql);
    return $stmt->execute([":id" => $id]);
}
