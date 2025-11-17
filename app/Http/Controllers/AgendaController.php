<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
   public function index()
    {
        $data = Agenda::latest()->get();
        return view('agenda.index', compact('data'));
    }

    public function create()
    {
        return view('agenda.create');
    }

    public function store(Request $request)
    {
        Agenda::create($request->all());
        return redirect('/agenda')->with('success', 'Agenda berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $a = Agenda::find($id);
        return view('agenda.edit', compact('a'));
    }

    public function update(Request $request, $id)
    {
        Agenda::find($id)->update($request->all());
        return redirect('/agenda')->with('success', 'Agenda berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Agenda::destroy($id);
        return back()->with('success', 'Agenda berhasil dihapus!');
    }

    public function cetak()
    {
        $data = Agenda::all();
        return view('agenda.cetak', compact('data'));
    }
}
