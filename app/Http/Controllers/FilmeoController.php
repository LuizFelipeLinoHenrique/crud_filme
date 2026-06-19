<?php

namespace App\Http\Controllers;

use App\Models\Filme;
use Illuminate\Http\Request;

class FilmeoController extends Controller
{
    public function index()
    {
        $filmes = Filme::all();

        return view('index', compact('filmes'));
    }

    public function create()
    {
        return view("create");
    }

    public function store(Request $request)
    {
        $dados = $request->only('titulo', 'descricao');

        if ($request->hasFile('imagem')) {
            $pasta = public_path('images/filmes');

            if (!is_dir($pasta)) {
                mkdir($pasta, 0755, true);
            }

            $extensaoImagem = $request->file('imagem')->getClientOriginalExtension();
            $nomeImagem = uniqid() . '.' . $extensaoImagem;
            $dados['imagem'] = "images/filmes/" . $nomeImagem;
            $request->file('imagem')->move($pasta, $nomeImagem);
        }

        Filme::create($dados);

        return redirect()
            ->to('/filmes')
            ->with('sucesso', 'Filme adicionado ao catálogo');
    }

    public function edit($id)
    {
        $filmes = Filme::findOrFail($id);

        return view("edit",  ["filme" => $filmes]);
    }

    public function update(Request $request, $id)
    {
        $filmes = Filme::findOrFail($id);

        $dados = $request->only(['titulo', 'descricao']);

        if ($request->hasFile('imagem')) {
            $pasta = public_path('images/filmes');
            $extensaoImagem = $request->file('imagem')->getClientOriginalExtension();
            $nomeImagem = uniqid() . '.' . $extensaoImagem;
            $dados['imagem'] = "images/filmes/" . $nomeImagem;
            $request->file('imagem')->move($pasta, $nomeImagem);
        }

        $filmes->update($dados);

        return redirect('/filmes')->with('sucesso', 'Filme Atualizado');
    }

    public function buscar(Request $request) {
        $busca = $request->input('busca', '');

        if (empty($busca)) {
            return redirect('/filmes');
        }

        $filmes = Filme::where('titulo', 'like', '%' . $busca . '%')->get();

        return view("index", ["filmes" => $filmes, "busca" => $busca]);
    }

    public function deletar($id)
    {
        $filme = Filme::findOrFail($id);
        $filme->delete();

        return redirect('/filmes')
            ->with('sucesso', 'Filme deletado com sucesso');
    }
}
