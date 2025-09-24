@extends('layout.main')
 
@section('title', '- Dashboard')

@section('location')
    <div class="w-full h-12 bg-gray-100 flex items-center">
        <h4 class="ms-4 tracking-wide font-semibold text-gray-500 text-sm">Dashboard</h4>
    </div>
@endsection

@section('content')
    <x-main-container>
        <x-option-container label="Today's Queue">
                    
            @foreach($typesWithBooking as $row)
                <x-admin-container>
                    <div class="w-full overflow-x-auto lg:overflow-x-clip sm:-mx-6 lg:-mx-8">
                        <div class="bg-red-500 w-fit px-3 py-1 rounded cursor-pointer hover:bg-gray-500">
                            <h2 class="text-sm font-bold text-white">{{$row->description}}</h2>
                        </div>
                        @if($row->data)
                            <table class="min-w-full text-left text-sm font-light mt-3 table-schedule">
                                <thead class="border bg-gray-400 font-medium dark:border-neutral-500 rounded">
                                    <tr class="text-gray-100">
                                        <th scope="col" class="px-6 py-1">Booking ID</th>
                                        <th scope="col" class="px-6 py-1">Patient</th>
                                        <th scope="col" class="px-6 py-1">Date</th>
                                        <th scope="col" class="px-6 py-1">Time</th>
                                        <th scope="col" class="px-6 py-1">Procedure</th>
                                        <th scope="col" class="px-6 py-1">Doctor</th>
                                        <th scope="col" class="px-6 py-1">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($row->data as $data)
                                        <tr class="hover:bg-gray-100 cursor-pointer btn-view" data-book-id="{{$data->id}}" data-type-id="{{$row->id}}">
                                            <td class="whitespace-nowrap px-6 py-1 font-medium">{{$data->id}}</td>
                                            <td class="whitespace-nowrap px-6 py-1 font-medium">({{$data->patient_id}}) {{strtoupper($data->patient_name)}}</td>
                                            <td class="whitespace-nowrap px-6 py-1">{{$data->schedule}}</td>
                                            <td class="whitespace-nowrap px-6 py-1">{{$data->stime}} to {{$data->etime}}</td>
                                            <td class="whitespace-nowrap px-6 py-1">{{ $data->doctor ? 'Dr. ' . strtoupper($data->doctor):'N/A'}}</td>
                                            <td class="whitespace-nowrap px-6 py-1">{{$data->procedure}}</td>
                                            <td class="whitespace-nowrap px-6 py-1 font-medium">{{$data->status}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                           <div class="w-full bg-gray-100 rounded bg-opacity-25 mt-4 p-2">
                                <h4 class="text-center font-semibold text-gray-400 rounded text-sm">There's no available appointment(s) for {{$row->description}}.</h4>
                           </div>
                        @endif
                        
                    </div>
                </x-admin-container>
            @endforeach
            
        </x-option-container>
    </x-main-container>
@endsection

@section('js')
<script>
    $(document).ready(function() {


        $(".table-schedule").on("click", ".btn-view", function() {
            console.log(`clicked`);
            let bookId = $(this).data("book-id");
            let typeId = $(this).data("type-id");
            window.location.href = `/dashboard/booking/${typeId}/view/${bookId}`;
        });

    });
</script>
@endsection