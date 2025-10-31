<!DOCTYPE html>
<html lang="pt-AO">
<head>
<title>Perdidos e Achados</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

   <!-- Template Main CSS File -->
  <link rel="stylesheet" href="{!!url('assets/css/bootstrap.min.css')!!}">
  <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css"  >
  <link rel="stylesheet" type="text/css" href="assets/css/owl.carousel.css">
  <link rel="stylesheet" type="text/css" href="assets/css/owl.theme.default.css">
  <link rel="stylesheet" type="text/css" href="assets/css/animate.css">
  <link rel="stylesheet" type="text/css" href="assets/css/main_styles.css">
  <link rel="stylesheet" type="text/css" href="assets/css/responsive.css">
  
  
   
  <!-- Template Main JS File -->
  <script src="assets/js/jquery-3.2.1.min.js"></script>
  <script src="assets/js/popper.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
  <script src="assets/js/isotope.pkgd.min.js"></script>
  <script src="assets/js/owl.carousel.js"></script>
  <script src="assets/js/easing.js"></script>
  <script src="assets/js/custom.js"></script>
</head>
<body>
<div class="super_container">

<!-- Header -->

<header class="header trans_300">

  <!-- Top Navigation -->

  <div class="top_nav">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="top_nav_left">Se você perdeu ou achou um documento regista - se e anuncie aqui 🙋‍♂️</div>
        </div>
        <div class="col-md-6 text-right">
          <div class="top_nav_right">
            <ul class="top_nav_menu">

              <!-- Currency / Language / My Account -->

              <!-- <li class="currency">
                <a href="#">
                  usd
                  <i class="fa fa-angle-down"></i>
                </a>
                <ul class="currency_selection">
                  <li><a href="#">cad</a></li>
                  <li><a href="#">aud</a></li>
                  <li><a href="#">eur</a></li>
                  <li><a href="#">gbp</a></li>
                </ul>
              </li> -->
              <li class="language">
                <a href="#">
                  Documento
                  <i class="fa fa-angle-down"></i>
                </a>
                <ul class="language_selection">
                  <li><a href="{{ route('register.perdido') }}">Registar Perdido</a></li>
                  <li><a href="{{ route('register.achado') }}">Registar Achado</a></li>
                </ul>
              </li>
              <li class="account">
                <a href="#">
                  @guest
                    Minha Conta
                  @endguest
                  @auth
                    {{auth()->user()->nome}}
                  @endauth
                  <i class="fa fa-angle-down"></i>
                </a>
                <ul class="account_selection">
                  @guest
                    <li><a href="{{ route('login.show') }}" class="text-left"><i class="fa fa-sign-in" aria-hidden="true"></i>Entrar</a></li>
                    <li><a href="{{ route('register.show') }}" class="text-left"><i class="fa fa-user-plus" aria-hidden="true"></i>Registar</a></li>
                  @endguest
                  @auth
                    <li><a href="{{ route('logout.perform') }}" class="text-left"><i class="fa fa-sign-out" aria-hidden="true"></i>Sair</a></li>
                  @endauth
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  @include('layouts.messages')

  <!-- Main Navigation -->

  <div class="main_nav_container">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-right">
          <div class="logo_container">
            <a href="{{ route('home') }}">Perdido<span>Achado</span></a>
          </div>
          <nav class="navbar">
            <ul class="navbar_menu">
              <li><a href="{{ route('home') }}">Todos</a></li>
              <li><a href="{{ route('perdido') }}">Perdido</a></li>
              <li><a href="{{ route('achado') }}">Achado</a></li>
            </ul>
            <ul class="navbar_user">
              <li><a href="#"><i class="fa fa-search" aria-hidden="true"></i></a></li>
              <li><a href="{{ route('show.user') }}"><i class="fa fa-user" aria-hidden="true"></i></a></li>
              <li class="checkout">
                <a href="#">
                  <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                  <span id="checkout_items" class="checkout_items">2</span>
                </a>
              </li>
            </ul>
            <div class="hamburger_container">
              <i class="fa fa-bars" aria-hidden="true"></i>
            </div>
          </nav>
        </div>
      </div>
    </div>
  </div>

</header>

<div class="fs_menu_overlay"></div>
<div class="hamburger_menu">
  <div class="hamburger_close"><i class="fa fa-times" aria-hidden="true"></i></div>
  <div class="hamburger_menu_content text-right">
    <ul class="menu_top_nav">
      <!-- <li class="menu_item has-children">
        <a href="#">
          usd
          <i class="fa fa-angle-down"></i>
        </a>
        <ul class="menu_selection">
          <li><a href="#">cad</a></li>
          <li><a href="#">aud</a></li>
          <li><a href="#">eur</a></li>
          <li><a href="#">gbp</a></li>
        </ul>
      </li> -->
      <!-- <li class="menu_item has-children">
        <a href="#">
          English
          <i class="fa fa-angle-down"></i>
        </a>
        <ul class="menu_selection">
          <li><a href="#">French</a></li>
          <li><a href="#">Italian</a></li>
          <li><a href="#">German</a></li>
          <li><a href="#">Spanish</a></li>
        </ul>
      </li> -->
      <li class="menu_item has-children">
        <a href="#">
          @guest
            Minha Conta
          @endguest
          @auth
            {{auth()->user()->nome}}
          @endauth
          <i class="fa fa-angle-down"></i>
        </a>
        <ul class="menu_selection">
          @guest
          <li><a href="{{ route('login.show') }}"><i class="fa fa-sign-in" aria-hidden="true"></i> Entrar</a></li>
          <li><a href="{{ route('register.show') }}"><i class="fa fa-user-plus" aria-hidden="true"></i> Registar</a></li>
          @endguest
          @auth
            <li><a href="{{ route('logout.perform') }}"><i class="fa fa-sign-out" aria-hidden="true"></i> Sair</a></li>
          @endauth
        </ul>
      </li>
      <li class="menu_item"><a href="{{ route('home') }}">casa</a></li>
      <li class="menu_item"><a href="{{ route('perdido') }}">perdido</a></li>
      <li class="menu_item"><a href="{{ route('achado') }}">achado</a></li>
    </ul>
  </div>
</div>

@yield('content')

<!-- Newsletter -->

<!-- <div class="newsletter">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="newsletter_text d-flex flex-column justify-content-center align-items-lg-start align-items-md-center text-center">
          <h4>Newsletter</h4>
          <p>Subscribe to our newsletter and get 20% off your first purchase</p>
        </div>
      </div>
      <div class="col-lg-6">
        <form action="post">
          <div class="newsletter_form d-flex flex-md-row flex-column flex-xs-column align-items-center justify-content-lg-end justify-content-center">
            <input id="newsletter_email" type="email" placeholder="Your email" required="required" data-error="Valid email is required.">
            <button id="newsletter_submit" type="submit" class="newsletter_submit_btn trans_300" value="Submit">subscribe</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div> -->

<!-- Footer -->

<!-- <footer class="footer">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="footer_nav_container d-flex flex-sm-row flex-column align-items-center justify-content-lg-start justify-content-center text-center">
          <ul class="footer_nav">
            <li><a href="#">Blog</a></li>
            <li><a href="#">FAQs</a></li>
            <li><a href="#">Contact us</a></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="footer_social d-flex flex-row align-items-center justify-content-lg-end justify-content-center">
          <ul>
            <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
            <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
            <li><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
            <li><a href="#"><i class="fa fa-skype" aria-hidden="true"></i></a></li>
            <li><a href="#"><i class="fa fa-pinterest" aria-hidden="true"></i></a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12">
        <div class="footer_nav_container">
          <div class="cr">©2021 All Rights Reserverd. Made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="#">Jassa</a> &amp; Loved by <a href="https://therichpost.com">Jassa</a></div>
        </div>
      </div>
    </div>
  </div>
</footer> -->
<footer>
<div class="container">
<div class="row">
    <div class="col-lg-12">
      <div class="footer_nav_container">
        <div class="cr text-center">©2023 Todos os direitos Reservados.</div>
      </div>
    </div>
  </div>
</div>
</footer>
</div>
</body>
</html>