<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{   

    public $produtoId;
    public $nome;
    public $preco;
    public $quantidade;

    public function mount($id){
        $this ->produtoId = $id;
        $produto = Produto::find($this->produtoId);
        if ($produto){
            $this->nome = $produto->nome;
            $this->preco= $produto->preco;
            $this->quantidade = $produto->quantidade;

        }

      
    }
      public function update(){
            $produto = Produto::find($this->produtoId);
            $produto->update([
                'nome'=>$this->nome,
                'preco'=>$this->preco,
                'quantidade'=>$this->quantidade
            ]);

        }

    public function render()
    {
        return view('livewire.produto.produto-edit');
    }
}
