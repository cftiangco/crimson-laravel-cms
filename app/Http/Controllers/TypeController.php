<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Type;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $types = Type::join('type_status','types.type_status_id','=','type_status.id')
            ->get(['types.*','type_status.description as status']);
        
        return view('dashboard.types.list',['types' => $types]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $model = new Type;

        $request->validate([
            'description' => ['required','max:100','min:2','regex:/^[a-zA-Z0-9\s]+$/'],
            'type_status_id' => ['required'],
        ]);

        $model->description = $request->description;
        $model->type_status_id = $request->type_status_id;
        $model->save();

        return redirect("/dashboard/utilities/types/list")->withSuccess('Record has been successfully saved');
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
        $type = Type::find($id);
        return view('dashboard.types.edit',['type' => $type]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model = Type::find($id);

        $request->validate([
            'description' => ['required','max:100','min:2','regex:/^[a-zA-Z0-9\s]+$/'],
            'type_status_id' => ['required'],
        ]);

        $model->description = $request->description;
        $model->type_status_id = $request->type_status_id;
        $model->update();

        return redirect("/dashboard/utilities/types/list")->withSuccess('Record has been successfully updated');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
