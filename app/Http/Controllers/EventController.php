<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

#para trabalhar com o banco de dados, tem que chamar o model
use App\Models\Event;

class EventController extends Controller
{
    public function index(){
        $events = Event::all();#cria uma variavel, e guarda o banco de dados com todos os eventos

        return view ("inicio", ['events' => $events]);#retorna a view inicio e manda a variavel events para ela
    }

    public function Create(){
        return view("events.create");
    }

    public function store(Request $request){
        #o request vai pegar todos os dados do form
        $event = new Event; #chama o model
        
        $event->title = $request ->title; #diz que a area title do banco vai receber o campo title do form
        $event->description = $request ->description; #o nome do campo se da pelo for dentro da tag
        $event->city = $request ->city;
        $event->private = $request ->private;

        $event -> save(); #salva o dado no banco

        return redirect('/'); #redireciona ao inicio

        #!! lEMBRAR DE POR A DIRETIVA @csrf NO FORM PARA O LARAVEL PERMITIR SALVAR

    }

}
