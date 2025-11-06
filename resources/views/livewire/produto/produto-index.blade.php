<div>
    <div class="mb-3">
        <input type="text" wire:model.live='search' class="form-control">
    </div>
    <div class="mt-5">
        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    <thead> 
                        <tr>
                            <th>Id</th>
                            <th>Nome</th>
                            <th>Preço</th>
                            <th>Quantidade</th>
                            <th>Ações</th>
                        </tr>
                        
                    </thead>
                    <tbody>
                        @foreach ($produtos as $p)
                        <tr>
                            <th>{{$p->id}}</th>
                            <th>{{$p->nome}}</th>
                            <th>{{$p->preco}}</th>
                            <th>{{$p->quantidade}}</th>
                            <th>
                                <button wire:click='delete({{$p->id}})' class="btn btn-danger">Excluir</button>
                            </th>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>