<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public $nome;
    public $preco;
    public $quantidade;

    protected $rules =[
        'nome'=> 'required|string',
        'preco' =>'min:1|numeric',
        'quantidade' => 'min:0|integer'
    ];

    protected $messages = [
        'nome.required'=>'O nome é obrigatorio',
        'nome.string'=>'Campo preenchido incorretamente',
        'preco.min'=>' o Preco minimo é R$1,00',
        'preco.numeric'=>'Campo preenchido incorretamente',
        'quantidade.min'=> 'a quantidade minima é 0',
        'quantidade.integer'=>'campo prenchido incorretamente'
    ];
        public function store(){
            
            $this->validate();
        
            Produto::create([
            'nome'=>$this->nome,
            'preco'=>$this->preco,
            'quantidade'=>$this->quantidade
        ]);
        session()->flash('success', 'produto cadastrado');
    }
    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
