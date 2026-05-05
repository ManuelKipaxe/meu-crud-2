cat > resources/views/produtos/create.blade.php << 'EOF'
@extends('layouts.app')
@section('title', 'Novo Produto')
@section('content')

<div class="page-header">
  <h1 class="page-title">Novo Produto</h1>
  <a href="{{ route('produtos.index') }}" class="btn btn-ghost">← Voltar</a>
</div>

@if($errors->any())
  <ul class="alert-error-list">
    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
  </ul>
@endif

<div class="form-card">
  <form method="POST" action="{{ route('produtos.store') }}">
    @csrf
    <div class="form-group">
      <label class="form-label">Nome</label>
      <input class="form-control" type="text" name="nome" value="{{ old('nome') }}" required>
    </div>
    <div class="form-group">
      <label class="form-label">Descrição</label>
      <textarea class="form-control" name="descricao">{{ old('descricao') }}</textarea>
    </div>
    <div class="form-group">
      <label class="form-label">Preço (Kz)</label>
      <input class="form-control" type="number" name="preco" step="0.01" value="{{ old('preco') }}" required>
    </div>
    <div class="form-group">
      <label class="form-label">Estoque</label>
      <input class="form-control" type="number" name="estoque" value="{{ old('estoque', 0) }}" required>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Guardar Produto</button>
      <a href="{{ route('produtos.index') }}" class="btn btn-ghost">Cancelar</a>
    </div>
  </form>
</div>

@endsection
EOF
