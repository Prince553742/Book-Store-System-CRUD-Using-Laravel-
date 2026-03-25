<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite (['resources/css/app.css', 'resources/js/app.js'])
    </head>
    
    <body>
        <div class="container1">
            <h1>Book Borrow Log</h1>
        </div>
        <div class="center">
            <div class="container2">
                <div class="cons1">
                    <h3>Books</h3>
                    <a href="/character/create" class="createchracterbtn">Borrow Book</a>
                </div>

                <div class="loop">
                    @foreach ($characs as $charac) 
                        <div class="insideloop">
                            <div class="container3">
                                <h3>Borrower Name: {{$charac->name}}</h3>
                                <p class="p1">Book Title: {{$charac->power}}</p>
                                <p class="p2">Return Status {{$charac->universe}}</p>
                            </div>
                            <div class="container4">
                                <a href="/development/{{ $charac->id }}/edit" class="edit">EDIT</a>
                                <form action="/development/{{ $charac->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this data?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete">DELETE</button>
                                </form>
                            </div>                            
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </body>
</html>
