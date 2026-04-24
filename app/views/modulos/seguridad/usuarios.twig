{% extends 'componentes/layoutModules.twig' %}


{% block titulo %} Usuarios {% endblock %}


{% block head %}{% endblock %}


{% block content %}

    
    
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">{{ titulo_modulo }}</h1>
        <button id="nuevo_usuario" class="btn btn-primary">Ingresar Usuario</button>
    </div>

    <div class="table-responsive">
      <table id="tablaUsuarios" class="table table-hover w-100 border"></table>
    </div>

    <div class="modal fade" id="modal_usuario_formulario" tabindex="-1" aria-labelledby="usuario_formularioLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="usuario_formularioLabel">Formulario de Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="usuario_formulario">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombres" class="form-label">Nombres</label>
                                <input type="text" class="form-control" id="nombres" name="nombres" placeholder="Ingrese los nombres" >
                            </div>

                            <div class="col-md-6">
                                <label for="apellidos" class="form-label">Apellidos</label>
                                <input type="text" class="form-control" id="apellidos" name="apellidos" placeholder="Ingrese los apellidos">
                            </div>

                            <div class="col-md-6">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="number" class="form-control" id="telefono" name="telefono" placeholder="Ingrese el teléfono">
                            </div>

                            <div class="col-md-6">
                                <label for="correo_electronico" class="form-label">Correo</label>
                                <input type="text" class="form-control" id="correo_electronico" name="correo_electronico" placeholder="Ingrese el correo">
                            </div>
                            <div id="input_clave" class="col-md-6">
                                <label for="clave" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="clave" name="clave" placeholder="Ingrese la contraseña">
                            </div>

                            <div class="col-md-6">
                                <label for="empresa" class="form-label">Empresa</label>
                                <select class="form-select" id="empresa" name="empresa">
                                    <option value="" selected disabled>Seleccione una empresa</option>
                                    {% for empresa in empresas %}
                                      <option value="{{empresa.id_empresa}}">{{empresa.nombre_empresa}}</option>

                                    {% endfor %}
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="tipo_usuario" class="form-label">Tipo de Usuario</label>
                                <select class="form-select" id="tipo_usuario" name="tipo_usuario">
                                    <option value="" selected disabled>Seleccione un tipo de usuario</option>
                                    {% for tipo_usuario in tipos_usuarios %}
                                      <option value="{{tipo_usuario.id_tipo_usuario}}">{{tipo_usuario.nombre_tipo_usuario}}</option>

                                    {% endfor %}
                                </select>
                            </div>
                            <input type="hidden" id="id_usuario" value="0"></input>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" form="usuario_formulario" class="btn btn-primary">Guardar cambios</button>
                </div>
            </div>
        </div>
    </div>
    <div id="overlay-carga" class="overlay-carga d-none">
      <div class="text-center">
          <div class="spinner-border text-light" role="status" aria-hidden="true"></div>
          <div class="mt-3 text-white">Procesando...</div>
      </div>
    </div>
{% endblock %}


{% block scripts %}
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.js"></script>
<script>

const configuracion = {
  dataTable: {
    tabla: null,
    idTabla: "#tablaUsuarios",
    recargarTabla: function () {
      if (this.tabla) {
        this.tabla.ajax.reload(null, false);
      }
    },

    inicializacionTabla: async function () {
      

      //console.log(datos);
      $('#tabla-loading').remove();

      this.tabla = $(this.idTabla).DataTable({
        ajax: function (data, callback, settings) {
          configuracion.peticionesHttp.getUsuarios()
            .then(function (respuesta) {
              callback({
                data: respuesta.data || []
              });
            })
            .catch(function (error) {
              console.error(error);
              callback({
                data: []
              });
            });
        },
        pageLength: 10,
        searching: true,
        lengthChange: false,
        scrollX: true,
        autoWidth: true,
        info: true,
        ordering: true,
        order: [[0, 'asc']],
        columns: [
          { title: "Id", data: "id_usuario", width: "70px", className: "text-center" },
          { title: "Nombres", data: "nombres", width: "160px" },
          { title: "Apellidos", data: "apellidos", width: "160px" },
          { title: "Teléfono", data: "telefono", width: "130px", className: "text-start" },
          { title: "Correo", data: "correo_electronico", width: "200px" },
          { title: "Empresa", data: "nombre_empresa", width: "130px" },
          { title: "Tipo Usuario", data: "nombre_tipo_usuario", width: "200px" },
          { title: "F. Registro", data: "fecha_registro", width: "200px", className:"text-start" },
          { title: "F. Actualización", data: "fecha_actualizacion", width: "220px", className:"text-start" },
          { title: "Activo", data: "activo", width: "100px", className: "text-center" },
          { title: "Acciones", data: "id_usuario", width: "140px" }
        ],
        columnDefs: [
          {
            targets: [7,8],
            className: "text-start",
            render: function (data, type, row, meta) {
              let fecha = "";
              if(data != null){
                fecha = configuracion.fechaFomato(data);
              }
              return fecha;
            }
          },
          {
            targets: 9,
            className: "text-center",
            render: function (data, type, row, meta) {
              const is_check = (data == 1) ? "checked" : "";
              return `
                <div class="d-flex justify-content-center align-items-center">
                  <label class="switch-si-no m-0" for="estatus_${row.id_usuario}">
                    <input 
                      type="checkbox"
                      class="cambiar-estatus"
                      id="estatus_${row.id_usuario}"
                      name="activo_${row.id_usuario}"
                      data-id_usuario="${row.id_usuario}"
                      ${is_check}
                    >
                    <span class="slider"></span>
                  </label>
                </div>
              `;
            }
          },
          {
            targets: 10,
            className: "text-center",
            orderable: false,
            searchable: false,
            render: function (data, type, row, meta) {
              return `
                <button class="btn btn-link p-0 text-decoration-none text-primary actualizar-datos" data-id_usuario="${data}" data-toggle="tooltip" data-placement="top" title="Cambiar datos">
                  <i class="bi bi-pencil-square me-1"></i>
                </button>
                <button class="btn btn-link p-0 text-decoration-none text-danger" data-id_usuario="${data}" data-toggle="tooltip" data-placement="top" title="Cambiar contraseña">
                  <i class="bi bi-key me-1"></i>
                </button>
              `;
            }
          }
        ],
        language: {
          search: "",
          searchPlaceholder: "Buscar...",
          info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
          infoEmpty: "Mostrando 0 a 0 de 0 registros",
          infoFiltered: "(filtrado de _MAX_ registros)",
          zeroRecords: "Sin datos disponibles",
          emptyTable: "Sin datos disponibles",
          loadingRecords: "Cargando...",
          paginate: {
            previous: "Anterior",
            next: "Siguiente"
          }
        },
        initComplete: function () {
          $('#tablaUsuarios thead th').addClass('text-light-emphasis');
          $('#tablaUsuarios tbody td').addClass('text-body-secondary');
        },
        drawCallback: function () {
          $('#tablaUsuarios tbody td').addClass('text-body-secondary');
        }
      });
    }
  },
  formularioUsuario : {
    modalId: "#modal_usuario_formulario",
    formularioUsuarioId : "#usuario_formulario"
  },
  peticionesHttp:{
    getUsuarios: async function () {
      try {
        configuracion.spinnerUi.mostrarOverlay();
        const data = await $.ajax({
          method: "GET",
          url: "{{ url_for('usuarios.obtenerusuarios') }}"
        });

        return data;
      } catch (error) {
        alert("Algo salió mal");
        console.error(error);
        throw error;
      } finally {
        console.log("Siempre se ejecuta");
        configuracion.spinnerUi.ocultarOverlay();
      }
    },

    getUsuario: async function (id_usuario) {
      try {
        configuracion.spinnerUi.mostrarOverlay();

        const data = await $.ajax({
          method: "GET",
          url: "{{ url_for('usuarios.obtenerusuario') }}",
          data: {id_usuario : id_usuario}
        });
        return data;
      } catch (error) {
        alert("Algo salió mal");
        console.error(error);
        throw error;
      } finally {
        console.log("Siempre se ejecuta");
        configuracion.spinnerUi.ocultarOverlay();
      }
    },
 
    postGuardarUsuario: async function (payload) {
      try {
        const data = await $.ajax({
          method: "POST",
          url: "{{ url_for('usuarios.guardardatos') }}",
          contentType: "application/json",
          dataType: "json",
          data: JSON.stringify(payload)
        });

        return data;
      } catch (error) {
        alert("Algo salió mal");
        console.error(error);
        throw error;
      } finally {
        console.log("Siempre se ejecuta");
      }
    },
    postCambioEstatus: async function (payload) {
      try {
        const data = await $.ajax({
          method: "POST",
          url: "{{ url_for('usuarios.cambiarestatus') }}",
          contentType: "application/json",
          dataType: "json",
          data: JSON.stringify(payload)
        });

        return data;
      } catch (error) {
        alert("Algo salió mal");
        console.error(error);
        throw error;
      } finally {
        console.log("Siempre se ejecuta");
      }
    }
  },
  spinnerUi: {
    mostrarOverlay: function (texto = "Procesando...") {
      $("#overlay-carga .fw-semibold").text(texto);
      $("#overlay-carga").removeClass("d-none");
    },

    ocultarOverlay: function () {
      $("#overlay-carga").addClass("d-none");
    }
  },
  fechaFomato : function(fechaTexto){
    const fechaLimpia = fechaTexto.split('.')[0];
    const fecha = new Date(fechaLimpia.replace(' ', 'T'));

    const dia = String(fecha.getDate()).padStart(2, '0');
    const mes = String(fecha.getMonth() + 1).padStart(2, '0');
    const anio = fecha.getFullYear();
    const horas = String(fecha.getHours()).padStart(2, '0');
    const minutos = String(fecha.getMinutes()).padStart(2, '0');

    return `${dia}/${mes}/${anio} ${horas}:${minutos}`;
  }
  
};



$(document).ready(function () {
  configuracion.dataTable.inicializacionTabla();
  $("#nuevo_usuario").on('click',function(){
    console.log('agregar nuevo usuario');
    $(configuracion.formularioUsuario.formularioUsuarioId)[0].reset();
    $(configuracion.formularioUsuario.formularioUsuarioId + " #id_usuario").val(0);
    $(configuracion.formularioUsuario.formularioUsuarioId + " #input_clave").removeClass('d-none');
    $(configuracion.formularioUsuario.modalId).modal('show');
  });

  $(document).on('click',configuracion.dataTable.idTabla + ' .actualizar-datos', function(){
    let id_usuario = $(this).data('id_usuario');
    console.log('agregar actualizar usuario: '+ id_usuario);
    $(configuracion.formularioUsuario.formularioUsuarioId + " #input_clave").addClass('d-none');
    configuracion.peticionesHttp.getUsuario(id_usuario).then(function(data){
      const datos = data.data;
      $(configuracion.formularioUsuario.formularioUsuarioId + " #id_usuario").val(datos.id_usuario);
      $(configuracion.formularioUsuario.formularioUsuarioId + " #nombres").val(datos.nombres);
      $(configuracion.formularioUsuario.formularioUsuarioId + " #apellidos").val(datos.apellidos);
      $(configuracion.formularioUsuario.formularioUsuarioId + " #telefono").val(datos.telefono);
      $(configuracion.formularioUsuario.formularioUsuarioId + " #correo_electronico").val(datos.correo_electronico);
      $(configuracion.formularioUsuario.formularioUsuarioId + " #empresa").val(datos.id_empresa);
      $(configuracion.formularioUsuario.formularioUsuarioId + " #tipo_usuario").val(datos.id_tipo_usuario);
      console.log(data);
      $(configuracion.formularioUsuario.modalId).modal('show');
    });
    

    
  });

  $(configuracion.formularioUsuario.formularioUsuarioId).submit(function(e){
    e.preventDefault();
    console.log("onclick envio_datos_usuario");
    const payload = {
      id_usuario: $(configuracion.formularioUsuario.formularioUsuarioId + " #id_usuario").val(),
      nombres: $(configuracion.formularioUsuario.formularioUsuarioId + " #nombres").val(),
      apellidos: $(configuracion.formularioUsuario.formularioUsuarioId + " #apellidos").val(),
      telefono: $(configuracion.formularioUsuario.formularioUsuarioId + " #telefono").val(),
      correo_electronico: $(configuracion.formularioUsuario.formularioUsuarioId + " #correo_electronico").val(),
      clave: $(configuracion.formularioUsuario.formularioUsuarioId + " #clave").val(),
      id_empresa: $(configuracion.formularioUsuario.formularioUsuarioId + " #empresa").val(),
      id_tipo_usuario: $(configuracion.formularioUsuario.formularioUsuarioId + " #tipo_usuario").val()
    };
    configuracion.peticionesHttp.postGuardarUsuario(payload).then(function(data){
      if(data.estatus){
        $(configuracion.formularioUsuario.formularioUsuarioId)[0].reset();
        $(configuracion.formularioUsuario.modalId).modal('hide');
        configuracion.dataTable.recargarTabla();
      }else{
        window.alert(data.mensaje);
      }
      console.log(data);
    });
    /*Se genera el post*/
    console.log(payload);
  });

  $(document).on('change', configuracion.dataTable.idTabla + " .cambiar-estatus", function(){
    const id_usuario = $(this).data('id_usuario');
    const estatus_cambio = $(this).prop('checked') ? 1 : 0;
    const payload = {
      id_usuario : id_usuario,
      estatus_cambio : estatus_cambio
    };
    console.log(payload);
    
    configuracion.peticionesHttp.postCambioEstatus(payload).then(function(data){
      if(!data.estatus){
        window.alert(data.mensaje);
        configuracion.dataTable.recargarTabla();
      }
    });
  });
  
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });
});


</script>
{% endblock %}