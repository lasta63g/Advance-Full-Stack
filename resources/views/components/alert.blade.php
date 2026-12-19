@props(['type' => 'success'])

@if(session($type))
    <div class="p-4 mb-4 rounded-lg border border-green-200 bg-green-50 text-green-800">
        {{ session($type) }}
    </div>
@endif
