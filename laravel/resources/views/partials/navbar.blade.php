{{-- File: resources/views/partials/navbar.blade.php --}}
<nav>
    <div class="brand"><img src="{{ asset('storage/mail_icon.png') }}" class="images">  E.F.F. MAIL</div>
    
        <ul>
            
            <li><a href="{{ route('mail.index') }}" class="{{ request()->routeIs('mail.index') ? 'active' : '' }}">Kotak Masuk</a></li>
            <li><a href="{{ route('mail.sent') }}" class="{{ request()->routeIs('mail.sent') ? 'active' : '' }}">Terkirim</a></li>
            <div class="navbar-user">
            <span class="btn">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
            
        </ul>
        
        
    
    
</nav>