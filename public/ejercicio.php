<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de ejercicios</title>
</head>

<body>
    <?php
    require __DIR__ . "/../src/db.php";

    $grupos = $pdo->query('SELECT grupo_muscular_id, nombre FROM grupo_muscular ORDER BY nombre')->fetchAll();

    $grupoId = $_GET['grupo'] ?? '';

    if ($grupoId === '') {
        $stmt = $pdo->query('
        select e.nombre, 
        e.tipo, 
        gm.nombre as "grupo_muscular" from ejercicio e
        join grupo_muscular gm on gm.grupo_muscular_id = e.grupo_muscular_id
        order by gm.nombre, e.tipo
        ');

    } else {
        $stmt = $pdo->prepare('
        select e.nombre, 
        e.tipo, 
        gm.nombre as grupo_muscular from ejercicio e
        join grupo_muscular gm on gm.grupo_muscular_id = e.grupo_muscular_id
        where gm.grupo_muscular_id = :id
        order by gm.nombre, e.tipo');
        $stmt->execute(['id' => $grupoId]);
    }

    $ejercicios = $stmt->fetchAll();
    ?>

    <form method="get">
        <label for="grupo">Elige el grupo muscular</label>
        <br>
        <select name="grupo" id="grupo">
            <option value="">Todos</option>
            <?php
            foreach ($grupos as $grupo) {
                if ($grupo['grupo_muscular_id'] == $grupoId) {
                    echo "<option value='$grupo[grupo_muscular_id]' selected>" . htmlspecialchars($grupo['nombre']) . "</option>";
                } else {
                    echo "<option value='$grupo[grupo_muscular_id]'>" . htmlspecialchars($grupo['nombre']) . "</option>";
                }
            }
            ?>
        </select>
        <input type="submit">
    </form>
    <table>
        <thead>
            <th>Nombre</th>
            <th>Tipo</th>
        </thead>
        <tbody>
            <?php foreach ($ejercicios as $ejercicio) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($ejercicio['nombre']) . "</td>";
                echo "<td>" . htmlspecialchars($ejercicio['tipo']) . "</td>";
                echo "</tr>";
            }
            ?>

        </tbody>
    </table>

</body>

</html>