<html>
<head>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-gradient-to-b from-[#183BB7] to-[#1B2F75] text-white">
     <x-navbar />
     <main class="flex-grow">
        {{ $slot }}
     </main>
    @livewireScripts
</body>
</html>
