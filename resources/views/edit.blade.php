<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Filme</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <div class="main-wrapper">
        <div style="margin-bottom: 3rem;">
            <a href="/filmes" class="btn btn-ghost">Cancelar Edição</a>
        </div>

        <div class="form-container">
            <header style="margin-bottom: 2.5rem;">
                <h1 style="font-size: 2rem;">Editar Filme</h1>
                <p class="subtitle">Atualize as informações do filme selecionado.</p>
            </header>

            <form action="/filmes/{{ $filme->id }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="titulo">Titulo do Filme</label>
                    <input type="text" id="titulo" name="titulo" class="form-input" value="{{ $filme->titulo }}" required>
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição do Filme</label>
                    <input type="text" id="descricao" name="descricao" class="form-input" value="{{ $filme->descricao }}" required>
                </div>

                <div class="form-group">
                    <label for="imagem">Alterar Imagem</label>
                    @if($filme->imagem)
                    <div style="margin-bottom: 1.5rem;">
                        <img src="/{{$filme->imagem}}" alt="Preview" style="max-width: 100%; height: 200px; object-fit: cover; border-radius: 0.75rem; border: 1px solid var(--border-base);">
                        <p style="font-size: 0.75rem; color: var(--text-tertiary); margin-top: 0.5rem; font-weight: 600;">Imagem Atual</p>
                    </div>
                    @endif
                    <div class="file-upload-box">
                        <input type="file" id="imagem" name="imagem" accept="image/*">
                    </div>
                </div>

                <div style="margin-top: 3rem;">
                    <button type="submit" class="btn btn-solid" style="width: 100%; justify-content: center; padding: 1rem;">Atualizar informações</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>