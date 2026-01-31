<!-- ***** Header Area Start ***** -->
<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="{{route('index')}}" class="logo mylogo">
                            <img src="assets/images/logo.png" alt="">
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li><a class="{{set_active('index')}}" href="{{route('index')}}">Accueil</a></li>
                            <li><a class="{{set_active('services')}}" href="{{route('services')}}">Services</a></li>
                            <li><a class="{{set_active('actualites')}}" href="{{route('actualites')}}">Actualités</a></li>
                            <li><a class="{{set_active('a-propos')}}" href="{{route('a-propos')}}">A Propros</a></li>
                            <li><a class="" href="{{route('contact')}}">Contact</a></li> 
                        </ul>        
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
            </div>
        </div>
    </div>
</header>
<!-- ***** Header Area End ***** -->