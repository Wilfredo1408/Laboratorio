<h1>Perfil Usuario</h1>

<p>Nombre: {{ auth()->user()->name }}</p>

<p>Email: {{ auth()->user()->email }}</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Cerrar Sesión</button>
</form>