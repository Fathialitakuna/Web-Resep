<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    //READ
    //view data di table
    public function index()
    {
        $resep = Resep::all(); // ambil semua data dari tabel 'reseps'
        return view('resep', compact('resep'));
    }

    //CREATE
    //view form untuk memasukan data
    public function create()
    {
        return view('form'); // ganti dengan nama view form kamu
    }

    //function store agar data dari form bisa masuk ke database
    public function store(Request $request)
    { //mengisi kolom.  

        // dd($request);
        $request->validate(
            [
                'title'   => 'required|string|max:255',
                'content' => 'required|string',
                'date'    => 'required|date',
                'by'      => 'required|string|max:100',
            ],
            [
                'title.required'   => 'Judul harus diisi',
                'content.required' => 'Isi resep harus diisi',
                'date.required'    => 'Tanggal harus diisi',
                'date.date'        => 'Format tanggal tidak valid',
                'by.required'      => 'Nama pembuat harus diisi',
            ]
        );
        Resep::create([ // create resep
            'title'   => $request->title,
            'content' => $request->content,
            'date'    => $request->date,
            'by'      => $request->by,
        ]);
        
        //return redirecrt untuk menarik halaman index (biasanya tampilan table) ketika klik submit di halaman form
        return redirect()->route('reseps.index'); //mengarahkan URL
    }

    //UPDATE
    //untk edit agar bs dapetin data id dan redirect ke form (formnya di file edit_resep)
    public function edit($id){
        $resep = Resep::find($id);
        return view('edit_resep', compact('resep'));
    }

    //method update di controller untuk mengisi data baru dan memperbarui data/menyimpan data baru
    public function update (Request $request, $id){
        $resep = Resep::find($id);
        $resep->title = $request->title; //minta nama
        $resep->content = $request->content;
        $resep->date = $request->date;
        $resep->by = $request->by;
        $resep->save(); //menyimpan data ulang
        return redirect()->route('reseps.index'); //mengarahkan URL
    }

    //DELETE
    public function delete($id){
        $resep = Resep::find($id);
        $resep->delete(); 
        return redirect()->route('reseps.index');
    }

}
