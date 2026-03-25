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
            <h1>Character Dictionary</h1>
        </div>
        <div class="center">
            <div class="container22">
                <div class="cons11">
                    <h3>Edit Character</h3>
                </div>
                <form action="/development/{{ $charac->id }}" method="POST" class="form">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label>Borrower's Name</label>
                        <input type="text" name="name" value="{{ $charac->name }}" required>
                    </div>
                    <div>
                        <label>Book Title</label>
                        <input type="text" name="power" value="{{ $charac->power }}" required>
                    </div>                
                    <div>
                        <label>Status</label>
                        <input type="text" name="universe" value="{{ $charac->universe }}" required>
                    </div>
                    
                    <div class="forbtn">
                        <button type="submit" class="addbtn">Update Book</button>
                        <a href="/" class="cancelbtn" style="text-decoration: none; padding: 5px; border: 1px solid #ccc; background: #eee; color: black; font-size: 13px;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>