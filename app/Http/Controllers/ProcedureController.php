<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Procedure;


class ProcedureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $procedures = Procedure::join('procedure_status','procedures.procedure_status_id','=','procedure_status.id')
        ->get(['procedures.*','procedure_status.description as status']);
    
         return view('dashboard.procedures.list',compact('procedures'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.procedures.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $model = new Procedure;

        $request->validate([
            'description' => ['required','max:100','min:2','regex:/^[a-zA-Z0-9\s]+$/'],
            'procedure_status_id' => ['required'],
        ]);

        $model->description = $request->description;
        $model->procedure_status_id = $request->procedure_status_id;
        $model->save();

        return redirect("/dashboard/utilities/procedures/list")->withSuccess('Record has been successfully saved');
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
        $procedure = Procedure::find($id);
        return view('dashboard.procedures.edit',compact('procedure'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model = Procedure::find($id);

        $request->validate([
            'description' => ['required','max:100','min:2','regex:/^[a-zA-Z0-9\s]+$/'],
            'procedure_status_id' => ['required'],
        ]);

        $model->description = $request->description;
        $model->procedure_status_id = $request->procedure_status_id;
        $model->update();

        return redirect("/dashboard/utilities/procedures/list")->withSuccess('Record has been successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
