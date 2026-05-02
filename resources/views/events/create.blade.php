@extends("cabecalho")
@section("title", "create")
@section("conteudo")

<div id="event-create-container" class="col-md-6 offset-md-3">
    <h1>crie seu evento</h1>
    <form action="/events" method="POST">
        @csrf
        <div class="form-group">
            <label for="title">Evento:</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="nome do evento">
        </div>

        <div class="form-control">
            <label for="description">Descrição do Evento</label>
            <textarea name="description" id="description" class="form-control" placeholder="descricao"></textarea>
        </div>
        
        <div class="form-group">
            <label for="city">Cidade:</label>
            <input type="text" class="form-control" id="city" name="city" placeholder="cidade do evento">
        </div>

        <div class="form-group">
            <label for="private">É privado:</label>
            <select name="private" id="private" class="form-control">
                <option value="0">Sim</option>
                <option value="1">Não</option>
            </select>
        </div>
        <br>
        <input type="submit" class="btn btn-primary" value="criar evento">
    </form>
</div>

@endsection