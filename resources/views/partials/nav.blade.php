<nav class="nav" aria-label="Main Navigation"> 
  <a href="{{ route('home') }}" class="{{ request()->route('home') ? 
'active' : '' }}">Home</a> 
 
  @auth 
    <a href="{{ route('dashboard') }}" class="{{ request()
>route('dashboard') ? 'active' : '' }}">Dashboard</a> 
 
    <span class="muted">Hi, {{ auth()->user()->name }}</span> 
    <form method="POST" action="{{ route('logout') }}" class="inline"> 
      @csrf 
      <button type="submit">Logout</button> 
    </form> 
  @endauth 
 @guest 
    <div class="right"> 
      <a href="{{ route('login') }}" class="{{ request()->route('login') 
? 'active' : '' }}">Login</a> 
      <a href="{{ route('register') }}" class="{{ request()
>route('register') ? 'active' : '' }}">Register</a> 
    </div> 
  @endguest 
</nav> 
<hr>