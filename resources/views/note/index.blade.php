
@extends('layouts.app')

@section('content')
<div class="v1">
    <div class="barra_lateral">
        <a href="{{route('note.create')}}"class="btn_crear">Añadir</a>
        <h2 class="titulo" class="l">Lista de notas</h2>
    </div>
        <div class="container">
            <table class="tr">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Cumpleaños</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($notes as $note)
                    <tr>
                        <td>{{ $note->title }}</td>
                        <td>{{ $note->description }}</td>
                        <td>
                            <a href="{{route('note.edit', $note->id)}}" class="editar">EDIT</a>
                    <form action="{{route('note.destroy', $note->id) }}" method="POST" style="display: inline;">
                        @method('DELETE')
                        @csrf
                        <input type="submit" class="DELETE" value="DELETE"/>
                    </form>
                </li>
            @endforeach
            </ul>
        </div>
</div>
@endsection
</html>