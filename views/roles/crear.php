
<div class="row">
    <div class="col-12">

        <div class="card">

            <div class="card-header">
                <h4 class="card-title">Registro de Roles</h4>
                <p class="text-muted mb-0">
                    Registro de roles del sistema.
                </p>
            </div>

            <div class="card-block">

                <form action="/roles/guardar" method="POST">

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nombre">Nombre del rol</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nombre"
                                    name="nombre"
                                    placeholder="Ingrese el nombre del rol"
                                    maxlength="60"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_tipo_rol">Tipo de rol</label>
                                <select
                                    class="form-control"
                                    id="id_tipo_rol"
                                    name="id_tipo_rol"
                                    required
                                >
                                    <option value="">Seleccione un tipo</option>
                                    <option value="1">Administrador</option>
                                    <option value="2">Operador de boletería</option>
                                    <option value="3">Personal de control</option>
                                    <option value="4">Operador ferroviario</option>
                                    <option value="5">Gestor turístico</option>
                                    <option value="6">Gestor institucional</option>
                                    <option value="7">Administrador de seguridad</option>
                                    <option value="8">Soporte TI</option>
                                    <option value="9">Turista</option>
                                    <option value="10">Agencia</option>
                                    <option value="11">Emprendedor</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="descripcion">Descripción</label>
                                <textarea
                                    class="form-control"
                                    id="descripcion"
                                    name="descripcion"
                                    rows="4"
                                    maxlength="200"
                                    placeholder="Ingrese una descripción del rol"
                                ></textarea>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                Guardar Rol
                            </button>

                            <button type="reset" class="btn btn-secondary">
                                Limpiar
                            </button>
                        </div>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
