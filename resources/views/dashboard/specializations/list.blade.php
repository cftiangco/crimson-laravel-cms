@extends('layout.main')
 
@section('title', '- Sections')

@section('location')
  <x-page-label label="Dashboard / Utilities / Specialization / List" />
@endsection

@section('content')
    <x-main-container>
        <x-option-container label="Specialization">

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
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($specializations as $row)
                            <tr class="hover:bg-gray-200">
                                <td>{{ $row->description }}</td>
                                <td>{{ $row->status }}</td>

                                <td class="flex gap-1 flex-col">
                                    <x-action-link 
                                        link="/dashboard/utilities/specializations/{{$row->id}}/edit" 
                                        type="edit"/>
                                </td>
                           
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
        </x-option-container>

    </x-main-container>
@endsection