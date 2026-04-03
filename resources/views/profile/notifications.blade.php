<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notificaciones') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @forelse($notifications as $notification)
                        <div class="flex items-center justify-between py-4 border-b border-gray-200 last:border-0 {{ is_null($notification->read_at) ? 'bg-blue-50' : '' }}">
                            <div>
                                <p class="text-gray-800 font-medium">{{ $notification->data['product_name'] ?? $notification->data['message'] ?? 'Notificación' }}</p>
                                <p class="text-sm text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                            @if(is_null($notification->read_at))
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        Marcar como leída
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-sm">Leída</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No tienes notificaciones</p>
                    @endforelse

                    <div class="mt-4">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
