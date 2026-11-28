<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sencillos</h2>
            <a href="{{ route('admin.singles.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">Nuevo sencillo</a>
        </div>
    </x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('status')) <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div> @endif
        <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50"><tr>
                    <th class="p-3 text-left">Título</th><th class="p-3">Género</th><th class="p-3">Fecha</th><th class="p-3">Estado</th><th class="p-3">Acciones</th>
                </tr></thead>
                <tbody>
                @forelse($singles as $single)
                    <tr class="border-t">
                        <td class="p-3 font-medium">{{ $single->title }}</td>
                        <td class="p-3 text-center">{{ $single->genre }}</td>
                        <td class="p-3 text-center">{{ optional($single->released_at)->format('Y-m-d') }}</td>
                        <td class="p-3 text-center">
                            <span class="px-2 py-1 rounded text-xs {{ $single->is_published ? 'bg-green-100 text-green-800':'bg-gray-100 text-gray-700' }}">{{ $single->is_published ? 'Publicado':'Borrador' }}</span>
                        </td>
                        <td class="p-3 text-center space-x-2">
                            <a href="{{ route('admin.singles.edit',$single) }}" class="text-indigo-600">Editar</a>
                            <form method="POST" action="{{ route('admin.singles.destroy',$single) }}" class="inline" onsubmit="return confirm('¿Eliminar sencillo?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-4" colspan="5">No hay sencillos aún.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div></div>
</x-app-layout>
