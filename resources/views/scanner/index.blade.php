
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>KFHI Volleyball - QR Scanner</title>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            background: #f3f5f9;
            color: #172033;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        header {
            background: linear-gradient(135deg, #0a2b1a, #41774e);
            color: white;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        header h1 {
            margin: 0 0 8px;
            font-size: 26px;
        }

        header p {
            margin: 0;
            color: #d8e2f3;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat, .panel {
            background: white;
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #0000000b;
        }

        .stat small {
            display: block;
            color: #68758a;
            margin-bottom: 8px;
        }

        .stat strong {
            font-size: 28px;
        }

        h2 {
            margin-top: 0;
            font-size: 19px;
        }

        .division-report {
            margin-bottom: 20px;
        }

        .report-summary {
            color: #68758a;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .division-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .division-card {
            border: 1px solid #e5eaf1;
            border-radius: 10px;
            padding: 15px;
            background: white;
            min-width: 0;
        }

        .division-card h3 {
            margin: 0 0 14px;
            font-size: 15px;
        }

        .progress-row {
            margin: 12px 0;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            margin-bottom: 6px;
            color: #53647c;
        }

        .progress-track {
            height: 8px;
            background: #e9edf3;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 0;
            background: #16834a;
            border-radius: 20px;
            transition: width .3s ease;
        }

        .progress-fill.guardian {
            background: #8052b8;
        }

        .progress-fill.refreshment {
            background: #1756a9;
        }

        .progress-fill.lunch {
            background: #a66a12;
        }

        .main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 2fr);
            gap: 18px;
            margin-bottom: 20px;
        }

        #reader {
            width: 100%;
            max-width: 420px;
            margin: 15px auto;
            overflow: hidden;
        }

        button {
            border: 0;
            padding: 12px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .primary {
            background: #1756a9;
            color: white;
        }

        .success {
            background: #16834a;
            color: white;
        }

        .danger {
            background: #b83232;
            color: white;
        }

        .secondary {
            background: #e8edf5;
            color: #253650;
        }

        .scan-controls {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd3df;
            border-radius: 8px;
            font-size: 16px;
            margin: 8px 0;
        }

        .manual-number-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: 8px 0 12px;
        }

        .manual-number-group {
            min-width: 0;
        }

        .manual-number-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #53647c;
            margin-bottom: 5px;
        }

        .manual-number-input {
            display: flex;
            align-items: center;
            border: 1px solid #cbd3df;
            border-radius: 8px;
            overflow: hidden;
            background: white;
        }

        .manual-number-input span {
            padding: 13px;
            background: #edf3fc;
            color: #1756a9;
            font-weight: bold;
            font-size: 16px;
        }

        .manual-number-input input {
            border: 0;
            outline: none;
            margin: 0;
            min-width: 0;
            text-align: center;
            font-weight: bold;
            font-size: 20px;
        }

        .manual-number-input input:focus {
            box-shadow: inset 0 0 0 2px #1756a9;
        }

        .child-card {
            display: none;
        }

        .child-heading {
            background: #edf3fc;
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .child-heading h3 {
            margin: 0 0 8px;
            font-size: 22px;
        }

        .child-heading p {
            margin: 5px 0;
            color: #53647c;
        }

        .activity-section-title {
            margin: 0px;
            padding-top: 7px;
            padding-bottom: 45px;
            font-size: 17px;
            color: #17365d;
        }

        .activity {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #e8edf3;
        }

        .activity-info {
            min-width: 0;
        }

        .activity-info strong {
            display: block;
            margin-bottom: 5px;
        }

        .activity button {
            max-width: 55%;
            flex-shrink: 0;
            white-space: normal;
            line-height: 1.25;
            text-align: center;
        }

        .status {
            font-size: 12px;
            color: #68758a;
        }

        .message {
            margin-top: 12px;
            padding: 12px;
            border-radius: 8px;
            display: none;
        }

        .message.error {
            background: #ffeded;
            color: #a12626;
        }

        .message.ok {
            background: #e9f8ef;
            color: #176b3d;
        }

        #scanNext {
            display: none;
            margin-top: 15px;
        }


        /* SIDE-BY-SIDE CHILD AND GUARDIAN ACTIVITIES */

.activity-columns {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr);
    gap: 18px;
    align-items: start;
}

.child-activities-panel,
.guardian-section {
    min-width: 0;
}

.activity-columns .guardian-section {
    margin-top: 0;
    padding-top: 0;
    border-top: none;
}

.activity-columns .activity {
    align-items: flex-start;
}

.activity-columns .activity button {
    max-width: 58%;
}

@media (max-width: 900px) {
    .activity-columns {
        grid-template-columns: 1fr;
    }
}
        /* GUARDIAN MANAGEMENT */

        .guardian-section {
            margin-top: 22px;
            padding-top: 12px;
            border-top: 2px solid #e8edf3;
        }

        .guardian-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .guardian-section-heading h3 {
            margin: 0;
            font-size: 17px;
            color: #17365d;
        }

        .guardian-count {
            color: #68758a;
            font-size: 13px;
            margin: 5px 0 15px;
        }

        .guardian-card {
            border: 1px solid #cadaef;
            background: #fcfaff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 14px;
        }

        .guardian-card h4 {
            margin: 0 0 8px;
            font-size: 16px;
            color: #1756a9;
        }

        .guardian-card .activity {
            border-bottom-color: #eee8f5;
        }

        .guardian-card .activity-section-title {
            display: none;
        }

        .add-guardian-button {
            background: #1756a9;
            color: white;
        }

        .remove-guardian-button {
    margin-top: 12px;
    background: #b83232;
    color: white;
    padding: 9px 13px;
    font-size: 12px;
}

.remove-guardian-button:disabled {
    opacity: .45;
    cursor: not-allowed;
}

        .guardian-empty {
            color: #68758a;
            font-size: 13px;
            padding: 10px 0;
        }

        /* EXPORT PANEL */

        .export-panel {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #0000000b;
            margin-bottom: 20px;
        }

        .export-panel p {
            color: #68758a;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .export-controls {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .export-controls select {
            flex: 1;
            min-width: 220px;
            padding: 13px;
            border: 1px solid #cbd3df;
            border-radius: 8px;
            font-size: 14px;
            background: white;
        }

        .export-excel {
            background: #16834a;
            color: white;
        }

        .export-csv {
            background: #1756a9;
            color: white;
        }

        .export-excel:hover,
        .export-csv:hover {
            opacity: .9;
        }

        @media (max-width: 750px) {
            body {
                padding: 12px;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .main-grid,
            .division-grid {
                grid-template-columns: 1fr;
            }

            .export-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .export-controls select,
            .export-controls button {
                width: 100%;
            }
        }

        @media (max-width: 400px) {
            .manual-number-row {
                gap: 8px;
            }

            .activity {
                align-items: flex-start;
            }

            .activity button {
                max-width: 48%;
                font-size: 12px;
                padding: 10px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header>
        <h1>KFHI Volleyball Tournament</h1>
        <p>Child QR Scanning and Activity Management</p>
    </header>

    <!-- DASHBOARD STATISTICS -->

    <section class="stats">

        <div class="stat">
            <small>Total Children</small>
            <strong id="totalChildren">200</strong>
        </div>

        <div class="stat">
            <small>Total Guardians</small>
            <strong id="totalGuardians">200</strong>
        </div>

        <div class="stat">
            <small>Child Attendance</small>
            <strong id="attendanceCount">0</strong>
        </div>

        <div class="stat">
            <small>Guardian Attendance</small>
            <strong id="guardianAttendanceCount">0</strong>
        </div>

        <div class="stat">
            <small>Child Refreshments</small>
            <strong id="refreshmentCount">0</strong>
        </div>

        <div class="stat">
            <small>Child Lunch</small>
            <strong id="lunchCount">0</strong>
        </div>

        <div class="stat">
            <small>Guardian Refreshments</small>
            <strong id="guardianRefreshmentCount">0</strong>
        </div>

        <div class="stat">
            <small>Guardian Lunch</small>
            <strong id="guardianLunchCount">0</strong>
        </div>

    </section>


    <!-- SCANNER AND CHILD INFORMATION -->

    <div class="main-grid">

        <section class="panel">

            <h2>Scan Child QR Code</h2>

            <div id="reader"></div>

            <div class="scan-controls">

                <button class="primary" id="startCamera">
                    Start Camera
                </button>

                <button class="secondary" id="stopCamera">
                    Stop Camera
                </button>

            </div>

            <hr style="border:0;border-top:1px solid #e8edf3;margin:20px 0;">

            <h2>Manual Entry</h2>

            <form id="manualForm">

                <div class="manual-number-row">

                    <div class="manual-number-group">
                        <label for="divisionNumber">Division Number</label>

                        <div class="manual-number-input">
                            <span>D</span>

                            <input
                                type="text"
                                id="divisionNumber"
                                placeholder="01"
                                inputmode="numeric"
                                pattern="[0-9]{1,2}"
                                maxlength="2"
                                autocomplete="off"
                                required
                            >
                        </div>
                    </div>

                    <div class="manual-number-group">
                        <label for="childNumberInput">Child Number</label>

                        <div class="manual-number-input">
                            <span>C</span>

                            <input
                                type="text"
                                id="childNumberInput"
                                placeholder="01"
                                inputmode="numeric"
                                pattern="[0-9]{1,2}"
                                maxlength="2"
                                autocomplete="off"
                                required
                            >
                        </div>
                    </div>

                </div>

                <input type="hidden" id="qrInput">

                <button type="submit" class="primary">
                    Find Child
                </button>

            </form>

            <div id="message" class="message"></div>

        </section>


        <!-- CHILD INFORMATION -->

        <section class="panel">

            <h2>Child Information</h2>

            <p id="emptyMessage">
                Scan a child's QR code to display their information and activities.
            </p>

            <div id="childCard" class="child-card">

                <div class="child-heading">

                    <h3 id="childName">Child</h3>

                    <p id="divisionName"></p>

                    <p id="childNumber"></p>

                    <p id="qrValue"></p>

                </div>

                
<h2>Activity Management</h2>

<div class="activity-columns">

    <!-- CHILD ACTIVITIES - LEFT COLUMN -->

    <div class="child-activities-panel">

        <h3 class="activity-section-title">
            Child Activities
        </h3>

        <div class="activity">
            <div class="activity-info">
                <strong>Child Attendance</strong>
                <span class="status" id="attendanceStatus"></span>
            </div>
            <button id="attendanceButton" class="success">
                Mark Child Present
            </button>
        </div>

        <div class="activity">
            <div class="activity-info">
                <strong>Child Refreshments</strong>
                <span class="status" id="refreshmentStatus"></span>
            </div>
            <button id="refreshmentButton" class="success">
                Mark Child Refreshments Given
            </button>
        </div>

        <div class="activity">
            <div class="activity-info">
                <strong>Child Lunch</strong>
                <span class="status" id="lunchStatus"></span>
            </div>
            <button id="lunchButton" class="success">
                Mark Child Lunch Given
            </button>
        </div>

    </div>


    <!-- GUARDIAN ACTIVITIES - RIGHT COLUMN -->

    <div class="guardian-section">

        <div class="guardian-section-heading">

            <h3>Guardian Activities</h3>

            <button
                type="button"
                class="add-guardian-button"
                id="addGuardianButton"
            >
                + Add Another Guardian
            </button>

        </div>

        <p class="guardian-count" id="guardianCount">
            1 guardian registered
        </p>

        <div id="guardianList"></div>

    </div>

</div>


<!-- SCAN NEXT CHILD -->

                <button id="scanNext" class="primary">
                    Scan Next Child
                </button>

            </div>

        </section>

    </div>


    <!-- EXPORT ACTIVITY REPORTS -->

    <section class="export-panel">

        <h2>Export Tournament Records</h2>

        <p>
            Download child and individual guardian attendance,
            refreshments and lunch records as an Excel or CSV spreadsheet.
        </p>

        <div class="export-controls">

            <select id="exportDivision">

                <option value="">
                    All Divisions - 200 Children
                </option>

            </select>

            <button
                type="button"
                class="export-excel"
                id="exportExcel"
            >
                Export Excel
            </button>

            <button
                type="button"
                class="export-csv"
                id="exportCsv"
            >
                Export CSV
            </button>

        </div>

    </section>


    <!-- DIVISION-WISE REPORT -->

    <section class="panel division-report">

        <h2>Division-wise Tournament Progress</h2>

        <p class="report-summary" id="divisionSummary">
            Loading division progress...
        </p>

        <div class="division-grid" id="divisionGrid">
            Loading divisions...
        </div>

    </section>

</div>


<script>

'use strict';

// ========================================
// GLOBAL VARIABLES
// ========================================

const csrfToken = document.querySelector(
    'meta[name="csrf-token"]'
).content;

let currentChild = null;
let html5QrCode = null;
let cameraRunning = false;
let lookupInProgress = false;
let guardianRequestInProgress = false;

const messageBox = document.getElementById('message');


// ========================================
// MESSAGE DISPLAY
// ========================================

function showMessage(message, type = 'ok') {

    messageBox.textContent = message;
    messageBox.className = 'message ' + type;
    messageBox.style.display = 'block';

}

function hideMessage() {

    messageBox.style.display = 'none';

}


// ========================================
// DASHBOARD STATISTICS
// ========================================

async function loadStats() {

    try {

        const response = await fetch('/dashboard-stats', {
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Dashboard request failed: ' + response.status);
        }

        const stats = await response.json();

        document.getElementById('totalChildren').textContent =
            stats.total_children ?? 0;

        document.getElementById('totalGuardians').textContent =
            stats.total_guardians ?? 0;

        document.getElementById('attendanceCount').textContent =
            stats.attendance ?? 0;

        document.getElementById('guardianAttendanceCount').textContent =
            stats.guardian_attendance ?? 0;

        document.getElementById('refreshmentCount').textContent =
            stats.refreshments ?? 0;

        document.getElementById('lunchCount').textContent =
            stats.lunches ?? 0;

        document.getElementById('guardianRefreshmentCount').textContent =
            stats.guardian_refreshments ?? 0;

        document.getElementById('guardianLunchCount').textContent =
            stats.guardian_lunches ?? 0;

        renderDivisionReport(stats.divisions);

    } catch (error) {

        console.error('Dashboard update failed:', error);

        document.getElementById('divisionSummary').textContent =
            'Unable to load division progress.';

    }

}


// ========================================
// DIVISION-WISE REPORT
// ========================================

function renderDivisionReport(divisions) {

    const grid = document.getElementById('divisionGrid');
    const summary = document.getElementById('divisionSummary');

    grid.replaceChildren();

    if (!Array.isArray(divisions)) {
        summary.textContent = 'Division data is unavailable.';
        return;
    }

    // Populate export dropdown and preserve selection.

    const exportDivision = document.getElementById('exportDivision');
    const previousSelection = exportDivision.value;

    exportDivision.replaceChildren();

    const allOption = document.createElement('option');

    allOption.value = '';
    allOption.textContent = 'All Divisions';

    exportDivision.appendChild(allOption);

    divisions.forEach(division => {

        const option = document.createElement('option');

        option.value = division.id;

        option.textContent =
            `Division ${String(division.division_number).padStart(2, '0')} - ${division.division_name}`;

        exportDivision.appendChild(option);

    });

    exportDivision.value = previousSelection;


    const totalChildren = divisions.reduce(
        (sum, division) => sum + Number(division.children_count || 0),
        0
    );

    const totalGuardians = divisions.reduce(
        (sum, division) => sum + Number(division.guardians_count || 0),
        0
    );

    summary.textContent =
        `${divisions.length} divisions | ${totalChildren} children | ${totalGuardians} guardians`;


    function addProgress(card, label, count, total, className = '') {

        const percentage = total > 0
            ? Math.min(100, Math.round((count / total) * 100))
            : 0;

        const row = document.createElement('div');
        row.className = 'progress-row';

        const labelRow = document.createElement('div');
        labelRow.className = 'progress-label';

        const name = document.createElement('span');
        name.textContent = label;

        const value = document.createElement('strong');
        value.textContent = `${count}/${total} (${percentage}%)`;

        labelRow.append(name, value);

        const track = document.createElement('div');
        track.className = 'progress-track';

        const fill = document.createElement('div');
        fill.className = 'progress-fill ' + className;
        fill.style.width = percentage + '%';

        track.appendChild(fill);
        row.append(labelRow, track);

        card.appendChild(row);

    }


    divisions.forEach(division => {

        const childTotal = Number(division.children_count || 0);
        const guardianTotal = Number(division.guardians_count || 0);

        const card = document.createElement('div');
        card.className = 'division-card';

        const heading = document.createElement('h3');

        heading.textContent =
            `Division ${String(division.division_number).padStart(2, '0')} – ${division.division_name}`;

        card.appendChild(heading);


        // Child activities use the number of children.

        addProgress(
            card,
            'Child Attendance',
            Number(division.attendance_count || 0),
            childTotal
        );

        addProgress(
            card,
            'Child Refreshments',
            Number(division.refreshment_count || 0),
            childTotal,
            'refreshment'
        );

        addProgress(
            card,
            'Child Lunch',
            Number(division.lunch_count || 0),
            childTotal,
            'lunch'
        );


        // Guardian activities use the actual number of guardians.

        addProgress(
            card,
            'Guardian Attendance',
            Number(division.guardian_attendance_count || 0),
            guardianTotal,
            'guardian'
        );

        addProgress(
            card,
            'Guardian Refreshments',
            Number(division.guardian_refreshment_count || 0),
            guardianTotal,
            'refreshment'
        );

        addProgress(
            card,
            'Guardian Lunch',
            Number(division.guardian_lunch_count || 0),
            guardianTotal,
            'lunch'
        );

        grid.appendChild(card);

    });

}


// ========================================
// FIND CHILD USING QR CODE
// ========================================

async function findChild(qrCode) {

    if (lookupInProgress) return;

    lookupInProgress = true;

    hideMessage();

    try {

        const response = await fetch('/scan', {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify({
                qr_code: qrCode.trim()
            })

        });

        const result = await response.json();

        if (!response.ok || !result.success) {

            currentChild = null;

            document.getElementById('childCard').style.display = 'none';
            document.getElementById('scanNext').style.display = 'none';
            document.getElementById('emptyMessage').style.display = 'block';

            showMessage(
                result.message || 'Child not found.',
                'error'
            );

            return;

        }

        currentChild = result.child;

        // Ensure the guardian collection exists.

        if (!Array.isArray(currentChild.guardians)) {
            currentChild.guardians = [];
        }

        displayChild();

        showMessage('Child found successfully.', 'ok');

        document.getElementById('qrInput').value = '';
        document.getElementById('divisionNumber').value = '';
        document.getElementById('childNumberInput').value = '';

    } catch (error) {

        console.error('Child lookup failed:', error);

        showMessage('Unable to contact the server.', 'error');

    } finally {

        lookupInProgress = false;

    }

}


// ========================================
// DISPLAY CHILD INFORMATION
// ========================================

function displayChild() {

    const child = currentChild;

    document.getElementById('emptyMessage').style.display = 'none';
    document.getElementById('childCard').style.display = 'block';
    document.getElementById('scanNext').style.display = 'inline-block';

    document.getElementById('childName').textContent =
        child.child_name || 'Child ' + child.child_number;

    document.getElementById('divisionName').textContent =
        'Division: ' + child.division.division_name;

    document.getElementById('childNumber').textContent =
        'Child Number: ' + child.child_number;

    document.getElementById('qrValue').textContent =
        'QR Code: ' + child.qr_code;

    updateChildActivityDisplay('attendance');
    updateChildActivityDisplay('refreshment');
    updateChildActivityDisplay('lunch');

    renderGuardians();

}


// ========================================
// CHILD ACTIVITY BUTTON DISPLAY
// ========================================

function updateChildActivityDisplay(activity) {

    if (!currentChild) return;

    const status = Boolean(currentChild[activity]);

    const statusElement = document.getElementById(
        activity + 'Status'
    );

    const button = document.getElementById(
        activity + 'Button'
    );

    const labels = {
        attendance: {
            completed: 'Undo Child Present',
            pending: 'Mark Child Present'
        },
        refreshment: {
            completed: 'Undo Child Refreshments',
            pending: 'Mark Child Refreshments Given'
        },
        lunch: {
            completed: 'Undo Child Lunch',
            pending: 'Mark Child Lunch Given'
        }
    };

    statusElement.textContent = status ? 'Completed' : 'Not completed';

    button.textContent = status
        ? labels[activity].completed
        : labels[activity].pending;

    button.className = status ? 'danger' : 'success';

}


// ========================================
// UPDATE CHILD ACTIVITY
// ========================================

async function updateActivity(activity) {

    if (!currentChild) return;

    const button = document.getElementById(activity + 'Button');

    if (button.disabled) return;

    const currentStatus = Boolean(currentChild[activity]);

    if (currentStatus) {

        const confirmed = confirm(
            `Are you sure you want to undo ${activity} for ${currentChild.qr_code}?`
        );

        if (!confirmed) return;

    }

    const newStatus = !currentStatus;

    button.disabled = true;

    try {

        const response = await fetch(
            `/children/${currentChild.id}/activity/${activity}`,
            {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    status: newStatus
                })
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Update failed.');
        }

        currentChild[activity] =
            typeof result.status === 'boolean'
                ? result.status
                : newStatus;

        updateChildActivityDisplay(activity);

        showMessage(result.message || 'Child activity updated.', 'ok');

        await loadStats();

    } catch (error) {

        console.error('Child activity update failed:', error);

        showMessage(error.message, 'error');

    } finally {

        button.disabled = false;

    }

}


// ========================================
// GUARDIAN FIELD CONFIGURATION
// ========================================

const guardianActivities = {

    attendance: {
        field: 'attendance_is_present',
        title: 'Guardian Attendance',
        pending: 'Mark Guardian Present',
        completed: 'Undo Guardian Attendance'
    },

    refreshment: {
        field: 'refreshment_is_given',
        title: 'Guardian Refreshments',
        pending: 'Mark Guardian Refreshments Given',
        completed: 'Undo Guardian Refreshments'
    },

    lunch: {
        field: 'lunch_is_given',
        title: 'Guardian Lunch',
        pending: 'Mark Guardian Lunch Given',
        completed: 'Undo Guardian Lunch'
    }

};


// ========================================
// RENDER ALL GUARDIANS
// ========================================


function renderGuardians() {

    if (!currentChild) return;

    const guardianList = document.getElementById('guardianList');

    guardianList.replaceChildren();

    const guardians = currentChild.guardians || [];

    document.getElementById('guardianCount').textContent =
        `${guardians.length} ${guardians.length === 1 ? 'guardian' : 'guardians'} registered`;

    if (guardians.length === 0) {

        const empty = document.createElement('p');

        empty.className = 'guardian-empty';
        empty.textContent = 'No guardians registered for this child.';

        guardianList.appendChild(empty);

    }

    guardians.forEach(guardian => {

        const card = document.createElement('div');

        card.className = 'guardian-card';
        card.dataset.guardianId = guardian.id;

        const heading = document.createElement('h4');

        heading.textContent = `Guardian ${guardian.guardian_number}`;

        card.appendChild(heading);

        Object.entries(guardianActivities).forEach(([activity, config]) => {

            const row = document.createElement('div');

            row.className = 'activity';

            const info = document.createElement('div');

            info.className = 'activity-info';

            const title = document.createElement('strong');

            title.textContent = config.title;

            const status = document.createElement('span');

            status.className = 'status';
            status.id = `guardian-${guardian.id}-${activity}-status`;

            const completed = Boolean(guardian[config.field]);

            status.textContent = completed
                ? 'Completed'
                : 'Not completed';

            info.append(title, status);

            const button = document.createElement('button');

            button.type = 'button';

            button.className = completed ? 'danger' : 'success';

            button.textContent = completed
                ? config.completed
                : config.pending;

            button.addEventListener('click', () => {
                updateGuardianActivity(guardian.id, activity, button);
            });

            row.append(info, button);

            card.appendChild(row);

        });

        // Check whether any guardian activity is completed.

        const hasCompletedActivity =
            Boolean(guardian.attendance_is_present) ||
            Boolean(guardian.refreshment_is_given) ||
            Boolean(guardian.lunch_is_given);

        // Create Remove Guardian button.

        const removeButton = document.createElement('button');

        removeButton.type = 'button';

        removeButton.className = 'remove-guardian-button';

        removeButton.textContent = 'Remove Guardian';

        removeButton.disabled = hasCompletedActivity;

        if (hasCompletedActivity) {

            removeButton.title =
                'Cannot remove a guardian with completed activities.';

        }

        removeButton.addEventListener('click', () => {
            removeGuardian(guardian.id, removeButton);
        });

        card.appendChild(removeButton);

        guardianList.appendChild(card);

    });

}




// ========================================
// ADD ANOTHER GUARDIAN
// ========================================

async function addGuardian() {

    if (!currentChild || guardianRequestInProgress) return;

    const button = document.getElementById('addGuardianButton');

    guardianRequestInProgress = true;

    button.disabled = true;
    button.textContent = 'Adding Guardian...';

    try {

        const response = await fetch(
            `/children/${currentChild.id}/guardians`,
            {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Unable to add guardian.');
        }

        if (!result.guardian) {
            throw new Error('The server did not return the new guardian record.');
        }

        // Add the newly created guardian to the current child.

        currentChild.guardians.push(result.guardian);

        // Sort by guardian number.

        currentChild.guardians.sort(
            (a, b) => Number(a.guardian_number) - Number(b.guardian_number)
        );

        renderGuardians();

        showMessage(
            result.message || 'Another guardian has been added successfully.',
            'ok'
        );

        await loadStats();

    } catch (error) {

        console.error('Adding guardian failed:', error);

        showMessage(error.message, 'error');

    } finally {

        guardianRequestInProgress = false;

        button.disabled = false;
        button.textContent = '+ Add Another Guardian';

    }

}


// ========================================
// REMOVE GUARDIAN
// ========================================

async function removeGuardian(guardianId, button) {

    if (!currentChild || button.disabled) return;

    const guardian = currentChild.guardians.find(
        item => Number(item.id) === Number(guardianId)
    );

    if (!guardian) {
        showMessage('Guardian record not found.', 'error');
        return;
    }

    // Final client-side safety check.

    const hasCompletedActivity =
        Boolean(guardian.attendance_is_present) ||
        Boolean(guardian.refreshment_is_given) ||
        Boolean(guardian.lunch_is_given);

    if (hasCompletedActivity) {

        showMessage(
            'This guardian cannot be removed because an activity has been completed.',
            'error'
        );

        return;
    }

    // Ask for confirmation.

    const confirmed = confirm(
        `Are you sure you want to permanently remove Guardian ${guardian.guardian_number} from ${currentChild.qr_code}?\n\nThis action cannot be undone.`
    );

    if (!confirmed) return;

    const childId = currentChild.id;

    button.disabled = true;
    button.textContent = 'Removing...';

    try {

        const response = await fetch(
            `/children/${childId}/guardians/${guardianId}`,
            {
                method: 'DELETE',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to remove guardian.'
            );
        }

        // Update the currently displayed child only
        // if the user has not scanned another child.

        if (currentChild && Number(currentChild.id) === Number(childId)) {

            currentChild.guardians =
                currentChild.guardians.filter(
                    item => Number(item.id) !== Number(guardianId)
                );

            renderGuardians();

            showMessage(result.message, 'ok');

        }

        // Refresh dashboard and division statistics.

        await loadStats();

    } catch (error) {

        console.error('Removing guardian failed:', error);

        showMessage(error.message, 'error');

        button.disabled = false;
        button.textContent = 'Remove Guardian';

    }

}



// ========================================
// UPDATE INDIVIDUAL GUARDIAN ACTIVITY
// ========================================

async function updateGuardianActivity(guardianId, activity, button) {

    if (!currentChild || button.disabled) return;

    const guardian = currentChild.guardians.find(
        item => Number(item.id) === Number(guardianId)
    );

    if (!guardian) {

        showMessage('Guardian record not found.', 'error');

        return;

    }

    const config = guardianActivities[activity];

    const currentStatus = Boolean(guardian[config.field]);

    if (currentStatus) {

        const confirmed = confirm(
            `Are you sure you want to undo ${config.title} for Guardian ${guardian.guardian_number} of ${currentChild.qr_code}?`
        );

        if (!confirmed) return;

    }

    const newStatus = !currentStatus;

    button.disabled = true;

    try {

        const response = await fetch(
            `/children/${currentChild.id}/guardians/${guardianId}/activity/${activity}`,
            {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    status: newStatus
                })
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Guardian activity update failed.');
        }

        guardian[config.field] =
            typeof result.status === 'boolean'
                ? result.status
                : newStatus;

        renderGuardians();

        showMessage(
            result.message || `${config.title} updated for Guardian ${guardian.guardian_number}.`,
            'ok'
        );

        await loadStats();

    } catch (error) {

        console.error('Guardian activity update failed:', error);

        showMessage(error.message, 'error');

    } finally {

        // Re-rendering replaces the original button.
        // The new button is enabled automatically.

        renderGuardians();

    }

}


// ========================================
// MANUAL QR CODE ENTRY
// ========================================

document.getElementById('manualForm').addEventListener(
    'submit',
    async function(event) {

        event.preventDefault();

        const divisionInput = document.getElementById('divisionNumber');
        const childInput = document.getElementById('childNumberInput');

        const divisionNumber = divisionInput.value.trim();
        const childNumber = childInput.value.trim();

        if (!/^\d{1,2}$/.test(divisionNumber)) {

            showMessage('Enter a valid division number.', 'error');

            divisionInput.focus();

            return;

        }

        if (!/^\d{1,2}$/.test(childNumber)) {

            showMessage('Enter a valid child number.', 'error');

            childInput.focus();

            return;

        }

        const division = Number(divisionNumber);
        const child = Number(childNumber);

        if (division < 1 || division > 25) {

            showMessage('Division number must be between 01 and 25.', 'error');

            divisionInput.focus();

            return;

        }

        if (child < 1 || child > 8) {

            showMessage('Child number must be between 01 and 08.', 'error');

            childInput.focus();

            return;

        }

        const qrCode =
            'KFHI-D' +
            String(division).padStart(2, '0') +
            '-C' +
            String(child).padStart(2, '0');

        document.getElementById('qrInput').value = qrCode;

        await findChild(qrCode);

    }
);


// ========================================
// CHILD ACTIVITY BUTTON EVENTS
// ========================================

document.getElementById('attendanceButton').addEventListener(
    'click',
    () => updateActivity('attendance')
);

document.getElementById('refreshmentButton').addEventListener(
    'click',
    () => updateActivity('refreshment')
);

document.getElementById('lunchButton').addEventListener(
    'click',
    () => updateActivity('lunch')
);


// ========================================
// ADD GUARDIAN BUTTON EVENT
// ========================================

document.getElementById('addGuardianButton').addEventListener(
    'click',
    addGuardian
);


// ========================================
// SCAN NEXT CHILD
// ========================================

document.getElementById('scanNext').addEventListener(
    'click',
    function() {

        currentChild = null;

        document.getElementById('childCard').style.display = 'none';

        document.getElementById('scanNext').style.display = 'none';

        document.getElementById('emptyMessage').style.display = 'block';

        document.getElementById('qrInput').value = '';

        document.getElementById('divisionNumber').value = '';

        document.getElementById('childNumberInput').value = '';

        hideMessage();

        document.getElementById('qrInput').focus();

    }
);


// ========================================
// START CAMERA
// ========================================

async function startCamera() {

    if (cameraRunning) return;

    const startButton = document.getElementById('startCamera');

    startButton.disabled = true;

    try {

        if (typeof Html5Qrcode === 'undefined') {

            throw new Error(
                'QR scanner library failed to load. Check your internet connection.'
            );

        }

        if (!html5QrCode) {

            html5QrCode = new Html5Qrcode('reader');

        }

        await html5QrCode.start(

            { facingMode: 'environment' },

            {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250
                }
            },

            async (decodedText) => {

                if (lookupInProgress) return;

                document.getElementById('qrInput').value = decodedText;

                await stopCamera();

                await findChild(decodedText);

            },

            () => {
                // Ignore normal QR decoding misses.
            }

        );

        cameraRunning = true;

        showMessage(
            'Camera started successfully. Point it at a QR code.',
            'ok'
        );

    } catch (error) {

        console.error('Camera error:', error);

        showMessage(
            'Camera error: ' + error.message,
            'error'
        );

    } finally {

        startButton.disabled = false;

    }

}


// ========================================
// STOP CAMERA
// ========================================

async function stopCamera() {

    if (!html5QrCode || !cameraRunning) return;

    try {

        await html5QrCode.stop();

        cameraRunning = false;

    } catch (error) {

        console.error('Camera stop failed:', error);

        showMessage(
            'Unable to stop camera: ' + error.message,
            'error'
        );

    }

}


// ========================================
// CAMERA BUTTON EVENTS
// ========================================

document.getElementById('startCamera').addEventListener(
    'click',
    startCamera
);

document.getElementById('stopCamera').addEventListener(
    'click',
    stopCamera
);


// ========================================
// EXCEL AND CSV EXPORT
// ========================================

function exportActivities(format) {

    const divisionId = document.getElementById(
        'exportDivision'
    ).value;

    const params = new URLSearchParams();

    params.set('format', format);

    if (divisionId) {
        params.set('division_id', divisionId);
    }

    const exportUrl =
        '/export-activities?' + params.toString();

    window.location.href = exportUrl;

}


// Excel export button.

document.getElementById('exportExcel').addEventListener(
    'click',
    function() {
        exportActivities('xlsx');
    }
);


// CSV export button.

document.getElementById('exportCsv').addEventListener(
    'click',
    function() {
        exportActivities('csv');
    }
);


// ========================================
// INITIALIZE DASHBOARD
// ========================================

loadStats();


// Refresh dashboard every 10 seconds.

setInterval(loadStats, 10000);

</script>

</body>
</html>
