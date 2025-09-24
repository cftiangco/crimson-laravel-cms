@extends('layout.main')
 
@section('title', '- Doctors')

@section('location')
  <x-page-label label="Dashboard / Doctor / Create" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Create New Doctor">

            @if ($errors->any())
                <div class="mt-5">
                @foreach($errors->all() as $err)
                    <p class="text-red-500">{{$err}}</p>
                @endforeach
                </div>
            @endif

            @if(Session::has('success'))
                <div class="mt-5">
                    <p class="text-green-500">{!! Session::get('success') !!}</p>
                </div>
            @endif
            
            <x-form-container method="POST" action="/dashboard/doctors/create">
                @csrf

                <x-field-container>
                    <x-text-box label="First Name" value="{{ old('firstname') }}" placeHolder="First Name" name="firstname"/>
                    <x-text-box label="Middle Name" value="{{ old('middlename') }}" placeHolder="Middle Name" name="middlename"/>
                    <x-text-box label="Last Name" value="{{ old('lastname') }}" placeHolder="Middle Name" name="lastname"/>
                </x-field-container>

                <x-field-container>
                    
                    <x-dropdown label="Gender" name="gender">
                        <x-dropdown-option label="Male" value="1"/>
                        <x-dropdown-option label="Female" value="2"/>
                    </x-dropdown>
                    
                    <x-contact-textbox 
                        label="Contact No." 
                        value="{{ old('contactNo') }}" 
                        placeHolder="Contact No" 
                        name="contactNo"
                        :withIcon="true"
                    >
                        <span class="text-gray-600 text-md w-2">+63</span>
                    </x-contact-textbox>
                    <x-text-box label="Email" value="{{ old('email') }}" placeHolder="Email" name="email" type="email"/>
                </x-field-container>

                <x-field-container>
                    <x-dropdown label="Specialization" name="specialization_id">
                        @foreach($specializations as $row)
                            <x-dropdown-option label="{{$row->description}}" value="{{$row->id}}"/>
                        @endforeach
                    </x-dropdown>

                    <x-dropdown label="Doctor Status" name="doctor_status_id">
                        <x-dropdown-option label="Active" value="1"/>
                        <x-dropdown-option label="Inactive" value="2"/>
                    </x-dropdown>

                </x-field-container>

                <x-reg-submit-button 
                    label="Submit"
                />

            </x-form-container>
            
        </x-option-container>

    </x-main-container>
@endsection