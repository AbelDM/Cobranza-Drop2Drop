    <!DOCTYPE html>
    <html lang="en">

    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Agregar cliente</title>

      <!-- CSS only -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
      <!-- JavaScript Bundle with Popper -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    </head>

    <body>



      <div class="card shadow mb-4">
        <div class="card-header py-3"><?php echo empty($customer->first_name) ? 'Nuevo Cliente' : 'Editar Cliente'; ?></div>
        <div class="card-body">
          <?php if (validation_errors()) { ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <?php echo validation_errors('<li>', '</li>'); ?>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          <?php } ?>

          <?php echo form_open(); ?>
          <!--
    <div class="form-row">
      <div class="form-group col-md-3">
        <label class="small mb-1" for="inputUsername">Ingresar dni</label>
        <input class="form-control" id="inputUsername" type="text" name="dni" value="<?php echo set_value('dni', $this->input->post('dni') ? $this->input->post('dni') : $customer->dni); ?>">
      </div> -->

          <div class="form-row">
            <div class="form-group col-md-4">
              <label class="small mb-1">INGRESAR DNI DE CLIENTE</label>
              <div class="input-group">
                <input type="number" id="dni" class="form-control">
                <button type="button" id="buscard" class="btn btn-primary">
                  <i class="fa fa-search"></i>
                </button>
              </div>
              <footer style="font-size: 11px"><b>Busqueda desde:</b>
                <font color="red"><i>RENIEC</i></font>
              </footer>
            </div>

            <div class="form-group col-md-4">
              <label class="small mb-1">Nombres</label>
              <input class="form-control" id="nombre" type="text" readonly>
            </div>

            <div class="form-group col-md-4">
              <label class="small mb-1">Apellidos</label>
              <input class="form-control" id="apellido" type="text" readonly>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label class="small mb-1">Subir Foto de cliente</label>

              <input data-parsley-type="alphanum" type="file" alt="document_name" id="document_name" name="document_name" required="" placeholder="" class="form-control">
              <footer style="font-size: 11px"><b>Tipo de archivo:</b>
                <font color="red"><i>.png .jpg .jpeg</i></font>
              </footer>
            </div>

            <div class="form-group col-md-4">
              <label class="small mb-1">SUBIR Foto de DNI: DELANTERO</label>
              <input data-parsley-type="alphanum" type="file" alt="document_name" id="document_name" name="document_name" required="" placeholder="" class="form-control">
              <footer style="font-size: 11px"><b>Tipo de archivo:</b>
                <font color="red"><i>.png .jpg .jpeg</i></font>
              </footer>
            </div>
            <div class="form-group col-md-4">
              <label class="small mb-1">SUBIR Foto de DNI: TRASERO</label>
              <input data-parsley-type="alphanum" type="file" alt="document_name" id="document_name" name="document_name" required="" placeholder="" class="form-control">
              <footer style="font-size: 11px"><b>Tipo de archivo:</b>
                <font color="red"><i>.png .jpg .jpeg</i></font>
              </footer>
            </div>
          </div>
          <!--
          <div class="form-row">
            <div class="form-group col-md-4">
              <label class="small mb-1" for="inputUsername">Ingresar direccion</label>
              <div class="input-group">
              <input class="form-control" id="inputUsername" type="text" name="address" value="<?php echo set_value('address', $this->input->post('address') ? $this->input->post('address') : $customer->address); ?>">

              <button type="button" id="buscard" class="btn btn-primary">
                <i class="fa fa-location-arrow"></i>
              </button>
            </div>
            <footer style="font-size: 11px"><b>Busqueda desde:</b>
              <font color="red"><i>RENIEC</i></font>
            </footer>
          </div>
          -->
          <div class="form-row">
            <div class="form-group col-md-4">
              <form action="procesar_ubicacion.php" method="POST">
                <label class="small mb-1" for="inputUsername">Direccion:</label><br>
                <!--<label for="latitude">Latitud:</label>-->
                <input class="small mb-1" type="text" id="latitude" name="latitude" readonly>
                <!--<label for="longitude">Longitud:</label>-->
                <input class="small mb-1" type="text" id="longitude" name="longitude" readonly><br> <!--cambiar hidden por text para visualizar-->

                <input type="button" value="Obtener Ubicación" onclick="obtenerUbicacion()">
                <!-- Botón para ver en Google Maps -->
                <button id="ver_mapa" style="display:none;" onclick="verEnMapas()">Ver en Google Maps</button>
                <input type="submit" value="Guardar Ubicación">
              </form>
            </div>


            <div class="form-group col-md-4">
              <label class="small mb-1" for="exampleFormControlTextarea1">Ingresar celular</label>
              <input class="form-control" id="inputUsername" type="text" name="mobile" value="<?php echo set_value('mobile', $this->input->post('mobile') ? $this->input->post('mobile') : $customer->mobile); ?>">
            </div>

            <div class="form-group col-md-4">
              <label class="small mb-1" for="exampleFormControlTextarea1">Ingresar Telefono</label>
              <input class="form-control" id="inputUsername" type="text" name="phone" value="<?php echo set_value('phone', $this->input->post('phone') ? $this->input->post('phone') : $customer->phone); ?>">
            </div>
          </div>
        
        <!--
            <div class="form-row">
              
            <div class="form-group col-md-4">
              <label class="small mb-1" for="exampleFormControlSelect2">Seleccionar Genero</label>
              <select class="form-control" id="exampleFormControlSelect2" name="gender">

                <?php if ($customer->gender == 'none') : ?>
                  <option value="" selected>Seleccionar genero</option>
                <?php endif ?>

                <option value="masculino" <?php if ($customer->gender == 'masculino') echo "selected" ?>>
                  masculino
                </option>
                <option value="femenino" <?php if ($customer->gender == 'femenino') echo "selected" ?>>
                  femenino
                </option>
              </select>
            </div>
                -->

        <!--
            <div class="form-group col-md-4">
              <label class="small mb-1" for="exampleFormControlSelect2">Seleccionar departamento</label>
              <select class="form-control" id="department_id" name="department_id">
                <?php if ($customer->department_id == 0) : ?>
                  <option value="" selected>Seleccionar departamento</option>
                <?php endif ?>
                <?php foreach ($departments as $dp) : ?>
                  <option value="<?php echo $dp->id ?>" <?php if ($dp->id == $customer->department_id) echo "selected" ?>><?php echo $dp->name ?></option>
                <?php endforeach ?>
              </select>
            </div>
            <div class="form-group col-md-4">
              <label class="small mb-1" for="exampleFormControlSelect2">Seleccionar provincia</label>
              <select class="form-control" id="province_id" name="province_id">
                <?php if ($customer->province_id == 0) : ?>
                  <option value="" selected>Seleccionar provincia</option>
                <?php else : ?>
                  <?php foreach ($provinces as $pr) : ?>
                    <option value="<?php echo $pr->id ?>" <?php if ($pr->id == $customer->province_id) echo "selected" ?>><?php echo $pr->name ?></option>
                  <?php endforeach ?>
                <?php endif ?>
              </select>
            </div>

            <div class="form-group col-md-4">
              <label class="small mb-1" for="exampleFormControlSelect2">Seleccionar distrito</label>
              <select class="form-control" id="district_id" name="district_id">
                <?php if ($customer->district_id == 0) : ?>
                  <option value="" selected>Seleccionar distrito</option>
                <?php else : ?>
                  <?php foreach ($districts as $ds) : ?>
                    <option value="<?php echo $ds->id ?>" <?php if ($ds->id == $customer->district_id) echo "selected" ?>><?php echo $ds->name ?></option>
                  <?php endforeach ?>
                <?php endif ?>
              </select>
            </div>
          </div>
                  -->

        <!--
    <div class="form-row">
      <div class="form-group col-md-4">
        <label class="small mb-1" for="inputUsername">Ingresar razon social</label>
        <input class="form-control" id="inputUsername" type="text" name="business_name" value="<?php echo set_value('business_name', $this->input->post('business_name') ? $this->input->post('business_name') : $customer->business_name); ?>">
      </div>
      <div class="form-group col-md-4">
        <label class="small mb-1" for="inputUsername">Ingresar ruc</label>
        <input class="form-control" id="inputUsername" type="text" name="ruc" value="<?php echo set_value('ruc', $this->input->post('ruc') ? $this->input->post('ruc') : $customer->ruc); ?>">
      </div>
      <div class="form-group col-md-4">
        <label class="small mb-1" for="inputUsername">Ingresar empresa</label>
        <input class="form-control" id="inputUsername" type="text" name="company" value="<?php echo set_value('company', $this->input->post('company') ? $this->input->post('company') : $customer->company); ?>">
      </div>
    </div>
            -->

        <button class="btn btn-primary" type="submit">Registrar cliente</button> |
        <a href="<?php echo site_url('admin/customers/'); ?>" class="btn btn-dark">Cancelar</a>

        <?php echo form_close() ?>


      </div>
      </div>
    </body>
    <script>
      $('#buscard').click(function() {
        dni = $('#dni').val();
        $.ajax({
          url: 'views/customers/consulta_dni.php',
          type: 'post',
          dataType: 'json',
          success: function(r) {
            if (r.numeroDocumento == dni) {
              $('#nombre').val(r.nombres);
              $('#apellido').val(r.apellidoPaterno) + ' ' + r.apellidoMaterno;

            } else {
              alert(r.error);
            }
            console.log(r)
          }
        });
      });
    </script>

    <script>
      function obtenerUbicacion() {
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(function(position) {
            var latitude = position.coords.latitude;
            var longitude = position.coords.longitude;
            document.getElementById('latitude').value = latitude;
            document.getElementById('longitude').value = longitude;
            document.getElementById('ver_mapa').style.display = 'block'; // Mostrar el botón después de obtener las coordenadas
          });
        } else {
          alert('Tu navegador no soporta geolocalización.');
        }
      }

      function verEnMapas() {
        var latitude = document.getElementById('latitude').value;
        var longitude = document.getElementById('longitude').value;
        var url = 'https://www.google.com/maps?q=' + latitude + ',' + longitude;
        window.open(url, '_blank');
      }
    </script>

    </html>




    <!--
<script src="consulta_dni.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" 
integrity="sha384-+DpJ5L9Wq4J6h6zJLl3Z9YXj0z0r0J5v6Vb7b5b6b" crossorigin="anonymous">
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.min.js"
integrity="sha384-7VPbUDkoPSGFnVtYi0QogXtr74QeVeeIs99Qfg5YCF+TidwNdjvaKZX19NZ/e60z"
crossorigin="anonymous"></script>