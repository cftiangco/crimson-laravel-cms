@extends('layout.main')
 
@section('title', '- Types')

@section('location')
  <x-page-label label="Dashboard / Utilities / Types / Edit" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Edit Types (Procedure)">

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
            
            <x-form-container method="POST" action="/dashboard/utilities/types/{{$type->id}}/edit">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{$type->id}}">
                <x-text-box label="Description" value="{{ $type->description }}" placeHolder="Description" name="description"/>
             
                <x-dropdown label="Type Status" name="type_status_id">
                    <x-dropdown-option 
                        label="Active"
                        :isSelected="$type->type_status_id == 1 ? 'selected':'' "   
                        value="1"/>
                    <x-dropdown-option 
                        label="Inactive"
                        :isSelected="$type->type_status_id == 2 ? 'selected':'' "    
                        value="2"/>
                </x-dropdown>

                <x-reg-submit-button 
                    label="Update"
                />

            </x-form-container>
            
        </x-option-container>

    </x-main-container>
@endsection