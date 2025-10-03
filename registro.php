<?php
include("conexion.php");

$nombre   = $_POST['nombre'];
$edad     = $_POST['edad'];
$plan     = $_POST['plan'];
$horario  = $_POST['horario'];
$telefono = $_POST['telefono'];

$sql = "INSERT INTO membresias (nombre, edad, plan, horario, telefono) 
        VALUES ('$nombre','$edad','$plan','$horario','$telefono')";

if ($conn->query($sql) === TRUE) {
    echo "Registro guardado correctamente ✅ <br>";
    echo "<a href='ver.php'>Ver registros</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>
