<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Filme</title>
    <link rel="stylesheet" href="/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <div class="main-wrapper">
        <div style="margin-bottom: 3rem;">
            <a href="/filmes" class="btn btn-ghost">Voltar para catálogo</a>
        </div>

        <div class="form-container">
            <header style="margin-bottom: 2.5rem;">
                <h1 style="font-size: 2rem;">Adicionar Filme</h1>
                <p class="subtitle">Preencha os dados abaixo para registrar um novo filme.</p>
            </header>

            <form action="/filmes" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="titulo">Titulo do Filme</label>
                    <input type="text" id="titulo" name="titulo" class="form-input" placeholder="Ex: Branquelas" required>
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição do Filme</label>
                    <input type="text" id="descricao" name="descricao" class="form-input" placeholder="Ex: Filme de ação que se passa em..." required>
                </div>

                <div class="form-group">
                    <label for="imagem">Capa do Filme</label>
                    <div class="file-upload-box">
                        <input type="file" id="imagem" name="imagem" accept="image/*">
                    </div>
                </div>

                <div style="margin-top: 3rem;">
                    <button type="submit" class="btn btn-solid" style="width: 100%; justify-content: center; padding: 1rem;">Adicionar Item</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>