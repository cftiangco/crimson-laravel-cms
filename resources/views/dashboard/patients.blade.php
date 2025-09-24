@extends('layout.main')
 
@section('title', '- Patients')

@section('location')
  <x-page-label label="Dashboard / Patients" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Manage Patients">
            
            <x-admin-container>

                <x-option-item 
                    icon="fa-solid fa-list"
                    label="Patients"
                    description="This will list all Patients"
                    link="/dashboard/patients/list"
                />

                <x-option-item 
                    icon="fa-solid fa-plus"
                    label="Add Patient"
                    description="Add a new Patient here"
                    link="/dashboard/patients/create"
                />
                
            </x-admin-container>
            
        </x-option-container>

    </x-main-container>
@endsection