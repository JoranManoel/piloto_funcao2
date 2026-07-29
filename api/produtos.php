<?php

 header("Content-Type: application/json");

 include "../config/conexao.php";

 $pagina = isset($_GET["pagina"]) ? intval($_GET["pagina"]) : 1;
 if ($pagina < 1) $pagina = 1;

 $limite = 10;

 $offset = ($pagina - 1) * $limite;

 $filtro = $conn->real_escape_string($_GET["nome"] ?? "");

 $sql = "SELECT * FROM produtos";

 if (!empty($filtro)) {
    $sql .= " WHERE nome LIKE '%$filtro%'";
}

 $total = $conn->query($sql)->num_rows;

 $sql .= " LIMIT $limite OFFSET $offset";

 $result = $conn->query($sql);

 echo json_encode([
    "pagina" => $pagina,
    "porPagina" => $limite,
    "total" => $total,
    "produtos" => $result->fetch_all(MYSQLI_ASSOC)
]);

$conn->close();

?>