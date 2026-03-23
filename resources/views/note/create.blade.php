@extends('layouts.app')

@section('content')
<h1 class="titulo1" >Añadir cliente</h1>
<div class="v1">
   
    <a href="{{route ('note.index')}}" class="atras">Back</a>
    <form method="POST" action="{{route('note.store')}}">
        @csrf
        <label class="n1">Nombre</label>
        <input type="text" name="title" class="nombre"/>

        <label class="a2">Apellido</label>
        <input type="text" name="description" class="apellido"/>

        <label class="done">Done:</label>
        <select name="done" class="done">
            <option value="0">False</option>
            <option value="1">True</option>
        </select>

        <label class="c1">Cumpleaños:</label>
        <input type="text" name="author" class="cumpleaños"/>

        <input type="submit" value="Create" class="agregar"/>

    </form>
</div>
@endsection
