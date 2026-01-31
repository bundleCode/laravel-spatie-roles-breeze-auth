@props(['type', 'message', 'timeout' => '3000'])
@if (session()->has($type))
    <div class="p-4 mb-4 text-gray-900 {{ $type == 'success' ? 'bg-green-200 text-green-800 border border-green-400' : 'bg-red-200 text-red-800 border border-red-400' }} "
        x-data="{ show: true }" x-init="setTimeout(() => show = false, {{ $timeout }})" x-show="show">
        {{ $message }}
    </div>
@endif
