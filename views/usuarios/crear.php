
<div class="row">
    <div class="col-12">

        <div class="card">
            <div class="card-block">

                <h3 class="text-center mb-2">Registro de Usuarios</h3>
                <p class="text-center text-muted mb-4">
                    Complete la información para registrar un nuevo usuario.
                </p>

                <form method="POST" action="/usuarios/guardar">

                    <div class="row">

                        <div class="col-md-6 form-group">
                            <label>Nombres</label>
                            <input type="text" class="form-control"
                                name="nombres" maxlength="80" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Apellidos</label>
                            <input type="text" class="form-control"
                                name="apellidos" maxlength="80" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Cédula</label>
                            <input type="text" class="form-control"
                                name="cedula" maxlength="20" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Teléfono</label>
                            <input type="text" class="form-control"
                                name="telefono" maxlength="20">
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Correo electrónico</label>
                            <input type="email" class="form-control"
                                name="correo" maxlength="120" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Rol</label>
                            <select class="form-control" name="id_rol" required>
                                <option value="">Seleccione un rol</option>
                                <option value="1">Administrador</option>
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Contraseña</label>
                            <input type="password" class="form-control"
                                name="password" required>
                        </div>

                    </div>

                    <input type="hidden" name="estado" value="1">

                    <hr>

                    <div class="text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Registrar usuario
                        </button>

                        <a href="/usuarios" class="btn btn-secondary">
                            Cancelar
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
