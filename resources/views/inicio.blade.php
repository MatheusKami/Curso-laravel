@extends('cabecalho')
@section('title', 'inicio')
@section('conteudo')
<h1>inicio</h1>

<div id="search-container" class="col-md-12">
    <h2>Busque o evento</h2>
    <form action="">
        <input type="text" id="search" name="search" class="form-control" placeholder="Procurar....">
    </form>
</div>
<div id="events-container" class="col-md-12">
    <h3>Proximos eventos</h3>
    <p>Veja os eventos a seguir</p>
    <div id="cards-container" class="row">
        @foreach ($events as $event)
            <div class="card col-md-3">
                <img src="img/event/placeholder.jpg" alt="{{$event-> title}}">
                <div class="card-body">
                    <p class="card-date">10/09/2026</p>
                    <div class="card-title">{{$event-> title}}</div>
                    <p class="card-participants">x participantes</p>
                    <a href="#" class="btn btn-primary">Saber Mais</a>
                </div>
            </div>
        @endforeach
    </div>
</div>


@endsection