@props(['headers' => [], 'striped' => true, 'hover' => true])

@php
    $baseClasses = 'min-w-full divide-y divide-gray-200 dark:divide-gray-700';
    $tableClasses = $baseClasses;
    
    if ($striped) {
        $tableClasses .= ' bg-white dark:bg-gray-800';
    }
    
    if ($hover) {
        $tableClasses .= ' hover:bg-gray-50 dark:hover:bg-gray-700';
    }
@endphp

<div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
    <div class="overflow-x-auto">
        <table class="{{ $tableClasses }}">
            @if(!empty($headers))
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        @foreach($headers as $header)
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                {{ $header }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>

