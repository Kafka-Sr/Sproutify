<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPROUTIFY - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Include Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.0/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.0/firebase-database.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.0/firebase-storage.js"></script>
    <style>
        body.dark-mode {
        color: white;
        background-color: #121212;
      }
    /* Glassmorphism Effect with Farm Theme */
    .glass {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        transition: all 0.3s ease;
    }

    .glass:hover {
        background: rgba(255, 255, 255, 0.25);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
    }

    .glass-pill {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 4px 16px 0 rgba(31, 38, 135, 0.1);
        border-radius: 9999px;
    }

    /* Farm-themed dropdown */
    #user-dropdown {
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        background-color: rgba(139, 195, 74, 0.1); /* subtle green tint */
    }

    #user-dropdown button:hover {
        color: #4CAF50; /* healthy plant green */
        transform: translateX(2px);
    }

    /* Nature-inspired scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: rgba(210, 245, 180, 0.1); /* light green tint */
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: rgba(139, 195, 74, 0.5); /* leaf green */
        border-radius: 10px;
    }

    /* Growing animation for sensor cards */
    @keyframes grow {
        0% { transform: scale(1); }
        50% { transform: scale(1.03); }
        100% { transform: scale(1); }
    }

    .sensor-card:hover {
        animation: grow 1.5s infinite;
        box-shadow: 0 8px 32px 0 rgba(76, 175, 80, 0.2);
    }

    /* Farm-themed tabs */
    .tab-active {
        background: rgba(139, 195, 74, 0.2); /* semi-transparent green */
        color: #2E7D32; /* dark green */
        font-weight: 600;
        border-bottom: 2px solid #4CAF50;
    }

    /* Date filter controls with farm style */
    #start-date, #end-date,
    #alerts-start-date, #alerts-end-date {
        max-width: 150px;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(139, 195, 74, 0.3);
        color: #2E7D32;
    }

    #apply-filters, #reset-filters,
    #apply-alerts-filters, #reset-alerts-filters {
        min-width: 80px;
        transition: all 0.2s ease;
    }

    #apply-filters, #apply-alerts-filters {
        background-color: #4CAF50; /* healthy green */
    }

    #apply-filters:hover, #apply-alerts-filters:hover {
        background-color: #388E3C; /* darker green */
    }

    #reset-filters, #reset-alerts-filters {
        background-color: #8D6E63; /* earth brown */
    }

    #reset-filters:hover, #reset-alerts-filters:hover {
        background-color: #6D4C41; /* darker brown */
    }

    /* Responsive design for farm dashboard */
    @media (max-width: 768px) {
        .flex.space-x-2 {
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        #start-date, #end-date,
        #alerts-start-date, #alerts-end-date {
            max-width: 120px;
            font-size: 0.9rem;
        }
        
        #apply-filters, #reset-filters,
        #apply-alerts-filters, #reset-alerts-filters {
            min-width: 70px;
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
    }

    /* Custom Side Alert */
    .side-alert {
        position: fixed;
        top: 20px;
        right: 20px;
        width: 300px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        border-radius: 12px;
        z-index: 1000;
        transform: translateX(120%);
        transition: transform 0.3s ease-out;
    }

    .side-alert.show {
        transform: translateX(0);
    }

    .side-alert .close {
        position: absolute;
        top: 10px;
        right: 10px;
        cursor: pointer;
    }

    .delete-alert-btn {
        display: none; /* Hidden by default */
    }

    .admin .delete-alert-btn {
        display: inline-block; /* Only show for admin */
    }
    </style>
</head>
<body class="font-sans bg-gradient-to-br from-green-50 to-blue-50 min-h-screen">
    <!-- Navbar -->
    <nav class="glass fixed w-full z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-green-600">SPROUTIFY</div>
            <div class="flex items-center space-x-4">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gray-700"></div>
                </label>
                <!-- User dropdown container -->
                <div class="relative">
                    <button id="user-menu-button" class="flex items-center space-x-3 focus:outline-none">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-800 font-bold">
                            {{ strtoupper(substr($user['name'], 0, 1)) }}
                        </div>
                        <div>{{ $user['name'] }}</div>
                    </button>
                    
                    <div id="user-dropdown" class="hidden absolute left-0 mt-3 w-40 glass rounded-lg shadow-xl py-2 z-50">
                        <form method="POST" action="{{ route('logout') }}" class="block px-4 py-2 text-gray-800 hover:bg-green-100 transition-colors">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <script>
        // Dark mode toggle with localStorage
        const toggle = document.getElementById('darkToggle');
        const html = document.documentElement;
        const savedTheme = localStorage.getItem('theme');

        if (savedTheme === 'dark') {
            html.classList.add('dark');
            toggle.checked = true;
        } else {
            html.classList.remove('dark');
            toggle.checked = false;
        }

        toggle.addEventListener('change', function () {
            if (this.checked) {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
        });
    </script>

    <!-- Main Dashboard -->
    <div class="container mx-auto px-4 pt-24 pb-12">
        <!-- Centered Pill-Shaped Tabs Navigation -->
        <div class="flex justify-center mb-8">
            <div class="glass-pill inline-flex p-1">
                <button id="dashboard-tab" class="tab-active py-2 px-6 rounded-full transition-all">Dashboard</button>
                <button id="history-tab" class="py-2 px-6 rounded-full transition-all hover:bg-white hover:bg-opacity-20">History</button>
                <button id="notes-tab" class="py-2 px-6 rounded-full transition-all hover:bg-white hover:bg-opacity-20">Notes</button>
                <button id="alerts-tab" class="py-2 px-6 rounded-full transition-all hover:bg-white hover:bg-opacity-20">Alerts</button>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div id="dashboard-content" class="tab-content">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Plant Monitoring Dashboard</h1>
            
            <!-- Sensor Data Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <!-- Temperature Card -->
                <div class="sensor-card glass rounded-xl p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700">Temperature</h3>
                            <div class="text-3xl font-bold mt-2"> <span id="temp">--</span> °C</div>
                        </div>
                        <div class="text-4xl">🌡</div>
                    </div>
                </div>
                
                <!-- Humidity Card -->
                <div class="sensor-card glass rounded-xl p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700">Humidity</h3>
                            <div class="text-3xl font-bold mt-2"><span id="hum">--</span> %</div>
                        </div>
                        <div class="text-4xl">💧</div>
                    </div>
                </div>
                
                <!-- Soil Moisture Card -->
                <div class="sensor-card glass rounded-xl p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700">Soil Moisture</h3>
                            <div class="text-3xl font-bold mt-2"><span id="soil">--</span> %</div>
                        </div>
                        <div class="text-4xl">🌱</div>
                    </div>
                </div>

                <!-- Soil Status Card -->
                <div class="sensor-card glass rounded-xl p-6 col-span-1 md:col-span-2 lg:col-span-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700">Soil Status</h3>
                            <div class="text-3xl font-bold mt-2"><span id="stat">--</span></div>
                        </div>
                    <div class="text-4xl">ℹ️</div>
                    </div>
                </div>
                </div>

                <!-- Manual Pump Control -->
                @if($user['role'] === 'admin')
                <div class="glass rounded-xl p-6 col-span-1 md:col-span-2 lg:col-span-3 mb-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700">Manual Pump Control</h3>
                            <div class="text-xl mt-2">
                                Current Status: <span id="pump-status-display">--</span>
                            </div>
                        </div>
                        <div class="flex space-x-4">
                            <button id="activate-pump-btn" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition">
                                Activate Pump
                            </button>
                            <button id="deactivate-pump-btn" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition">
                                Deactivate Pump
                            </button>
                        </div>
                    </div>
                </div>
                @endif
            
            <!-- Charts Section -->
            <div class="glass rounded-xl p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Sensor Data History</h2>
                <div class="h-64">
                    <canvas id="sensorChart"></canvas>
                </div>
            </div>
        </div>

        <!-- History Content -->
        <div id="history-content" class="tab-content hidden">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Data History</h1>
                <div class="flex space-x-2">
                    <select id="history-sensor-select" class="glass rounded-lg px-4 py-2">
                        <option value="all">All Sensors</option>
                        <option value="temperature">Temperature</option>
                        <option value="humidity">Humidity</option>
                        <option value="soil">Soil Moisture</option>
                    </select>
                    <div class="glass rounded-lg px-4 py-2 flex items-center space-x-2">
                        <input type="date" id="start-date" class="rounded-lg px-3 py-1 w-[400px]">
                        <span class="text-sm">to</span>
                        <input type="date" id="end-date" class="rounded-lg px-3 py-1 w-[400px]">
                        <button id="apply-filters" class="rounded-lg px-3 py-1 bg-green-600 text-white text-sm">Apply</button>
                        <button id="reset-filters" class="rounded-lg px-3 py-1 bg-gray-600 text-white text-sm">Reset</button>
                    </div>
                </div>
            </div>
            
            <div class="glass rounded-xl p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Humidity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Temperature</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Soil Moisture</th>
                            </tr>
                        </thead>
                        <tbody id="history-data" class="divide-y divide-gray-200">
                            <!-- History data will be inserted here by JavaScript -->
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex justify-between items-center">
                    <div class="text-sm text-gray-600" id="history-count">Showing 0 entries</div>
                    <div class="flex space-x-2">
                        <button id="history-prev" class="glass rounded-lg px-4 py-2 disabled:opacity-50" disabled>Previous</button>
                        <button id="history-next" class="glass rounded-lg px-4 py-2 disabled:opacity-50" disabled>Next</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes Content -->
        <div id="notes-content" class="tab-content hidden">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Plant Notes</h1>
            <button id="add-note-btn" class="glass rounded-lg px-4 py-2 bg-green-600 text-white hover:bg-green-700">Add New Note</button>
        </div>
        
        <!-- Add Note Form (hidden by default) -->
        <div id="add-note-form" class="glass rounded-xl p-6 mb-8 hidden">
            <h2 id="form-title" class="text-xl font-semibold text-gray-700 mb-4">Add New Note</h2>
            <form id="note-form">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Title</label>
                <input type="text" id="note-title"
                    class="glass rounded-lg w-full px-4 py-2"
                    required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Content</label>
                <textarea id="note-content" rows="4"
                        class="glass rounded-lg w-full px-4 py-2"
                        required></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" id="cancel-note-btn"
                        class="glass rounded-lg px-4 py-2">
                Cancel
                </button>
                <button type="submit"
                        class="glass rounded-lg px-4 py-2 bg-green-600 text-white hover:bg-green-700">
                Save
                </button>
            </div>
            </form>
        </div>
        
        <!-- Notes Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="notes-grid">
            <!-- Notes will be inserted here by JavaScript -->
        </div>
    </div>

    <!-- Alerts Content -->
    <div id="alerts-content" class="tab-content hidden">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Automatic Pump Activations</h1>
            <div class="flex space-x-2">
                <input type="date" id="alerts-start-date" class="glass rounded-lg px-3 py-1 w-[400px]">
                <span class="text-sm">to</span>
                <input type="date" id="alerts-end-date" class="glass rounded-lg px-3 py-1 w-[400px]">
                <button id="apply-alerts-filters" class="rounded-lg px-3 py-1 bg-green-600 text-white text-sm">Apply</button>
                <button id="reset-alerts-filters" class="rounded-lg px-3 py-1 bg-gray-600 text-white text-sm">Reset</button>
            </div>
        </div>
        
        <div class="glass rounded-xl p-6">
            <div class="space-y-4" id="alerts-list">
                <!-- Sample alert entry (will be replaced by JavaScript) -->
                <div class="alert-entry glass rounded-lg p-4">
                    <div class="font-medium">12/05/2025 14:30:45</div>
                    <div class="text-green-600">
                        🌱 The automatic pump was turned on because the soil is dry
                    </div>
                    <div class="text-sm text-gray-500">
                        Soil Moisture: 25% (KERING)
                    </div>
                </div>
            </div>
            <div class="mt-4 flex justify-between items-center">
                <div class="text-sm text-gray-600" id="alerts-count">Showing 0 notifications</div>
                <div class="flex space-x-2">
                    <button id="alerts-prev" class="glass rounded-lg px-4 py-2 disabled:opacity-50" disabled>Previous</button>
                    <button id="alerts-next" class="glass rounded-lg px-4 py-2 disabled:opacity-50" disabled>Next</button>
                </div>
            </div>
        </div>
    </div>

</div>

    <script>
    window.firebaseConfig = {
        apiKey: "{{ config('services.firebase.api_key') }}",
        authDomain: "{{ config('services.firebase.auth_domain') }}",
        databaseURL: "{{ config('services.firebase.database_url') }}",
        projectId: "{{ config('services.firebase.project_id') }}",
        storageBucket: "{{ config('services.firebase.storage_bucket') }}",
        messagingSenderId: "{{ config('services.firebase.messaging_sender_id') }}",
        appId: "{{ config('services.firebase.app_id') }}"
    };
    window.userId = "{{ auth()->id() }}"; // Or your hardcoded ID
    </script>

    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>

    <!-- Side Alert Notification -->
    <div id="side-alert" class="side-alert hidden">
        <span class="close">&times;</span>
        <div id="alert-message"></div>
        <small id="alert-time"></small>
    </div>
</body>
</html>