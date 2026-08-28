<?php

/** @var array $resultado */

require __DIR__ . "/../layouts/header.php";

?>


<div class="container mt-5">


<div class="card shadow">


<div class="card-body">


<h2>

Historial de informes

</h2>




<form

method="POST"

class="row g-3 mb-4">



<div class="col-md-8">


<input

type="text"

name="buscar"

class="form-control"

placeholder="Buscar por CCT o escuela">


</div>



<div class="col-md-4">


<button

class="btn btn-primary w-100">


Buscar


</button>


</div>



</form>





<table class="table table-bordered">


<thead>


<tr>


<th>

Escuela

</th>


<th>

CCT

</th>


<th>

Año

</th>


<th>

Tipo

</th>


<th>

Estado

</th>



</tr>


</thead>



<tbody>



<?php foreach($resultado as $r): ?>


<tr>


<td>

<?= $r["nombre"] ?>

</td>


<td>

<?= $r["cct"] ?>

</td>


<td>

<?= $r["anio"] ?>

</td>


<td>

<?= $r["tipo"] ?>

</td>


<td>

<?= $r["estado"] ?>

</td>


</tr>



<?php endforeach; ?>



</tbody>



</table>



</div>


</div>


</div>



<?php require __DIR__ . "/../layouts/footer.php"; ?>