<?php

function showRutine($rutinaId)
{
    require __DIR__ . "/../../../../src/db.php";

    $stmt = $pdo->prepare('
        select e.ejercicio_id,
               e.nombre,
               e.tipo,
               fp.orden,
               fp.n_series_objetivo,
               fp.repeticiones_objetivo,
               fp.descanso_seg
        from formada_por fp
        join ejercicio e on e.ejercicio_id = fp.ejercicio_id
        where fp.rutina_id = :rutina
        order by fp.orden
    ');

    $stmt->execute(['rutina' => $rutinaId]);



    return $stmt->fetchAll();
}

function showElementsOfRutine($rutineId)
{
    require __DIR__ . "/../../../../src/db.php";
}
