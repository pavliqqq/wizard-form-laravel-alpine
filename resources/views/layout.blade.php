<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wizard Form</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body class="bg-gray-100">
    <template x-data="{ currentPath:window.location.pathname }" x-if="currentPath === '/form'">
        <x-map.map></x-map.map>
    </template>
    <template x-data x-if="$store.adminStore.isAdmin">
        <div class="mt-3 mr-3 text-right">
            <x-admin.logoutButton></x-admin.logoutButton>
        </div>
    </template>
    @yield('content')
<script src="{{ mix('js/app.js')}}"></script>
</body>
</html>
