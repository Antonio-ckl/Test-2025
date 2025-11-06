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
                            <th>email</th>
                            <th>Acoes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                        <tr>
                        <td>{{$u->id}}</td>                                                
                        <td>{{$u->name}}</td>                                                
                        <td>{{$u->email}}</td>                                                
                        <td>
                            <a href="{{route('EditUser', $u->id)}}" class="btn btn-sm btn-info">Editar</a></td>                                                    
                            <button wire:click='delete({{$u->id}})' class="btn btn-danger btn-sm"> Excluir</button>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
