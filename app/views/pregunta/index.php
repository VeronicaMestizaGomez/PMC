<?php
/** @var array $preguntas */

require __DIR__."/../layouts/header.php";

?>



<div class="container mt-5">



<div class="card shadow">


<div class="card-body">



<h2>

Captura de información

</h2>



<h4 class="text-primary">

<?= $_SESSION["tipo_informe"] ?>

</h4>





<form method="POST"

action="?url=pregunta/guardar">





<input type="hidden"

name="informe_id"

value="<?= $_GET['id'] ?? 0 ?>">





<?php foreach($preguntas as $p): ?>



<div class="mb-4">



<label class="form-label">


<strong>

<?= $p["orden"] ?>.

</strong>


<?= $p["pregunta"] ?>


</label>




<textarea

name="respuesta[<?= $p["id"] ?>]"

class="form-control"

rows="5"

required></textarea>




</div>




<?php endforeach; ?>





<button

class="btn btn-success">


Enviar informe para revisión


</button>




</form>



</div>


</div>


</div>



<?php require __DIR__."/../layouts/footer.php"; ?>