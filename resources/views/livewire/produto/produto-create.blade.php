<div class="align-items-center">
    <form wire:submit.prevent='store'>
    
  <div class="mb-3">
    <label for="nome" class="form-label">Produto</label>
    <input type="text" class="form-control" id="nome" aria-describedby="nome">
    @error('nome') <span class="text-danger">{{$message}}</span>@enderror
  </div>
  <div class="mb-3">
    <label for="Preco" class="form-label">Preço</label>
    <input type="number" class="form-control" id="preco">
    @error('preco') <span class="text-danger">{{$message}}</span>@enderror
  </div>
<div class="mb-3">
    <label for="quantidade" class="form-label">quantidade</label>
    <input type="number" min='0' class="form-control" id="quantidade">
  @error('quantidade') <span class="text-danger">{{$message}}</span>@enderror
</div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
