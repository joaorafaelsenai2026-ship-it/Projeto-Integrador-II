
<?php

require_once __DIR__ . "/controllers/UsuarioController.php";
require_once __DIR__ . "/controllers/CriptomoedaController.php";
require_once __DIR__ . "/controllers/CarteiraController.php";
require_once __DIR__ . "/controllers/TransacaoController.php";
require_once __DIR__ . "/controllers/HistoricoController.php";

$rota = $_GET["rota"] ?? "";
$metodo = $_SERVER["REQUEST_METHOD"];

switch ($rota) {

    case "teste":
        echo json_encode(["mensagem" => "Backend funcionando!"]);
        break;

    case "usuario":
        if ($metodo === "POST") {
            createUsuario($con);
        } elseif ($metodo === "GET") {
            readUsuario($con);
        } elseif ($metodo === "PUT") {
            updateUsuario($con);
        } elseif ($metodo === "DELETE") {
            deleteUsuario($con);
        } else {
            http_response_code(405);
            echo json_encode(["erro" => "Metodo nao permitido"]);
        }
        break;

    case "criptomoeda":
        if ($metodo === "POST") {
            createCriptomoeda($con);
        } elseif ($metodo === "GET") {
            readCriptomoeda($con);
        } elseif ($metodo === "PUT") {
            updateCriptomoeda($con);
        } elseif ($metodo === "DELETE") {
            deleteCriptomoeda($con);
        } else {
            http_response_code(405);
            echo json_encode(["erro" => "Metodo nao permitido"]);
        }
        break;

    case "carteira":
        if ($metodo === "POST") {
            createCarteira($con);
        } elseif ($metodo === "GET") {
            readCarteira($con);
        } elseif ($metodo === "PUT") {
            updateCarteira($con);
        } elseif ($metodo === "DELETE") {
            deleteCarteira($con);
        } else {
            http_response_code(405);
            echo json_encode(["erro" => "Metodo nao permitido"]);
        }
        break;

    case "transacao":
        if ($metodo === "POST") {
            createTransacao($con);
        } elseif ($metodo === "GET") {
            readTransacao($con);
        } elseif ($metodo === "DELETE") {
            deleteTransacao($con);
        } else {
            http_response_code(405);
            echo json_encode(["erro" => "Metodo nao permitido"]);
        }
        break;

    case "historico":
        if ($metodo === "POST") {
            createHistorico($con);
        } elseif ($metodo === "GET") {
            readHistorico($con);
        } elseif ($metodo === "DELETE") {
            deleteHistorico($con);
        } else {
            http_response_code(405);
            echo json_encode(["erro" => "Metodo nao permitido"]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(["erro" => "Rota nao encontrada"]);
}
