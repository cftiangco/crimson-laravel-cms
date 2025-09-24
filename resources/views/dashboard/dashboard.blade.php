@extends('layout.main')
 
@section('title', '- Dashboard')

@section('location')
    <div class="w-full h-12 bg-gray-100 flex items-center">
        <h4 class="ms-4 tracking-wide font-semibold text-gray-500 text-sm">Dashboard</h4>
    </div>
@endsection

@section('content')
    <x-main-container>
        <x-option-container label="Dashboard">
            <x-admin-container>

               <div class="w-full grid grid-cols-1 gap-1 md:grid-cols-2 md:gap-2">

                    @foreach($types as $row)
                        <x-dashboard-card 
                            label="{{$row->description}}"
                            overall="{{$row->overall}}"
                            confirmed="{{$row->confirmed}}"
                            cancelled="{{$row->cancelled}}"
                            others="{{$row->others}}"
                            total="{{$row->total}}"
                        />
                    @endforeach
                
               </div>
                
            </x-admin-container>
            
        </x-option-container>
    </x-main-container>
@endsection