@extends('layouts.app')

@section('content')
    <h1>Реестр космических аппаратов 🚀</h1>

    <div style="background: #e9ecef; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <h3>Добавить новый аппарат</h3>
        <form action="/spacecrafts" method="POST">
            @csrf <div class="form-group">
                <input type="text" name="name" class="form-control" placeholder="Название аппарата (напр. Curiosity)" required>
            </div>
            <div class="form-group">
                <input type="text" name="mission_type" class="form-control" placeholder="Тип миссии (напр. Марсоход)" required>
            </div>
            <div class="form-group">
                <input type="text" name="destination" class="form-control" placeholder="Пункт назначения (напр. Марс)" required>
            </div>

            <button type="submit" class="btn">Запустить в космос (Добавить)</button>
        </form>
    </div>

    <hr>

    <h3>Действующие миссии:</h3>
    @if($spacecrafts->isEmpty())
        <p>Пока нет зарегистрированных аппаратов.</p>
    @else
        @foreach($spacecrafts as $spacecraft)
            <div class="card">
                <div>
                    <strong>{{ $spacecraft->name }}</strong> 
                    <br>
                    <small>Тип: {{ $spacecraft->mission_type }} | Цель: {{ $spacecraft->destination }}</small>
                </div>

                <form action="/spacecrafts/{{ $spacecraft->id }}" method="POST">
                    @csrf
                    @method('DELETE') <button type="submit" class="btn btn-danger">Удалить</button>
                </form>
            </div>
        @endforeach
    @endif
@endsection