// Shared by both dashboards: live table search and confirmation dialogs.
document.querySelectorAll('[data-filter]').forEach(function (input) {
    input.addEventListener('input', function () {
        var term = input.value.toLowerCase();
        document.querySelectorAll(input.dataset.filter + ' tr').forEach(function (tr, i) {
            if (i) tr.style.display = tr.textContent.toLowerCase().indexOf(term) > -1 ? '' : 'none';
        });
    });
});
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
});

// Success messages fade away on their own; errors and warnings stay until the page changes.
document.querySelectorAll('.flash-area .msg-success').forEach(function (box) {
    setTimeout(function () { box.style.display = 'none'; }, 6000);
});

// ---------- Modals ----------
function openModal(id) { var m = document.getElementById(id); if (m) m.style.display = 'flex'; }
function closeModal(id) { var m = document.getElementById(id); if (m) m.style.display = 'none'; }
document.querySelectorAll('.modal').forEach(function (m) {
    m.addEventListener('mousedown', function (e) { if (e.target === m) m.style.display = 'none'; });
});
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') document.querySelectorAll('.modal').forEach(function (m) { m.style.display = 'none'; });
});

// ---------- QR codes ----------
// Draws the QR code for $text into a <canvas>. Quiet zone = 4 modules so every scanner can read it.
function drawQR(canvas, text, size) {
    if (typeof qrcode === 'undefined') return;
    var qr = qrcode(0, 'M');
    qr.addData(text);
    qr.make();
    var n = qr.getModuleCount(), quiet = 4, cell = Math.max(2, Math.floor(size / (n + quiet * 2)));
    var px = cell * (n + quiet * 2);
    canvas.width = canvas.height = px;
    var ctx = canvas.getContext('2d');
    ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, px, px);
    ctx.fillStyle = '#000';
    for (var r = 0; r < n; r++) for (var c = 0; c < n; c++) if (qr.isDark(r, c)) ctx.fillRect((c + quiet) * cell, (r + quiet) * cell, cell, cell);
}
// Every <canvas data-qr="TOKEN"> on the page is drawn automatically.
document.querySelectorAll('canvas[data-qr]').forEach(function (c) { drawQR(c, c.dataset.qr, parseInt(c.dataset.size || '200', 10)); });

// Opens the shared QR modal for one registration (buttons carry data-token / data-name / data-workshop / data-pid).
function showQR(btn) {
    var d = btn.dataset;
    document.getElementById('qrName').textContent = d.name;
    document.getElementById('qrMeta').textContent = d.pid + ' · ' + d.workshop;
    document.getElementById('qrToken').textContent = d.token;
    var c = document.getElementById('qrCanvas');
    drawQR(c, d.token, 320);
    var a = document.getElementById('qrDownload');
    a.href = c.toDataURL('image/png');
    a.download = 'QR-' + d.pid + '-' + d.token + '.png';
    openModal('qrModal');
}
