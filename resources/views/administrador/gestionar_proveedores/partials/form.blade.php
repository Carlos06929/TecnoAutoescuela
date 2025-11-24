@csrf
<div class="row">
    <div class="col-12">
        <div class="form-floating">
            <input type="text" placeholder="name" class="form-control" name="nombre">
            <label>Nombre</label>
        </div>
    </div>
    <div class="col-12">
        <div class="form-floating">
            <input type="number" placeholder="celular" class="form-control" name="celular">
            <label>Teléfono</label>
        </div>
    </div>
    <div class="col-12">
        <div class="form-floating">
            <input type="text" placeholder="domicilio" class="form-control" name="direccion">
            <label>Direccion</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating">
            <input type="email" placeholder="email" class="form-control" name="correo">

            <label>Correo</label>
        </div>
    </div>

    @if ((isset($proveedor->id) ? $proveedor->id : '') == '')
        <div class="col-12">
            <div class="form-floating">
                <input type="password" placeholder="password" class="form-control" name="password"
                    value="{{ isset($proveedor) ? $proveedor->password : old('password') }}" min="8" required>
                <label>Contraseña</label>
            </div>
        </div>
        <div class="col-12">
            <div class="form-floating">
                <input type="password" placeholder="password_confirmation" class="form-control"
                    name="password_confirmation" value="{{ isset($proveedor) ? $proveedor->password : old('password') }}" min="8" required pattern=".*" title="Las contraseñas deben coincidir">
                <label>Confirmar Contraseña</label>
            </div>
        </div>
    @endif

</div>
