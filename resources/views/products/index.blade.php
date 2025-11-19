@extends('layouts.app')

@section('title', 'Productos')

@section('content')

<h1 class="text-3xl font-bold text-blue-600 mb-4">Productos</h1>

@if(session('success'))
    <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST" class="flex gap-2 mb-6">
    @csrf
    <input 
        type="text" 
        name="name" 
        placeholder="Nuevo producto"
        class="flex-1 border p-2 rounded"
        required
    >
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Añadir</button>
</form>

<ul class="space-y-3">
@foreach ($products as $product)
    <li class="flex justify-between bg-gray-50 p-3 border rounded">
        <span>{{ $product->name }}</span>

        <div class="flex gap-2">
            <a 
                href="{{ route('products.edit', $product) }}"
                class="bg-yellow-400 px-3 py-1 rounded"
            >Editar</a>

            <form action="{{ route('products.destroy', $product) }}" method="POST">
                @csrf
                @method('DELETE')
                <button 
                    class="bg-red-600 text-white px-3 py-1 rounded"
                    onclick="return confirm('¿Eliminar?')"
                >Eliminar</button>
            </form>
        </div>
    </li>
@endforeach
</ul>

@endsection
