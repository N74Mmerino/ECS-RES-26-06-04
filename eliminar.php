<?php

include 'ecs.php';

$id_eliminar=$_GET['id'];
$STMT=$PDO->prepare("delete from clientes where id= :id");
$STMT->execute(['id'=>$id_eliminar]);
echo'eliminado correctamente';
echo'<a href="listar.php">Volver</a>';
