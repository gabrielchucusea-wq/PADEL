<?php
require_once __DIR__ . '/functions.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();
$pedido_id = intval($_GET['id'] ?? 0);
if (!$pedido_id) { echo 'Pedido inválido'; exit; }
$stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?');
$stmt->execute([$pedido_id, $user['id']]);
$pedido = $stmt->fetch();
if (!$pedido) { echo 'Pedido no encontrado o no autorizado'; exit; }
$stmt = $pdo->prepare('SELECT d.cantidad, d.precio_unitario, pr.nombre FROM pedido_detalle d JOIN productos pr ON pr.id = d.producto_id WHERE d.pedido_id = ?');
$stmt->execute([$pedido_id]);
$items = $stmt->fetchAll();
$lines = array();
$lines[] = 'Comprobante de pago - TuTienda';
$lines[] = 'Pedido ID: ' . $pedido_id;
$lines[] = 'Usuario: ' . $user['nombre'] . ' (' . $user['email'] . ')';
$lines[] = 'Fecha: ' . $pedido['fecha_pedido'];
$lines[] = '----------------------------------------';
$total = 0.0;
foreach ($items as $it) {
    $subtotal = $it['cantidad'] * $it['precio_unitario'];
    $lines[] = $it['nombre'] . ' x ' . $it['cantidad'] . ' = $' . number_format($subtotal,2);
    $total += $subtotal;
}
$lines[] = '----------------------------------------';
$lines[] = 'Total: $' . number_format($total,2);
$text = implode("\n", $lines);
// Minimal PDF (plain text) - works as simple receipt
$stream = "BT /F1 12 Tf 50 800 Td (" . str_replace('\n', ') Tj T* (', addslashes($text)) . ") Tj ET";
$obj1 = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
$obj2 = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
$obj3 = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n";
$obj4 = "4 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream\nendobj\n";
$obj5 = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
$pdf = "%PDF-1.1\n" . $obj1 . $obj2 . $obj3 . $obj4 . $obj5;
$offsets = array();
$pos = strlen("%PDF-1.1\n");
foreach (array($obj1,$obj2,$obj3,$obj4,$obj5) as $o) {
    $offsets[] = $pos;
    $pos += strlen($o);
}
$xref = "xref\n0 6\n0000000000 65535 f \n";
foreach ($offsets as $of) { $xref .= str_pad($of,10,'0',STR_PAD_LEFT) . " 00000 n \n"; }
$trailer = "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n" . strlen($pdf) . "\n%%EOF";
$out = $pdf . $xref . $trailer;
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="comprobante_pedido_'. $pedido_id .'.pdf"');
echo $out;
?>