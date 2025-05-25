<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  
<header class="main">
 
   
 
     <div class="start">
         <a href="">Home</a>
         <a href="">about</a>
         <a href="{{route('viewmenu')}}">Menu</a>
         <a href="">Food</a>
         <a href="">Menu</a>
         <a href="">Menu</a>
    </div>
     <div class="login">
        @if (Route::has('login') OR  Route::has('register'))
             

             @auth
             <span>{{Auth::user()->name}}</span>
    
          <a href="{{route('logout')}}">logout</a>
   
           @else
          <a href="{{route('viewlogin')}}">Login</a>
           <a href="{{route('viewregister')}}">Register</a>
 
           @endauth
            @endif
           
    </div>
</header>
</body>
</html>