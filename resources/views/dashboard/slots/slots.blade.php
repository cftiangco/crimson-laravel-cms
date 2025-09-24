@extends('layout.main')
 
@section('title', '- Sections')

@section('location')
  <x-page-label label="Dashboard / Utilities / Slots / List" />
@endsection

@section('content')
    <x-main-container>
        <x-option-container label="Slots">

            @if(Session::has('success'))
                <div class="mt-5">
                    <p class="text-green-500">{!! Session::get('success') !!}</p>
                </div>
            @endif

            @if(Session::has('fail'))
                <div class="mt-5">
                    <p class="text-red-500">{!! Session::get('fail') !!}</p>
                </div>
            @endif
            
            <div class="w-full">
                <table id="data-table" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>Procedure</th>
                            <th>Date</th>
                            <th>Slots</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($slots as $row)
                            <tr class="hover:bg-gray-200">
                                <td>{{ $row->description }}</td>
                                <td>{{ date("m/d/Y",strtotime($row->schedule_date)) }}</td>
                                <td>{{ $row->number_of_slots }} / {{$row->occupied}}</td>
                                <td>
                                    @if(Session::get('user')['user_role_id'] == 1)
                                        <x-action-link 
                                            link="/dashboard/utilities/slots/{{$procedureId}}/list/{{$row->id}}/edit" 
                                            type="edit"/>
                                    @endif
                                    <x-action-link 
                                        link="/dashboard/utilities/slots/{{$procedureId}}/list/{{$row->id}}" 
                                        type="view"/>
                                </td>                        
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Procedure</th>
                            <th>Description</th>
                            <th>No. of Slots</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
        </x-option-container>

    </x-main-container>
@endsection