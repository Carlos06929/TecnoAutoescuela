@csrf
@include('layouts.messages')
<div class="row">
    <div class="col-12">
        <div class="form-floating">
            <input type="text" placeholder="name" class="form-control" name="name" required title="Solo se permiten letras"
                value="{{ isset($empleado) ? $empleado->name : old('name') }}">
            <label>Nombre</label>
        </div>
    </div>
    <div class="col-12">
        <div class="form-floating">
            <input type="number" placeholder="ci" class="form-control" name="ci"
                value="{{ isset($empleado) ? $empleado->ci : old('ci') }}" required min="1">
            <label>CI</label>
        </div>
    </div>
    <div class="col-12">
        <h5>Género</h5>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="sexo" id="flexRadioDefault1" value="M"
                @if ((isset($empleado) ? $empleado->sexo : old('sexo')) == 'M') checked @endif>
            <label class="form-check-label" for="flexRadioDefault1">
                Masculino
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="sexo" id="flexRadioDefault1" value="F"
                @if ((isset($empleado) ? $empleado->sexo : old('sexo')) == 'F') checked @endif>
            <label class="form-check-label" for="flexRadioDefault2">
                Femenino
            </label>
        </div>
    </div>
    <div class="col-12">
        <div class="form-floating">
            <input type="number" placeholder="telefono" class="form-control" name="telefono"
                value="{{ isset($empleado) ? $empleado->telefono : old('telefono') }}" required min="1">
            <label>Teléfono</label>
        </div>
    </div>
    <div class="col-12">
        <div class="form-floating">
            <input type="email" placeholder="email" class="form-control" name="email"
                value="{{ isset($empleado) ? $empleado->email : old('email') }}" required>
            <label>E-Mail</label>
        </div>
    </div>
    @if ((isset($empleado->id) ? $empleado->id : '') == '')
        <div class="col-12">
            <div class="form-floating">
                <input type="password" placeholder="password" class="form-control" name="password"
                    value="{{ isset($empleado) ? $empleado->password : old('password') }}" min="8" required>
                <label>Contraseña</label>
            </div>
        </div>
        <div class="col-12">
            <div class="form-floating">
                <input type="password" placeholder="password_confirmation" class="form-control"
                    name="password_confirmation" value="{{ isset($empleado) ? $empleado->password : old('password') }}" min="8" required pattern=".*" title="Las contraseñas deben coincidir">
                <label>Confirmar Contraseña</label>
            </div>
        </div>
    @endif
    <input type="hidden" name="tipo" class="form-control" id="exampleInputPassword1" value="Empleado">
</div>
