<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="dashboard-root">
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Stats Cards -->
            <div class="stats-grid mb-8">
                <div class="stat-card">
                    <div class="stat-label">Total Schedules</div>
                    <div class="stat-value" id="schCount">{{ $sch_count }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Active Schedules</div>
                    <div class="stat-value" id="activeSchedules">{{ $active_schedules }}</div>
                </div>
                <div class="stat-card" id="deviceStatus">
                    <div class="stat-label">Device Status</div>
                    <div id="deviceStatus">
                        @if ($device->device_status == 'online')
                        <div class="stat-value" style="font-size: 1.5rem;">🟢 Online</div>
                        @else
                        <div class="stat-value" style="font-size: 1.5rem;">🟢 Offline</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Info Cards Grid -->
            <div class="dashboard-grid mb-8">
                <!-- WiFi Connection Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">📡</div>
                        <h3 class="card-title">WiFi Connection</h3>
                        <div id="wifiConnection">
                            @if ($network->network_status == 'connected' && $device->device_status == 'online')
                            <span class="card-badge badge-success">Connected</span>
                            @else
                            <span class="card-badge badge-danger">Disconnected</span>
                            @endif
                        </div>
                    </div>

                    <div class="wifi-info">
                        <div class="info-row">
                            <span class="info-label">Network Name</span>
                            <span class="info-value">
                                <span class="status-indicator" id="wifiName">
                                    @if ($network->network_status == 'connected')
                                    <span class="status-dot online"></span>
                                    @else
                                    <span class="status-dot offline"></span>
                                    @endif
                                    {{ $network->network_name ?? '-' }}
                                </span>
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Password</span>
                            <span class="info-value">
                                <span id="passwordText" class="password-hidden">••••••••</span>
                                <button id="passwordToggle" class="password-toggle" onclick="togglePassword()">👁️</button>
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Signal Strength</span>
                            <span class="info-value" id="wifiSignal">{{ $network->signal_strength ?? "???" }} dBm</span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">IP Address</span>
                            <span class="info-value" id="wifiIp">{{ $network->ip_address ?? '0.0.0.0' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Device Info Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">🔧</div>
                        <h3 class="card-title">Device Information</h3>
                        <div id="deviceInfo">
                            @if ($device->device_status == 'online')
                            <span class="card-badge badge-success">Active</span>
                            @else
                            <span class="card-badge badge-danger">Inactive</span>
                            @endif
                        </div>
                    </div>

                    <div class="wifi-info">
                        <div class="info-row">
                            <span class="info-label">Device Name</span>
                            <span class="info-value" id="deviceName">{{ $device->device_name ?? "-" }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">RAM Used</span>
                            <span class="info-value" id="ramUsed">{{ $device->ram_used ?? "-" }} kB</span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Last Feed</span>
                            <span class="info-value" id="lastFeed">{{ $last_feed }}</span>
                        </div>

                        <div class="info-row">
                            <span class="info-label">Next Feed</span>
                            <span class="info-value" id="nextFeed">{{ $next_feed }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schedules Table -->
            <div class="card schedule-card">
                <div class="table-header">
                    <div>
                        <h3 class="card-title" style="margin-bottom: 0.25rem;">Feeding Schedules</h3>
                        <p style="color: #6b7280; font-size: 0.875rem;">Manage your automatic feeding times</p>
                    </div>
                    <a href="{{ route('schedules.create') }}" class="btn-primary">
                        <span>➕</span>
                        <span>Add Schedule</span>
                    </a>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Schedule Name</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($schedules ?? [] as $schedule)
                            <tr data-id="{{ $schedule->id }}">
                                <td>{{ $loop->iteration }}</td>
                                <td><span class="schedule-name">{{ $schedule->schedule_name }}</span></td>
                                <td>
                                    <div class="schedule-time">
                                        <span>🕐</span>
                                        <span>{{ $schedule->schedule_time }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="schedule-status">
                                        <button>
                                            @if ($schedule->status == 'active')
                                            <span class="card-badge badge-success">Active</span>
                                            @else
                                            <span class="card-badge badge-danger">Inactive</span>
                                            @endif
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('schedules.edit', $schedule->id) }}" class="btn-icon btn-edit">✏️</a>
                                        <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Are you sure?')">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">📅</div>
                                        <div class="empty-state-title">No schedules yet</div>
                                        <p class="empty-state-text">Create your first feeding schedule to get started!</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 1rem;
        }

        /* Grid Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        /* Card Styles */
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
            flex: 1;
        }

        .card-badge {
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        /* WiFi Card */
        .wifi-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.875rem;
            background: #f9fafb;
            border-radius: 10px;
        }

        .info-label {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
        }

        .info-value {
            font-size: 0.9375rem;
            color: #1f2937;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .password-toggle {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.25rem;
            color: #667eea;
            font-size: 1.125rem;
        }

        .password-hidden {
            letter-spacing: 0.25em;
        }

        /* Status Indicators */
        .status-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }

        .status-dot.online {
            background: #10b981;
        }

        .status-dot.offline {
            background: #ef4444;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.7;
                transform: scale(1.1);
            }
        }

        /* Schedule Table */
        .schedule-card {
            grid-column: 1 / -1;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9375rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        }

        th {
            padding: 1rem;
            text-align: left;
            font-size: 0.875rem;
            font-weight: 600;
            color: #667eea;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            padding: 1rem;
            border-top: 1px solid #f3f4f6;
            font-size: 0.9375rem;
            color: #374151;
        }

        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background: rgba(102, 126, 234, 0.03);
        }

        .schedule-name {
            font-weight: 600;
            color: #1f2937;
        }

        .schedule-time {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6b7280;
        }

        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            width: 48px;
            height: 24px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: 0.3s;
            border-radius: 24px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        input:checked + .toggle-slider {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 1rem;
        }

        .btn-edit {
            background: #dbeafe;
            color: #1e40af;
        }

        .btn-edit:hover {
            background: #bfdbfe;
            transform: scale(1.1);
        }

        .btn-delete {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-delete:hover {
            background: #fecaca;
            transform: scale(1.1);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .empty-state-text {
            color: #9ca3af;
            font-size: 0.9375rem;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .stat-label {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .table-container {
                overflow-x: scroll;
            }

            table {
                min-width: 600px;
            }
        }
    </style>
    <script>
        let passwordVisible = false;
        const actualPassword = @json($network->network_password);

        function togglePassword() {
            const passwordText = document.getElementById('passwordText');
            passwordVisible = !passwordVisible;
            
            if (passwordVisible) {
                passwordText.textContent = actualPassword;
                passwordText.classList.remove('password-hidden');
            } else {
                passwordText.textContent = '••••••••';
                passwordText.classList.add('password-hidden');
            }
        }

        function addSchedule() {
            alert('Add Schedule modal would open here!\nImplement your form to create a new schedule.');
        }

        function editSchedule(id) {
            alert(`Edit Schedule #${id}\nImplement your edit form here.`);
        }

        function deleteSchedule(id) {
            if (confirm(`Are you sure you want to delete schedule #${id}?`)) {
                alert(`Schedule #${id} deleted!\nImplement actual deletion logic here.`);
            }
        }
    </script>
</x-app-layout>