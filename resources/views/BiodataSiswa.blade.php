<!DOCTYPE html> 
<html> 
    <head> 
        <title>Tutorial Laravel 11 #5 : Passing Data Controller Ke View</title> 
    </head> 

    <body> 
        <h1>Tutorial Laravel</h1> 
        <a href="https://www.agussuratna.net/category/laravel" target="_blank">
            www.agussuratna.net
        </a> 
        <br>
        <P>Nama : {{ $var_nama }}</P>
        <p>Mata Pelajaran</p> 
        <ul> 
            @foreach($mapel as $m) 
                <li>{{ $m }}</li> 
            @endforeach 
        </ul>
    </body> 
</html>