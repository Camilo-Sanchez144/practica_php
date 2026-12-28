@props(['type' => 'Info'])
@php
    switch ($type) {
        case 'Info':
            $class = 'text-blue-800 rounded-lg bg-blue-50';
            break;
        case 'Danger':
            $class = 'text-red-800 rounded-lg bg-red-50';
            break;
        case 'Success':
            $class = 'text-green-800 rounded-lg bg-green-50';
            break;
        case 'Warning':
            $class = 'text-yellow-800 rounded-lg bg-yellow-50';
            break;
        case 'Dark':
            $class = 'text-gray-800 rounded-lg bg-gray-100';
            break;
        default:
            $class = 'text-blue-800 rounded-lg bg-blue-50';
            break;
    }
@endphp
<div {{ $attributes->merge(['class' => 'p-4 mb-4 text-sm' . $class])}} role="alert">
  <span class="font-medium">{{$title ?? 'Info Alert!'}}</span> {{$slot}}
</div>