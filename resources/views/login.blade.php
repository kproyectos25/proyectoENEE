<!DOCTYPE html>
<html>
<head>
    <title>Registro de asistencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow">
        <div class="card-body">

            <!-- LOGIN -->
            <div id="login-section">
                <h3 class="card-title mb-4 text-center">Registro de asistencia</h3>

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form id="login-form">
                    @csrf
                    <label for="cuadrilla_id">Ingrese su número de cuadrilla (4 dígitos):</label>
                    <input type="text" name="cuadrilla_id" maxlength="4" required class="form-control mb-3 text-center" placeholder="XXXX">

                    <button type="button" class="btn btn-primary w-100" id="login-btn">Ingresar</button>
                </form>
            </div>

            <!-- SECCIÓN PRINCIPAL -->
            <div id="main-section" style="display:none;">
                <h4 class="text-center mb-3">Foto de inicio/entrada</h4>

                <form id="photo-form" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="foto" id="foto-input" class="form-control mb-2" placeholder="Nada seleccionado"required>
                    <input type="hidden" name="tipo" id="tipo-hidden" value="Entrada">
                    <button type="button" id="btn-guardar" class="btn btn-success w-100">Guardar Foto</button>
                </form>

                <!-- Preview -->
                <div id="preview-section" class="mt-3" style="display:none;">
                    <h6>Foto subida:</h6>
                    <img id="foto-preview" src="" alt="Foto" class="img-fluid mb-2">
                    <p id="foto-ruta"></p>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- MODAL CONFIRMACIÓN LOGIN -->
<div class="modal fade" id="loginConfirmModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmación de Login</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Estás a punto de ingresar como <strong id="usuario-nombre">Usuario</strong>
        con número de cuadrilla <strong id="cuadrilla-id-display"></strong>.<br>
        ¿Estás seguro de continuar?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
        <button type="button" class="btn btn-primary" id="login-confirm-btn">Sí</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL CONFIRMACIÓN FOTO -->
<div class="modal fade" id="photoConfirmModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmación de Subida</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        ¿Está seguro de subir esta foto como <span id="tipo-texto">Entrada</span>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="photo-cancel-btn" data-bs-dismiss="modal">No</button>
        <button type="button" class="btn btn-primary" id="photo-confirm-btn">Sí</button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL ÉXITO -->
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Éxito</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        La foto se ha subido correctamente.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Aceptar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
 // ---------------- LOGIN ----------------
const loginBtn = document.getElementById('login-btn');
const loginForm = document.getElementById('login-form');
const loginSection = document.getElementById('login-section');
const mainSection = document.getElementById('main-section');
const input = loginForm.querySelector('input[name="cuadrilla_id"]');

const loginConfirmModal = new bootstrap.Modal(document.getElementById('loginConfirmModal'));
const usuarioNombre = document.getElementById('usuario-nombre');
const cuadrillaDisplay = document.getElementById('cuadrilla-id-display');

function manejarLogin(){
    const inputVal = input.value.trim();

    if(inputVal.length !== 4){
        alert("Ingrese un número de cuadrilla válido de 4 dígitos.");
        return;
    }

    // Aquí podrías hacer un AJAX a tu backend para obtener el nombre
    usuarioNombre.textContent = "Nombre del usuario"; 
    cuadrillaDisplay.textContent = inputVal;

    loginConfirmModal.show();
}

// click del botón
loginBtn.addEventListener('click', manejarLogin);

// presionar Enter en el input
input.addEventListener('keypress', function(e){
    if(e.key === 'Enter'){
        e.preventDefault(); // evita submit automático
        manejarLogin();
    }
});

// confirmar login en el modal
document.getElementById('login-confirm-btn').addEventListener('click', function(){
    loginConfirmModal.hide();
    loginSection.style.display = 'none';
    mainSection.style.display = 'block';
});

    // ---------------- FOTO ----------------
    const btnGuardar = document.getElementById('btn-guardar');
    const fotoInput = document.getElementById('foto-input');
    const photoConfirmModal = new bootstrap.Modal(document.getElementById('photoConfirmModal'));
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));

    btnGuardar.addEventListener('click', function(){
        if(!fotoInput.files.length){
            alert('Seleccione una foto primero.');
            return;
        }

        document.getElementById('tipo-texto').textContent = document.getElementById('tipo-hidden').value;

        photoConfirmModal.show();

        document.getElementById('photo-confirm-btn').onclick = function(){
            photoConfirmModal.hide();

            const file = fotoInput.files[0];
            const reader = new FileReader();
            reader.onload = function(e){
                document.getElementById('foto-preview').src = e.target.result;
                document.getElementById('preview-section').style.display = 'block';
                document.getElementById('foto-ruta').textContent = 'Ruta: /storage/fotos/' + file.name;
            }
            reader.readAsDataURL(file);

            successModal.show();
        }

        document.getElementById('photo-cancel-btn').onclick = function(){
            photoConfirmModal.hide();
            fotoInput.value = '';
        }
    });
</script>

</body>
</html>