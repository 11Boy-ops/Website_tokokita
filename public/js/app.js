// 1) Konfirmasi sebelum aksi berbahaya (form dengan atribut data-confirm) memakai <dialog>.
(function () {
  var dlg = document.getElementById('dlg'), teks = document.getElementById('dlg-teks');
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
      if (f.dataset.ok === '1') { return; }
      ev.preventDefault();
      if (!dlg || typeof dlg.showModal !== 'function') { if (confirm(f.dataset.confirm)) { f.dataset.ok = '1'; f.submit(); } return; }
      teks.textContent = f.dataset.confirm;
      dlg.addEventListener('close', function once() {
        dlg.removeEventListener('close', once);
        if (dlg.returnValue === 'ya') { f.dataset.ok = '1'; f.submit(); }
      });
      dlg.returnValue = ''; dlg.showModal();
    });
  });
})();

// 2) Grafik pendapatan bulanan (Soal 3h): Chart.js, dengan cadangan batang CSS bila CDN tidak termuat.
(function () {
  var src = document.getElementById('data-grafik'); if (!src) { return; }
  var d = JSON.parse(src.textContent), cv = document.getElementById('grafik'), alt = document.getElementById('grafik-alt');
  function cadangan() {
    cv.hidden = true; alt.hidden = false;
    var max = Math.max.apply(null, d.values.concat([1]));
    alt.innerHTML = d.labels.map(function (l, i) {
      return '<div><span>' + l + '</span><i style="width:' + (d.values[i] / max * 100) + '%"></i><span>' + d.values[i].toFixed(2).replace('.', ',') + ' jt</span></div>';
    }).join('');
  }
  function gambar() {
    if (typeof Chart === 'undefined') { return cadangan(); }
    new Chart(cv, { type: 'bar', data: { labels: d.labels, datasets: [{ label: 'Pendapatan (juta Rp)', data: d.values, backgroundColor: '#0f766e' }] },
      options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } } });
  }
  var s = document.createElement('script');
  s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
  s.onload = gambar; s.onerror = cadangan; document.head.appendChild(s);
})();
