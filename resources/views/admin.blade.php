<h1>Vista Administrador</h1>

<h2>Lista de Usuarios</h2>

<table border="1">

<tr>
    <th>Nombre</th>
    <th>Email</th>
    <th>Rol</th>
</tr>

@foreach($usuarios as $u)

<tr>
    <td>{{ $u->name }}</td>
    <td>{{ $u->email }}</td>
    <td>{{ $u->role }}</td>
</tr>

@endforeach

</table>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Cerrar Sesión</button>
</form>