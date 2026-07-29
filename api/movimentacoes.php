<?php

 header("Content-Type: application/json");

 include "../config/conexao.php";

 $pagina = isset($_GET["pagina"]) ? intval($_GET["pagina"]) : 1;
 if ($pagina < 1) $pagina = 1;

 $limite = 10;
 $offset = ($pagina - 1) * $limite;

 $tipo = $conn->real_escape_string($_GET["tipo"] ?? "");

 $sql = "SELECT
            m.*,
            p.nome AS produto_nome,
            u.nome AS usuario_nome
        FROM movimentacoes m
        LEFT JOIN produtos p ON p.id = m.produto_id
        LEFT JOIN usuarios u ON u.id = m.usuario_id";

 if (!empty($tipo)) {
    $sql .= " WHERE m.tipo = '$tipo'";
}


 $total = $conn->query($sql)->num_rows;

 $sql .= " ORDER BY m.data_hora DESC";
 $sql .= " LIMIT $limite OFFSET $offset";

 $result = $conn->query($sql);

 echo json_encode([
    "pagina" => $pagina,
    "porPagina" => $limite,
    "total" => $total,
    "movimentacoes" => $result->fetch_all(MYSQLI_ASSOC)
]);

 $conn->close();

?>