<div class="grid grid-cols-2 gap-6">

<div>

<label>Nombre</label>

<input
type="text"
name="name"
value="{{ old('name',$usuario->name) }}"
class="w-full border rounded p-2">

</div>

<div>

<label>Email</label>

<input
type="email"
name="email"
value="{{ old('email',$usuario->email) }}"
class="w-full border rounded p-2">

</div>

<div>

<label>DNI</label>

<input
type="text"
name="dni"
value="{{ old('dni',$usuario->dni) }}"
class="w-full border rounded p-2">

</div>

<div>

<label>Teléfono</label>

<input
type="text"
name="phone"
value="{{ old('phone',$usuario->phone) }}"
class="w-full border rounded p-2">

</div>

<div class="col-span-2">

<label>Dirección</label>

<input
type="text"
name="address"
value="{{ old('address',$usuario->address) }}"
class="w-full border rounded p-2">

</div>

<div class="col-span-2">

<label>Rol</label>

<select
name="role"
class="w-full border rounded p-2">

<option value="user"
{{ $usuario->role=='user'?'selected':'' }}>

Usuario

</option>

<option value="admin"
{{ $usuario->role=='admin'?'selected':'' }}>

Administrador

</option>

</select>

</div>

</div>