cat > resources/views/produtos/show.blade.php << 'EOF'
@extends('layouts.app')
@section('title', $produto->nome)
@section('content')

<div class="page-header">
  <h1 class="page-title">{{ $produto->nome }}</h1>
  <a href="{{ route('produtos.index') }}" class="btn btn-ghost">← Voltar</a>
</div>

<div class="detail-card">
  <div class="detail-row">
    <span class="detail-label">ID</span>
    <span class="id-badge">#{{ str_pad($produto->id, 3, '0', STR_PAD_LEFT) }}</span>
  </div>
  <div class="detail-row">
    <span class="detail-label">Nome</span>
    <span class="detail-value">{{ $produto->nome }}</span>
  </div>
  <div class="detail-row">
    <span class="detail-label">Descrição</span>
    <span class="detail-desc">{{ $produto->descricao ?: '—' }}</span>
  </div>
  <div class="detail-row">
    <span class="detail-label">Preço</span>
    <span class="detail-preco">Kz {{ number_format($produto->preco, 2, ',', '.') }}</span>
  </div>
  <div class="detail-row">
    <span class="detail-label">Estoque</span>
    <span class="estoque-pill">{{ $produto->estoque }} un.</span>
  </div>
  <div class="detail-actions">
    <a href="{{ route('produtos.edit', $produto) }}" class="btn btn-secondary">✎ Editar</a>
    <form method="POST" action="{{ route('produtos.destroy', $produto) }}">
      @csrf @method('DELETE')
      <button class="btn btn-danger" onclick="return confirm('Apagar?')">✕ Apagar</button>
    </form>
  </div>
</div>

@endsection
EOF
