<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Helpers\Helper;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors = Doctor::join('doctor_status','doctors.doctor_status_id','=','doctor_status.id')
        ->join('specializations','doctors.specialization_id','=','specializations.id')
        ->get(['doctors.*','doctor_status.description as status','specializations.description as specialization']);

        return view('dashboard.doctors.list',compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(Helper::isAdmin()) {
            $specializations = Specialization::where('specialization_status_id',1)->get();
            return view('dashboard.doctors.create',compact('specializations'));
        }
        return redirect()->back();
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
            'specialization_id' => ['required'],
            'doctor_status_id' => ['required'],
        ]);

        $model = new Doctor;
        $model->firstname = $request->firstname;
        $model->middlename = $request->middlename;
        $model->lastname = $request->lastname;
        $model->email = $request->email;
        $model->contactNo = $request->contactNo;
        $model->specialization_id = $request->specialization_id;
        $model->doctor_status_id = $request->doctor_status_id;
        $model->slug = uniqid('D-');
        $model->gender = $request->gender;
        $model->save();

        return redirect("/dashboard/doctors/list")->withSuccess('Record has been successfully saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $doctor = Doctor::join('doctor_status','doctors.doctor_status_id','=','doctor_status.id')
        ->join('specializations','doctors.specialization_id','=','specializations.id')
        ->where('doctors.id',$id)
        ->first(['doctors.*','doctor_status.description as status','specializations.description as specialization']);

        return view('dashboard.doctors.view',compact('doctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if(Helper::isAdmin()) {
            $doctor = Doctor::where('id',$id)->first();
            $specializations = Specialization::all();
            return view('dashboard.doctors.edit',['doctor' => $doctor,'specializations' => $specializations]);
        }
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'firstname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'lastname' => ['required', 'max:30','regex:/^[a-zA-Z\s]+$/'],
            'contactNo' => ['required', 'max:10','regex:/^[0-9]{1,20}$/'],
            'specialization_id' => ['required'],
            'doctor_status_id' => ['required'],
        ]);

        $model = Doctor::find($id);
        $model->firstname = $request->firstname;
        $model->middlename = $request->middlename;
        $model->lastname = $request->lastname;
        $model->email = $request->email;
        $model->contactNo = $request->contactNo;
        $model->specialization_id = $request->specialization_id;
        $model->doctor_status_id = $request->doctor_status_id;
        $model->gender = $request->gender;
        $model->update();

        return redirect("/dashboard/doctors/list")->withSuccess('Record has been successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
