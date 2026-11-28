$(document).ready(function() {

  $("#department_id").change(function(){
    var dp_id = $("#department_id").val();

    $.get(base_url + "admin/customers/ajax_getProvinces/" + dp_id, function(data){
      $("#province_id").html(data);
      $("#district_id").html('<option value="0">Seleccionar distrito</option>');
    });
  });

  $("#province_id").change(function(){
    var pr_id = $("#province_id").val();

    $.get(base_url + "admin/customers/ajax_getDistricts/" + pr_id, function(data){
      $("#district_id").html(data);
    });
  });

  // Consulta RENIEC en crear/editar cliente
  $("#buscard").click(function() {
    var dni = $.trim($("#dni").val());
    if (!/^\d{8}$/.test(dni)) {
      alert("Ingrese un DNI válido de 8 dígitos");
      return false;
    }

    $.ajax({
      url: base_url + "admin/customers/ajax_consulta_dni",
      type: "post",
      data: { dni: dni },
      dataType: "json",
      success: function(r) {
        if (r && r.numeroDocumento == dni) {
          $("#nombre").val(r.nombres || "");
          $("#apellido").val(((r.apellidoPaterno || "") + " " + (r.apellidoMaterno || "")).trim());
        } else {
          alert((r && r.error) ? r.error : "No se encontraron datos para el DNI ingresado");
        }
      },
      error: function() {
        alert("Error al consultar el servicio de DNI");
      }
    });
  });

  var callback = function() {
    var dni = $.trim($('#dni').val());

    if (dni === "") {
      alert('ingresar dni');
      return false;
    } else {
      $.post(base_url + "admin/loans/ajax_searchCst/", {dni : dni}, function(data){
        if (data === 'null' || !data) {
          $("#dni").val('');
          alert('No existe el cliente');
          $("#dni_cst").val('');
          $("#name_cst").val('');
          $("#customer").val('');
        } else {
          $("#dni").val('');
          data = JSON.parse(data);

          if (data.loan_status == '0') {
            $("#customer").val(data.id);
            $("#dni_cst").val(data.dni);
            $("#name_cst").val(data.first_name + ' ' + data.last_name);
          } else {
            alert('persona con prestamo pendiente');
            $("#dni_cst").val('');
            $("#name_cst").val('');
            $("#customer").val('');
          }
        }
      });
    }
  };

  $("#loan_form #dni").keypress(function(event) {
    if (event.which == 13) {
      event.preventDefault();
      callback();
    }
  });

  $('#btn_buscar').click(callback);

  // Deshabilitar registro si cambian los valores luego de calcular
  $('#cr_amount, #in_amount, #fee, #date').on('input change', function() {
    $('#register_loan').attr('disabled', true);
  });

  $('#calcular').on('click', function(){
    var monto = parseFloat($('#cr_amount').val());
    var interes = parseFloat($('#in_amount').val());
    var num_cuotas = parseInt($('#fee').val(), 10);

    if (isNaN(monto) || monto <= 0) {
      alert("Ingresar un monto válido mayor a 0");
      $("#cr_amount").focus();
      return false;
    }
    if (isNaN(interes) || interes < 0) {
      alert("Ingresar un interés válido (0 o mayor)");
      $("#in_amount").focus();
      return false;
    }
    if (isNaN(num_cuotas) || num_cuotas <= 0) {
      alert("Ingresar un número de cuotas válido mayor a 0");
      $("#fee").focus();
      return false;
    }
    if ($("#date").val() === "") {
      alert("Ingresar fecha emision");
      $("#date").focus();
      return false;
    }

    var interes_final = monto * (interes / 100);
    var monto_total = interes_final + monto;
    var cuota = monto_total / num_cuotas;

    $('#valor_cuota').val(cuota.toFixed(2));
    $('#valor_interes').val(interes_final.toFixed(2));
    $('#monto_total').val(monto_total.toFixed(2));
    $('#register_loan').attr('disabled', false);
  });

  $("#loan_form").submit(function () {
    if ($("#customer").val() === "") {
      alert("Buscar un cliente");
      return false;
    }
  });

  $(document).on("click", '[data-toggle="ajax-modal"]', function (t) {
    t.preventDefault();

    var url = $(this).attr("href");

    $.get(url).done(function (data) {
      $("#myModal").html(data).modal({ backdrop: "static" });
    });
  });

  function updateQuotasTotal() {
    var total = 0;
    $('#quotas tbody input.quota-checkbox:enabled:checked').each(function(){
      var fee = parseFloat($(this).attr('data-fee'));
      total += isNaN(fee) ? 0 : fee;
    });

    $("#total_amount").val(total.toFixed(2));
    $('#register_loan').attr('disabled', total <= 0);
  }

  $(document).on('change', '#quotas tbody input.quota-checkbox', updateQuotasTotal);

  $(document).on('change', '#select_all_quotas', function() {
    var checked = $(this).is(':checked');
    $('#quotas tbody input.quota-checkbox:enabled').prop('checked', checked);
    updateQuotasTotal();
  });

  // buscar cliente cobranza
  var callback_cobranza = function() {
    var dni_c = $.trim($('#dni_c').val());

    if (dni_c === "") {
      alert('ingresar dni');
      return false;
    }

    $.post(base_url + "admin/payments/ajax_searchCst/", {dni : dni_c}, function(data){
      data = JSON.parse(data);

      $("#total_amount").val('');
      $('#register_loan').attr('disabled', true);
      $('#select_all_quotas').prop('checked', false);

      if ($.fn.DataTable.isDataTable('#quotas')) {
        $('#quotas').DataTable().clear().destroy();
      }

      if (data.cst == null) {
        $("#dni_c").val('');
        $("#dni_cst").val('');
        $("#name_cst").val('');
        $("#customer_id").val('');
        $("#loan_id").val('');
        $("#credit_amount").val('');
        $("#payment_m").val('');
        $("#coin").val('');
        $("#quotas tbody").html('');

        alert('No existe el cliente o no tiene prestamo');
      } else {
        $("#dni_c").val('');
        $("#dni_cst").val(data.cst.dni);
        $("#name_cst").val(data.cst.cst_name);
        $("#customer_id").val(data.cst.customer_id);
        $("#loan_id").val(data.cst.loan_id);
        $("#credit_amount").val(data.cst.credit_amount);
        $("#payment_m").val(data.cst.payment_m);
        $("#coin").val(data.cst.coin_name);

        $('#quotas').dataTable({
          "bPaginate": false,
          "scrollY": '50vh',
          "scrollCollapse": true,
          "aaData": data[0],
          "language": {
            "search": "Filtrar cuotas:",
            "info": "Mostrando _TOTAL_ cuotas",
            "infoEmpty": "Sin cuotas",
            "zeroRecords": "No se encontraron cuotas"
          }
        });
      }
    });
  };

  $("#dni_c").keypress(function(event) {
    if (event.which == 13) {
      event.preventDefault();
      callback_cobranza();
    }
  });

  $('#btn_buscar_c').click(callback_cobranza);

  // Si viene un DNI precargado desde la vista de Ruta (?dni=...), buscar automáticamente
  if ($('#dni_c').length && $.trim($('#dni_c').val()) !== '') {
    callback_cobranza();
  }

  $("#coin_type").change(function(){
    var coin_id = $("#coin_type").val();
    var symbol = $('#coin_type option:selected').data("symbol");

    if (!coin_id || coin_id === "0" || !symbol) {
      $("#cr").html('0');
      $("#cr_interest").html('0');
      $("#cr_interestPaid").html('0');
      $("#cr_interestPay").html('0');
      return;
    }

    var symUpper = String(symbol).toUpperCase();

    $.get(base_url + "admin/reports/ajax_getCredits/" + coin_id, function(data){
      data = JSON.parse(data);

      var sum_credit = (data.credits[0] && data.credits[0].sum_credit != null)
        ? data.credits[0].sum_credit + ' ' + (data.credits[0].short_name || symUpper).toUpperCase()
        : '0 ' + symUpper;
      $("#cr").html(sum_credit);

      var cr_interest = (data.credits[1] && data.credits[1].cr_interest != null)
        ? data.credits[1].cr_interest + ' ' + (data.credits[1].short_name || symUpper).toUpperCase()
        : '0 ' + symUpper;
      $("#cr_interest").html(cr_interest);

      var cr_interestPaid = (data.credits[2] && data.credits[2].cr_interestPaid != null)
        ? data.credits[2].cr_interestPaid + ' ' + (data.credits[2].short_name || symUpper).toUpperCase()
        : '0 ' + symUpper;
      $("#cr_interestPaid").html(cr_interestPaid);

      var cr_interestPay = (data.credits[3] && data.credits[3].cr_interestPay != null)
        ? data.credits[3].cr_interestPay + ' ' + (data.credits[3].short_name || symUpper).toUpperCase()
        : '0 ' + symUpper;
      $("#cr_interestPay").html(cr_interestPay);
    });
  });

});

function imp_credits(imp1){
  var printContents = document.getElementById('imp1').innerHTML;
  var w = window.open();
  w.document.write(printContents);
  w.print();
  w.close();
}

function reportPDF(){
  var start_d = $("#start_d").val();
  var end_d = $("#end_d").val();
  var coin_t = $("#coin_type2").val();

  if (start_d === '' || end_d === '') {
    alert('ingrese las fechas');
  } else {
    window.open(base_url + 'admin/reports/dates_pdf/' + coin_t + '/' + start_d + '/' + end_d);
  }
}
