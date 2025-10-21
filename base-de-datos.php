<?php
$host = 'localhost';
$usuario = 'root';
$contrasena = '';
$basededatos = 'registro_dias';

$conn = new mysqli($host, $usuario, $contrasena, $basededatos);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Guardar nuevo
if (isset($_POST['guardar'])) {
    $dia = $_POST['dia'];
    $ahorro = $_POST['ahorro'];
    $fecha = $_POST['fecha'] ?? date('Y-m-d');

    $stmt = $conn->prepare("INSERT INTO registros (dia, ahorro, fecha) VALUES (?, ?, ?)");
    $stmt->bind_param("sds", $dia, $ahorro, $fecha);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

// Actualizar existente
if (isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $dia = $_POST['dia'];
    $ahorro = $_POST['ahorro'];
    $fecha = $_POST['fecha'];

    $stmt = $conn->prepare("UPDATE registros SET dia=?, ahorro=?, fecha=? WHERE id=?");
    $stmt->bind_param("sdsi", $dia, $ahorro, $fecha, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

// Obtener para editar
$registro_para_editar = null;
if (isset($_GET['editar'])) {
    $id_editar = intval($_GET['editar']);
    $resultado = $conn->query("SELECT * FROM registros WHERE id = $id_editar");
    $registro_para_editar = $resultado->fetch_assoc();
}

// Obtener todos
$registros = $conn->query("SELECT * FROM registros ORDER BY fecha DESC");

// Total acumulado
$resultado_total = $conn->query("SELECT SUM(ahorro) AS total FROM registros");
$fila_total = $resultado_total->fetch_assoc();
$ahorro_total = $fila_total['total'] ?? 0;
?>
