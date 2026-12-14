/* JS tambahan LMS (tidak mengubah JS template). Data di sini hanya demo UI; validasi asli ada di backend Laravel. */
(function(){
  var $=function(s,c){return(c||document).querySelector(s)},$$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};

  // ===== Notifikasi (toast) =====
  var LMS=window.LMS=window.LMS||{};
  LMS.toast=function(opt){
    var o=typeof opt==='string'?{message:opt}:(opt||{});
    var type=o.type||'info',dur=o.duration||4500;
    var T={success:['fa-check','Berhasil'],error:['fa-xmark','Gagal'],warning:['fa-triangle-exclamation','Perhatian'],info:['fa-circle-info','Informasi']};
    var wrap=$('.lms-toast-wrap');
    if(!wrap){wrap=document.createElement('div');wrap.className='lms-toast-wrap';wrap.setAttribute('aria-live','polite');document.body.appendChild(wrap)}
    var el=document.createElement('div');el.className='lms-toast '+type;el.setAttribute('role',type==='error'?'alert':'status');el.style.setProperty('--dur',dur+'ms');
    var ico=document.createElement('div');ico.className='ico';ico.innerHTML='<i class="fa-solid '+T[type][0]+'"></i>';
    var body=document.createElement('div');body.className='body';
    var h=document.createElement('strong');h.textContent=o.title||T[type][1];
    var p=document.createElement('p');p.textContent=o.message||'';
    body.appendChild(h);body.appendChild(p);
    var x=document.createElement('button');x.type='button';x.className='x';x.setAttribute('aria-label','Tutup');x.innerHTML='&times;';
    var bar=document.createElement('span');bar.className='bar';
    el.appendChild(ico);el.appendChild(body);el.appendChild(x);el.appendChild(bar);
    wrap.appendChild(el);
    var t,close=function(){clearTimeout(t);el.classList.add('out');setTimeout(function(){if(el.parentNode)el.parentNode.removeChild(el)},220)};
    x.addEventListener('click',close);
    el.addEventListener('mouseenter',function(){clearTimeout(t);bar.style.animationPlayState='paused'});
    el.addEventListener('mouseleave',function(){bar.style.animationPlayState='running';t=setTimeout(close,1500)});
    t=setTimeout(close,dur);
    return close;
  };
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
    var inp=$('#kode-sesi'),btn=$('#btn-checkin'),out=$('#hasil-checkin'),kode=inp.value.trim().toUpperCase();
    out.innerHTML='';
    if(!/^[A-Z0-9]{6}$/.test(kode)){LMS.toast({type:'warning',title:'Kode belum lengkap',message:'Kode sesi terdiri dari 6 huruf/angka. Periksa kembali kode dari guru.'});inp.focus();return}
    var tok=document.querySelector('meta[name="csrf-token"]'),lbl=btn.innerHTML;
    btn.disabled=true;btn.innerHTML='Memproses… <i class="fa-solid fa-spinner fa-spin"></i>';
    var pulih=function(){btn.disabled=false;btn.innerHTML=lbl};
    fetch(ci.dataset.url,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':tok?tok.content:''},body:JSON.stringify({kode:kode})})
      .then(function(r){return r.text().then(function(t){var d=null;try{d=JSON.parse(t)}catch(_){}return {r:r,d:d}})})
      .then(function(x){
        var r=x.r,d=x.d||{};
        if(r.ok&&d.jam){
          LMS.toast({type:'success',title:'Presensi tercatat',message:d.message+' Pukul '+d.jam+' WIB.'});
          out.innerHTML='<div class="lms-pill ok">Hadir – check-in pukul '+d.jam+'</div>';
          inp.disabled=true;btn.disabled=true;btn.innerHTML=lbl;return;
        }
        pulih();
        if(r.redirected||r.status===401){LMS.toast({type:'warning',title:'Sesi login berakhir',message:'Silakan masuk kembali untuk melanjutkan.'});return}
        if(r.status===419){LMS.toast({type:'warning',title:'Halaman kedaluwarsa',message:'Muat ulang halaman (Ctrl+F5), lalu coba lagi.'});return}
        if(r.status===422||r.status===403){LMS.toast({type:'error',title:r.status===422?'Check-in ditolak':'Tidak diizinkan',message:d.message||(d.errors&&d.errors.kode&&d.errors.kode[0])||'Kode tidak dapat digunakan.'});return}
        if(r.status===404){LMS.toast({type:'error',title:'Alamat tidak ditemukan',message:'Tujuan check-in tidak ditemukan. Hubungi admin.'});return}
        LMS.toast({type:'error',title:'Kesalahan server',message:'Check-in belum berhasil diproses ('+r.status+'). Coba lagi sebentar lagi.'});
      })
      .catch(function(err){console.error(err);pulih();LMS.toast({type:'error',title:'Tidak ada koneksi',message:'Periksa koneksi internet kamu, lalu coba lagi.'})});
  });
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
