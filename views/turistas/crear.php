
<div class="row">
    <div class="col-12">

        <div class="card">

            <div class="card-header">
                <h4 class="card-title">Registro de Turistas</h4>
                <p class="text-muted mb-0">
                    Ingrese la información del turista.
                </p>
            </div>

            <div class="card-block">

                <form action="/turistas/guardar" method="POST">

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_usuario">ID Usuario</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    id="id_usuario"
                                    name="id_usuario"
                                    placeholder="Ingrese el ID del usuario"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nacionalidad">Nacionalidad</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nacionalidad"
                                    name="nacionalidad"
                                    maxlength="60"
                                    placeholder="Ingrese la nacionalidad"
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="idioma">Idioma</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="idioma"
                                    name="idioma"
                                    maxlength="30"
                                    placeholder="Ingrese el idioma"
                                >
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_nacimiento">
                                    Fecha de nacimiento
                                </label>
                                <input
                                    type="date"
                                    class="form-control"
                                    id="fecha_nacimiento"
                                    name="fecha_nacimiento"
                                >
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                Guardar Turista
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
