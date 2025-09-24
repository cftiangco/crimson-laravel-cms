<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Specialization;

class SpecializationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $specializations = Specialization::join('specialization_status','specializations.specialization_status_id','=','specialization_status.id')
        ->get(['specializations.*','specialization_status.description as status']);
    
         return view('dashboard.specializations.list',compact('specializations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.specializations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $model = new Specialization();

        $request->validate([
            'description' => ['required','max:100','min:2','regex:/^[a-zA-Z0-9\s]+$/'],
            'specialization_status_id' => ['required'],
        ]);

        $model->description = $request->description;
        $model->specialization_status_id = $request->specialization_status_id;
        $model->save();

        return redirect("/dashboard/utilities/specializations/list")->withSuccess('Record has been successfully saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $specialization = Specialization::find($id);
        return view('dashboard.specializations.edit',compact('specialization'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model = Specialization::find($id);

        $request->validate([
            'description' => ['required','max:100','min:2','regex:/^[a-zA-Z0-9\s]+$/'],
            'specialization_status_id' => ['required'],
        ]);

        $model->description = $request->description;
        $model->specialization_status_id = $request->specialization_status_id;
        $model->update();

        return redirect("/dashboard/utilities/specializations/list")->withSuccess('Record has been successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
