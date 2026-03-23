<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;    

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::all();
        $notes= Note::where('done','==','0')->get();
        return view('note.index',["notes" => $notes]);

    }   

    public function create()
    {
        return view('note.create');
        // $note = new Note;
        // $note->title = "Titulo #4";
        // $note->description = "Descripcion de nota nuemrio 4";
        // $note->done=0;
        // $note->author="Leinny";
        // $note->save();

        // Note::create([
        //     "title" => "titutlo5",
        //     "description" => "descripcion de nota numero 5",
        //     "done" => 0,
        //     "author" => ""
            
           
        // ]);

        // 
return redirect()->route('note.index');

    }
    public function store(request $request)
    {
        Note::create([
        "title" => "$request->title",
        "description" => "$request->description",
        "done" => "$request->done",
        "author" => "$request->author"
        ]);

        return redirect()->route('note.index');
    }
    public function edit($note)
    {
        $myNote= Note ::find($note);
        return view('note.edit',["note" => $myNote]);


    }
    public function update (Request $request, Note $note)
    {   
        $note->update($request->all());
        return redirect ()->route('note.index');    

    }
    public function destroy (Request $request, Note $note)
    {
        $note ->delete();
        return redirect ()->route('note.index');
    
       

    }

    
}

