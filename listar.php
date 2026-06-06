<?php

include 'ecs.php'; //conexion//
$id = 1;
$STMT = $PDO->prepare("select * from clientes where id = ?");   //preparar consulta//

$STMT->execute([$id]);
$cliente = $STMT->fetchAll();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMULARIO</title>
</head>

<body>

    <table border="1">

        <thead>
            <tr>
                
                <th>id</th>
                <th>nombre</th>
                <th>email</th>
                <th>telefono</th>
                <th>acciones</th>
                
            </tr>
        </thead>

        <tbody>

            <?php

            foreach ($cliente as $c) {
                echo
                '<tr>
                <td>' . $c->id . '</td>
                <td>' . $c->nombre . '</td>
                <td>' . $c->email . '</td>
                <td>' . $c->telefono . '</td>
                <td>
                <a href="eliminar.php?id='.$c->id.'">Eliminar</a>
                </td>
                </tr>';
            }

            ?>

        </tbody>

    </table>

</body>

</html>

