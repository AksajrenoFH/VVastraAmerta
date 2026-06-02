<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VVastra Amerta - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet" />
    <!-- Biatr bisa search di dropdon-nya -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
    <!-- ini dial number per-country -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.0/build/css/intlTelInput.css" />
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.0/build/js/intlTelInput.min.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FFE8BE;
            color: #1F2A44;
        }

        /* TOMSELECT STYLE */
        .ts-wrapper {
            border-radius: 1rem !important;
        }

        .ts-wrapper .ts-control {
            background-color: #f9fafb !important;
            border: 1px solid #e5e7eb !important;
            color: #1F2A44 !important;
            font-size: 0.875rem !important;
            border-radius: 1rem !important;
            padding: 0.875rem 1rem !important;
            box-shadow: none !important;
            transition: all 0.2s ease-in-out;
            display: flex;
            align-items: center;
        }

        .ts-wrapper.single .ts-control {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
            background-position: right 0.75rem center !important;
            background-size: 1.25rem 1.25rem !important;
            background-repeat: no-repeat !important;
            padding-right: 2.5rem !important;
        }

        .ts-wrapper.focus .ts-control {
            border-color: #427AB5 !important;
            box-shadow: 0 0 0 3px rgba(66, 122, 181, 0.25) !important;
            outline: none !important;
        }

        .ts-wrapper .ts-dropdown {
            background-color: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 1rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1) !important;
            margin-top: 6px !important;
            padding: 6px !important;
            z-index: 50 !important;
        }

        .ts-wrapper .ts-dropdown .option {
            padding: 0.75rem 1rem !important;
            border-radius: 0.5rem !important;
            color: #1F2A44 !important;
            font-size: 0.875rem !important;
            transition: all 0.15s ease;
            cursor: pointer;
        }

        .ts-wrapper .ts-dropdown .active {
            background-color: #427AB5 !important;
            color: #ffffff !important;
        }

        .ts-wrapper .ts-control input {
            color: #1F2A44 !important;
            font-size: 0.875rem !important;
        }

        /* INTL-TEL-INPUT STYLE */

        .iti {
            width: 100% !important;
            display: block !important;
        }

        .iti__country-list {
            background-color: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 1rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1) !important;
            z-index: 50 !important;
        }

        .iti input {
            padding-left: 90px !important;
        }

        .iti__country-list {
            background-color: #1F2A44 !important;
            border: 1px solid rgba(247, 221, 125, 0.2) !important;
            border-radius: 1.5rem !important;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3) !important;
            max-height: 250px !important;
            padding: 8px !important;
            color: #FFE8BE !important;
        }

        .iti__search-input {
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #1F2A44 !important;
            border-radius: 0.75rem !important;
            padding: 8px 12px !important;
            margin-bottom: 6px !important;
        }

        .iti__country {
            padding: 10px 12px !important;
            border-radius: 0.75rem !important;
            transition: all 0.2s ease;
        }

        .iti__country:hover,
        .iti__country.iti__highlight {
            background-color: #427AB5 !important;
            color: #ffffff !important;
        }

        .iti__country-name,
        .iti__dial-code {
            color: #1F2A44 !important;
            font-weight: 600 !important;
        }

        .iti__country:hover .iti__country-name,
        .iti__country:hover .iti__dial-code {
            color: #ffffff !important;
        }

        .iti__selected-country {
            background-color: transparent !important;
            padding-left: 14px !important;
            border-radius: 1rem 0 0 1rem !important;
        }

        .iti__selected-dial-code {
            color: #1F2A44 !important;
            font-weight: bold;
            font-size: 0.875rem;
            margin-left: 6px;
        }

        .iti__arrow {
            border-top-color: #1F2A44 !important;
        }

        .iti__arrow--up {
            border-bottom-color: #1F2A44 !important;
        }

        .iti {
            width: 100% !important;
            display: block !important;
        }

        .iti__country-list {
            background-color: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 1rem !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1) !important;
            z-index: 50 !important;
        }
    </style>
</head>

<body x-data="{ sidebarOpen: false }">
    <!-- roti panggang notif -->
    @if(session('success') || session('error') || $errors->any())
        <div id="toast-container" class="fixed top-5 right-5 z-50 flex flex-col gap-3">
            <!-- yey berhasil tcoy -->
            @if(session('success'))
                <div class="toast-msg flex items-center p-4 gap-5 w-full max-w-xs text-[#FFE8BE] bg-[#1f2a44]/80 backdrop-blur-md rounded-xl shadow-xl border-l-4 border-green-600 transform transition-all duration-500 translate-x-0 opacity-100"
                    role="alert">
                    <div
                        class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-600 bg-green-100 rounded-lg">
                        <i class="ri-checkbox-circle-fill text-xl"></i>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="ml-3 text-sm font-bold text-[#FFE8BE]">
                            SUKSES
                        </div>
                        <div class="ml-3 text-sm font-normal text-[#FFE8BE]">
                            {{ session('success') }}
                        </div>
                    </div>
                    <button type="button"
                        class="ml-auto -mx-1.5 -my-1.5 bg-transparent text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 transition-colors"
                        onclick="this.parentElement.remove()">
                        <i class="ri-close-line text-lg"></i>
                    </button>
                </div>
            @endif

            <!-- yah sybauannyeong gagal -->
            @if(session('error') || $errors->any())
                <div class="toast-msg flex items-center p-4 gap-5 w-full max-w-xs text-[#FFE8BE] bg-[#1f2a44]/80 backdrop-blur-md rounded-xl shadow-xl border-l-4 border-red-600 transform transition-all duration-500 translate-x-0 opacity-100"
                    role="alert">
                    <div
                        class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-600 bg-red-100 rounded-lg">
                        <i class="ri-close-circle-fill text-xl"></i>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="ml-3 text-sm font-bold text-[#FFE8BE]">😵 GAGAL</div>
                        <div class="ml-3 text-sm font-normal text-[#FFE8BE]">
                            @if(session('error'))
                                {{ session('error') }}
                            @else
                                <ul class="list-disc list-inside text-left text-xs space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                    <button type="button"
                        class="ml-auto -mx-1.5 -my-1.5 bg-transparent text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 transition-colors"
                        onclick="this.parentElement.remove()">
                        <i class="ri-close-line text-lg"></i>
                    </button>
                </div>
            @endif
        </div>
    @endif

    <div class="flex h-screen overflow-hidden">
        @include('layouts.navigation')

        <div class="flex-1 flex flex-col overflow-y-auto">
            <main class="p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(() => {
            const toasts = document.querySelectorAll('.toast-msg');

            toasts.forEach(t => {
                t.classList.replace('translate-x-0', 'translate-x-[120%]');
                t.classList.replace('opacity-100', 'opacity-0');
                setTimeout(() => t.remove(), 500);
            })
        }, 3000)
    })
</script>


</html>