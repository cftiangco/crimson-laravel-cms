@props([
    'label' => '',
    'value' => '',
    'actionButton' => false,
    'actionButtonLabel' => 'Action',
    'actionButtonId' => 'action',
    'dataValue' => '',
    'actionButtonClass' => '',
    'type' => 'primary',
    'isEditor' => false 
])

<div class="flex gap-5 items-center justify-between border-b pb-1">
    <div class="flex gap-2">
        <p class="font-semibold text-gray-400">{{$label}}:</p>
        @if($isEditor)
            <pre>{!!$value!!}</pre>
        @else
            <p>{{$value}}</p>
        @endif
    </div>

    @if($actionButton)
        <button 
            id="{{$actionButtonId}}" 
            class="me-5 text-sm {{$type == 'primary' ? 'bg-black':'bg-red-500'}} text-white rounded px-2 py-1 text-bold hover:bg-gray-800 {{$actionButtonClass}}"
            data-value="{{$dataValue}}"
            >
            {{$actionButtonLabel}}
        </button>
    @endif
</div>