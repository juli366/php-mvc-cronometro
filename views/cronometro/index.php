<div class="row justify-content-center g-4">

    <!-- Cronómetro -->
    <div class="col-lg-5 col-md-8">
        <div class="card app-card">
            <div class="card-body text-center py-5">

                <!-- Display -->
                <div class="mb-4 py-4 rounded-4 position-relative"
                     style="background: #0d0d1a;">
                    <div id="display"
                         style="font-family: 'Courier New', monospace;
                                font-size: clamp(2.2rem, 6vw, 3.2rem);
                                font-weight: 700;
                                color: #00e5ff;
                                letter-spacing: 4px;
                                text-shadow: 0 0 20px rgba(0,229,255,.5);">
                        00:00:00.00
                    </div>
                    <div class="mt-2">
                        <span id="statusBadge" class="badge rounded-pill px-3 py-2"
                              style="background:rgba(255,255,255,.1); color:#aaa; font-size:.75rem;">
                            <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>DETENIDO
                        </span>
                    </div>
                </div>

                <!-- Botones principales -->
                <div class="d-flex gap-3 justify-content-center mb-3">
                    <button id="btnStartStop" onclick="toggleStartStop()"
                            class="btn btn-success btn-lg px-5 rounded-pill fw-bold">
                        <i class="bi bi-play-fill me-1"></i>Iniciar
                    </button>
                    <button onclick="resetear()"
                            class="btn btn-outline-secondary btn-lg px-4 rounded-pill">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                </div>

                <!-- Botón vuelta -->
                <button onclick="registrarVuelta()" id="btnLap"
                        class="btn btn-outline-primary rounded-pill px-4" disabled>
                    <i class="bi bi-flag me-1"></i>Vuelta
                </button>

            </div>
        </div>
    </div>

    <!-- Vueltas -->
    <div class="col-lg-5 col-md-8">
        <div class="card app-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-ol me-2 text-primary"></i>Vueltas</span>
                <span id="lapCount" class="badge bg-primary rounded-pill">0</span>
            </div>
            <div class="card-body p-0">
                <div id="lapList" style="max-height: 420px; overflow-y: auto;">
                    <div id="emptyState" class="text-center py-5 text-muted">
                        <i class="bi bi-flag" style="font-size:3rem; opacity:.2;"></i>
                        <p class="mt-3 mb-0 small">Las vueltas aparecerán aquí</p>
                    </div>
                    <table class="table table-hover mb-0" id="lapTable" style="display:none;">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Tiempo vuelta</th>
                                <th class="text-end pe-3">Tiempo total</th>
                            </tr>
                        </thead>
                        <tbody id="lapBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
let startTime   = 0;
let elapsed     = 0;
let timer       = null;
let running     = false;
let laps        = [];
let lastLapTime = 0;

const display     = document.getElementById('display');
const btnSS       = document.getElementById('btnStartStop');
const btnLap      = document.getElementById('btnLap');
const statusBadge = document.getElementById('statusBadge');
const lapCount    = document.getElementById('lapCount');
const lapTable    = document.getElementById('lapTable');
const lapBody     = document.getElementById('lapBody');
const emptyState  = document.getElementById('emptyState');

function fmt(ms) {
    const h  = Math.floor(ms / 3600000);
    const m  = Math.floor((ms % 3600000) / 60000);
    const s  = Math.floor((ms % 60000) / 1000);
    const cs = Math.floor((ms % 1000) / 10);
    return `${pad(h)}:${pad(m)}:${pad(s)}.${pad(cs)}`;
}
function pad(n) { return String(n).padStart(2, '0'); }

function toggleStartStop() {
    if (running) {
        clearInterval(timer);
        elapsed += Date.now() - startTime;
        running = false;
        btnSS.innerHTML = '<i class="bi bi-play-fill me-1"></i>Continuar';
        btnSS.className = 'btn btn-success btn-lg px-5 rounded-pill fw-bold';
        statusBadge.innerHTML = '<i class="bi bi-pause-fill me-1"></i>PAUSADO';
        statusBadge.style.background = 'rgba(255,193,7,.2)';
        statusBadge.style.color = '#ffc107';
        btnLap.disabled = true;
    } else {
        startTime = Date.now();
        timer = setInterval(() => {
            display.textContent = fmt(elapsed + Date.now() - startTime);
        }, 10);
        running = true;
        btnSS.innerHTML = '<i class="bi bi-pause-fill me-1"></i>Pausar';
        btnSS.className = 'btn btn-warning btn-lg px-5 rounded-pill fw-bold';
        statusBadge.innerHTML = '<i class="bi bi-circle-fill me-1" style="font-size:.5rem;color:#f00;"></i>EN MARCHA';
        statusBadge.style.background = 'rgba(0,229,255,.1)';
        statusBadge.style.color = '#00e5ff';
        btnLap.disabled = false;
    }
}

function resetear() {
    clearInterval(timer);
    running = false;
    elapsed = 0;
    lastLapTime = 0;
    laps = [];
    display.textContent = '00:00:00.00';
    btnSS.innerHTML = '<i class="bi bi-play-fill me-1"></i>Iniciar';
    btnSS.className = 'btn btn-success btn-lg px-5 rounded-pill fw-bold';
    statusBadge.innerHTML = '<i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>DETENIDO';
    statusBadge.style.background = 'rgba(255,255,255,.1)';
    statusBadge.style.color = '#aaa';
    btnLap.disabled = true;
    lapBody.innerHTML = '';
    lapCount.textContent = '0';
    lapTable.style.display = 'none';
    emptyState.style.display = 'block';
}

function registrarVuelta() {
    const total    = elapsed + Date.now() - startTime;
    const lapTime  = total - lastLapTime;
    lastLapTime    = total;
    laps.push({ num: laps.length + 1, lap: lapTime, total });

    emptyState.style.display = 'none';
    lapTable.style.display = '';
    lapCount.textContent = laps.length;

    const isBest  = laps.length > 1 && lapTime === Math.min(...laps.map(l => l.lap));
    const isWorst = laps.length > 1 && lapTime === Math.max(...laps.map(l => l.lap));

    const row = document.createElement('tr');
    row.className = isBest ? 'table-success' : isWorst ? 'table-danger' : '';
    row.innerHTML = `
        <td class="ps-3 fw-semibold">#${laps.length}</td>
        <td class="fw-semibold ${isBest ? 'text-success' : isWorst ? 'text-danger' : ''}">${fmt(lapTime)}</td>
        <td class="text-end pe-3 text-muted">${fmt(total)}</td>`;
    lapBody.prepend(row);
}
</script>
