@extends('layouts.app')
@section('content')
<h1 class="titulo1">Formulario</h1>
<a href="{{route ('note.index')}}">Back</a>
<form method="POST" action="{{route('note.update', $note->id)}}">
    @method('PUT')
    @csrf
    <label class="n1">Nombre</label>
    <input type="text" name="title" value="{{$note->title}}" class="n1"/>

    <label class="a2">Apellido</label>
    <input type="text" name="description" value="{{$note->description}}" class="a2"/>

    <label class="c1">Cumpleaños</label>
    <input type="text" name="author" value="{{$note->author}}" class="c1"/>

    <label class="c1">Done:</label>
    <select name="done">
        <option value="0">False</option>
        <option value="1">True</option>
    </select>

    <label class="c1">Author:</label>
    <input type="text" name="author" value="{{$note->author}}"/>

    <input type="submit" value="Update"/>

</form>
@endsection
