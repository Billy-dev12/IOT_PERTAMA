<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FarmConnect - Dashboard Pertanian Cerdas</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-color: #2e7d32;
        --secondary-color: #1976d2;
        --accent-color: #ff9800;
        --danger-color: #d32f2f;
        --warning-color: #f57c00;
        --success-color: #388e3c;
        --dark-bg: #0f172a;
        --card-bg: #1e293b;
        --text-primary: #ffffff;
        --text-secondary: #94a3b8;
        --border-color: rgba(255, 255, 255, 0.1);
        --hover-bg: rgba(255, 255, 255, 0.05);
    }

    [data-theme="light"] {
        --primary-color: #2e7d32;
        --secondary-color: #1976d2;
        --accent-color: #ff9800;
        --danger-color: #d32f2f;
        --warning-color: #f57c00;
        --success-color: #388e3c;
        --dark-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-primary: #1e293b;
        --text-secondary: #64748b;
        --border-color: rgba(0, 0, 0, 0.1);
        --hover-bg: rgba(0, 0, 0, 0.05);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: var(--dark-bg);
        color: var(--text-primary);
        font-family: 'Poppins', sans-serif;
        line-height: 1.6;
        overflow-x: hidden;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .dashboard-container {
        padding: 1rem;
        max-width: 1400px;
        margin: 0 auto;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--border-color);
        flex-wrap: wrap;
        gap: 1rem;
    }

    .dashboard-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .header-controls {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .theme-toggle {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 2rem;
        padding: 0.5rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .theme-toggle:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }

    .last-update {
        font-size: 0.875rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: var(--success-color);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(56, 142, 60, 0.7);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(56, 142, 60, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(56, 142, 60, 0);
        }
    }

    .data-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .card {
        background: var(--card-bg);
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .card-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card-icon {
        color: var(--accent-color);
        font-size: 1.25rem;
    }

    .card-value {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .card-status {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        display: inline-block;
    }

    .status-high {
        background-color: rgba(56, 142, 60, 0.2);
        color: var(--success-color);
    }

    .status-normal {
        background-color: rgba(25, 118, 210, 0.2);
        color: var(--secondary-color);
    }

    .status-low {
        background-color: rgba(211, 47, 47, 0.2);
        color: var(--danger-color);
    }

    .status-on {
        background-color: rgba(56, 142, 60, 0.2);
        color: var(--success-color);
    }

    .status-off {
        background-color: rgba(211, 47, 47, 0.2);
        color: var(--danger-color);
    }

    .chart-container {
        height: 300px;
        background: var(--card-bg);
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        margin-bottom: 1.5rem;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .chart-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .chart-controls {
        display: flex;
        gap: 0.5rem;
    }

    .chart-control-btn {
        background: var(--hover-bg);
        border: 1px solid var(--border-color);
        color: var(--text-secondary);
        padding: 0.375rem 0.75rem;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: background 0.3s ease, color 0.3s ease;
        font-size: 0.875rem;
    }

    .chart-control-btn:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
    }

    .chart-control-btn.active {
        background: var(--primary-color);
        color: var(--text-primary);
    }

    .water-level-container {
        background: var(--card-bg);
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        margin-bottom: 1.5rem;
    }

    .water-level-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .water-level-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .water-level-visual {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        height: 180px;
        margin-bottom: 1rem;
        position: relative;
    }

    .water-tank {
        width: 100px;
        height: 160px;
        background: var(--hover-bg);
        border-radius: 0.5rem;
        position: relative;
        overflow: hidden;
        border: 2px solid var(--border-color);
    }

    .water-level {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        background: linear-gradient(180deg, rgba(25, 118, 210, 0.8), rgba(25, 118, 210, 0.4));
        transition: height 1s ease;
        border-radius: 0 0 0.3rem 0.3rem;
    }

    .water-level.high {
        background: linear-gradient(180deg, rgba(56, 142, 60, 0.8), rgba(56, 142, 60, 0.4));
        height: 80%;
    }

    .water-level.normal {
        background: linear-gradient(180deg, rgba(25, 118, 210, 0.8), rgba(25, 118, 210, 0.4));
        height: 50%;
    }

    .water-level.low {
        background: linear-gradient(180deg, rgba(211, 47, 47, 0.8), rgba(211, 47, 47, 0.4));
        height: 20%;
    }

    .water-level-info {
        flex: 1;
        padding-left: 1.5rem;
    }

    .water-level-value {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .water-level-status {
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 0.75rem;
    }

    .water-level-description {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin-bottom: 1rem;
    }

    .water-level-markers {
        position: absolute;
        right: -30px;
        top: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .water-level-marker {
        font-size: 0.75rem;
        color: var(--text-secondary);
        position: relative;
    }

    .water-level-marker::before {
        content: '';
        position: absolute;
        left: -15px;
        top: 50%;
        width: 10px;
        height: 2px;
        background-color: var(--text-secondary);
    }

    .suggestions-container {
        background: var(--card-bg);
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .suggestions-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .suggestions-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .suggestions-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1rem;
    }

    .suggestion-item {
        background: var(--hover-bg);
        border-radius: 0.5rem;
        padding: 1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        transition: background 0.3s ease;
    }

    .suggestion-item:hover {
        background: var(--hover-bg);
    }

    .suggestion-icon {
        color: var(--accent-color);
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .suggestion-content {
        flex: 1;
    }

    .suggestion-title {
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .suggestion-description {
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    .alert-container {
        position: fixed;
        top: 20px;
        right: 20px;
        max-width: 350px;
        z-index: 1000;
    }

    .alert {
        background: var(--card-bg);
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        animation: slideIn 0.3s ease;
        border-left: 4px solid var(--danger-color);
    }

    .alert.info {
        border-left-color: var(--secondary-color);
    }

    .alert.success {
        border-left-color: var(--success-color);
    }

    .alert.warning {
        border-left-color: var(--warning-color);
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .alert-icon {
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .alert-content {
        flex: 1;
    }

    .alert-title {
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .alert-description {
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    .alert-close {
        background: none;
        border: none;
        color: var(--text-secondary);
        cursor: pointer;
        font-size: 1.25rem;
        padding: 0;
        line-height: 1;
    }

    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: var(--primary-color);
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* New styles for pump control */
    .pump-control-container {
        background: var(--card-bg);
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        margin-bottom: 1.5rem;
    }

    .pump-control-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .pump-control-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .pump-mode-indicator {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .mode-auto {
        background-color: rgba(56, 142, 60, 0.2);
        color: var(--success-color);
    }

    .mode-manual {
        background-color: rgba(255, 152, 0, 0.2);
        color: var(--accent-color);
    }

    .pump-control-tabs {
        display: flex;
        margin-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .pump-control-tab {
        padding: 0.75rem 1rem;
        cursor: pointer;
        font-weight: 500;
        color: var(--text-secondary);
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .pump-control-tab.active {
        color: var(--primary-color);
        border-bottom-color: var(--primary-color);
    }

    .pump-control-content {
        display: none;
    }

    .pump-control-content.active {
        display: block;
    }

    .pump-control-buttons {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .pump-control-btn {
        flex: 1;
        padding: 0.75rem;
        border-radius: 0.5rem;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .pump-control-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .btn-auto {
        background-color: var(--success-color);
        color: white;
    }

    .btn-manual {
        background-color: var(--accent-color);
        color: white;
    }

    .btn-on {
        background-color: var(--success-color);
        color: white;
    }

    .btn-off {
        background-color: var(--danger-color);
        color: white;
    }

    .pump-control-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .pump-control-input {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .pump-control-input label {
        font-weight: 500;
        color: var(--text-secondary);
    }

    .pump-control-input input {
        width: 100px;
        padding: 0.5rem;
        border-radius: 0.5rem;
        border: 1px solid var(--border-color);
        background: var(--hover-bg);
        color: var(--text-primary);
        text-align: center;
    }

    .pump-control-input button {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        border: none;
        background-color: var(--primary-color);
        color: white;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .pump-control-input button:hover {
        background-color: var(--secondary-color);
    }

    /* Modal styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }

    .modal.active {
        display: flex;
    }

    .modal-content {
        background: var(--card-bg);
        border-radius: 1rem;
        padding: 2rem;
        width: 90%;
        max-width: 400px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        text-align: center;
    }

    .modal-icon {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .modal-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .modal-description {
        color: var(--text-secondary);
        margin-bottom: 1.5rem;
    }

    .modal-spinner {
        display: inline-block;
        width: 40px;
        height: 40px;
        border: 4px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: var(--primary-color);
        animation: spin 1s ease-in-out infinite;
        margin-bottom: 1rem;
    }

    /* Additional styles for pump mode display */
    .pump-mode-display {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        font-size: 0.875rem;
    }

    .pump-mode-auto {
        color: var(--success-color);
    }

    .pump-mode-manual {
        color: var(--accent-color);
    }

    /* Loading overlay styles */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 3000;
    }

    .loading-overlay.hidden {
        display: none;
    }

    .loading-content {
        text-align: center;
        color: white;
    }

    .loading-spinner-large {
        width: 60px;
        height: 60px;
        border: 5px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: var(--primary-color);
        animation: spin 1s ease-in-out infinite;
        margin-bottom: 1.5rem;
    }

    .loading-text {
        font-size: 1.25rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .loading-subtext {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.7);
    }

    /* Card loading state */
    .card.loading {
        position: relative;
        overflow: hidden;
    }

    .card.loading::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        animation: shimmer 1.5s infinite;
    }

    @keyframes shimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }

    .card.loading .card-value,
    .card.loading .card-status {
        color: transparent;
        background: linear-gradient(90deg, var(--hover-bg) 25%, var(--card-bg) 50%, var(--hover-bg) 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }

    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 0.75rem;
        }

        .dashboard-title {
            font-size: 1.5rem;
        }

        .data-cards {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        .card {
            padding: 1rem;
        }

        .card-value {
            font-size: 1.5rem;
        }

        .water-level-visual {
            flex-direction: column;
            align-items: center;
            height: auto;
        }

        .water-level-info {
            padding-left: 0;
            padding-top: 1rem;
            width: 100%;
        }

        .water-level-value {
            font-size: 2rem;
        }

        .water-level-markers {
            position: static;
            flex-direction: row;
            justify-content: space-between;
            width: 100%;
            margin-top: 0.75rem;
        }

        .water-level-marker::before {
            display: none;
        }

        .suggestions-list {
            grid-template-columns: 1fr;
        }

        .alert-container {
            top: 10px;
            right: 10px;
            left: 10px;
            max-width: none;
        }

        .pump-control-buttons {
            flex-direction: column;
        }
    }

    @media (max-width: 480px) {
        .data-cards {
            grid-template-columns: 1fr;
        }

        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-controls {
            width: 100%;
            justify-content: space-between;
        }

        .chart-controls {
            flex-wrap: wrap;
        }

        .chart-control-btn {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
    }
</style>
</head>
<body>
<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay">
    <div class="loading-content">
        <div class="loading-spinner-large"></div>
        <h2 class="loading-text">Memuat Data Sensor</h2>
        <p class="loading-subtext">Mengambil data terbaru dari perangkat...</p>
    </div>
</div>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1 class="dashboard-title">
            <span class="material-icons">agriculture</span>
            FarmConnect
        </h1>
        <div class="header-controls">
            <button id="themeToggle" class="theme-toggle" aria-label="Toggle theme">
                <span class="material-icons">dark_mode</span>
            </button>
            <div class="last-update">
                <span class="status-indicator"></span>
                <span id="lastUpdate">Terakhir diperbarui: --:--:--</span>
            </div>
        </div>
    </div>

    <div class="data-cards">
        <div class="card loading" id="tempCard">
            <div class="card-header">
                <h2 class="card-title">
                    <span class="material-icons card-icon">thermostat</span>
                    Suhu Udara
                </h2>
            </div>
            <p id="temp" class="card-value">-- °C</p>
            <div id="tempStatus" class="card-status">--</div>
        </div>
        <div class="card loading" id="humCard">
            <div class="card-header">
                <h2 class="card-title">
                    <span class="material-icons card-icon">water_drop</span>
                    Kelembaban Udara
                </h2>
            </div>
            <p id="hum" class="card-value">-- %</p>
            <div id="humStatus" class="card-status">--</div>
        </div>
        <div class="card loading" id="soilCard">
            <div class="card-header">
                <h2 class="card-title">
                    <span class="material-icons card-icon">grass</span>
                    Kelembaban Tanah
                </h2>
            </div>
            <p id="soil" class="card-value">-- %</p>
            <div id="soilStatus" class="card-status">--</div>
        </div>
        <div class="card loading" id="distanceCard">
            <div class="card-header">
                <h2 class="card-title">
                    <span class="material-icons card-icon">straighten</span>
                    Jarak Air
                </h2>
            </div>
            <p id="distance" class="card-value">-- cm</p>
            <div id="distanceStatus" class="card-status">--</div>
        </div>
        <div class="card loading" id="pumpCard">
            <div class="card-header">
                <h2 class="card-title">
                    <span class="material-icons card-icon">water_pump</span>
                    Status Pompa
                </h2>
            </div>
            <p id="pump" class="card-value">--</p>
            <div id="pumpStatus" class="card-status">--</div>
        </div>
        <div class="card loading" id="pumpModeCard">
            <div class="card-header">
                <h2 class="card-title">
                    <span class="material-icons card-icon">settings</span>
                    Mode Pompa
                </h2>
            </div>
            <p id="pumpMode" class="card-value">--</p>
            <div id="pumpModeStatus" class="card-status">--</div>
        </div>
        <div class="card loading" id="minDistanceCard">
            <div class="card-header">
                <h2 class="card-title">
                    <span class="material-icons card-icon">tune</span>
                    Batas Jarak Minimum
                </h2>
            </div>
            <p id="minDistance" class="card-value">-- cm</p>
            <div id="minDistanceStatus" class="card-status">--</div>
        </div>
    </div>

    <div class="pump-control-container">
        <div class="pump-control-header">
            <h2 class="pump-control-title">
                <span class="material-icons card-icon">settings</span>
                Kontrol Pompa
            </h2>
            <div id="pumpModeIndicator" class="pump-mode-indicator mode-auto">
                <span class="material-icons">autorenew</span>
                <span>Mode Otomatis</span>
            </div>
        </div>
        
        <div class="pump-control-tabs">
            <div class="pump-control-tab active" data-tab="mode">Mode Operasi</div>
            <div class="pump-control-tab" data-tab="manual">Kontrol Manual</div>
            <div class="pump-control-tab" data-tab="settings">Pengaturan</div>
        </div>
        
        <div class="pump-control-content active" id="mode-tab">
            <div class="pump-control-buttons">
                <button id="setAutoBtn" class="pump-control-btn btn-auto">
                    <span class="material-icons">autorenew</span>
                    Mode Otomatis
                </button>
                <button id="setManualBtn" class="pump-control-btn btn-manual">
                    <span class="material-icons">touch_app</span>
                    Mode Manual
                </button>
            </div>
            <p style="color: var(--text-secondary); font-size: 0.875rem;">
                Mode Otomatis: Pompa akan diaktifkan/nonaktifkan berdasarkan sensor jarak air.<br>
                Mode Manual: Pompa dikontrol langsung melalui tombol di tab Kontrol Manual.
            </p>
        </div>
        
        <div class="pump-control-content" id="manual-tab">
            <div class="pump-control-buttons">
                <button id="pumpOnBtn" class="pump-control-btn btn-on" disabled>
                    <span class="material-icons">power</span>
                    Hidupkan Pompa
                </button>
                <button id="pumpOffBtn" class="pump-control-btn btn-off" disabled>
                    <span class="material-icons">power_off</span>
                    Matikan Pompa
                </button>
            </div>
            <p id="manualModeNotice" style="color: var(--warning-color); font-size: 0.875rem; display: none; align-items: center; gap: 0.5rem;">
                <span class="material-icons">info</span>
                Kontrol manual hanya tersedia saat Mode Manual diaktifkan.
            </p>
        </div>
        
        <div class="pump-control-content" id="settings-tab">
            <div class="pump-control-input">
                <label for="minDistanceInput">Batas Jarak Minimum:</label>
                <input type="number" id="minDistanceInput" min="1" max="50" value="15">
                <span>cm</span>
                <button id="setDistanceBtn">Simpan</button>
            </div>
            <p style="color: var(--text-secondary); font-size: 0.875rem;">
                Pompa akan aktif (di Mode Otomatis) jika jarak air dari sensor lebih besar dari nilai ini.
            </p>
        </div>
    </div>

    <div class="water-level-container">
        <div class="water-level-header">
            <h2 class="water-level-title">
                <span class="material-icons card-icon">water</span>
                Tingkat Air
            </h2>
        </div>
        <div class="water-level-visual">
            <div class="water-tank">
                <div id="waterLevel" class="water-level"></div>
                <div class="water-level-markers">
                    <div class="water-level-marker">80cm</div>
                    <div class="water-level-marker">60cm</div>
                    <div class="water-level-marker">40cm</div>
                    <div class="water-level-marker">20cm</div>
                    <div class="water-level-marker">0cm</div>
                </div>
            </div>
            <div class="water-level-info">
                <div id="waterLevelValue" class="water-level-value">-- cm</div>
                <div id="waterLevelStatus" class="water-level-status">--</div>
                <div id="waterLevelDescription" class="water-level-description">--</div>
            </div>
        </div>
    </div>

    <div class="chart-container">
        <div class="chart-header">
            <h2 class="chart-title">
                <span class="material-icons card-icon">show_chart</span>
                Grafik Suhu & Kelembaban (Realtime)
            </h2>
            <div class="chart-controls">
                <button class="chart-control-btn active" data-range="1h">1 Jam</button>
                <button class="chart-control-btn" data-range="6h">6 Jam</button>
                <button class="chart-control-btn" data-range="24h">24 Jam</button>
            </div>
        </div>
        <canvas id="sensorChart" height="120"></canvas>
    </div>

    <div class="suggestions-container">
        <div class="suggestions-header">
            <h2 class="suggestions-title">
                <span class="material-icons card-icon">lightbulb</span>
                Saran untuk Petani
            </h2>
        </div>
        <div class="suggestions-list" id="suggestionsList">
            <div class="suggestion-item">
                <span class="material-icons suggestion-icon">info</span>
                <div class="suggestion-content">
                    <h3 class="suggestion-title">Menunggu Data</h3>
                    <p class="suggestion-description">Sistem sedang mengumpulkan data sensor. Saran akan ditampilkan setelah data tersedia.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="alert-container" id="alertContainer"></div>

<!-- Loading Modal -->
<div class="modal" id="loadingModal">
    <div class="modal-content">
        <div class="modal-spinner"></div>
        <h3 class="modal-title">Mengirim Perintah</h3>
        <p class="modal-description">Perintah Anda sedang dikirim ke sistem. Mohon tunggu sebentar...</p>
    </div>
</div>

<script>
// Format temperature: max 3 digits before, 2 after decimal
function formatTemperature(value) {
    if (typeof value !== 'number') value = Number(value);
    if (isNaN(value)) return '--';
    // Limit to 3 digits before decimal
    let parts = value.toString().split('.');
    let intPart = parts[0].slice(0, 3); // max 3 digits
    let decPart = (parts[1] || '').slice(0, 2); // max 2 digits
    let formatted = intPart;
    if (decPart.length > 0) {
        formatted += '.' + decPart;
    }
    return formatted;
}

// Theme toggle functionality
const themeToggle = document.getElementById('themeToggle');
const htmlElement = document.documentElement;
const themeIcon = themeToggle.querySelector('.material-icons');

// Check for saved theme preference or default to dark mode
const currentTheme = localStorage.getItem('theme') || 'dark';
htmlElement.setAttribute('data-theme', currentTheme);
updateThemeIcon(currentTheme);

themeToggle.addEventListener('click', () => {
    const theme = htmlElement.getAttribute('data-theme');
    const newTheme = theme === 'dark' ? 'light' : 'dark';
    
    htmlElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    updateThemeIcon(newTheme);
});

function updateThemeIcon(theme) {
    themeIcon.textContent = theme === 'dark' ? 'dark_mode' : 'light_mode';
}

const tempEl = document.getElementById('temp');
const humEl  = document.getElementById('hum');
const soilEl = document.getElementById('soil');
const distanceEl = document.getElementById('distance');
const pumpEl = document.getElementById('pump');
const pumpModeEl = document.getElementById('pumpMode');
const minDistanceEl = document.getElementById('minDistance');
const lastUpdateEl = document.getElementById('lastUpdate');

const tempStatusEl = document.getElementById('tempStatus');
const humStatusEl = document.getElementById('humStatus');
const soilStatusEl = document.getElementById('soilStatus');
const distanceStatusEl = document.getElementById('distanceStatus');
const pumpStatusEl = document.getElementById('pumpStatus');
const pumpModeStatusEl = document.getElementById('pumpModeStatus');
const minDistanceStatusEl = document.getElementById('minDistanceStatus');

const waterLevelEl = document.getElementById('waterLevel');
const waterLevelValueEl = document.getElementById('waterLevelValue');
const waterLevelStatusEl = document.getElementById('waterLevelStatus');
const waterLevelDescriptionEl = document.getElementById('waterLevelDescription');

const suggestionsListEl = document.getElementById('suggestionsList');
const alertContainerEl = document.getElementById('alertContainer');

// Loading overlay
const loadingOverlay = document.getElementById('loadingOverlay');

// Card elements
const tempCard = document.getElementById('tempCard');
const humCard = document.getElementById('humCard');
const soilCard = document.getElementById('soilCard');
const distanceCard = document.getElementById('distanceCard');
const pumpCard = document.getElementById('pumpCard');
const pumpModeCard = document.getElementById('pumpModeCard');
const minDistanceCard = document.getElementById('minDistanceCard');

// Pump control elements
const pumpModeIndicator = document.getElementById('pumpModeIndicator');
const setAutoBtn = document.getElementById('setAutoBtn');
const setManualBtn = document.getElementById('setManualBtn');
const pumpOnBtn = document.getElementById('pumpOnBtn');
const pumpOffBtn = document.getElementById('pumpOffBtn');
const minDistanceInput = document.getElementById('minDistanceInput');
const setDistanceBtn = document.getElementById('setDistanceBtn');
const manualModeNotice = document.getElementById('manualModeNotice');
const loadingModal = document.getElementById('loadingModal');

// Tab elements
const tabButtons = document.querySelectorAll('.pump-control-tab');
const tabContents = document.querySelectorAll('.pump-control-content');

// Track if water overflow alert has been shown
let waterOverflowAlertShown = false;

// Track current pump mode
let currentPumpMode = 'AUTO'; // Default to AUTO

// Track if initial data has been loaded
let initialDataLoaded = false;

// Track if user is editing the min distance input
let isEditingMinDistance = false;

// Chart.js setup
const ctx = document.getElementById('sensorChart').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [],
        datasets: [
            { 
                label: 'Suhu (°C)', 
                data: [], 
                borderColor: '#ff9800', 
                backgroundColor: 'rgba(255, 152, 0, 0.3)',
                tension: 0.3,
                fill: true,
                pointRadius: 3,
                pointHoverRadius: 6
            },
            { 
                label: 'Kelembaban (%)', 
                data: [], 
                borderColor: '#2196f3', 
                backgroundColor: 'rgba(33, 150, 243, 0.3)',
                tension: 0.3,
                fill: true,
                pointRadius: 3,
                pointHoverRadius: 6
            },
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: { duration: 500 },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(255,255,255,0.1)' },
                ticks: { color: '#94a3b8' }
            },
            x: {
                grid: { color: 'rgba(255,255,255,0.1)' },
                ticks: { color: '#94a3b8' }
            }
        },
        plugins: { legend: { labels: { color: '#ffffff' } } },
        elements: { point: { radius: 3 } }
    }
});

// Update chart colors based on theme
function updateChartTheme() {
    const isDark = htmlElement.getAttribute('data-theme') === 'dark';
    const gridColor = isDark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)';
    const tickColor = isDark ? '#94a3b8' : '#64748b';
    const legendColor = isDark ? '#ffffff' : '#1e293b';
    
    chart.options.scales.y.grid.color = gridColor;
    chart.options.scales.y.ticks.color = tickColor;
    chart.options.scales.x.grid.color = gridColor;
    chart.options.scales.x.ticks.color = tickColor;
    chart.options.plugins.legend.labels.color = legendColor;
    chart.update();
}

// Listen for theme changes
const observer = new MutationObserver(() => {
    updateChartTheme();
});
observer.observe(htmlElement, { attributes: true, attributeFilter: ['data-theme'] });

// Tab switching functionality
tabButtons.forEach(button => {
    button.addEventListener('click', () => {
        const tabName = button.getAttribute('data-tab');
        
        // Update active tab button
        tabButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        
        // Update active tab content
        tabContents.forEach(content => content.classList.remove('active'));
        document.getElementById(`${tabName}-tab`).classList.add('active');
    });
});

// Function to show loading modal
function showLoadingModal() {
    loadingModal.classList.add('active');
}

// Function to hide loading modal
function hideLoadingModal() {
    loadingModal.classList.remove('active');
}

// Function to show loading overlay
function showLoadingOverlay() {
    loadingOverlay.classList.remove('hidden');
}

// Function to hide loading overlay
function hideLoadingOverlay() {
    loadingOverlay.classList.add('hidden');
}

// Function to remove loading state from cards
function removeLoadingStateFromCards() {
    const cards = document.querySelectorAll('.card.loading');
    cards.forEach(card => {
        card.classList.remove('loading');
    });
}

// Function to send command to API
function sendCommand(endpoint, payload) {
    showLoadingModal();
    
    // In a real implementation, replace this with your actual API endpoint
    const apiUrl = `/api${endpoint}`;
    
    fetch(apiUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(payload)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP Error! Status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        hideLoadingModal();
        if (data.message) {
            showAlert('success', 'Berhasil', data.message);
        } else {
            showAlert('success', 'Berhasil', 'Perintah berhasil dikirim ke sistem.');
        }
        
        // After successfully setting the distance, fetch updated data
        if (endpoint === '/pump/set-distance') {
            fetchSensorData();
        }
    })
    .catch(error => {
        hideLoadingModal();
        console.error('Error:', error);
        showAlert('danger', 'Kesalahan', `Gagal mengirim perintah: ${error.message}`);
    });
}

// Pump control event listeners
setAutoBtn.addEventListener('click', () => {
    sendCommand('/pump/set-mode', { mode: 'AUTO' });
    currentPumpMode = 'AUTO';
    updatePumpModeUI();
});

setManualBtn.addEventListener('click', () => {
    sendCommand('/pump/set-mode', { mode: 'MANUAL' });
    currentPumpMode = 'MANUAL';
    updatePumpModeUI();
});

pumpOnBtn.addEventListener('click', () => {
    sendCommand('/pump/set-manual', { status: 'ON' });
});

pumpOffBtn.addEventListener('click', () => {
    sendCommand('/pump/set-manual', { status: 'OFF' });
});

setDistanceBtn.addEventListener('click', () => {
    const distance = minDistanceInput.value;
    if (distance < 1 || distance > 50) {
        showAlert('warning', 'Peringatan', 'Nilai jarak harus antara 1-50 cm.');
        return;
    }
    sendCommand('/pump/set-distance', { distance: distance });
});

// Track when user is editing the min distance input
minDistanceInput.addEventListener('focus', () => {
    isEditingMinDistance = true;
});

minDistanceInput.addEventListener('blur', () => {
    // Small delay to allow button click to complete first
    setTimeout(() => {
        isEditingMinDistance = false;
    }, 200);
});

// Function to update pump mode UI
function updatePumpModeUI() {
    if (currentPumpMode === 'AUTO') {
        pumpModeIndicator.className = 'pump-mode-indicator mode-auto';
        pumpModeIndicator.innerHTML = `
            <span class="material-icons">autorenew</span>
            <span>Mode Otomatis</span>
        `;
        pumpOnBtn.disabled = true;
        pumpOffBtn.disabled = true;
        manualModeNotice.style.display = 'none';
    } else {
        pumpModeIndicator.className = 'pump-mode-indicator mode-manual';
        pumpModeIndicator.innerHTML = `
            <span class="material-icons">touch_app</span>
            <span>Mode Manual</span>
        `;
        pumpOnBtn.disabled = false;
        pumpOffBtn.disabled = false;
        manualModeNotice.style.display = 'none';
    }
}

// update chart realtime
function updateChart(data) {
    const time = new Date().toLocaleTimeString();
    chart.data.labels.push(time);
    // Format temperature for chart (as number, but limited)
    let tempVal = Number(formatTemperature(data.temperature));
    chart.data.datasets[0].data.push(tempVal);
    chart.data.datasets[1].data.push(data.humidity);

    if(chart.data.labels.length > 30){
        chart.data.labels.shift();
        chart.data.datasets[0].data.shift();
        chart.data.datasets[1].data.shift();
    }
    chart.update();
}

// Chart control buttons
document.querySelectorAll('.chart-control-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.chart-control-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        // In a real implementation, this would fetch data for the selected time range
    });
});

// Function to update water level visualization
function updateWaterLevel(distance) {
    waterLevelValueEl.textContent = distance + ' cm';
    
    if (distance < 15) {
        waterLevelEl.className = 'water-level high';
        waterLevelStatusEl.textContent = 'Tinggi';
        waterLevelStatusEl.style.color = 'var(--success-color)';
        waterLevelDescriptionEl.textContent = 'Ketinggian air tinggi. Pertimbangkan untuk mengurangi pengairan.';
        distanceStatusEl.textContent = 'Tinggi';
        distanceStatusEl.className = 'card-status status-high';
    } else if (distance >= 15 && distance <= 40) {
        waterLevelEl.className = 'water-level normal';
        waterLevelStatusEl.textContent = 'Normal';
        waterLevelStatusEl.style.color = 'var(--secondary-color)';
        waterLevelDescriptionEl.textContent = 'Ketinggian air normal. Tidak ada tindakan yang diperlukan.';
        distanceStatusEl.textContent = 'Normal';
        distanceStatusEl.className = 'card-status status-normal';
    } else {
        waterLevelEl.className = 'water-level low';
        waterLevelStatusEl.textContent = 'Rendah';
        waterLevelStatusEl.style.color = 'var(--danger-color)';
        waterLevelDescriptionEl.textContent = 'Kekurangan air. Pompa akan diaktifkan untuk menambah air.';
        distanceStatusEl.textContent = 'Rendah';
        distanceStatusEl.className = 'card-status status-low';
    }
}

// Function to generate farmer-friendly suggestions
function generateSuggestions(data) {
    const suggestions = [];
    
    // Temperature suggestions
    if (data.temperature > 30) {
        suggestions.push({
            icon: 'wb_sunny',
            title: 'Suhu Tinggi',
            description: 'Suhu tinggi dapat menyebabkan stres pada tanaman. Pertimbangkan untuk memberikan naungan atau meningkatkan frekuensi penyiraman.'
        });
    } else if (data.temperature < 15) {
        suggestions.push({
            icon: 'ac_unit',
            title: 'Suhu Rendah',
            description: 'Suhu rendah dapat memperlambat pertumbuhan tanaman. Pertimbangkan untuk menggunakan mulsa untuk menjaga kehangatan tanah.'
        });
    }
    
    // Humidity suggestions
    if (data.humidity > 70) {
        suggestions.push({
            icon: 'water_drop',
            title: 'Kelembaban Tinggi',
            description: 'Kelembaban tinggi dapat meningkatkan risiko penyakit jamur. Pastikan sirkulasi udara yang baik dan hindari penyiraman berlebihan.'
        });
    } else if (data.humidity < 40) {
        suggestions.push({
            icon: 'air',
            title: 'Kelembaban Rendah',
            description: 'Kelembaban rendah dapat menyebabkan tanaman mengalami dehidrasi. Pertimbangkan untuk meningkatkan frekuensi penyiraman.'
        });
    }
    
    // Soil moisture suggestions
    if (data.soil_moisture_percent < 30) {
        suggestions.push({
            icon: 'grass',
            title: 'Tanah Kering',
            description: 'Kelembaban tanah rendah. Tanaman membutuhkan lebih banyak air. Pertimbangkan untuk meningkatkan frekuensi penyiraman.'
        });
    } else if (data.soil_moisture_percent > 70) {
        suggestions.push({
            icon: 'flood',
            title: 'Tanah Basah',
            description: 'Kelembaban tanah tinggi. Berhati-hatilah dengan penyiraman berlebihan yang dapat menyebabkan pembusukan akar.'
        });
    }
    
    // Water level suggestions
    if (data.distance > 40) {
        suggestions.push({
            icon: 'water_drop',
            title: 'Kekurangan Air',
            description: 'Tingkat air rendah. Pompa akan diaktifkan secara otomatis. Pastikan sumber air tersedia.'
        });
    } else if (data.distance < 15) {
        suggestions.push({
            icon: 'water',
            title: 'Air Meluap',
            description: 'Tingkat air tinggi. Pertimbangkan untuk mengurangi pengairan atau memeriksa sistem drainase.'
        });
    }
    
    // Pump status suggestions
    if (data.pump_status == 1) {
        suggestions.push({
            icon: 'water_pump',
            title: 'Pompa Aktif',
            description: 'Pompa sedang beroperasi. Pantau ketinggian air dan matikan pompa secara manual jika diperlukan.'
        });
    }
    
    // Update suggestions list
    if (suggestions.length > 0) {
        suggestionsListEl.innerHTML = suggestions.map(suggestion => `
            <div class="suggestion-item">
                <span class="material-icons suggestion-icon">${suggestion.icon}</span>
                <div class="suggestion-content">
                    <h3 class="suggestion-title">${suggestion.title}</h3>
                    <p class="suggestion-description">${suggestion.description}</p>
                </div>
            </div>
        `).join('');
    } else {
        suggestionsListEl.innerHTML = `
            <div class="suggestion-item">
                <span class="material-icons suggestion-icon">check_circle</span>
                <div class="suggestion-content">
                    <h3 class="suggestion-title">Kondisi Baik</h3>
                    <p class="suggestion-description">Semua parameter dalam kondisi normal. Tidak ada tindakan khusus yang diperlukan saat ini.</p>
                </div>
            </div>
        `;
    }
}

// Function to show alerts
function showAlert(type, title, description) {
    const alertEl = document.createElement('div');
    alertEl.className = `alert ${type}`;
    
    let icon = 'info';
    if (type === 'success') icon = 'check_circle';
    if (type === 'warning') icon = 'warning';
    if (type === 'danger') icon = 'error';
    
    alertEl.innerHTML = `
        <span class="material-icons alert-icon">${icon}</span>
        <div class="alert-content">
            <h3 class="alert-title">${title}</h3>
            <p class="alert-description">${description}</p>
        </div>
        <button class="alert-close">
            <span class="material-icons">close</span>
        </button>
    `;
    
    alertContainerEl.appendChild(alertEl);
    
    // Add close functionality
    alertEl.querySelector('.alert-close').addEventListener('click', function() {
        alertEl.remove();
    });
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertEl.parentNode) {
            alertEl.remove();
        }
    }, 5000);
}

// Function to update status indicators
function updateStatusIndicators(data) {
    // Temperature status
    if (data.temperature > 30) {
        tempStatusEl.textContent = 'Tinggi';
        tempStatusEl.className = 'card-status status-low';
    } else if (data.temperature < 15) {
        tempStatusEl.textContent = 'Rendah';
        tempStatusEl.className = 'card-status status-low';
    } else {
        tempStatusEl.textContent = 'Normal';
        tempStatusEl.className = 'card-status status-normal';
    }
    
    // Humidity status
    if (data.humidity > 70) {
        humStatusEl.textContent = 'Tinggi';
        humStatusEl.className = 'card-status status-low';
    } else if (data.humidity < 40) {
        humStatusEl.textContent = 'Rendah';
        humStatusEl.className = 'card-status status-low';
    } else {
        humStatusEl.textContent = 'Normal';
        humStatusEl.className = 'card-status status-normal';
    }
    
    // Soil moisture status
    if (data.soil_moisture_percent < 30) {
        soilStatusEl.textContent = 'Kering';
        soilStatusEl.className = 'card-status status-low';
    } else if (data.soil_moisture_percent > 70) {
        soilStatusEl.textContent = 'Basah';
        soilStatusEl.className = 'card-status status-high';
    } else {
        soilStatusEl.textContent = 'Normal';
        soilStatusEl.className = 'card-status status-normal';
    }
    
    // Pump status
    if (data.pump_status == 1) {
        pumpStatusEl.textContent = 'Aktif';
        pumpStatusEl.className = 'card-status status-on';
    } else {
        pumpStatusEl.textContent = 'Nonaktif';
        pumpStatusEl.className = 'card-status status-off';
    }
    
    // Pump mode status
    if (data.pump_mode == 0) {
        pumpModeEl.textContent = 'Otomatis';
        pumpModeEl.className = 'card-value pump-mode-auto';
        pumpModeStatusEl.textContent = 'Otomatis';
        pumpModeStatusEl.className = 'card-status status-normal';
        currentPumpMode = 'AUTO';
    } else {
        pumpModeEl.textContent = 'Manual';
        pumpModeEl.className = 'card-value pump-mode-manual';
        pumpModeStatusEl.textContent = 'Manual';
        pumpModeStatusEl.className = 'card-status status-normal';
        currentPumpMode = 'MANUAL';
    }
    
    // Min distance status
    minDistanceEl.textContent = data.min_distance + ' cm';
    if (data.min_distance < 10) {
        minDistanceStatusEl.textContent = 'Rendah';
        minDistanceStatusEl.className = 'card-status status-low';
    } else if (data.min_distance > 30) {
        minDistanceStatusEl.textContent = 'Tinggi';
        minDistanceStatusEl.className = 'card-status status-high';
    } else {
        minDistanceStatusEl.textContent = 'Normal';
        minDistanceStatusEl.className = 'card-status status-normal';
    }
    
    // Update pump mode UI based on current mode
    updatePumpModeUI();
}

// Function to update min distance input value
function updateMinDistanceInput(value) {
    // Only update if user is not editing the input
    if (!isEditingMinDistance) {
        minDistanceInput.value = value;
    }
}

// Function to fetch and update sensor data
async function fetchSensorData() {
    try {
        const res = await fetch('/api/sensor-data/latest');
        const data = await res.json();

        // Update text
        tempEl.textContent = formatTemperature(data.temperature) + ' °C';
        humEl.textContent  = data.humidity + ' %';
        soilEl.textContent = data.soil_moisture_percent + ' %';
        distanceEl.textContent = data.distance + ' cm';
        pumpEl.textContent = data.pump_status == 1 ? 'AKTIF' : 'NONAKTIF';
        pumpEl.className = data.pump_status == 1 ? 'card-value text-green-500' : 'card-value text-red-500';
        
        // Update pump mode display
        if (data.pump_mode == 0) {
            pumpModeEl.textContent = 'Otomatis';
            pumpModeEl.className = 'card-value pump-mode-auto';
        } else {
            pumpModeEl.textContent = 'Manual';
            pumpModeEl.className = 'card-value pump-mode-manual';
        }
        
        // Update min distance display
        minDistanceEl.textContent = data.min_distance + ' cm';
        updateMinDistanceInput(data.min_distance);
        
        // Update last update time
        const now = new Date();
        lastUpdateEl.textContent = `Terakhir diperbarui: ${now.toLocaleTimeString()}`;

        // Update water level visualization
        updateWaterLevel(data.distance);
        
        // Update status indicators
        updateStatusIndicators(data);
        
        // Generate suggestions
        generateSuggestions(data);
        
        // Show alerts for critical conditions (only in AUTO mode)
        if (currentPumpMode === 'AUTO') {
            if (data.distance > 40 && data.pump_status == 0) {
                showAlert('warning', 'Kekurangan Air', 'Tingkat air rendah. Pompa akan diaktifkan secara otomatis.');
            } else if (data.distance <= 5 && !waterOverflowAlertShown) {
                showAlert('info', 'Air Meluap', 'Tingkat air sangat tinggi. Pertimbangkan untuk mengurangi pengairan.');
                waterOverflowAlertShown = true; // Set flag to true after showing alert
            } else if (data.distance > 5 && data.distance <= 40) {
                // Air normal, tidak perlu notifikasi
                waterOverflowAlertShown = false;
            }
        }
        
        if (data.temperature > 35) {
            showAlert('danger', 'Suhu Ekstrem', 'Suhu sangat tinggi. Ambil tindakan untuk melindungi tanaman dari panas berlebih.');
        }

        // Update chart
        updateChart(data);
        
        // Remove loading state from cards if this is the first data load
        if (!initialDataLoaded) {
            removeLoadingStateFromCards();
            hideLoadingOverlay();
            initialDataLoaded = true;
        }

    } catch(e) {
        console.error('Error fetching sensor data:', e);
        showAlert('danger', 'Kesalahan Koneksi', 'Tidak dapat mengambil data sensor. Periksa koneksi jaringan Anda.');
        
        // Hide loading overlay even if there's an error
        if (!initialDataLoaded) {
            hideLoadingOverlay();
            initialDataLoaded = true;
        }
    }
}

// Initialize pump mode UI
updatePumpModeUI();

// Initial data fetch
fetchSensorData();

// Polling setiap 2 detik
setInterval(fetchSensorData, 2000);

// WebSocket connection for real-time updates (if available)
if (typeof window.Echo !== 'undefined') {
    window.Echo.channel('sensor-data')
        .listen('.data.updated', (event) => {
            const data = event.data;
            
            // Update text
            tempEl.textContent = formatTemperature(data.temperature) + ' °C';
            humEl.textContent  = data.humidity + ' %';
            soilEl.textContent = data.soil_moisture_percent + ' %';
            distanceEl.textContent = data.distance + ' cm';
            pumpEl.textContent = data.pump_status == 1 ? 'AKTIF' : 'NONAKTIF';
            pumpEl.className = data.pump_status == 1 ? 'card-value text-green-500' : 'card-value text-red-500';
            
            // Update pump mode display
            if (data.pump_mode == 0) {
                pumpModeEl.textContent = 'Otomatis';
                pumpModeEl.className = 'card-value pump-mode-auto';
            } else {
                pumpModeEl.textContent = 'Manual';
                pumpModeEl.className = 'card-value pump-mode-manual';
            }
            
            // Update min distance display
            minDistanceEl.textContent = data.min_distance + ' cm';
            updateMinDistanceInput(data.min_distance);
            
            // Update last update time
            const now = new Date();
            lastUpdateEl.textContent = `Terakhir diperbarui: ${now.toLocaleTimeString()}`;

            // Update water level visualization
            updateWaterLevel(data.distance);
            
            // Update status indicators
            updateStatusIndicators(data);
            
            // Generate suggestions
            generateSuggestions(data);
            
            // Show alerts for critical conditions (only in AUTO mode)
            if (currentPumpMode === 'AUTO') {
                if (data.distance > 40 && data.pump_status == 0) {
                    showAlert('warning', 'Kekurangan Air', 'Tingkat air rendah. Pompa akan diaktifkan secara otomatis.');
                } else if (data.distance <= 5 && !waterOverflowAlertShown) {
                    showAlert('info', 'Air Meluap', 'Tingkat air sangat tinggi. Pertimbangkan untuk mengurangi pengairan.');
                    waterOverflowAlertShown = true; // Set flag to true after showing alert
                } else if (data.distance > 5 && data.distance <= 40) {
                    // Air normal, tidak perlu notifikasi
                    waterOverflowAlertShown = false;
                }
            }
            
            if (data.temperature > 35) {
                showAlert('danger', 'Suhu Ekstrem', 'Suhu sangat tinggi. Ambil tindakan untuk melindungi tanaman dari panas berlebih.');
            }

            // Update chart
            updateChart(data);
        });
}
</script>
</body>
</html>