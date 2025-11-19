@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')

<h1 class="text-2xl font-bold text-blue-600 mb-4">Editar producto</h1>

<form action="{{ route('products.update', $product) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block mb-1">Nombre:</label>
        <input 
            type="text" 
            name="name" 
            value="{{ $product->name }}"
            class="w-full border p-2 rounded"
            required
        >
    </div>

    <div class="flex justify-between">
        <a href="{{ route('products.index') }}" class="bg-gray-400 px-4 py-2 rounded text-white">
            Volver
        </a>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Actualizar
        </button>
    </div>
</form>

@endsection
