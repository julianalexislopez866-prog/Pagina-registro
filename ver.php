<?php
include("conexion.php");

$result = $conn->query("SELECT * FROM membresias");

echo "<h2>Lista de registros</h2>";
echo "<table border='1' cellpadding='10'>
<tr><th>ID</th><th>Nombre</th><th>Edad</th><th>Plan</th><th>Horario</th><th>Teléfono</th></tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>".$row["id"]."</td>
    <td>".$row["nombre"]."</td>
    <td>".$row["edad"]."</td>
    <td>".$row["plan"]."</td>
    <td>".$row["horario"]."</td>
    <td>".$row["telefono"]."</td>
    </tr>";
}
echo "</table>";
$conn->close();
?>
