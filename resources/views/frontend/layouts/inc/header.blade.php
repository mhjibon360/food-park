 <!--=============================
        TOPBAR START
    ==============================-->
 <section class="fp__topbar">
     <div class="container">
         <div class="row">
             <div class="col-xl-6 col-md-8">
                 <ul class="fp__topbar_info d-flex flex-wrap">
                     <li><a href="mailto:{{ config('settings.site_email') }}"><i class="fas fa-envelope"></i>
                             {{ config('settings.site_email') }}</a>
                     </li>
                     <li><a href="callto:{{ config('settings.site_phone') }}"><i class="fas fa-phone-alt"></i>
                             {{ config('settings.site_phone') }}</a></li>
                 </ul>
             </div>
             <div class="col-xl-6 col-md-4 d-none d-md-block">
                 <ul class="topbar_icon d-flex flex-wrap">
                     <li><a href="{{ config('settings.site_facebook') }}"><i class="fab fa-facebook-f"></i></a> </li>
                     <li><a href="{{ config('settings.site_twitter') }}"><i class="fab fa-twitter"></i></a> </li>
                     <li><a href="{{ config('settings.site_linkedin') }}"><i class="fab fa-linkedin-in"></i></a> </li>
                     <li><a href="{{ config('settings.site_behance') }}"><i class="fab fa-behance"></i></a> </li>
                 </ul>
             </div>
         </div>
     </div>
 </section>
 <!--=============================
        TOPBAR END
    ==============================-->


 <!--=============================
        MENU START
    ==============================-->
 <nav class="navbar navbar-expand-lg main_menu">
     <div class="container">
         <a class="navbar-brand" href="{{ route('home.index') }}">
             <img src="{{ config('settings.site_logo') }}" alt="FoodPark" class="img-fluid">
         </a>
         <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
             aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
             <i class="far fa-bars"></i>
         </button>
         <div class="collapse navbar-collapse" id="navbarNav">
             <ul class="navbar-nav m-auto">
                 <li class="nav-item">
                     <a class="nav-link  {{ Route::currentRouteName() == 'home.index' ? 'active' : '' }}"
                         aria-current="page" href="{{ route('home.index') }}">Home</a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link {{ Route::currentRouteName() == 'about' ? 'active' : '' }}"
                         href="{{ route('about') }}">about</a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link {{ Route::currentRouteName() == 'shop' ? 'active' : '' }}"
                         href="{{ route('shop') }}">menu</a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link {{ Route::currentRouteName() == 'chef' ? 'active' : '' }}"
                         href="{{ route('chef') }}">chefs</a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link {{ Route::currentRouteName() == 'blog' ? 'active' : '' }}"
                         href="{{ route('blog') }}">blog</a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link {{ Route::currentRouteName() == 'contact' ? 'active' : '' }}"
                         href="{{ route('contact') }}">contact</a>
                 </li>
             </ul>
             <ul class="menu_icon d-flex flex-wrap">
                 <li>
                     <a href="javascript:void();" class="menu_search"><i class="far fa-search"></i></a>
                     <div class="fp__search_form">
                         <form>
                             <span class="close_search"><i class="far fa-times"></i></span>
                             <input type="text" name="search_title" id="search_title" class="search_title"
                                 placeholder="Search . . .">
                             <button type="button" class="search_btn_product" id="search_btn_product">search</button>
                         </form>
                         <div class="row">
                             <div class="col-md-5 mx-auto">
                                 <div class="search_product_holder" id="search_product_holder"
                                     style="position: relative;left: 1px; top: 416px; transition: none;">
                                 </div>
                                 <hr class="my-0">
                             </div>
                         </div>
                     </div>
                 </li>
                 <li>
                     <a class="cart_icon"><i class="fas fa-shopping-basket"></i> <span class="cart_count">0</span></a>
                 </li>
                 <li>
                     @if (Auth::check())
                         <a href="{{ route('dashboard') }}"><i class="fas fa-user"></i></a>
                     @else
                         <a href="{{ route('login') }}"><i class="fas fa-user"></i></a>
                     @endif
                 </li>
             </ul>
         </div>
     </div>
 </nav>
 @push('front_script')
     <script>
         $(document).ready(function() {
             $(document).on('keyup', '.search_title', function() {
                 var search_title = $('.search_title').val();
                 $.ajax({
                     type: "GET",
                     url: route('search.product'),
                     data: {
                         search_title: search_title,
                     },
                     dataType: "html",
                     beforeSend: function() {
                         $('.search_btn_product').html('searching...');
                     },
                     success: function(response) {
                         if (search_title.length > 1) {
                             $('#search_product_holder').html(response).css({
                                 height: "400px",
                                 overflowY: "scroll",
                                 display: "block"
                             });
                         } else {
                             $('#search_product_holder').html('').css({
                                 display: "none"
                             });
                         }
                     },
                     complete: function() {
                         $('.search_btn_product').html('search').css({
                             display: "none"
                         });
                     }
                 });
             });
         });
     </script>
 @endpush
