<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>To Do List</title>
    <link href="https://unpkg.com/nes.css@latest/css/nes.min.css" rel="stylesheet" />
    <link href="/custom.css" rel="stylesheet" />

   
</head>

<body class="container">
    <div class="nes-container with-title is-centered w-full">
        <p>Devo ricordarmi di...</p>
        <form method="POST" class="nes-field is-inline" action="/tasks">
            @csrf
            <input type="text" id="description" name="description"
                class="nes-input">
            <button type="submit" class="nes-btn is-primary">+</button>
        </form> 
    </div>

    @forelse($tasks as $task)

    <div class="nes-container with-title is-centered my-3 w-full">
        <p class="title">Attività {{$loop->remaining + 1}}</p>
        <form action="/tasks/{{$task->id }}" method="POST">
            <div class="is-inline flex justify-between items-center max-w-md">
                <p class="pr-4">{{$task->description}}</p>
                @csrf
                @method('DELETE')
                <button type="submit" class="nes-btn is-success ml-1 h-12">Fatto
                </button>
            </div>
        </form>
    </div>
    @empty
    <div class="nes-container is-centered my-3 w-full">
        <p>Ti stai annoiando? Inserisci qualche Tasks!</p>
        <i class="nes-icon coin is-medium"></i>
        <i class="nes-icon coin is-medium"></i>
        <i class="nes-icon coin is-medium"></i>
        <i class="nes-icon coin is-medium"></i>
        <i class="nes-icon coin is-medium"></i>
    </div>
    @endforelse
</body>

</html>
