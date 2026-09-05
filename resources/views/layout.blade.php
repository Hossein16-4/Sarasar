 <!-- We must ship. - Taylor Otwell -->
 <!DOCTYPE html>
 <html lang="fa" dir="rtl">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="csrf-token" content="{{ csrf_token() }}">
     <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" integrity="sha512-ApSLB1Pd3/bZN8fWB/RG9YhN/7bd9Hkf3AGaE2mPfebjrxagjuBtx2GcgdqIlJkUzwylBo61r9Xa9NmgBI0swA==" crossorigin="anonymous" referrerpolicy="no-referrer" /> -->
     <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
     <script
         defer
         src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
     </script>
     <link rel="preconnect" href="https://fonts.googleapis.com">
     <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
     <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     <link
         href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,700;1,700&display=swap"
         rel="stylesheet">
     @fonts
     @vite('resources/css/app.css')
     <title>{{$title ?? 'SaraSar'}}</title>
 </head>

 <body
     class="min-h-screen bg-slate-50 text-slate-900 pb-20 md:pb-0 fopen-sans"
     data-unread-messages-url="{{ auth()->check() ? route('messages.unread-count') : '' }}">
     @if(request()->routeIs('login', 'register'))
     <div
         id="auth-intro-loader"
         class="fixed inset-0 z-[200] flex items-center justify-center bg-white transition-opacity duration-700"
         aria-label="در حال بارگذاری"
         role="status">
         <video
             src="{{ asset('loading 3.mp4') }}"
             autoplay
             muted
             preload="auto"
             playsinline
             class="max-h-full max-w-full object-contain"></video>
     </div>
     @endif

     @auth
     <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur md:mr-64">
         <div class="mx-auto flex min-h-20 w-full max-w-7xl items-center gap-5 px-4 py-3 md:px-8" dir="ltr">
             <a href="{{ route('home') }}" class="flex h-16 w-28 shrink-0 items-center justify-center border-r border-slate-200 p-0 pr-4" aria-label="صفحه اصلی">
                 <img src="{{ asset('favicon.png') }}" alt="SaraSar" class="h-14 w-24 object-contain">
             </a>
             @if($following !== null)
             <div class="min-w-0 flex-1">
                 <x-following-carousel :items="$following" :user="auth()->user()" />
             </div>
             @endif
         </div>
     </header>
     @endauth

     <main class="mx-auto min-h-screen w-full max-w-7xl px-4 py-5 md:px-8 md:py-8 @auth md:mr-72 @endauth">
         <!-- Display alert messages -->
         @if (session('success'))
         <x-alert type="success" />
         @endif

         @if (session('error'))
         <x-alert type="error" />
         @endif
         {{$slot}}
     </main>
     @auth
     <x-bottom-navigation />
     @endauth

     <button
         id="scroll-to-top"
         type="button"
         aria-label="بازگشت به بالای صفحه"
         title="بازگشت به بالا"
         class="pointer-events-none fixed bottom-20 left-4 z-40 flex h-11 w-11 translate-y-2 items-center justify-center rounded-full bg-cyan-600 text-white opacity-0 shadow-lg shadow-cyan-600/25 transition duration-300 hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 md:bottom-6 md:left-8">
         <i class="fas fa-arrow-up"></i>
     </button>

     <div id="page-loading" class="hidden">
         <x-loading variant="circle" :fullpage="true" />
     </div>
     <script>
         const authIntroLoader = document.getElementById('auth-intro-loader');

         if (authIntroLoader) {
             window.setTimeout(() => {
                 authIntroLoader.classList.add('opacity-0', 'pointer-events-none');
                 window.setTimeout(() => authIntroLoader.remove(), 700);
             }, 1500);
         }

         function showPageLoading() {
             document.getElementById('page-loading')?.classList.remove('hidden');
         }

         const scrollToTopButton = document.getElementById('scroll-to-top');

         function toggleScrollToTopButton() {
             if (!scrollToTopButton) return;

             const isVisible = window.scrollY > 400;
             scrollToTopButton.classList.toggle('opacity-0', !isVisible);
             scrollToTopButton.classList.toggle('translate-y-2', !isVisible);
             scrollToTopButton.classList.toggle('pointer-events-none', !isVisible);
         }

         window.addEventListener('scroll', toggleScrollToTopButton, {
             passive: true
         });
         toggleScrollToTopButton();

         scrollToTopButton?.addEventListener('click', function() {
             window.scrollTo({
                 top: 0,
                 behavior: 'smooth'
             });
         });

         window.addEventListener('pageshow', function() {
             document.getElementById('page-loading')?.classList.add('hidden');
         });
         document.addEventListener('click', function(e) {
             const link = e.target.closest('a[href]');
             if (!link) return;

             const href = link.getAttribute('href');
             if (!href || href.startsWith('#')) return;
             if (link.target === '_blank') return;
             if (link.hasAttribute('download')) return;
             if (link.hostname && link.hostname !== window.location.hostname) return;

             showPageLoading();
         });

         document.addEventListener('submit', function(e) {
             if (e.defaultPrevented) return;

             showPageLoading();
         });
     </script>
     <script>
         const unreadMessagesUrl = document.body.dataset.unreadMessagesUrl;

         function updateUnreadMessagesBadge() {
             if (!unreadMessagesUrl) return;

             fetch(unreadMessagesUrl, {
                     headers: {
                         'Accept': 'application/json'
                     },
                 })
                 .then(response => response.json())
                 .then(data => {
                     window.dispatchEvent(new CustomEvent('messages:unread-updated', {
                         detail: data,
                     }));

                     document.querySelectorAll('[data-unread-messages-badge]').forEach(badge => {
                         const count = Number(data.count || 0);
                         const label = badge.querySelector('span:last-child');

                         badge.dataset.count = count;
                         badge.classList.toggle('hidden', count === 0);

                         if (label) {
                             label.textContent = count > 99 ? '99+' : count;
                         }
                     });
                 })
                 .catch(() => {});
         }

         updateUnreadMessagesBadge();
         window.setInterval(updateUnreadMessagesBadge, 3000);
     </script>
 </body>

 </html>