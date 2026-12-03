
<?php

function inserirUsuario($con, $dados) {
    $sql = "INSERT INTO usuarios
    (nome, email, telefone, cpf_cnpj, cep, estado, cidade, rua, bairro, numero)
    VALUES
    (:nome, :email, :telefone, :cpf_cnpj, :cep, :estado, :cidade, :rua, :bairro, :numero)";

    $stmt = $con->prepare($sql);
    return $stmt->execute([
        ":nome" => $dados["nome"],
        ":email" => $dados["email"],
        ":telefone" => $dados["telefone"],
        ":cpf_cnpj" => $dados["cpf_cnpj"],
        ":cep" => $dados["cep"],
        ":estado" => $dados["estado"],
        ":cidade" => $dados["cidade"],
        ":rua" => $dados["rua"],
        ":bairro" => $dados["bairro"],
        ":numero" => $dados["numero"]
    ]);
}

function listarUsuarios($con) {
    $sql = "SELECT * FROM usuarios ORDER BY id_usuario";
    $stmt = $con->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function atualizarUsuario($con, $dados) {
    $sql = "UPDATE usuarios SET
        nome = :nome,
        email = :email,
        telefone = :telefone,
        cpf_cnpj = :cpf_cnpj,
        cep = :cep,
        estado = :estado,
        cidade = :cidade,
        rua = :rua,
        bairro = :bairro,
        numero = :numero
        WHERE id_usuario = :id_usuario";

    $stmt = $con->prepare($sql);
    return $stmt->execute([
        ":nome" => $dados["nome"],
        ":email" => $dados["email"],
        ":telefone" => $dados["telefone"],
        ":cpf_cnpj" => $dados["cpf_cnpj"],
        ":cep" => $dados["cep"],
        ":estado" => $dados["estado"],
        ":cidade" => $dados["cidade"],
        ":rua" => $dados["rua"],
        ":bairro" => $dados["bairro"],
        ":numero" => $dados["numero"],
        ":id_usuario" => $dados["id_usuario"]
    ]);
}

function excluirUsuario($con, $id) {
    $sql = "DELETE FROM usuarios WHERE id_usuario = :id";
    $stmt = $con->prepare($sql);
    return $stmt->execute([":id" => $id]);
}
