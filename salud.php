<?php
$xml = simplexml_load_file("xmlgeneral.xml");
$alumnos = $xml->xpath("//alumno"); // Para cargar catalogo de matriculas

if (isset($_GET["id"])) {
  # Recuperar datos del expediente si se esta editando
  $exp = $xml->xpath("/facultad/posgrado/maestria/expedientes_salud/expediente[matricula='".$_GET["id"]."']");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Expediente Medico y Salud</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="css/jquery-ui.min.css"/>
    <link rel="stylesheet" href="css/estilos.css"/>
    <script src="js/external/jquery/jquery.js"></script>
    <script src="js/jquery-ui.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</head>
<script type="text/javascript">
    function guardar() {
      $.ajax({
        url: "include/funciones.php",
        type: "post",
        data: $("#formulario").serialize(),
        success: function (response) {
          if ( response == "0" ) {
              $( "<div>Error en los datos o el alumno ya tiene un expediente registrado.</div>" ).dialog({
                title:"Error de Validacion",
                modal: true,
                buttons: { "Entendido": function() { $( this ).dialog( "close" ); } }
              });
          } else {
            $( "<div>Accion Completada con Exito.</div>" ).dialog({
              title:"Exito",
              modal: true,
              buttons: { "Entendido": function() { document.location='xmlgeneral.xml'; } }
            });
          }
        }
      });
    }
</script>
<body class="fondo_main">
    <form role="form" id="formulario" action="javascript:guardar();">
    <div class="container mt-5">
      <h2 align="center" class="titulo">Módulo de Salud Estudiantil</h2>
      <div class="card">
        <div class="card-body">
          <input type="hidden" name="tipo" value="4" />
          <input type="hidden" name="acc" id="acc" value="<?php echo (isset($_GET["id"])?"2":"1") ?>" />
          <input type="hidden" name="id" value="<?php echo (isset($_GET["id"])?$_GET["id"]:"") ?>" />

          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Matricula del Alumno:</label>
              <select class="custom-select" name="matricula" required <?php if(isset($_GET["id"])) echo "disabled"; ?>>
                <?php foreach($alumnos as $al) { 
                  $selected = (isset($_GET["id"]) && $_GET["id"] == $al->matricula) ? "selected" : "";
                  echo "<option value='".$al->matricula."' $selected>".$al->matricula." - ".$al->nombre."</option>";
                } ?>
              </select>
              <?php if(isset($_GET["id"])) echo "<input type='hidden' name='matricula' value='".$_GET["id"]."'>"; ?>
            </div>
            <div class="form-group col-md-6">
              <label>Tipo de Sangre:</label>
              <select class="custom-select" name="tipo_sangre" required>
                <option value="A+" <?php if(isset($exp) && $exp[0]->tipo_sangre=="A+") echo "selected"; ?>>A+</option>
                <option value="A-" <?php if(isset($exp) && $exp[0]->tipo_sangre=="A-") echo "selected"; ?>>A-</option>
                <option value="O+" <?php if(isset($exp) && $exp[0]->tipo_sangre=="O+") echo "selected"; ?>>O+</option>
                <option value="O-" <?php if(isset($exp) && $exp[0]->tipo_sangre=="O-") echo "selected"; ?>>O-</option>
              </select>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Numero de Seguridad Social (NSS):</label>
              <input type="number" name="nss" class="form-control" required value="<?php echo $exp[0]->nss ?? ''; ?>">
            </div>
            <div class="form-group col-md-6">
              <label>Institucion de Salud:</label>
              <input type="text" name="institucion" class="form-control" placeholder="Ej. IMSS, ISSSTE" required value="<?php echo $exp[0]->institucion ?? ''; ?>">
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Alergias:</label>
              <input type="text" name="alergias" class="form-control" value="<?php echo $exp[0]->alergias ?? 'Ninguna'; ?>">
            </div>
            <div class="form-group col-md-6">
              <label>Padecimientos Cronicos:</label>
              <input type="text" name="padecimientos" class="form-control" value="<?php echo $exp[0]->padecimientos ?? 'Ninguno'; ?>">
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Contacto de Emergencia:</label>
              <input type="text" name="contacto_emergencia" class="form-control" required value="<?php echo $exp[0]->contacto_emergencia ?? ''; ?>">
            </div>
            <div class="form-group col-md-4">
              <label>Parentesco:</label>
              <input type="text" name="parentesco" class="form-control" required value="<?php echo $exp[0]->parentesco ?? ''; ?>">
            </div>
            <div class="form-group col-md-4">
              <label>Telefono de Emergencia (10 digitos):</label>
              <input type="number" name="tel_emergencia" class="form-control" required value="<?php echo $exp[0]->tel_emergencia ?? ''; ?>">
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-12">
              <label>Fecha Ultimo Chequeo Medico:</label>
              <input type="date" name="fecha_chequeo" class="form-control" required value="<?php echo $exp[0]->fecha_chequeo ?? ''; ?>">
            </div>
          </div>

          <div align="center">
            <button type="submit" class="btn btn-primary btn-lg"><?php echo isset($_GET["id"]) ? "Actualizar Expediente" : "Guardar Expediente"; ?></button>
            <button type="button" class="btn btn-secondary btn-lg" onclick="document.location='xmlgeneral.xml'">Cancelar</button>
          </div>
        </div>
      </div>
    </div>
  </form>
</body>
</html>