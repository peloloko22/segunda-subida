<form action="{{ route('personas.store') }}">
<label for="">Nombre</label>
<input type="text" name="nombre">
<label for="">Apellido</label>
<INput type="text" name="apellido"></INput>
<label for="">Dni</label>
<input type="int"unique name="dni">
<label for="">Telefono</label>
<input type="number" name="telefono">
<label for="">Direccion</label>
<input type="text" name="direccion">
<button type="submit">registrar</button>

</form>