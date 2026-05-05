@extends('layouts.app')
@section('title', 'Lista de Produtos')
@section('content')
<div class="page-header">
  <h1 class="page-title">Lista de Produtos</h1>
  <a href="{{ route('produtos.create') }}" class="btn btn-primary">+ Novo Produto</a>
</div>
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="table-wrap">
  <table>
    <thead>
      <tr><th>ID</th><th>Nome</th><th>Descricao</th><th>Preco</th><th>Estoque</th><th style="text-align:center">Accoes</th></tr>
    </thead>
    <tbody>
      @foreach($produtos as $p)
      <tr>
        <td><span class="id-badge">#{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</span></td>
        <td class="nome-cell">{{ $p->nome }}</td>
        <td>{{ $p->descricao ?: '—' }}</td>
        <td class="preco-cell">Kz {{ number_format($p->preco, 2, ',', '.') }}</td>
        <td><span class="estoque-pill">{{ $p->estoque }} un.</span></td>
        <td>
          <div class="acoes" style="justify-content:center">
            <a href="{{ route('produtos.show', $p) }}" class="btn btn-ghost">Ver</a>
            <a href="{{ route('produtos.edit', $p) }}" class="btn btn-secondary">Editar</a>
            <form method="POST" action="{{ route('produtos.destroy', $p) }}">
              @csrf @method('DELETE')
              <button class="btn btn-danger" onclick="return confirm('Apagar?')">Apagar</button>
            </form>
          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
<div class="pagination-wrap">{{ $produtos->links() }}</div>
@endsection
