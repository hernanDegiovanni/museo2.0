<!-- vebtana de ingreso --> 

<div class="modal fade" id="ingresar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content ingresar">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Ingresar de usuarios</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <!-- Alerta de error -->
        <?php if(isset($_GET['mensaje']) && !empty($_GET['mensaje'])): ?>
          <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($_GET['mensaje']); ?>
          </div>
        <?php endif; ?>
        <form action="acciones/ingresar.php" method="post">
          <div class="mb-3">
            <label for="dni" class="col-form-label">* DNI USURIO</label>
            <input type="text" class="form-control" name="dni" id="dni" maxlength="8" pattern="\d{8}" placeholder="Ingresa DNI de 8 dígitos">
          </div>
          <div class="mb-3">
            <label for="clave" class="col-form-label">* Contraseña</label>
            <div class="input-group">
              <input type="password" class="form-control" name="clave" id="clave" placeholder="Ingresa una contraseña de 8 caracteres como mínimo">
              <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="bi bi-eye" style="font-size: 20px"></i>
              </button>
            </div>
          </div>

          <div class="modal-footer col-12 text-center" >
        <button type="submit" class="btn btn-btn btn-success " name="btn_ingresar" id="btn_ingresar">ingresar</button>
      </div>
        </form>
      </div>

      
    </div>
  </div>

</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
  const passwordInput = document.getElementById('clave');
  const icon = this.querySelector('i');
  
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    icon.className = 'bi bi-eye-slash';
  } else {
    passwordInput.type = 'password';
    icon.className = 'bi bi-eye';
  }
});
</script>