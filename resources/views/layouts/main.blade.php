<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>@yield('title', config('app.name', 'CampaignFlow'))</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite('resources/css/app.css')
    @yield('styles')


    <style>
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 5px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#7357d2',
                    },

                },
            },
        }
    </script>

</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        @include('layouts.sidebar')

        <div class="flex flex-col flex-1 overflow-hidden">

            @include('layouts.header')

            <main class="flex-1 p-6 overflow-y-auto">

                @if (session('success'))
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: '{{ session('success') }}',
                            confirmButtonColor: '#3085d6'
                        });
                    </script>
                @endif

                @if (session('error'))
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: '{{ session('error') }}',
                            confirmButtonColor: '#d33'
                        });
                    </script>
                @endif

                @yield('content')


            </main>
        </div>
    </div>








    @yield('scripts')
    <script>
        function toggleSidebar() {
            const overlay = document.getElementById('overlay');
            overlay.classList.toggle('hidden');
        }

        $(document).ready(function() {
            $('#profileBtn').click(function(e) {
                e.stopPropagation();
                $('#profileDropdown').slideToggle(200);
            });



            $(document).click(function() {
                $('#profileDropdown').slideUp(200);
            });

            $('#profileDropdown').click(function(e) {
                e.stopPropagation();
            });
        });

        function handleExport(event) {

            if (!confirm('Are you sure you want to download this file?')) {
                event.preventDefault();
                return false;
            }

            exportCustomers();

            return true;
        }

        function exportCustomers() {
            Swal.fire({
                title: 'Export Customers',
                text: 'Your file is download successfully!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }
    </script>


</body>

</html>
