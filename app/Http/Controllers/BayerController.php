<?php

namespace App\Http\Controllers;

use App\Models\Bayer;
use Illuminate\Http\Request;

class BayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $players =Bayer::orderBy('id','DESC')->get();
        return view('home', compact('players'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('addnew');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Bayer::create($request->all());
        return redirect('/home');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bayer $bayer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item =Bayer::find($id);
        return view('updateplayer', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $item=Bayer::find($id);
        $item->update([
            'name'=>$request->name ,
            'adres'=>$request->adres,
            'email'=>$request->email,
            'gender'=>$request->gender, 
            'phone'=>$request->phone,
            'bdate'=>$request->bdate,
        ]);

            return redirect('/home');
           
        }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $delplay =Bayer::find($id);
        $delplay->delete();
        return redirect('/home');
    }
}
