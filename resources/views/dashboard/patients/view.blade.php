@extends('layout.main')
 
@section('title', '- Dashboard')

@section('location')
    <div class="w-full h-12 bg-gray-100 flex items-center">
        <h4 class="ms-4 tracking-wide font-semibold text-gray-500 text-sm">Dashboard / Patients / View</h4>
    </div>
@endsection

@section('content')
    <x-main-container>
        <x-option-container :label="$patient->id . ' : ' . $patient->lastname . ', ' . $patient->firstname . ' ' . $patient->middlename , ">
        
            <x-container>
                <x-heading title="Personal Information"> 
                    <x-information 
                        label="Gender"
                        :value="$patient->gender == 1 ? 'Male':'Female'"
                    />

                    <x-information 
                        label="Email"
                        :value="$patient->email"
                    />

                    <x-information 
                        label="Contact Number"
                        :value="'+63' . $patient->contactNo"
                    />

                    <x-information 
                        label="Address"
                        :value="$patient->address"
                    />


                </x-heading>
                
                    
            </x-container>
   
            
        </x-option-container>
    </x-main-container>
@endsection