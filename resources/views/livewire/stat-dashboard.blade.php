<div class="p-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($stats as $stat)
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 @if($stat['color'] == 'blue') border-blue-500 @elseif($stat['color'] == 'green') border-green-500 @elseif($stat['color'] == 'purple') border-purple-500 @elseif($stat['color'] == 'orange') border-orange-500 @endif">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">{{ $stat['title'] }}</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stat['value'] }}</p>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <span class="@if($stat['color'] == 'blue') text-blue-600 @elseif($stat['color'] == 'green') text-green-600 @elseif($stat['color'] == 'purple') text-purple-600 @elseif($stat['color'] == 'orange') text-orange-600 @endif text-sm font-semibold">
                        View Details →
                    </span>
                </div>
            </div>
        @endforeach
    </div>
</div>
