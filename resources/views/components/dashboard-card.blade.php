@props([
    'label' => '',
    'overall' => 0,
    'confirmed' => 0,
    'cancelled' => 0,
    'others' => 0,
    'total' => 0,
])

<div class="border p-5 rounded shadow cursor-pointer">
    <div class="border-b pb-1 flex items-center justify-between">
        <div class="flex justify-start gap-2 items-center">
            <div class="h-12 w-12 border bg-red-500 rounded-full text-center items-center flex justify-center font-bold text-white">{{$label[0]}}</div>
            <h2 class="text-2xl font-bold text-gray-700">{{$label}}</h2>
        </div>
        <h2 class="text-xl text-gray-600 font-semibold">{{$overall}}</h2>
    </div>
    <div class="flex justify-between items-center border-b pb-1">
        <h2 class="font-bold text-lg text-gray-600">Today</h2>
        <div class="flex flex-col items-center justify-center">
            <h5>Confirmed</h5>
            <h6>{{$confirmed}}</h6>
        </div>
        <div class="flex flex-col items-center justify-center">
            <h5>Cancelled</h5>
            <h6>{{$cancelled}}</h6>
        </div>
        <div class="flex flex-col items-center justify-center">
            <h5>Others</h5>
            <h6>{{$others}}</h6>
        </div>
    </div>
    <div class="flex justify-between gap-2 items-center">
        <h2 class="text-sm text-gray-700">Total appointment today</h2>
        <h4>{{$total}}</h4>
    </div>
</div>