<?php
defined('APP') || exit;
csrf_field(); // makes sure the session has a CSRF token for scan_api.php
$stats = workshop_stats();
$open = array_values(array_filter($stats, fn($w) => $w['status'] !== 'Cancelled'));
$sel = (int) ($_GET['workshop'] ?? 0);
$recent = rows("SELECT a.attended_at, a.method, u.id AS user_id, u.first_name, u.middle_name, u.last_name, w.title
                FROM attendance a JOIN registrations r ON r.id = a.registration_id JOIN users u ON u.id = r.user_id JOIN workshops w ON w.id = r.workshop_id
                WHERE a.status = 'Attended' AND a.method IN ('QR','Manual') ORDER BY a.marked_at DESC, a.id DESC LIMIT 10");
?>
<div class="page-head"><div><h2>Scan Attendance</h2>
    <p>Scan a participant's QR code to record Present. A second scan of the same code is rejected. Absent is assigned automatically only after a workshop's attendance is finalized.</p></div></div>

<div class="two-col">
    <div class="box">
        <h3>QR scanner</h3>
        <label for="scanWs">Workshop being held <small>(optional safeguard: rejects QR codes of other workshops)</small></label>
        <select id="scanWs"><option value="">Any workshop</option>
            <?php foreach ($open as $w) echo option($w['id'], $w['title'] . ' — ' . $w['attended'] . '/' . $w['registered'] . ' present', $sel); ?></select>
        <div class="scanner"><video id="scanVideo" playsinline muted></video><canvas id="scanCanvas" hidden></canvas>
            <div id="scanIdle" class="muted center">Camera is off</div></div>
        <div class="actions"><button type="button" class="btn-blue" id="scanStart"><?= icon('camera') ?>Start camera</button>
            <button type="button" class="btn-grey" id="scanStop" disabled>Stop</button></div>
        <p class="muted"><small>The camera needs HTTPS (or localhost). A USB/Bluetooth barcode scanner also works: click the box below and scan.</small></p>
        <label for="scanCode">QR code text, or Participant ID <small>(ID needs a workshop selected)</small></label>
        <form id="scanForm" class="actions"><input type="text" id="scanCode" placeholder="WS-XXXXXXXXXXXXXXXXXXXX or P-00012" autocomplete="off" style="flex:1">
            <button class="btn-blue">Record</button></form>
    </div>
    <div class="box">
        <h3>Result</h3>
        <div id="scanResult" class="scan-result idle">Waiting for a scan…</div>
        <div id="scanCounts" class="muted" style="margin:10px 0"></div>
        <h3 style="margin-top:20px">Latest check-ins</h3>
        <ul class="recent" id="scanRecent">
            <?php foreach ($recent as $r): ?>
            <li><strong><?= e(person_name($r)) ?></strong> <small><?= pid($r['user_id']) ?> · <?= e($r['title']) ?> · <?= e(date('M d g:i A', strtotime($r['attended_at']))) ?> · <?= e($r['method']) ?></small></li>
            <?php endforeach; ?>
            <?php if (!$recent): ?><li class="muted">No check-ins yet.</li><?php endif; ?>
        </ul>
    </div>
</div>
<script src="assets/jsqr.js"></script>
<script>
(function () {
    var csrf = <?= json_encode($_SESSION['csrf'] ?? '') ?>;
    var wsSel = document.getElementById('scanWs'), res = document.getElementById('scanResult'), counts = document.getElementById('scanCounts');
    var video = document.getElementById('scanVideo'), canvas = document.getElementById('scanCanvas'), stream = null, busy = false, last = '', lastAt = 0, timer = null;

    function send(code, mode) {
        if (busy) return; busy = true;
        var fd = new FormData();
        fd.append('csrf', csrf); fd.append('code', code); fd.append('mode', mode); fd.append('workshop_id', wsSel.value);
        fetch('scan_api.php', {method: 'POST', body: fd, credentials: 'same-origin'}).then(function (r) { return r.json(); }).then(show)
            .catch(function () { show({result: 'error', message: 'Network error. Try again.'}); })
            .then(function () { setTimeout(function () { busy = false; }, 900); });
    }
    function show(d) {
        res.className = 'scan-result ' + d.result;
        var title = {recorded: 'Present ✔', updated: 'Present ✔', duplicate: 'Already scanned', error: 'Not accepted'}[d.result] || d.result;
        res.innerHTML = '';
        var h = document.createElement('strong'); h.textContent = title; res.appendChild(h);
        if (d.participant) { var p = document.createElement('div'); p.textContent = d.participant + ' (' + d.pid + ') — ' + d.workshop; res.appendChild(p); }
        var m = document.createElement('div'); m.textContent = d.message + (d.time && d.result === 'recorded' ? ' ' + d.time : ''); res.appendChild(m);
        if (d.counts) counts.textContent = 'This workshop: ' + d.counts.present + ' of ' + d.counts.registered + ' present';
        if (d.result === 'recorded' || d.result === 'updated') {
            var ul = document.getElementById('scanRecent'), li = document.createElement('li');
            li.innerHTML = ''; var s = document.createElement('strong'); s.textContent = d.participant; li.appendChild(s);
            var sm = document.createElement('small'); sm.textContent = ' ' + d.pid + ' · ' + d.workshop + ' · ' + (d.time || ''); li.appendChild(sm);
            ul.insertBefore(li, ul.firstChild);
        }
    }
    document.getElementById('scanForm').addEventListener('submit', function (e) {
        e.preventDefault();
        var v = document.getElementById('scanCode').value.trim(); if (!v) return;
        send(v, /^WS-/i.test(v) ? 'qr' : 'manual'); document.getElementById('scanCode').value = '';
    });
    function tick() {
        if (!stream) return;
        if (video.readyState === video.HAVE_ENOUGH_DATA && !busy) {
            var w = video.videoWidth, h = video.videoHeight; canvas.width = w; canvas.height = h;
            var ctx = canvas.getContext('2d', {willReadFrequently: true}); ctx.drawImage(video, 0, 0, w, h);
            var code = jsQR(ctx.getImageData(0, 0, w, h).data, w, h, {inversionAttempts: 'dontInvert'});
            if (code && code.data && (code.data !== last || Date.now() - lastAt > 4000)) { last = code.data; lastAt = Date.now(); send(code.data, 'qr'); }
        }
        timer = setTimeout(tick, 120);
    }
    document.getElementById('scanStart').onclick = function () {
        if (!navigator.mediaDevices) { show({result: 'error', message: 'Camera is not available here. Use HTTPS or type the code.'}); return; }
        navigator.mediaDevices.getUserMedia({video: {facingMode: 'environment'}}).then(function (s) {
            stream = s; video.srcObject = s; video.play(); document.getElementById('scanIdle').style.display = 'none';
            document.getElementById('scanStart').disabled = true; document.getElementById('scanStop').disabled = false; tick();
        }).catch(function () { show({result: 'error', message: 'Could not open the camera (permission denied?). You can type the code instead.'}); });
    };
    document.getElementById('scanStop').onclick = function () {
        if (stream) stream.getTracks().forEach(function (t) { t.stop(); }); stream = null; clearTimeout(timer);
        document.getElementById('scanIdle').style.display = ''; document.getElementById('scanStart').disabled = false; this.disabled = true;
    };
})();
</script>
