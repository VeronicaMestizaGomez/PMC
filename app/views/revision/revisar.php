<?php

/** @var array $datos */

require __DIR__ . "/../layouts/header.php";

?>


<div class="container mt-5">



<div class="card shadow">


<div class="card-body">


<h2>

Revisión de Informe

</h2>


<hr>



<h5>

Información del plantel

</h5>



<table class="table table-bordered">


<tr>

<th>

CCT

</th>


<td>

<?= $datos["cct"] ?>

</td>


</tr>



<tr>

<th>

Nombre

</th>


<td>

<?= $datos["nombre"] ?>

</td>


</tr>



<tr>

<th>

Entidad

</th>


<td>

<?= $datos["entidad"] ?>

</td>


</tr>



<tr>

<th>

Tipo de informe

</th>


<td>

<?= $datos["tipo"] ?>

</td>


</tr>


</table>





<h4 class="mt-5">

Respuestas de la escuela

</h4>



<?php foreach($datos["respuestas"] as $r): ?>



<div class="card mt-3">


<div class="card-body">


<h6>

<?= $r["pregunta"] ?>

</h6>


<p>

<?= nl2br($r["respuesta"]) ?>

</p>


</div>


</div>



<?php endforeach; ?>





<div class="mt-5">


<form

method="POST"

action="?url=revision/aprobar">


<input

type="hidden"

name="id"

value="<?= $datos["id"] ?>">



<button

class="btn btn-success">


Aceptar informe


</button>


</form>


</div>






<hr class="my-5">





<h4>

Enviar observaciones

</h4>



<form

method="POST"

action="?url=revision/observar">



<input

type="hidden"

name="informe_id"

value="<?= $datos["id"] ?>">





<textarea

class="form-control"

name="observacion"

rows="5"

placeholder="Escriba las observaciones para la escuela..."

required></textarea>



<br>



<button

class="btn btn-warning">


Enviar observaciones


</button>



</form>



</div>


</div>


</div>



<?php require __DIR__ . "/../layouts/footer.php"; ?>