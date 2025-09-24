@extends('layout.main')
 
@section('title', '- Booking')

@section('location')
  <x-page-label label="Dashboard / Booking / {{$type->description}}" />
@endsection

@section('content')
    <x-main-container>
        <x-option-container label="{{$type->description}}" :linkButtonShow="true" linkButtonLabel="Add Schedule" linkButtonLocation="/dashboard/booking/{{$type->id}}/new">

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
            
            <div class="w-full overflow-y-auto md:overflow-y-visible">
                <table id="data-table" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($list as $row)
                            <tr class="hover:bg-gray-200">
                                <td>{{ $row->id }}</td>
                                <td>{{ $row->patient }}</td>
                                <td>{{ date("m/d/Y",strtotime($row->schedule_date)) }}</td>
                                <td>{{ $row->stime }}</td>
                                <td>{{ $row->etime }}</td>
                                <td>{{ $row->status }}</td>
                                <td class="flex gap-1 flex-col">
                                    <x-action-link 
                                        link="/dashboard/booking/{{$row->type_id}}/edit/{{$row->id}}" 
                                        type="edit"/>
                                    <x-action-link 
                                    link="/dashboard/booking/{{$row->type_id}}/view/{{$row->id}}" 
                                        type="view"/>
                               </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Booking ID</th>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
        </x-option-container>

    </x-main-container>
@endsection