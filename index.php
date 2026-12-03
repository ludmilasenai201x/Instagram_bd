
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "config.php";

$dados = json_decode(file_get_contents("php://input"), true);

if (!is_array($dados)) {
    $dados = $_POST;
}

$rota = $_GET["rota"] ?? "";
$metodo = $_SERVER["REQUEST_METHOD"];

// =====================================
// CRUD USUARIOS
// =====================================

// CREATE USUARIO
function createUsuario($con, $dados) {

    $sql = "INSERT INTO usuarios
            (nome, username, email, senha)
            VALUES (:nome, :username, :email, :senha)";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":nome" => $dados["nome"],
        ":username" => $dados["username"],
        ":email" => $dados["email"],
        ":senha" => password_hash($dados["senha"], PASSWORD_DEFAULT)
    ]);

    echo json_encode([
        "mensagem" => "Usuário cadastrado!",
        "id" => $con->lastInsertId()
    ]);
}

// READ USUARIO
function readUsuario($con) {

    if (isset($_GET["id_usuario"])) {

        $sql = "SELECT id_usuario, nome, username, email, data_cadastro
                FROM usuarios WHERE id_usuario = ?";

        $stmt = $con->prepare($sql);
        $stmt->execute([$_GET["id_usuario"]]);

        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));

    } else {

        $sql = "SELECT id_usuario, nome, username, email, data_cadastro
                FROM usuarios";

        $stmt = $con->query($sql);

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}

// UPDATE USUARIO
function updateUsuario($con, $dados) {

    $sql = "UPDATE usuarios
            SET nome = :nome,
                username = :username,
                email = :email,
                senha = :senha
            WHERE id_usuario = :id_usuario";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":nome" => $dados["nome"],
        ":username" => $dados["username"],
        ":email" => $dados["email"],
        ":senha" => password_hash($dados["senha"], PASSWORD_DEFAULT),
        ":id_usuario" => $dados["id_usuario"]
    ]);

    echo json_encode([
        "mensagem" => "Usuário atualizado!"
    ]);
}

// DELETE USUARIO
function deleteUsuario($con, $dados) {

    $sql = "DELETE FROM usuarios
            WHERE id_usuario = :id_usuario";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":id_usuario" => $dados["id_usuario"]
    ]);

    echo json_encode([
        "mensagem" => "Usuário excluído!"
    ]);
}


// =====================================
// CRUD PUBLICACOES
// =====================================

// CREATE PUBLICACAO
function createPublicacao($con, $dados) {

    $sql = "INSERT INTO publicacoes
            (id_usuario, legenda, imagem_url)
            VALUES (:id_usuario, :legenda, :imagem_url)";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":id_usuario" => $dados["id_usuario"],
        ":legenda" => $dados["legenda"] ?? null,
        ":imagem_url" => $dados["imagem_url"] ?? null
    ]);

    echo json_encode([
        "mensagem" => "Publicação cadastrada!",
        "id" => $con->lastInsertId()
    ]);
}

// READ PUBLICACAO
function readPublicacao($con) {

    if (isset($_GET["id_publicacao"])) {

        $sql = "SELECT * FROM publicacoes
                WHERE id_publicacao = ?";

        $stmt = $con->prepare($sql);
        $stmt->execute([$_GET["id_publicacao"]]);

        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));

    } else {

        $sql = "SELECT * FROM publicacoes";

        $stmt = $con->query($sql);

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}

// UPDATE PUBLICACAO
function updatePublicacao($con, $dados) {

    $sql = "UPDATE publicacoes
            SET id_usuario = :id_usuario,
                legenda = :legenda,
                imagem_url = :imagem_url
            WHERE id_publicacao = :id_publicacao";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":id_usuario" => $dados["id_usuario"],
        ":legenda" => $dados["legenda"] ?? null,
        ":imagem_url" => $dados["imagem_url"] ?? null,
        ":id_publicacao" => $dados["id_publicacao"]
    ]);

    echo json_encode([
        "mensagem" => "Publicação atualizada!"
    ]);
}

// DELETE PUBLICACAO
function deletePublicacao($con, $dados) {

    $sql = "DELETE FROM publicacoes
            WHERE id_publicacao = :id_publicacao";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":id_publicacao" => $dados["id_publicacao"]
    ]);

    echo json_encode([
        "mensagem" => "Publicação excluída!"
    ]);
}


// =====================================
// CRUD CURTIDAS
// =====================================

// CREATE CURTIDA
function createCurtida($con, $dados) {

    $sql = "INSERT INTO curtidas
            (id_usuario, id_publicacao)
            VALUES (:id_usuario, :id_publicacao)";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":id_usuario" => $dados["id_usuario"],
        ":id_publicacao" => $dados["id_publicacao"]
    ]);

    echo json_encode([
        "mensagem" => "Curtida cadastrada!",
        "id" => $con->lastInsertId()
    ]);
}

// READ CURTIDA
function readCurtida($con) {

    if (isset($_GET["id_curtida"])) {

        $sql = "SELECT * FROM curtidas
                WHERE id_curtida = ?";

        $stmt = $con->prepare($sql);
        $stmt->execute([$_GET["id_curtida"]]);

        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));

    } else {

        $sql = "SELECT * FROM curtidas";

        $stmt = $con->query($sql);

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}

// UPDATE CURTIDA
function updateCurtida($con, $dados) {

    $sql = "UPDATE curtidas
            SET id_usuario = :id_usuario,
                id_publicacao = :id_publicacao
            WHERE id_curtida = :id_curtida";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":id_usuario" => $dados["id_usuario"],
        ":id_publicacao" => $dados["id_publicacao"],
        ":id_curtida" => $dados["id_curtida"]
    ]);

    echo json_encode([
        "mensagem" => "Curtida atualizada!"
    ]);
}

// DELETE CURTIDA
function deleteCurtida($con, $dados) {

    $sql = "DELETE FROM curtidas
            WHERE id_curtida = :id_curtida";

    $stmt = $con->prepare($sql);

    $stmt->execute([
        ":id_curtida" => $dados["id_curtida"]
    ]);

    echo json_encode([
        "mensagem" => "Curtida excluída!"
    ]);
}


// =====================================
// ROTAS
// =====================================

try {

    // ROTAS USUARIOS
    if ($rota === "usuarios") {

        switch ($metodo) {

            case "POST":
                createUsuario($con, $dados);
                break;

            case "GET":
                readUsuario($con);
                break;

            case "PUT":
                updateUsuario($con, $dados);
                break;

            case "DELETE":
                deleteUsuario($con, $dados);
                break;

            default:
                http_response_code(405);
                echo json_encode(["erro" => "Método não permitido"]);
                break;
        }

    }

    // ROTAS PUBLICACOES
    elseif ($rota === "publicacoes") {

        switch ($metodo) {

            case "POST":
                createPublicacao($con, $dados);
                break;

            case "GET":
                readPublicacao($con);
                break;

            case "PUT":
                updatePublicacao($con, $dados);
                break;

            case "DELETE":
                deletePublicacao($con, $dados);
                break;

            default:
                http_response_code(405);
                echo json_encode(["erro" => "Método não permitido"]);
                break;
        }

    }

    // ROTAS CURTIDAS
    elseif ($rota === "curtidas") {

        switch ($metodo) {

            case "POST":
                createCurtida($con, $dados);
                break;

            case "GET":
                readCurtida($con);
                break;

            case "PUT":
                updateCurtida($con, $dados);
                break;

            case "DELETE":
                deleteCurtida($con, $dados);
                break;

            default:
                http_response_code(405);
                echo json_encode(["erro" => "Método não permitido"]);
                break;
        }

    }

    else {

        http_response_code(404);

        echo json_encode([
            "erro" => "Rota não encontrada"
        ]);
    }

} catch (PDOException $e) {

    http_response_code(400);

    echo json_encode([
        "erro" => "Erro no banco de dados: " . $e->getMessage()
    ]);

}

?>
