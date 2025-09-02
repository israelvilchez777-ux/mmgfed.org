<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

     <title>Welcome to MMG FEDERATION</title>
    <link rel="icon" href="{{ asset('assets/images/mmgfedlogo.png') }}" type="image/x-icon">

    @include('partials.links')

    <!-- Vite Scripts (optional, comment out if not using Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main>
        @include('partials.navbar')

        @yield('content')
        @include('partials.coopin')
        @include('partials.scriptslinks')
    </main>
     @include('partials.footer')
     @include('partials.jsextension')

         <!-- Messenger Chat Plugin -->
        <div id="fb-root"></div>
        <div id="fb-customer-chat" class="fb-customerchat"></div>

        <script>
        var chatbox = document.getElementById('fb-customer-chat');
        chatbox.setAttribute("page_id", "1031708410275932");  // <-- Replace with your Page ID
        chatbox.setAttribute("attribution", "biz_inbox");
        </script>

        <script>
        window.fbAsyncInit = function() {
            FB.init({
            xfbml            : true,
            version          : 'v18.0'   // Use latest stable version
            });
        };

        (function(d, s, id) {
            var js, fjs = d.getElementsByTagName(s)[0];
            if (d.getElementById(id)) return;
            js = d.createElement(s); js.id = id;
            js.src = "https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js";
            fjs.parentNode.insertBefore(js, fjs);
        }(document, 'script', 'facebook-jssdk'));
        </script>




      <a href="#" id="scroll-top" class="d-flex align-items-center justify-content-center"><i class="bi bi-arrow-bar-up fs-4"></i></a>
        <script>
            const scrollBtn = document.getElementById("scroll-top");

            window.addEventListener("scroll", function () {
                if (window.scrollY > 200) {
                    scrollBtn.classList.add("show");
                } else {
                    scrollBtn.classList.remove("show");
                }
            });

            scrollBtn.addEventListener("click", function (e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: "smooth" });
            });
        </script>
</body>
</html>
