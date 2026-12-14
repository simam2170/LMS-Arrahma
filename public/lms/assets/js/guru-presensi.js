(() => {
  const C = window.PRESENSI;
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const $ = id => document.getElementById(id);
  const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const url = (tpl, p = {}) => Object.entries(p).reduce((u, [k, v]) => u.replace(':' + k, v), tpl);

  const kirim = (u, method = 'POST', body) => fetch(u, {
    method,
    headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
    body: method === 'GET' ? undefined : JSON.stringify(body || {}),
  }).then(r => { if (!r.ok) throw new Error(r.status); return r.json(); });

  const toast = (type, title, message) => window.LMS && LMS.toast ? LMS.toast({type, title, message}) : null;

  const PILL  = {hadir:'ok', izin:'info', sakit:'warn', alpa:'bad'};
  const KODE  = {h:'hadir', i:'izin', s:'sakit', a:'alpa'};
  let sesiId = C.sesiAktifId, timer = null;

  function render(d) {
    $('kode-aktif').textContent = d.aktif ? d.kode : '––––––';
    $('status-sesi').textContent = d.aktif ? 'Sesi dibuka' : 'Sesi ditutup';
    const m = String(Math.floor(d.sisa_detik / 60)).padStart(2, '0');
    const s = String(d.sisa_detik % 60).padStart(2, '0');
    $('sisa').textContent = d.aktif ? `sisa ${m}:${s}` : '';

    $('c-h').textContent = d.rekap.hadir;
    $('c-i').textContent = d.rekap.izin;
    $('c-s').textContent = d.rekap.sakit;
    $('c-a').textContent = d.rekap.alpa;

    const label = st => st === 'alpa' ? (d.aktif ? 'Belum' : 'Alpa') : st[0].toUpperCase() + st.slice(1);
    $('tbody-kehadiran').innerHTML = d.siswa.map(x => `
      <tr>
        <td>${esc(x.nama)}</td>
        <td class="st"><span class="lms-pill ${PILL[x.status]}">${label(x.status)}</span></td>
        <td class="jam">${x.jam ?? '–'}</td>
        <td>${Object.entries(KODE).map(([k, st]) =>
          `<button type="button" class="lms-btn-sm" data-siswa="${x.id}" data-status="${st}">${k.toUpperCase()}</button>`
        ).join(' ')}</td>
      </tr>`).join('');

    if (!d.aktif) clearInterval(timer);
  }

  async function muat() {
    if (!sesiId) return;
    try { render(await kirim(url(C.data, {id: sesiId}), 'GET')); } catch (e) { console.error(e); }
  }
  function mulai() { clearInterval(timer); muat(); timer = setInterval(muat, 3000); }

  $('btn-kode').addEventListener('click', async () => {
    try {
      const r = await kirim(C.buka, 'POST', {
        kelas_id: $('kelas').value,
        pertemuan_ke: $('pertemuan').value,
        durasi_menit: $('durasi').value,
      });
      sesiId = r.sesi_id;
      mulai();
      toast('success', 'Sesi dibuka', 'Bagikan kode di layar kepada siswa.');
    } catch (e) {
      toast('error', 'Sesi gagal dibuka', e.message === '422'
        ? 'Periksa kelas, pertemuan, dan durasi sesi.'
        : e.message === '403'
          ? 'Akun ini tidak punya akses untuk membuka sesi.'
          : 'Terjadi kesalahan di server (' + e.message + ').');
    }
  });

  $('btn-tutup').addEventListener('click', async () => {
    if (!sesiId) { toast('info', 'Tidak ada sesi', 'Belum ada sesi yang dibuka.'); return; }
    try {
      await kirim(url(C.tutup, {id: sesiId}));
      toast('success', 'Sesi ditutup', 'Siswa yang belum check-in tercatat Alpa.');
      muat();
    } catch (e) { toast('error', 'Gagal menutup sesi', 'Coba lagi (' + e.message + ').'); }
  });

  $('tbody-kehadiran').addEventListener('click', async e => {
    const b = e.target.closest('button[data-siswa]');
    if (!b || !sesiId) return;
    try {
      await kirim(url(C.ubah, {id: sesiId, siswa: b.dataset.siswa}), 'PATCH', {status: b.dataset.status});
      muat();
    } catch (e) { toast('error', 'Gagal mengubah status', 'Perubahan tidak tersimpan (' + e.message + ').'); }
  });

  if (sesiId) mulai();
})();