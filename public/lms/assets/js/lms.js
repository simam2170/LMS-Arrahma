/* JS tambahan LMS (tidak mengubah JS template). Data di sini hanya demo UI; validasi asli ada di backend Laravel. */
(function(){
  var $=function(s,c){return(c||document).querySelector(s)},$$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
  // Filter generik: tombol [data-filter] menyaring elemen [data-status]
  $$('[data-filter]').forEach(function(b){b.addEventListener('click',function(){
    $$('[data-filter]').forEach(function(x){x.classList.remove('active')});b.classList.add('active');
    var f=b.getAttribute('data-filter');
    $$('[data-status]').forEach(function(el){el.classList.toggle('lms-hide',f!=='all'&&el.getAttribute('data-status')!==f)});
  })});
  // Preview foto (presensi izin / tugas)
  $$('input[type=file][data-preview]').forEach(function(i){i.addEventListener('change',function(){
    var t=$(i.getAttribute('data-preview')),f=i.files[0];if(!t||!f)return;
    if(f.type.indexOf('image')===0){t.src=URL.createObjectURL(f);t.classList.remove('lms-hide')}else{t.classList.add('lms-hide')}
  })});
  // Presensi: check-in dengan kode sesi
  var ci=$('#form-checkin');if(ci)ci.addEventListener('submit',function(e){e.preventDefault();
    var kode=$('#kode-sesi').value.trim().toUpperCase(),out=$('#hasil-checkin');
    if(!/^[A-Z0-9]{6}$/.test(kode)){out.innerHTML='<div class="lms-note">Kode sesi harus 6 karakter huruf/angka.</div>';return}
    var n=new Date();out.innerHTML='<div class="lms-pill ok">Hadir – check-in pukul '+n.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'})+'</div>';
    $('#kode-sesi').disabled=true;$('#btn-checkin').disabled=true;
  });
  var iz=$('#form-izin');if(iz)iz.addEventListener('submit',function(e){e.preventDefault();$('#hasil-izin').innerHTML='<div class="lms-pill ok">Pengajuan terkirim, menunggu persetujuan wali kelas.</div>';iz.reset();var p=$('#prev-surat');if(p)p.classList.add('lms-hide')});
  // Materi: progress bar dari checkbox selesai
  function upd(){var a=$$('.mat-check'),d=a.filter(function(c){return c.checked}).length,p=a.length?Math.round(d/a.length*100):0;
    $$('.mat-check').forEach(function(c){c.closest('.lms-mat').classList.toggle('done',c.checked)});
    $$('[data-mat-progress]').forEach(function(bar){var g=bar.getAttribute('data-mat-progress'),c=$$('.mat-check[data-mapel="'+g+'"]'),k=c.filter(function(x){return x.checked}).length,q=c.length?Math.round(k/c.length*100):0;
      bar.querySelector('.progress-bar').style.width=q+'%';bar.querySelector('.pct').textContent=q+'%'})}
  $$('.mat-check').forEach(function(c){c.addEventListener('change',upd)});upd();
  // Tugas: tampilkan input sesuai jenis pengumpulan
  var jt=$('#jenis-tugas');if(jt){var sj=function(){$$('[data-jenis]').forEach(function(el){el.classList.toggle('lms-hide',el.getAttribute('data-jenis')!==jt.value)})};
    if(window.jQuery)window.jQuery(jt).on('change',sj);else jt.addEventListener('change',sj)}
  var ft=$('#form-tugas');if(ft)ft.addEventListener('submit',function(e){e.preventDefault();$('#hasil-tugas').innerHTML='<div class="lms-pill ok">Tugas berhasil dikumpulkan.</div>'});
  // Notifikasi
  var nc=$$('.lms-notif-item.unread').length;
  $$('.lms-notif-item').forEach(function(i){i.addEventListener('click',function(){i.classList.remove('unread');cn()})});
  function cn(){var n=$$('.lms-notif-item.unread').length;$$('.notif-count').forEach(function(e){e.textContent=n;e.classList.toggle('lms-hide',!n)})}
  var ma=$('#baca-semua');if(ma)ma.addEventListener('click',function(){$$('.lms-notif-item.unread').forEach(function(i){i.classList.remove('unread')});cn()});
  // CBT
  var cbt=$('#cbt');if(!cbt)return;
  var S=JSON.parse($('#cbt-data').textContent),cur=0,ans={},flag={},left=parseInt(cbt.getAttribute('data-menit'))*60,done=false;
  var L=['A','B','C','D','E'];
  function pad(n){return n<10?'0'+n:n}
  function nav(){$('#qnav').innerHTML=S.map(function(q,i){return '<button type="button" data-i="'+i+'" class="'+(ans[i]!=null?'answered ':'')+(flag[i]?'flag ':'')+(i===cur?'current':'')+'">'+(i+1)+'</button>'}).join('');
    $$('#qnav button').forEach(function(b){b.onclick=function(){cur=+b.getAttribute('data-i');draw()}})}
  function draw(){var q=S[cur];$('#q-no').textContent='Soal '+(cur+1)+' dari '+S.length;$('#q-text').textContent=q.q;
    $('#q-opts').innerHTML=q.o.map(function(t,i){return '<div class="lms-opt'+(ans[cur]===i?' sel':'')+'" data-o="'+i+'"><b>'+L[i]+'.</b><span></span></div>'}).join('');
    $$('#q-opts .lms-opt').forEach(function(el,i){el.querySelector('span').textContent=q.o[i];el.onclick=function(){ans[cur]=i;draw()}});
    $('#btn-prev').disabled=cur===0;$('#btn-next').classList.toggle('lms-hide',cur===S.length-1);$('#btn-flag').textContent=flag[cur]?'Batal ragu-ragu':'Ragu-ragu';nav()}
  function tick(){if(done)return;$('#timer').textContent=pad(Math.floor(left/60))+':'+pad(left%60);if(left<=0){finish();return}left--;setTimeout(tick,1000)}
  function finish(){done=true;var b=0;S.forEach(function(q,i){if(ans[i]===q.k)b++});var n=Math.round(b/S.length*100);
    $('#cbt-area').classList.add('lms-hide');var r=$('#cbt-result');r.classList.remove('lms-hide');
    $('#r-nilai').textContent=n;$('#r-detail').textContent=b+' benar, '+(S.length-b)+' salah/kosong dari '+S.length+' soal';
    $('#r-review').innerHTML=S.map(function(q,i){return '<div class="mb-4"><h5>'+(i+1)+'. <span class="t"></span></h5>'+q.o.map(function(t,j){return '<div class="lms-opt '+(j===q.k?'right':(ans[i]===j?'wrong':''))+'"><b>'+L[j]+'.</b><span class="t"></span></div>'}).join('')+'</div>'}).join('');
    var ts=$$('#r-review .t'),x=0;S.forEach(function(q){ts[x++].textContent=q.q;q.o.forEach(function(t){ts[x++].textContent=t})})}
  $('#btn-prev').onclick=function(){cur--;draw()};$('#btn-next').onclick=function(){cur++;draw()};
  $('#btn-flag').onclick=function(){flag[cur]=!flag[cur];draw()};
  $('#btn-finish').onclick=function(){var k=S.length-Object.keys(ans).length;if(k===0||confirm(k+' soal belum dijawab. Tetap kumpulkan?'))finish()};
  draw();tick();
})();
