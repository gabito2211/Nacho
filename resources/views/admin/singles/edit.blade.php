<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar sencillo</h2></x-slot>
    <div class="py-8"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 shadow sm:rounded-lg">
        @if ($errors->any()) <div class="mb-4 p-3 bg-red-100 text-red-800 rounded"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div> @endif
        <form method="POST" action="{{ route('admin.singles.update',$single) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.singles._form', ['button' => 'Guardar cambios', 'single' => $single])
        </form>
    </div></div></div>
</x-app-layout>
