@extends('layout.main')
 
@section('title', '- Doctors')

@section('location')
  <x-page-label label="Dashboard / Doctor / Edit" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Edit Doctor">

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
            
            <x-form-container method="POST" action="/dashboard/doctors/{{$doctor->id}}/edit">
                @csrf
                @method('PUT')
                <input type="hidden" value="{{$doctor->id}}" name="id">
                <x-field-container>
                    <x-text-box label="First Name" value="{{ $doctor->firstname }}" placeHolder="First Name" name="firstname"/>
                    <x-text-box label="Middle Name" value="{{ $doctor->middlename }}" placeHolder="Middle Name" name="middlename"/>
                    <x-text-box label="Last Name" value="{{ $doctor->lastname }}" placeHolder="Middle Name" name="lastname"/>
                </x-field-container>

                <x-field-container>
                    
                    <x-dropdown label="Gender" name="gender">
                        <x-dropdown-option
                            :isSelected="$doctor->gender == 1 ? 'selected':'' "   
                            label="Male" 
                            value="1"/>
                        <x-dropdown-option 
                            label="Female"
                            :isSelected="$doctor->gender == 2 ? 'selected':'' "   
                            value="2"/>
                    </x-dropdown>

                    <x-text-box label="Contact No" value="{{ $doctor->contactNo }}" placeHolder="Contact No" name="contactNo"/>
                    <x-text-box label="Email" value="{{ $doctor->email }}" placeHolder="Email" name="email" type="email"/>
                </x-field-container>

                <x-field-container>
                    <x-dropdown label="Specialization" name="specialization_id">
                        @foreach($specializations as $row)
                            <x-dropdown-option 
                                label="{{$row->description}}" 
                                value="{{$row->id}}"
                                :isSelected="$doctor->doctor_status_id == $row->id ? 'selected':'' "   
                            />
                        @endforeach
                    </x-dropdown>

                    <x-dropdown label="Doctor Status" name="doctor_status_id">
                        <x-dropdown-option 
                            label="Active"
                            :isSelected="$doctor->doctor_status_id == 1 ? 'selected':'' "   
                            value="1"/>
                        <x-dropdown-option 
                            label="Inactive"
                            :isSelected="$doctor->doctor_status_id == 2 ? 'selected':'' "    
                            value="2"/>
                    </x-dropdown>

                </x-field-container>

                <x-reg-submit-button 
                    label="Update"
                />

            </x-form-container>
            
        </x-option-container>

    </x-main-container>
@endsection