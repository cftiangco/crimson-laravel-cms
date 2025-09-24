<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Helpers\Helper;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all();
        return view('dashboard.patients.list',['patients' => $patients]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'firstname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'lastname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'contactNo' => ['required', 'max:10','regex:/^[0-9]{1,20}$/'],
            'gender' => ['required'],
            'address' => ['required','max:255'],
            'birthday' => ['required','date','date_format:Y-m-d'],
        ]);

        $model = new Patient;
        $model->firstname = $request->firstname;
        $model->middlename = $request->middlename;
        $model->lastname = $request->lastname;
        $model->email = $request->email;
        $model->contactNo = $request->contactNo;
        $model->gender = $request->gender;
        $model->birthday = $request->birthday;
        $model->address = $request->address;
        $model->slug = uniqid('P-');
        $model->save();

        return redirect("/dashboard/patients/list")->withSuccess('Record has been successfully saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $patient = Patient::where('slug',$id)->first();
        return view('dashboard.patients.view',['patient' => $patient]);
    }

    /**\\\
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        if(Helper::isAdmin()) {
            $patient = Patient::where('slug',$id)->first();
            return view('dashboard.patients.edit',['patient' => $patient]);
        }
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model = Patient::where('slug',$id)->first();
        $request->validate([
            'firstname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'lastname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'contactNo' => ['required', 'max:10','regex:/^[0-9]{1,20}$/'],
            'gender' => ['required'],
            'address' => ['required','max:255'],
            'birthday' => ['required','date','date_format:Y-m-d'],
        ]);
        $model->firstname = $request->firstname;
        $model->middlename = $request->middlename;
        $model->lastname = $request->lastname;
        $model->email = $request->email;
        $model->contactNo = $request->contactNo;
        $model->gender = $request->gender;
        $model->birthday = $request->birthday;
        $model->address = $request->address;
        $model->update();
        return redirect("/dashboard/patients/list")->withSuccess('Record has been successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
