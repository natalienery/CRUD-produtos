@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
    <h1>Editar Produto</h1>

    <form action="{{ route('produtos.update', $produto->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nome:</label>
            <input type="text" name="nome" value="{{ $produto->nome }}" required>
        </div>

        <div class="form-group">
            <label>Preço (R$):</label>
            <input type="number" step="0.01" name="preco" value="{{ $produto->preco }}" required>
        </div>

        <div class="form-group">
            <label>Descrição:</label>
            <textarea name="descricao" rows="3">{{ $produto->descricao }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        <a href="{{ route('produtos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection