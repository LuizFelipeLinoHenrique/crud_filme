<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineList - Catálogo de Filmes</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="main-wrapper">
        <!-- Toast Notification -->
        @if (session('sucesso'))
            <div class="alert success-alert">
                <span class="alert-icon">✓</span>
                <p>{{ session('sucesso') }}</p>
            </div>
        @endif

        <!-- Header -->
        <header class="catalog-header">
            <div>
                <h1>CineList</h1>
                <p class="subtitle">Gerencie e explore seu catálogo pessoal de filmes.</p>
            </div>
            <a href="/filmes/create" class="btn btn-add">
                <span class="btn-icon">+</span> Novo Filme
            </a>
        </header>

        <!-- Search Bar -->
        <section class="search-section">
            <form action="/filmes/buscar" method="get" class="search-form">
                <div class="search-input-wrapper">
                    <span class="search-icon">🔍</span>
                    <input type="text" name="busca" placeholder="Pesquisar por título de filme..." value="{{ $busca ?? '' }}" class="form-input">
                </div>
                <button type="submit" class="btn btn-solid">Buscar</button>
                @if(!empty($busca))
                    <a href="/filmes" class="btn btn-ghost">Limpar</a>
                @endif
            </form>
        </section>

        <!-- Movie Catalog Grid -->
        <section class="movies-catalog">
            @if($filmes->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">🎬</div>
                    <h2>Nenhum filme encontrado</h2>
                    <p>Comece adicionando novos filmes ao seu catálogo ou ajuste sua pesquisa.</p>
                    @if(!empty($busca))
                        <a href="/filmes" class="btn btn-solid" style="margin-top: 1rem;">Ver Todos os Filmes</a>
                    @else
                        <a href="/filmes/create" class="btn btn-solid" style="margin-top: 1rem;">Adicionar Primeiro Filme</a>
                    @endif
                </div>
            @else
                <div class="movies-grid">
                    @foreach ($filmes as $filme)
                        <div class="movie-card">
                            <div class="movie-poster-wrapper">
                                @if($filme->imagem) 
                                    <img src="/{{$filme->imagem}}" alt="Capa de {{ $filme->titulo }}" class="movie-poster">
                                @else
                                    <div class="movie-poster-placeholder">
                                        <span class="placeholder-icon">🎬</span>
                                        <span class="placeholder-text">{{ $filme->titulo }}</span>
                                    </div>
                                @endif
                                <div class="movie-card-badge">ID: {{ $filme->id }}</div>
                                
                                <!-- Hover Overlay Content (Netflix Style) -->
                                <div class="movie-hover-overlay">
                                    <div class="movie-overlay-content">
                                        <h3 class="movie-title">{{ $filme->titulo }}</h3>
                                        <p class="movie-description">{{ $filme->descricao }}</p>
                                        <span class="movie-date">Adicionado em: {{ $filme->created_at->format('d/m/Y H:i') }}</span>
                                        
                                        <div class="movie-actions">
                                            <a href="/filmes/{{ $filme->id }}/edit" class="btn-circle btn-circle-edit" title="Editar informações do filme">
                                                <span class="circle-icon">✏️</span>
                                            </a>
                                            <form action="/filmes/{{ $filme->id }}" method="post" onsubmit="return confirm('Tem certeza que deseja excluir o filme &quot;{{ $filme->titulo }}&quot;?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-circle btn-circle-delete" title="Excluir filme do catálogo">
                                                    <span class="circle-icon">🗑️</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</body>
</html>