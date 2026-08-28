<?php

/** @var array $informes */

require __DIR__ . "/../layouts/header.php";

?>


<div class="container-fluid mt-5">


<div class="card shadow">


<div class="card-body">


<h2 class="mb-4">

Panel de Revisión

</h2>


<p>

Informes pendientes de validar.

</p>



<table class="table table-hover">


<thead>


<tr>

<th>

CCT

</th>


<th>

Plantel

</th>


<th>

Entidad

</th>


<th>

Tipo

</th>


<th>

Estado

</th>


<th>

Acción

</th>


</tr>


</thead>



<tbody>



<?php foreach($informes as $i): ?>


<tr>


<td>

<?= $i["cct"] ?>

</td>


<td>

<?= $i["nombre"] ?>

</td>


<td>

<?= $i["entidad"] ?>

</td>


<td>

<?= $i["tipo"] ?>

</td>


<td>


<span class="badge bg-warning">


<?= $i["estado"] ?>


</span>


</td>



<td>


<a

href="?url=revision/revisar&id=<?= $i["id"] ?>"

class="btn btn-primary btn-sm">


Revisar


</a>


</td>



</tr>


<?php endforeach; ?>



</tbody>


</table>


</div>


</div>


</div>



<?php require __DIR__ . "/../layouts/footer.php"; ?>