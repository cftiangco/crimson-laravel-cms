@extends('layout.main')
 
@section('title', '- Dashboard')

@section('location')
    <div class="w-full h-12 bg-gray-100 flex items-center">
        <h4 class="ms-4 tracking-wide font-semibold text-gray-500 text-sm">Dashboard / Doctors / View</h4>
    </div>
@endsection

@section('content')
    <x-main-container>
        <x-option-container :label="$doctor->id . ' : ' . $doctor->lastname . ', ' . $doctor->firstname . ' ' . $doctor->middlename , ">
        
            <x-container>
                <x-heading title="Personal Information">
                     
                    <x-information 
                        label="Specialization"
                        :value="$doctor->specialization"
                    />

                    <x-information 
                        label="Gender"
                        :value="$doctor->gender == 1 ? 'Male':'Female'"
                    />

                    <x-information 
                        label="Email"
                        :value="$doctor->email"
                    />

                    <x-information 
                        label="Contact Number"
                        :value="'+63' . $doctor->contactNo"
                    />


                </x-heading>
                
                    
            </x-container>
   
            
        </x-option-container>
    </x-main-container>
@endsection