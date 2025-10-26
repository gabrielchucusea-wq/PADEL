<?php
session_start();
require_once 'config.php';
include 'header.php';

// Verificar si es admin
if(!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 'admin'){
    echo "<p style='color:red;'>Acceso denegado.</p>";
    include 'footer.php';
    exit;
}

// Consulta de ordenes con usuario y total
$stmt = $pdo->query("
    SELECT o.id as orden_id, u.email, o.fecha, SUM(od.cantidad * od.precio) as total
    FROM ordenes o
    JOIN usuarios u ON o.usuario_id = u.id
    JOIN orden_detalle od ON od.orden_id = o.id
    GROUP BY o.id, u.email, o.fecha
    ORDER BY o.fecha DESC
");

$ordenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Reporte de Pagos</h2>";

if(empty($ordenes)){
    echo "<p>No hay pagos registrados.</p>";
} else {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>
            <th>ID Orden</th>
            <th>Usuario</th>
            <th>Monto Total</th>
            <th>Fecha</th>
            <th>Detalle Productos</th>
          </tr>";

    foreach($ordenes as $o){
        // Traer productos de la orden
        $stmt2 = $pdo->prepare("
            SELECT p.nombre, od.cantidad, od.precio 
            FROM orden_detalle od
            JOIN productos p ON od.producto_id = p.id
            WHERE od.orden_id = ?
        ");
        $stmt2->execute([$o['orden_id']]);
        $productos = $stmt2->fetchAll(PDO::FETCH_ASSOC);

        $detalle = "<ul>";
        foreach($productos as $p){
            $detalle .= "<li>".$p['nombre']." x ".$p['cantidad']." ($".$p['precio'].")</li>";
        }
        $detalle .= "</ul>";

        echo "<tr>";
        echo "<td>".$o['orden_id']."</td>";
        echo "<td>".$o['email']."</td>";
        echo "<td>$".number_format($o['total'],2)."</td>";
        echo "<td>".$o['fecha']."</td>";
        echo "<td>".$detalle."</td>";
        echo "</tr>";
    }

    echo "</table>";
}

include 'footer.php';
?>
