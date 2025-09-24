@extends('layout.main')
 
@section('title', '- Booking')

@section('location')
  <x-page-label label="Dashboard / Booking" />
@endsection

@section('content')
    <x-main-container>

        <x-option-container label="Manage Booking">
            
            <x-admin-container>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2 w-full">

                    @foreach($types as $row)
                        <x-option-item 
                            icon="fa-solid fa-bed-pulse"
                            label="{{$row->description}}"
                            description="Book a {{$row->description}} schedule here"
                            link="/dashboard/booking/{{$row->id}}"
                        />
                    @endforeach
                </div>
                
            </x-admin-container>
            
        </x-option-container>

    </x-main-container>
@endsection