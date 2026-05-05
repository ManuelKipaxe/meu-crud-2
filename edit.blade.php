cat > resources/views/produtos/edit.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Editar Produto')
@section('content')

<div class="page-header">
  <h1 class="page-title">Editar Produto</h1>
  <a href="{{ route('produtos.index') }}" class="btn btn-ghost">← Voltar</a>
</div>

@if($errors->any())
  <ul class="alert-error-list">
    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
  </ul>
@endif

<div class="form-card">
  <form method="POST" action="{{ route('produtos.update', $produto) }}">
    @csrf @method('PUT')
    <div class="form-group">
      <label class="form-label">Nome</label>
      <input class="form-control" type="text" name="nome" value="{{ old('nome', $produto->nome) }}" required>
    </div>
    <div class="form-group">
      <label class="form-label">Descrição</label>
      <textarea class="form-control" name="descricao">{{ old('descricao', $produto->descricao) }}</textarea>
    </div>
    <div class="form-group">
      <label class="form-label">Preço (Kz)</label>
      <input class="form-control" type="number" name="preco" step="0.01" value="{{ old('preco', $produto->preco) }}" required>
    </div>
    <div class="form-group">
      <label class="form-label">Estoque</label>
      <input class="form-control" type="number" name="estoque" value="{{ old('estoque', $produto->estoque) }}" required>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Actualizar Produto</button>
      <a href="{{ route('produtos.index') }}" class="btn btn-ghost">Cancelar</a>
    </div>
  </form>
</div>

@endsection
EOF
