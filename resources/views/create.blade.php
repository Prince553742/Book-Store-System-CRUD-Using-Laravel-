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
                    <h3>Create Character</h3>
                </div>
                <form action="/character" method="POST" class="form">
                    @csrf
                    <div>
                        <label for="name">Name</label>
                        <input type="text" name="name" placeholder="Name" required>
                    </div>
                    <div>
                        <label for="power">Power</label>
                        <input type="text" name="power" placeholder="Power" required>
                    </div>
                    <div>
                        <label for="universes">Universe</label>
                        <input type="text" name="universe" placeholder="Universe" required>
                    </div>        
                    <div class="forbtn">
                        <button class="addbtn">Add Character</button>   
                        <button class="cancelbtn">Cancel</button>    
                    </div>         
                </form>
            </div>
        </div>
    </body>
</html>
