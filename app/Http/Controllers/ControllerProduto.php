<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;

class ControllerProduto extends Controller
{
    //aqui ele manda nois para o formulario na view
 public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request){
//cria a lnha da tabela, com os dados de cada coluna, obs: recebe do formulario
  $produto =  Produto::create([
        'nome'=>$request->nome,
        'descricao'=>$request->descricao,
        'preco'=>$request->preco,
        'quantidade'=>$request->quantidade,
    ]);
   return view('produtos.sucesso', compact('produto'));
    }
}
