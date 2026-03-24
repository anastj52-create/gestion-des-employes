<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employes=Employe::all();
        return view('employes.index',compact('employes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'registration_number'=>'required|numeric|unique:employes,registration_number',
            'fullname'=>'required|unique:employes,fullname',
            'depart'=>'required',
            'hire_date'=>'required',
            'phone'=>'required',
            'address'=>'required',
            'city'=>'required',
            'salaire'=>'required',
        ]);
        
        Employe::create($request->except('_token'));
        return to_route('employes.index')->with([
            'success'=>"Le employé a été ajouté avec succès."
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employe=Employe::where('registration_number',$id)->first();
        return view('employes.show',compact('employe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employe=Employe::where('registration_number',$id)->first();
        return view('employes.edit',compact('employe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employe=Employe::where("registration_number",$id)->first();
        $this->validate($request,[
            'registration_number'=>'required|numeric|unique:employes,id,'. $employe->registration_number,
            'fullname'=>'required|unique:employes,fullname,'.$employe->fullname,
            'depart'=>'required',
            'hire_date'=>'required',
            'phone'=>'required',
            'address'=>'required',
            'city'=>'required',
            'salaire'=>'required',
        ]);
        
        $employe->update($request->except('_token'));
        return to_route('employes.index')->with([
            'success'=>"Le employé a été modifié avec succès."
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employe=Employe::where("registration_number",$id)->first();
        $employe->delete();
        return to_route('employes.index')->with([
            'success'=>"Le employé a été supprimé avec succès."
        ]);

    }
    public function vacantion($id){
        $employe=Employe::where('registration_number',$id)->first();
        return view('employes.vacation',compact('employe'));
    }
    public function certificate($id){
        $employe=Employe::where('registration_number',$id)->first();
        return view('employes.work',compact('employe'));
    }
}
