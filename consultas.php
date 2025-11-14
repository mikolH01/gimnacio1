<?php
include("conexion.php");

$opcion = $_GET['opcion'];

if ($opcion == "todos") {
    $sql = "SELECT * FROM entrenamientos";
} elseif ($opcion == "fuerza") {
    $sql = "SELECT * FROM entrenamientos WHERE rutina='fuerza'";
} elseif ($opcion == "cardio") {
    $sql = "SELECT * FROM entrenamientos WHERE rutina='cardio'";
} elseif ($opcion == "calorias") {
    $sql = "SELECT * FROM entrenamientos ORDER BY calorias DESC LIMIT 5";
} else {
    $sql = "SELECT * FROM entrenamientos";
}

$result = $conn->query($sql);

echo "<h2>Resultados de la consulta</h2>";
echo "<table border='1'>
<tr>
<th>ID</th><th>Nombre</th><th>Edad</th><th>Rutina</th>
<th>Duración (min)</th><th>Calorías</th><th>Fecha</th><th>Instructor</th>
</tr>";


while($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>".$row['id_entreno']."</td>
    <td>".$row['nombre']."</td>
    <td>".$row['edad']."</td>
    <td>".$row['rutina']."</td>
    <td>".$row['duracion_min']."</td>
    <td>".$row['calorias']."</td>
    <td>".$row['fecha']."</td>
    <td>".$row['instructor']."</td>
    </tr>";
}
echo "</table>";

$conn->close();
?>