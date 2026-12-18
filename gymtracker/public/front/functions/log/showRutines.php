<?php
function getRutine()
{
    require __DIR__ . "/../../../../src/db.php";

    $stmt = $pdo->prepare('
            select 
        r.rutina_id,
        r.nombre,
        r.fecha_creacion
        from rutina r
        where usuario_id = :usuario_id
        order by r.nombre;'
        );

    $stmt->execute(['usuario_id' => 1]);

    $result = [];

    $rutines = $stmt->fetchAll();
    foreach ($rutines as $rutine) {
        $result[] =
            [
                "id" => $rutine['rutina_id'],
                "nombre" => $rutine['nombre']
            ];
    }

    return $result;

}