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
  var tok=document.querySelector('meta[name="csrf-token"]');
  var postJson=function(u,body){return fetch(u,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':tok?tok.content:''},body:JSON.stringify(body||{})})};
  $$('.lms-notif-item').forEach(function(i){i.addEventListener('click',function(){
    if(i.classList.contains('unread')){
      i.classList.remove('unread');cn();
      if(i.dataset.url)postJson(i.dataset.url);
    }
  })});
  function cn(){var n=$$('.lms-notif-item.unread').length;$$('.notif-count').forEach(function(e){e.textContent=n;e.classList.toggle('lms-hide',!n)})}
  var ma=$('#baca-semua');if(ma)ma.addEventListener('click',function(){
    $$('.lms-notif-item.unread').forEach(function(i){i.classList.remove('unread')});cn();
    if(ma.dataset.url)postJson(ma.dataset.url);
  });
  // CBT
  var cbt=$('#cbt');if(!cbt)return;
  var S=JSON.parse($('#cbt-data').textContent),cur=0,ans={},flag={},pelanggaran=[],submitUrl=cbt.getAttribute('data-submit-url'),left=parseInt(cbt.getAttribute('data-detik')||(parseInt(cbt.getAttribute('data-menit'))*60),10),done=false;
  var L=['A','B','C','D','E'];
  function pad(n){return n<10?'0'+n:n}
  function qKey(q,i){return q.id!=null?q.id:i}
  function nav(){$('#qnav').innerHTML=S.map(function(q,i){var k=qKey(q,i);return '<button type="button" data-i="'+i+'" class="'+(ans[k]!=null&&ans[k]!==''?'answered ':'')+(flag[k]?'flag ':'')+(i===cur?'current':'')+'">'+(i+1)+'</button>'}).join('');
    $$('#qnav button').forEach(function(b){b.onclick=function(){cur=+b.getAttribute('data-i');draw()}})}
  function draw(){
    if(!S.length)return;
    var q=S[cur],k=qKey(q,cur);
    $('#q-no').textContent='Soal '+(cur+1)+' dari '+S.length;$('#q-text').textContent=q.q;
    if(q.type==='isian'||q.type==='esai'){
      var val=ans[k]!=null?ans[k]:'';
      $('#q-opts').innerHTML='<textarea id="q-essay" class="form-control" rows="'+(q.type==='esai'?5:2)+'" placeholder="Tulis jawaban kamu di sini..."></textarea>';
      var ta=$('#q-essay');ta.value=val;
      ta.addEventListener('input',function(){ans[k]=ta.value;nav()});
    }else{
      $('#q-opts').innerHTML=q.o.map(function(opt,idx){
        var oVal=typeof opt==='object'?opt.i:idx;
        var oLbl=typeof opt==='object'?opt.t:opt;
        return '<div class="lms-opt'+(String(ans[k])===String(oVal)?' sel':'')+'" data-o="'+oVal+'"><b>'+L[idx]+'.</b><span></span></div>';
      }).join('');
      $$('#q-opts .lms-opt').forEach(function(el,idx){
        var opt=q.o[idx],oVal=typeof opt==='object'?opt.i:idx,oLbl=typeof opt==='object'?opt.t:opt;
        el.querySelector('span').textContent=oLbl;
        el.onclick=function(){ans[k]=oVal;draw()};
      });
    }
    $('#btn-prev').disabled=cur===0;$('#btn-next').classList.toggle('lms-hide',cur===S.length-1);$('#btn-flag').textContent=flag[k]?'Batal ragu-ragu':'Ragu-ragu';nav();
  }
  function tick(){if(done)return;$('#timer').textContent=pad(Math.floor(left/60))+':'+pad(left%60);if(left<=0){finish();return}left--;setTimeout(tick,1000)}
  function renderResult(n,benar,total,review){
    $('#cbt-area').classList.add('lms-hide');var r=$('#cbt-result');r.classList.remove('lms-hide');
    $('#r-nilai').textContent=n;$('#r-detail').textContent=benar+' benar dari '+total+' soal';
    $('#r-review').innerHTML=review.map(function(q,i){
      if(q.type==='isian'||q.type==='esai'){
        return '<div class="mb-4"><h5>'+(i+1)+'. <span class="t"></span></h5><p class="mb-0">Jawaban: <b class="ans-t"></b></p></div>';
      }
      return '<div class="mb-4"><h5>'+(i+1)+'. <span class="t"></span></h5>'+q.o.map(function(t,j){
        var isRight=String(j)===String(q.k),isWrong=!isRight&&String(q.ans)===String(j);
        return '<div class="lms-opt '+(isRight?'right':(isWrong?'wrong':''))+'"><b>'+L[j]+'.</b><span class="t"></span></div>';
      }).join('')+'</div>';
    }).join('');
    var ts=$$('#r-review .t'),x=0;
    review.forEach(function(q){
      if(ts[x])ts[x++].textContent=q.q;
      if(q.type!=='isian'&&q.type!=='esai')q.o.forEach(function(t){if(ts[x])ts[x++].textContent=typeof t==='object'?t.t:t});
    });
    var ansNodes=$$('#r-review .ans-t'),ax=0;
    review.forEach(function(q){if(q.type==='isian'||q.type==='esai'){if(ansNodes[ax])ansNodes[ax++].textContent=q.ans||'(kosong)'}});
  }
  function finish(){
    if(done)return;done=true;
    if(submitUrl){
      $('#btn-finish').disabled=true;
      postJson(submitUrl,{jawaban:ans,ragu:flag,pelanggaran:pelanggaran})
        .then(function(r){return r.json()})
        .then(function(d){renderResult(d.nilai,d.benar,d.total,d.review||[])})
        .catch(function(){done=false;$('#btn-finish').disabled=false;LMS.toast({type:'error',title:'Gagal',message:'Gagal mengirim jawaban. Coba lagi.'})});
      return;
    }
    var b=0;S.forEach(function(q,i){if(ans[i]===q.k)b++});var n=Math.round(b/S.length*100);
    renderResult(n,b,S.length,S.map(function(q,i){return {q:q.q,o:q.o,k:q.k,ans:ans[i]}}));
  }
  if(cbt.getAttribute('data-tab')==='1'){
    document.addEventListener('visibilitychange',function(){if(document.hidden&&!done){pelanggaran.push({jenis:'pindah_tab'});LMS.toast({type:'warning',title:'Peringatan',message:'Terdeteksi berpindah tab/jendela!'})}});
  }
  if(cbt.getAttribute('data-blokir-salin')==='1'){
    ['copy','cut','paste'].forEach(function(ev){document.addEventListener(ev,function(e){if(!done){e.preventDefault();pelanggaran.push({jenis:'salin_tempel'})}})});
  }
  $('#btn-prev').onclick=function(){cur--;draw()};$('#btn-next').onclick=function(){cur++;draw()};
  $('#btn-flag').onclick=function(){var k=qKey(S[cur],cur);flag[k]=!flag[k];draw()};
  $('#btn-finish').onclick=function(){var terjawab=S.filter(function(q,i){var k=qKey(q,i);return ans[k]!=null&&ans[k]!==''}).length;var k=S.length-terjawab;if(k===0||confirm(k+' soal belum dijawab. Tetap kumpulkan?'))finish()};
  draw();tick();
})();
