@extends('layout.main')
 
@section('title', '- Doctors')

@section('location')
  <x-page-label label="Dashboard / Doctors" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Manage Doctors">
            
            <x-admin-container>

                <x-option-item 
                    icon="fa-solid fa-list"
                    label="Doctors"
                    description="This will list all Doctors"
                    link="/dashboard/doctors/list"
                />

                @if(Session::get('user')['user_role_id'] == 1)
                    <x-option-item 
                        icon="fa-solid fa-plus"
                        label="Add Doctor"
                        description="Add a new Doctor here"
                        link="/dashboard/doctors/create"
                    />
                @endif
         
                
            </x-admin-container>
            
        </x-option-container>

    </x-main-container>
@endsection