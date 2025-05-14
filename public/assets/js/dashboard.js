// public/js/dashboard.js
document.addEventListener('DOMContentLoaded', function() {
    // Firebase configuration 
    const firebaseConfig = window.firebaseConfig;

    // Initialize Firebase
    firebase.initializeApp(firebaseConfig);
    const userId = window.userId || "j2yPIWEiV8YL7HGvIgJhdeUBfm52";
    const alertsRef = firebase.database().ref(`Database/${userId}/alerts`);
    const pumpStatusRef = firebase.database().ref(`Database/${userId}/pump_status`);
    const soilStatusRef = firebase.database().ref(`Database/${userId}/soil_status`);

    // Add this line right before the end of the DOMContentLoaded function
    setupPumpControls();

    // INI PUMP CONTROL MANUAL
    function setupPumpControls() {
        // DOM Elements
        const activatePumpBtn = document.getElementById('activate-pump-btn');
        const deactivatePumpBtn = document.getElementById('deactivate-pump-btn');
        const pumpStatusDisplay = document.getElementById('pump-status-display');

        // Only proceed if elements exist (for admin users)
        if (!activatePumpBtn || !deactivatePumpBtn) return;

        // Firebase references
        const pumpControlRef = firebase.database().ref(`Database/${userId}/control_pump`);
        const pumpStatusRef = firebase.database().ref(`Database/${userId}/control_pump`);

        // Monitor real-time pump status
        pumpStatusRef.on('value', (snapshot) => {
            const status = snapshot.val();
            if (status) {
                pumpStatusDisplay.textContent = status;
                activatePumpBtn.disabled = (status === "ON");
                deactivatePumpBtn.disabled = (status === "OFF");
            }
        });

        // Button event listeners
        activatePumpBtn.addEventListener('click', () => {
            if (confirm("Activate pump now?")) {
                pumpControlRef.set("ON")
                    .then(() => console.log("Pump activated"))
                    .catch(err => console.error("Activation failed:", err));
            }
        });

        deactivatePumpBtn.addEventListener('click', () => {
            if (confirm("Deactivate pump now?")) {
                pumpControlRef.set("OFF")
                    .then(() => console.log("Pump deactivated"))
                    .catch(err => console.error("Deactivation failed:", err));
            }
        });
    }

    // INI ALERTS (ON SIDE OF SCREEN)
    let lastAlertKey = null;

    // Initialize alerts
    function initAlerts() {
        // Add admin class to body if admin
        if (isAdmin) {
            document.body.classList.add('admin');
        }

        // Monitor new alerts
        alertsRef.orderByKey().limitToLast(1).on('child_added', (snapshot) => {
            const alertData = snapshot.val();
            const alertKey = snapshot.key;
            
            // Only show if it's a new alert
            if (alertKey !== lastAlertKey) {
                showSideAlert(alertData);
                lastAlertKey = alertKey;
            }
        });

        // Setup alerts tab
        setupAlertsTab();
    }

    // Show side alert
    function showSideAlert(alertData) {
        const sideAlert = document.getElementById('side-alert');
        const alertMessage = document.getElementById('alert-message');
        const alertTime = document.getElementById('alert-time');
        
        // Format timestamp (YY/MM/DD HH:MM:SS)
        const ts = alertData.timestamp;
        const formattedTime = `${ts.slice(0,4)}/${ts.slice(4,6)}/${ts.slice(6,8)} ${ts.slice(8,10)}:${ts.slice(10,12)}:${ts.slice(12,14)}`;
        
        alertMessage.textContent = `🌱 Pump automatically activated (Soil: ${alertData.soil_percentage}%)`;
        alertTime.textContent = formattedTime;
        
        sideAlert.classList.remove('hidden');
        sideAlert.classList.add('show');
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            sideAlert.classList.remove('show');
        }, 5000);
    }

    // Close alert handler
    document.querySelector('.side-alert .close')?.addEventListener('click', () => {
        document.getElementById('side-alert').classList.remove('show');
    });

    // Alerts Tab System
    function setupAlertsTab() {
        const alerts = {
            allAlerts: [],
            filteredAlerts: [],
            currentPage: 1,
            rowsPerPage: 10,
            ref: alertsRef,

            init() {
                this.setupEvents();
                this.loadData();
            },

            setupEvents() {
                document.getElementById('alerts-prev')?.addEventListener('click', () => this.changePage(-1));
                document.getElementById('alerts-next')?.addEventListener('click', () => this.changePage(1));
                document.getElementById('apply-alerts-filters')?.addEventListener('click', () => this.applyFilters());
                document.getElementById('reset-alerts-filters')?.addEventListener('click', () => this.resetFilters());
                
                document.getElementById('alerts-content')?.addEventListener('click', (e) => {
                    const deleteBtn = e.target.closest('.delete-alert-btn');
                    if (deleteBtn) this.deleteAlert(deleteBtn.dataset.id);
                });
            },

            renderList(page = 1) {
                const tbody = document.getElementById('alerts-list');
                if (!tbody) return;
                
                const start = (page-1)*this.rowsPerPage;
                const slice = this.filteredAlerts.slice(start, start + this.rowsPerPage);

                tbody.innerHTML = slice.length ? slice.map(alert => `
                    <div class="glass rounded-lg p-4 mb-2 relative">
                        <div class="font-medium">${this.formatAlertDate(alert.data.timestamp)}</div>
                        <div class="text-green-600">
                            🌱 Pump automatically activated
                        </div>
                        <div class="text-sm text-gray-500">
                            Soil Moisture: ${alert.data.soil_percentage}%
                        </div>
                        <button class="delete-alert-btn absolute top-2 right-2 text-red-500 hover:text-red-700" 
                                data-id="${alert.key}">
                            🗑️
                        </button>
                    </div>
                `).join('') : `<div class="text-center py-4 text-gray-500">No alerts found</div>`;

                const countDisplay = document.getElementById('alerts-count');
                if (countDisplay) {
                    countDisplay.textContent = 
                        `Showing ${Math.min(start + this.rowsPerPage, this.filteredAlerts.length)} of ${this.filteredAlerts.length} alerts`;
                }
                
                const prevBtn = document.getElementById('alerts-prev');
                const nextBtn = document.getElementById('alerts-next');
                if (prevBtn && nextBtn) {
                    prevBtn.disabled = page === 1;
                    nextBtn.disabled = page >= Math.ceil(this.filteredAlerts.length/this.rowsPerPage);
                }
            },

            formatAlertDate(timestamp) {
                if (typeof timestamp !== 'string' || timestamp.length !== 14) return timestamp;
                return `${timestamp.slice(0,4)}/${timestamp.slice(4,6)}/${timestamp.slice(6,8)} ${timestamp.slice(8,10)}:${timestamp.slice(10,12)}`;
            },

            async loadData() {
                try {
                    const snapshot = await this.ref.orderByKey().once('value');
                    this.allAlerts = [];
                    snapshot.forEach(cs => {
                        this.allAlerts.push({ 
                            key: cs.key, 
                            data: cs.val() 
                        });
                    });
                    this.filteredAlerts = [...this.allAlerts.reverse()];
                    this.currentPage = 1;
                    this.renderList();
                } catch (err) {
                    console.error("Failed to load alerts:", err);
                }
            },

            applyFilters() {
                const startDate = document.getElementById('alerts-start-date')?.value;
                const endDate = document.getElementById('alerts-end-date')?.value;
                
                const startTS = startDate ? startDate.replace(/-/g, '') : null;
                const endTS = endDate ? endDate.replace(/-/g, '') : null;
                
                this.filteredAlerts = this.allAlerts.filter(alert => {
                    const alertTS = alert.data.timestamp.slice(0,8); // YYYYMMDD
                    return (!startTS || alertTS >= startTS) && (!endTS || alertTS <= endTS);
                });
                
                this.currentPage = 1;
                this.renderList();
            },

            resetFilters() {
                const startDate = document.getElementById('alerts-start-date');
                const endDate = document.getElementById('alerts-end-date');
                
                if (startDate) startDate.value = '';
                if (endDate) endDate.value = '';
                
                this.filteredAlerts = [...this.allAlerts];
                this.currentPage = 1;
                this.renderList();
            },

            changePage(delta) {
                this.currentPage += delta;
                this.renderList(this.currentPage);
            },

            async deleteAlert(id) {
                if (!isAdmin) return;
                
                if (confirm("Delete this alert?")) {
                    try {
                        await this.ref.child(id).remove();
                        this.loadData();
                    } catch (err) {
                        console.error("Failed to delete:", err);
                    }
                }
            }
        };

        // Initialize when alerts tab is clicked
        document.getElementById('alerts-tab')?.addEventListener('click', () => {
            alerts.init();
        });
    }

    // Initialize alert system when DOM is ready
    document.addEventListener('DOMContentLoaded', () => {
        initAlerts();
    });

    const readingsRef = firebase.database().ref(`Database/${userId}/readings`);
    const ref = firebase.database().ref(`Database/${userId}/readings`); 

    // INI LOGOUT
    const userMenuButton = document.getElementById('user-menu-button');
    const userDropdown = document.getElementById('user-dropdown');

    if (userMenuButton && userDropdown) {
        // Toggle dropdown on click
        userMenuButton.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            userDropdown.classList.add('hidden');
        });
        
        // Prevent dropdown from closing when clicking inside it
        userDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }  
    
    // DOM Elements
    const tabButtons = {
        dashboard: document.getElementById('dashboard-tab'),
        history: document.getElementById('history-tab'),
        notes: document.getElementById('notes-tab'),
        alerts: document.getElementById('alerts-tab')
    };
    
    const tabContents = {
        dashboard: document.getElementById('dashboard-content'),
        history: document.getElementById('history-content'),
        notes: document.getElementById('notes-content'),
        alerts: document.getElementById('alerts-content')
    };

    // INI DASHBOARD DATA
    // Inisialisasi data dashboard
    const Hum = document.getElementById('hum');
    const Soil = document.getElementById('soil');
    const Temp = document.getElementById('temp');
    const Stat = document.getElementById('stat');

    // Membaca data
    readingsRef.orderByKey().limitToLast(1).on('value', snapshot => {
    if (!snapshot.exists()) {
        console.error('Firebase: No data under Database/.../readings');
        return;
    }
    snapshot.forEach(childSnap => {
        const d = childSnap.val();
        console.log('Latest reading:', d);
        Hum.innerText = Number(d.humidity);
        Soil.innerText = Number(d.soil_percentage);
        Stat.innerText = String(d.soil_status);
        Temp.innerText = Number(d.temperature).toFixed(1);
    });
    }, error => {
    console.error('Firebase read failed:', error);
    });

    // INI UNTUK TAB SWITCHING
    for (const [tabName, button] of Object.entries(tabButtons)) {
        button.addEventListener('click', () => {
            // Update active tab styling
            for (const btn of Object.values(tabButtons)) {
                btn.classList.remove('tab-active');
            }
            button.classList.add('tab-active');
            
            // Show the correct content
            for (const content of Object.values(tabContents)) {
                content.classList.add('hidden');
            }
            tabContents[tabName].classList.remove('hidden');
            
            // Initialize charts or other tab-specific functionality
            if (tabName === 'dashboard') {
                initCharts();
            } else if (tabName === 'history') {
                loadHistoryData();
            } else if (tabName === 'notes') {
                loadNotes();
            }
        });
    }
    
    // — helper yang sama seperti di History —
    function parseTimestampString(ts) {
        if (typeof ts !== 'string' || ts.length !== 14) return NaN;
        const y  = +ts.slice(0,4),
            m  = +ts.slice(4,6)-1,
            d  = +ts.slice(6,8),
            h  = +ts.slice(8,10),
            mi = +ts.slice(10,12),
            s  = +ts.slice(12,14);
        return new Date(y,m,d,h,mi,s).getTime();
    }

    // format label jam:menit dari ms
    function formatLabelTime(ms) {
        const dt = new Date(ms);
        if (isNaN(dt)) return '-';
        const pad = n=>n.toString().padStart(2,'0');
        return `${pad(dt.getHours())}:${pad(dt.getMinutes())}`;
    }

    // inisialisasi chart
    let sensorChart;
    function initCharts() {
        const ctx = document.getElementById('sensorChart').getContext('2d');
        if (sensorChart) sensorChart.destroy();
        sensorChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [
            { label: 'Temperature (°C)', data: [], tension: 0.1 },
            { label: 'Humidity (%)',    data: [], tension: 0.1 },
            { label: 'Soil Moisture (%)',data: [], tension: 0.1 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
        });
        updateChartData();
    }

    // ambil 24 data terakhir, parsed timestamp-nya
    function updateChartData() {
        ref.orderByChild('timestamp').limitToLast(24).once('value', snapshot => {
        const labels = [], tempData = [], humData = [], soilData = [];

        snapshot.forEach(childSnap => {
            const d = childSnap.val();
            const ms = parseTimestampString(d.timestamp);
            if (!isNaN(ms)) {
            labels.push(formatLabelTime(ms));
            tempData.push(parseFloat(d.temperature)    || null);
            humData.push(parseFloat(d.humidity)        || null);
            soilData.push(parseFloat(d.soil_percentage)|| null);
            }
        });

        // update chart
        sensorChart.data.labels           = labels;
        sensorChart.data.datasets[0].data = tempData;
        sensorChart.data.datasets[1].data = humData;
        sensorChart.data.datasets[2].data = soilData;
        sensorChart.update();
        });
    }
    
    // Jalankan sekali biar chart muncul
    window.addEventListener('DOMContentLoaded', initCharts);

    // INI HISTORY
    function parseTimestampString(ts) {
        if (typeof ts !== 'string' || ts.length !== 14) return null;
        const year   = +ts.slice(0,4);
        const month  = +ts.slice(4,6) - 1;  // zero‑based
        const day    = +ts.slice(6,8);
        const hour   = +ts.slice(8,10);
        const minute = +ts.slice(10,12);
        const second = +ts.slice(12,14);
        return new Date(year, month, day, hour, minute, second);
    }

    // --- Format jadi "YYYY‑MM‑DD HH:MM:SS" ---
    function formatDate(tsString) {
        const dt = parseTimestampString(tsString);
        if (!dt || isNaN(dt)) return '-';
        const pad = n => n.toString().padStart(2,'0');
        return `${dt.getFullYear()}-${pad(dt.getMonth() + 1)}-${pad(dt.getDate())} ${pad(dt.getHours())}:${pad(dt.getMinutes())}:${pad(dt.getSeconds())}`;
    }
    

    // --- History setup ---
    let allData = [];
    let currentPage = 1;
    const rowsPerPage = 10;
    const tbody = document.getElementById('history-data');

    function renderTable(page = 1) {
        tbody.innerHTML = '';
        const start = (page-1)*rowsPerPage;
        const end = start + rowsPerPage;
        const slice = filteredData.slice(start, end);

        if (!slice.length) {
        tbody.innerHTML = `
            <tr>
            <td colspan="4" class="text-center py-4">Tidak ada data tersedia.</td>
            </tr>`;
        return;
        }

        tbody.innerHTML = slice.map(({ data }) => {
        const T = data.temperature    ? parseFloat(data.temperature).toFixed(2) : '-';
        const H = data.humidity       ? parseFloat(data.humidity).toFixed(2)    : '-';
        const S = data.soil_percentage? parseFloat(data.soil_percentage).toFixed(2) : '-';
        return `
            <tr>
            <td class="px-4 py-2">${formatDate(data.timestamp)}</td>
            <td class="px-4 py-2">${H}</td>
            <td class="px-4 py-2">${T}</td>
            <td class="px-4 py-2">${S}</td>
            </tr>`;
        }).join('');

        // pagination controls
        document.getElementById('history-count').textContent =
            `Menampilkan ${Math.min(filteredData.length, page*rowsPerPage)} dari ${filteredData.length} entri`;
        document.getElementById('history-prev').disabled = page===1;
        document.getElementById('history-next').disabled = page >= Math.ceil(filteredData.length/rowsPerPage);
    }

    function changePage(delta) {
        currentPage += delta;
        renderTable(currentPage);
    }

    function loadHistoryData() {
        currentPage = 1;
        renderTable(currentPage);
    }

    document.getElementById('history-prev').addEventListener('click', ()=> changePage(-1));
    document.getElementById('history-next').addEventListener('click', ()=> changePage(1));

    // --- Firebase listener, rebuild allData setiap berubah ---
    ref.orderByChild('timestamp').on('value', snapshot => {
        allData = [];
        snapshot.forEach(cs => {
        allData.push({ key: cs.key, data: cs.val() });
        });
        allData.reverse();      // taruh yang terbaru di depan
        filteredData = [...allData];
        renderTable(currentPage);
    });

    // INI QUERY HISTORY
    // --- Date Filtering Functions ---
    function getStartOfDay(date) {
        const d = new Date(date);
        d.setHours(0, 0, 0, 0);
        return d;
    }

    function getEndOfDay(date) {
        const d = new Date(date);
        d.setHours(23, 59, 59, 999);
        return d;
    }

    function filterDataByDateRange(data, startDate, endDate) {
        if (!startDate && !endDate) return data;
        
        return data.filter(item => {
            const itemDate = parseTimestampString(item.data.timestamp);
            if (!itemDate) return false;
            
            const itemTime = itemDate.getTime();
            const startTime = startDate ? getStartOfDay(startDate).getTime() : -Infinity;
            const endTime = endDate ? getEndOfDay(endDate).getTime() : Infinity;
            
            return itemTime >= startTime && itemTime <= endTime;
        });
    }

    function filterDataBySensor(data, sensorType) {
        if (sensorType === 'all') return data;
        
        return data.map(item => {
            const filteredData = {...item.data};
            
            // Keep only the selected sensor data
            if (sensorType === 'temperature') {
                return {
                    ...item,
                    data: {
                        timestamp: filteredData.timestamp,
                        temperature: filteredData.temperature
                    }
                };
            } else if (sensorType === 'humidity') {
                return {
                    ...item,
                    data: {
                        timestamp: filteredData.timestamp,
                        humidity: filteredData.humidity
                    }
                };
            } else if (sensorType === 'soil') {
                return {
                    ...item,
                    data: {
                        timestamp: filteredData.timestamp,
                        soil_percentage: filteredData.soil_percentage
                    }
                };
            }
            
            return item;
        });
    }

    let filteredData = [];
    let currentFilters = {
        sensor: 'all',
        startDate: null,
        endDate: null
    };

    function applyFilters() {
        // Get current filter values
        const sensorType = document.getElementById('history-sensor-select').value;
        const startDate = document.getElementById('start-date').value ? new Date(document.getElementById('start-date').value) : null;
        const endDate = document.getElementById('end-date').value ? new Date(document.getElementById('end-date').value) : null;
        
        // Store current filters
        currentFilters = { sensor: sensorType, startDate, endDate };
        
        // Apply filters
        filteredData = [...allData];
        filteredData = filterDataByDateRange(filteredData, startDate, endDate);
        filteredData = filterDataBySensor(filteredData, sensorType);
        
        // Reset to first page and render
        currentPage = 1;
        renderTable(currentPage);
    }

    document.getElementById('history-sensor-select').addEventListener('change', applyFilters);

    // Update renderTable to use filteredData
    function renderTable(page = 1) {
        tbody.innerHTML = '';
        const start = (page-1)*rowsPerPage;
        const end = start + rowsPerPage;
        const slice = filteredData.slice(start, end);
    
        if (!slice.length) {
            tbody.innerHTML = `
            <tr>
                <td colspan="4" class="text-center py-4">No data found for selected filters</td>
            </tr>`;
            document.getElementById('history-count').textContent =
                `Showing 0 of ${filteredData.length} entries`;
            document.getElementById('history-prev').disabled = true;
            document.getElementById('history-next').disabled = true;
            return;
        }
    
        const sensorType = document.getElementById('history-sensor-select').value;
        
        tbody.innerHTML = slice.map(({ data }) => {
            const timestamp = formatDate(data.timestamp);
            
            if (sensorType === 'temperature') {
                const T = data.temperature ? parseFloat(data.temperature).toFixed(2) : '-';
                return `
                <tr>
                    <td class="px-4 py-2">${timestamp}</td>
                    <td class="px-4 py-2">-</td>
                    <td class="px-4 py-2">${T}</td>
                    <td class="px-4 py-2">-</td>
                </tr>`;
            } else if (sensorType === 'humidity') {
                const H = data.humidity ? parseFloat(data.humidity).toFixed(2) : '-';
                return `
                <tr>
                    <td class="px-4 py-2">${timestamp}</td>
                    <td class="px-4 py-2">${H}</td>
                    <td class="px-4 py-2">-</td>
                    <td class="px-4 py-2">-</td>
                </tr>`;
            } else if (sensorType === 'soil') {
                const S = data.soil_percentage ? parseFloat(data.soil_percentage).toFixed(2) : '-';
                return `
                <tr>
                    <td class="px-4 py-2">${timestamp}</td>
                    <td class="px-4 py-2">-</td>
                    <td class="px-4 py-2">-</td>
                    <td class="px-4 py-2">${S}</td>
                </tr>`;
            } else {
                // Default case (all sensors)
                const T = data.temperature ? parseFloat(data.temperature).toFixed(2) : '-';
                const H = data.humidity ? parseFloat(data.humidity).toFixed(2) : '-';
                const S = data.soil_percentage ? parseFloat(data.soil_percentage).toFixed(2) : '-';
                return `
                <tr>
                    <td class="px-4 py-2">${timestamp}</td>
                    <td class="px-4 py-2">${H}</td>
                    <td class="px-4 py-2">${T}</td>
                    <td class="px-4 py-2">${S}</td>
                </tr>`;
            }
        }).join('');
    
        document.getElementById('history-count').textContent =
            `Showing ${Math.min(filteredData.length, page*rowsPerPage)} of ${filteredData.length} entries`;
        document.getElementById('history-prev').disabled = page === 1;
        document.getElementById('history-next').disabled = page >= Math.ceil(filteredData.length/rowsPerPage);
    }

    // Initialize filteredData with all data
    filteredData = [...allData];

    // Add event listeners for filter controls
    document.getElementById('apply-filters').addEventListener('click', applyFilters);
    document.getElementById('reset-filters').addEventListener('click', () => {
        document.getElementById('history-sensor-select').value = 'all';
        document.getElementById('start-date').value = '';
        document.getElementById('end-date').value = '';
        applyFilters();
    });
    
    let editingId = null;

    // INI NOTES
    // --- LOAD NOTES dari Firebase dan tampilkan ---
    function loadNotes() {
    firebase.database().ref('posts').once('value')
        .then(snapshot => {
        const notes = snapshot.val() || {};
        const notesGrid = document.getElementById('notes-grid');
        notesGrid.innerHTML = '';

        for (let noteId in notes) {
            const note = notes[noteId];
            const card = document.createElement('div');
            card.className = 'glass rounded-xl overflow-hidden hover:shadow-lg transition';
            card.innerHTML = `
            <div class="p-6">
                <h3 class="text-xl font-semibold mb-2">${note.title}</h3>
                <p class="text-gray-600 mb-4">${note.content}</p>
                <div class="flex justify-between items-center text-sm text-gray-500">
                <span>${note.created_at}</span>
                <div class="flex space-x-2">
                    <button class="edit-note text-blue-500 hover:text-blue-700"
                            data-id="${noteId}">
                    Edit
                    </button>
                    <button class="delete-note text-red-500 hover:text-red-700"
                            data-id="${noteId}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 
                                0116.138 21H7.862a2 2 0 
                                01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 
                                1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    </button>
                </div>
                </div>
            </div>`;
            notesGrid.appendChild(card);
        }
        })
        .catch(err => console.error('Error loading notes:', err));
    }

    // --- CONTROLS untuk form Add/Edit ---
    const addNoteBtn   = document.getElementById('add-note-btn');
    const addNoteForm  = document.getElementById('add-note-form');
    const cancelBtn    = document.getElementById('cancel-note-btn');
    const noteForm     = document.getElementById('note-form');
    const formTitle    = document.getElementById('form-title');

    // Tampilkan form untuk Add
    addNoteBtn.addEventListener('click', () => {
    formTitle.textContent = 'Add New Note';
    editingId = null;
    noteForm.reset();
    addNoteForm.classList.remove('hidden');
    addNoteBtn.classList.add('hidden');
    });

    // Batal Add/Edit
    cancelBtn.addEventListener('click', () => {
    addNoteForm.classList.add('hidden');
    addNoteBtn.classList.remove('hidden');
    editingId = null;
    noteForm.reset();
    });

    // Delegasi klik untuk tombol Edit & Delete
    document.addEventListener('click', e => {
    // EDIT
    if (e.target.closest('.edit-note')) {
        const id = e.target.closest('.edit-note').dataset.id;
        firebase.database().ref('posts/' + id).once('value')
        .then(snap => {
            const data = snap.val();
            formTitle.textContent = 'Edit Note';
            document.getElementById('note-title').value   = data.title;
            document.getElementById('note-content').value = data.content;
            editingId = id;
            addNoteForm.classList.remove('hidden');
            addNoteBtn.classList.add('hidden');
        });
    }

    // DELETE
    if (e.target.closest('.delete-note')) {
        const id = e.target.closest('.delete-note').dataset.id;
        if (confirm('Hapus notes ini?')) {
            firebase.database().ref('posts/' + id).remove()
            .then(() => {
                e.target.closest('.glass').remove();
                // Show success message or reload notes
                loadNotes();
            })
            .catch(err => {
                console.error('Error deleting:', err);
                alert('Gagal menghapus catatan');
            });
        }
    }
    });

    // SUBMIT form: Add baru atau Update yang diedit
    noteForm.addEventListener('submit', e => {
    e.preventDefault();
    const title   = document.getElementById('note-title').value;
    const content = document.getElementById('note-content').value;
    const id      = editingId || firebase.database().ref('posts').push().key;
    const now     = new Date().toLocaleString();

    const noteData = {
        title,
        content,
        created_at: editingId ? undefined : now,  // hanya set created_at saat baru
    };

    // Jika edit, jangan overwrite created_at
    const updates = {};
    updates['/posts/' + id + '/title']      = title;
    updates['/posts/' + id + '/content']    = content;
    if (!editingId) {
        updates['/posts/' + id + '/created_at'] = now;
    }

    firebase.database().ref().update(updates)
        .then(() => {
        noteForm.reset();
        addNoteForm.classList.add('hidden');
        addNoteBtn.classList.remove('hidden');
        editingId = null;
        loadNotes();
        })
        .catch(err => console.error('Error saving note:', err));
    });

    // LOAD pertama kali
    loadNotes();
    
    // INI ALERTS
    const alerts = {
        allAlerts: [],
        filteredAlerts: [],
        currentPage: 1,
        rowsPerPage: 10,
        ref: alertsRef,

        init() {
            this.setupEvents();
            this.loadData();
        },

        setupEvents() {
            document.getElementById('alerts-prev').addEventListener('click', () => this.changePage(-1));
            document.getElementById('alerts-next').addEventListener('click', () => this.changePage(1));
            document.getElementById('apply-alerts-filters').addEventListener('click', () => this.applyFilters());
            document.getElementById('reset-alerts-filters').addEventListener('click', () => this.resetFilters());
            
            document.getElementById('alerts-content').addEventListener('click', (e) => {
                const deleteBtn = e.target.closest('.delete-alert');
                if (deleteBtn) this.deleteAlert(deleteBtn.dataset.id);
            });
        },

        renderList(page = 1) {
            const start = (page-1)*this.rowsPerPage;
            const slice = this.filteredAlerts.slice(start, start + this.rowsPerPage);
            const alertsList = document.getElementById('alerts-list');

            alertsList.innerHTML = slice.length ? slice.map(alert => `
            <div class="glass rounded-lg p-4 flex justify-between items-center">
                <div>
                    <div class="font-medium">${this.formatAlertDate(alert.data.timestamp)}</div>
                    <div class="text-green-600">
                        🌱 Tanaman berhasil disiram secara otomatis
                    </div>
                    <div class="text-sm text-gray-500">
                        Soil Moisture: ${alert.data.soil_percentage}%
                    </div>
                </div>
                <button class="delete-alert text-red-500 hover:text-red-700 p-2" 
                        data-id="${alert.key}">
                    🗑️ Delete
                </button>
            </div>
            `).join('') : `<div class="text-center py-4 text-gray-500">No automatic pump activations found</div>`;

            document.getElementById('alerts-count').textContent = 
                `Showing ${Math.min(start + this.rowsPerPage, this.filteredAlerts.length)} of ${this.filteredAlerts.length} alerts`;
            document.getElementById('alerts-prev').disabled = page === 1;
            document.getElementById('alerts-next').disabled = page >= Math.ceil(this.filteredAlerts.length/this.rowsPerPage);
        },

        formatAlertDate(timestamp) {
            if (typeof timestamp !== 'string' || timestamp.length !== 14) return timestamp;
            
            const year = timestamp.slice(0,4);
            const month = timestamp.slice(4,6);
            const day = timestamp.slice(6,8);
            const hour = timestamp.slice(8,10);
            const minute = timestamp.slice(10,12);
            const second = timestamp.slice(12,14);
            
            return `${day}-${month}-${year} ${hour}:${minute}:${second}`;
        },

        async loadData() {
            try {
                const snapshot = await this.ref.orderByKey().once('value');
                this.allAlerts = [];
                snapshot.forEach(cs => {
                    this.allAlerts.push({ 
                        key: cs.key, 
                        data: cs.val() 
                    });
                });
                this.filteredAlerts = [...this.allAlerts.reverse()];
                this.currentPage = 1;
                this.renderList();
            } catch (err) {
                console.error("Gagal memuat peringatan:", err);
            }
        },

        applyFilters() {
            const startDate = document.getElementById('alerts-start-date').value;
            const endDate = document.getElementById('alerts-end-date').value;
            
            const startTS = startDate ? startDate.replace(/-/g, '') : null;
            const endTS = endDate ? endDate.replace(/-/g, '') : null;
            
            this.filteredAlerts = this.allAlerts.filter(alert => {
                const alertTS = alert.data.timestamp.slice(0,8);
                
                if (startTS && alertTS < startTS) return false;
                if (endTS && alertTS > endTS) return false;
                return true;
            });
            
            this.currentPage = 1;
            this.renderList();
        },

        resetFilters() {
            document.getElementById('alerts-start-date').value = '';
            document.getElementById('alerts-end-date').value = '';
            this.filteredAlerts = [...this.allAlerts];
            this.currentPage = 1;
            this.renderList();
        },

        changePage(delta) {
            this.currentPage += delta;
            this.renderList(this.currentPage);
        },

        async deleteAlert(id) {
            if (!confirm("Hapus notifikasi penyiraman ini?")) return;
            try {
                await this.ref.child(id).remove();
                this.loadData();
            } catch (err) {
                console.error("Gagal menghapus:", err);
                alert("Tidak dapat menghapus notifikasi");
            }
        }
    };

    // Initialize when alerts tab is clicked
    tabButtons.alerts.addEventListener('click', () => alerts.init());
});