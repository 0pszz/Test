<?php
require_once __DIR__ . '/db.php';
$pdo = db();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ملعبي | إدارة حجوزات الملعب</title>
<style>
:root{--bg:#f4f7f5;--panel:#fff;--ink:#17251e;--muted:#7b8981;--green:#16834b;--green2:#e7f5ec;--line:#e8eee9;--dark:#10271c;--orange:#f4a340;--red:#d9534f}
*{box-sizing:border-box}body{margin:0;font-family:Tahoma,Arial,sans-serif;background:var(--bg);color:var(--ink)}
button,input,select{font:inherit}.app{display:flex;min-height:100vh}
.sidebar{width:245px;background:var(--dark);color:#fff;padding:25px 17px;display:flex;flex-direction:column;gap:28px}
.brand{display:flex;align-items:center;gap:11px;padding:0 8px}.brand-icon{width:42px;height:42px;border-radius:14px;background:#1b9658;display:grid;place-items:center;font-size:23px}.brand strong{font-size:19px}.brand small{display:block;color:#a9c7b5;font-size:11px;margin-top:4px}
.nav-title{color:#83a390;font-size:11px;padding:0 12px;margin-bottom:8px}.nav{display:grid;gap:6px}.nav button{border:0;background:transparent;color:#c7d7cd;text-align:right;padding:13px 14px;border-radius:11px;cursor:pointer;display:flex;align-items:center;gap:12px;font-size:14px}.nav button.active,.nav button:hover{background:#1d4931;color:#fff}.nav .ico{font-size:18px;width:22px;text-align:center}.side-foot{margin-top:auto;border-top:1px solid #2b4636;padding:17px 10px;color:#a9c7b5;font-size:12px;line-height:1.8}
.main{flex:1;min-width:0}.topbar{height:76px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 32px}.top-left{display:flex;align-items:center;gap:12px}.avatar{width:39px;height:39px;border-radius:50%;background:var(--green2);color:var(--green);display:grid;place-items:center;font-weight:bold}.topbar small{color:var(--muted)}.content{padding:30px;max-width:1400px;margin:auto}.page-head{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:25px}.page-head h1{font-size:24px;margin:0 0 7px}.page-head p{margin:0;color:var(--muted);font-size:13px}.btn{border:0;border-radius:10px;padding:12px 17px;background:var(--green);color:#fff;cursor:pointer;font-weight:bold}.btn:hover{filter:brightness(.95)}.btn.secondary{background:#edf5ef;color:var(--green)}.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:22px}.stat{background:var(--panel);border:1px solid var(--line);border-radius:15px;padding:19px;display:flex;justify-content:space-between;align-items:center}.stat .label{font-size:12px;color:var(--muted);margin-bottom:10px}.stat .num{font-size:25px;font-weight:bold}.stat .hint{font-size:11px;color:var(--muted);margin-top:6px}.stat-icon{width:44px;height:44px;border-radius:13px;background:var(--green2);display:grid;place-items:center;font-size:21px}.stat:nth-child(2) .stat-icon{background:#fff4e5}.stat:nth-child(3) .stat-icon{background:#edf2ff}.stat:nth-child(4) .stat-icon{background:#fff0ef}
.grid{display:grid;grid-template-columns:minmax(0,1.65fr) minmax(260px,.85fr);gap:18px}.panel{background:#fff;border:1px solid var(--line);border-radius:15px;padding:20px;margin-bottom:18px}.panel-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:17px}.panel-head h2{font-size:16px;margin:0}.panel-head a{font-size:12px;color:var(--green);text-decoration:none;cursor:pointer}.date-chip{font-size:12px;color:var(--muted);background:#f5f8f6;padding:8px 11px;border-radius:8px}
.booking-list{display:grid;gap:10px}.booking{display:grid;grid-template-columns:82px 1fr auto;align-items:center;gap:13px;border:1px solid var(--line);border-radius:11px;padding:12px}.time{font-weight:bold;color:var(--green);font-size:13px}.customer{font-weight:bold;font-size:13px}.sub{font-size:11px;color:var(--muted);margin-top:5px}.status{font-size:11px;padding:6px 9px;border-radius:20px;white-space:nowrap}.confirmed{background:#e8f6ed;color:#16834b}.pending{background:#fff4df;color:#a66a0b}.cancelled{background:#fff0ef;color:#c34c47}
.quick{display:grid;grid-template-columns:1fr 1fr;gap:10px}.quick button{border:1px solid var(--line);background:#fff;border-radius:11px;padding:15px 10px;text-align:right;cursor:pointer}.quick button:hover{border-color:#a7d6b8;background:#f8fcf9}.quick b{display:block;font-size:13px;margin-top:9px}.quick span{font-size:20px;color:var(--green)}
.progress-row{display:flex;justify-content:space-between;font-size:12px;margin:16px 0 9px}.bar{height:8px;border-radius:10px;background:#edf2ee;overflow:hidden}.bar i{display:block;height:100%;background:var(--green);border-radius:10px;width:62%}
.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;min-width:600px}th,td{text-align:right;padding:13px 10px;border-bottom:1px solid var(--line);font-size:12px}th{color:var(--muted);font-weight:normal;background:#fafcfb}td strong{font-size:12px}.empty{text-align:center;color:var(--muted);padding:28px}
.section{display:none}.section.active{display:block}
.modal-bg{position:fixed;inset:0;background:#07180fb0;display:none;align-items:center;justify-content:center;padding:16px;z-index:10}.modal-bg.show{display:flex}.modal{width:100%;max-width:520px;background:#fff;border-radius:17px;padding:23px;max-height:90vh;overflow:auto}.modal h2{margin:0 0 6px;font-size:19px}.modal p{color:var(--muted);font-size:12px;margin:0 0 20px}.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px}.field{display:grid;gap:7px}.field.full{grid-column:1/-1}.field label{font-size:12px;color:#526158}.field input,.field select{width:100%;border:1px solid #dfe8e1;border-radius:9px;padding:12px;background:#fff;outline:none}.field input:focus,.field select:focus{border-color:var(--green)}.modal-actions{display:flex;gap:9px;margin-top:20px}.modal-actions button{flex:1}.toast{position:fixed;bottom:20px;left:20px;background:#163b27;color:#fff;padding:12px 18px;border-radius:10px;display:none;z-index:20;font-size:13px}
@media(max-width:900px){.sidebar{width:205px}.content{padding:22px}.stats{grid-template-columns:repeat(2,1fr)}.grid{grid-template-columns:1fr}}
@media(max-width:620px){.app{display:block}.sidebar{width:100%;padding:12px 14px;gap:10px}.brand{padding:0}.brand-icon{width:36px;height:36px}.nav-title,.side-foot{display:none}.nav{display:flex;overflow:auto;gap:5px}.nav button{white-space:nowrap;padding:9px 11px;font-size:12px}.nav .ico{font-size:15px}.topbar{height:58px;padding:0 16px}.content{padding:18px 13px}.page-head{align-items:flex-start}.page-head h1{font-size:20px}.page-head .btn{padding:10px;font-size:12px}.stats{gap:9px}.stat{padding:13px}.stat .num{font-size:21px}.stat-icon{width:36px;height:36px}.panel{padding:15px}.booking{grid-template-columns:65px 1fr auto;gap:8px;padding:10px}.status{font-size:10px;padding:5px 7px}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}}
</style>
</head>
<body>
<div class="app">
<aside class="sidebar">
  <div class="brand"><div class="brand-icon">⚽</div><div><strong>مَلعبي</strong><small>نظام إدارة الحجوزات</small></div></div>
  <div><div class="nav-title">القائمة الرئيسية</div><nav class="nav">
    <button class="active" data-page="home"><span class="ico">▦</span>الرئيسية</button>
    <button data-page="bookings"><span class="ico">📅</span>الحجوزات</button>
    <button data-page="accounts"><span class="ico">💰</span>الحسابات</button>
    <button data-page="settings"><span class="ico">⚙</span>الإعدادات</button>
  </nav></div>
  <div class="side-foot">إدارة ملعبك أصبحت أسهل<br>نسخة محلية — البيانات محفوظة في قاعدة بيانات الهاتف.</div>
</aside>
<main class="main">
<header class="topbar"><div><strong id="topTitle">الرئيسية</strong><br><small>أهلاً بك في لوحة إدارة الملعب</small></div><div class="top-left"><div style="text-align:left"><strong>مدير الملعب</strong><br><small>حساب المالك</small></div><div class="avatar">م</div></div></header>
<div class="content">
<section id="home" class="section active">
  <div class="page-head"><div><h1>صباح الخير 👋</h1><p>هذا ملخص نشاط ملعبك اليوم.</p></div><button class="btn" onclick="openModal()">＋ حجز جديد</button></div>
  <div class="stats">
    <div class="stat"><div><div class="label">حجوزات اليوم</div><div class="num" id="todayCount">3</div><div class="hint">حجوزات مسجلة</div></div><div class="stat-icon">📅</div></div>
    <div class="stat"><div><div class="label">إيراد اليوم</div><div class="num" id="todayRevenue">75,000</div><div class="hint">دينار عراقي</div></div><div class="stat-icon">💵</div></div>
    <div class="stat"><div><div class="label">المواعيد المتاحة</div><div class="num">7</div><div class="hint">خلال أوقات الدوام</div></div><div class="stat-icon">🕒</div></div>
    <div class="stat"><div><div class="label">مبالغ متبقية</div><div class="num" id="remaining">15,000</div><div class="hint">دينار عراقي</div></div><div class="stat-icon">🧾</div></div>
  </div>
  <div class="grid">
    <div class="panel"><div class="panel-head"><h2>حجوزات اليوم</h2><span class="date-chip" id="todayDate"></span></div><div class="booking-list" id="todayList"></div></div>
    <div>
      <div class="panel"><div class="panel-head"><h2>إجراءات سريعة</h2></div><div class="quick">
        <button onclick="openModal()"><span>＋</span><b>إضافة حجز</b></button>
        <button onclick="showPage('bookings')"><span>▤</span><b>كل الحجوزات</b></button>
        <button onclick="showPage('accounts')"><span>د.ع</span><b>الحسابات</b></button>
        <button onclick="showPage('settings')"><span>⚙</span><b>إعدادات الملعب</b></button>
      </div></div>
      <div class="panel"><div class="panel-head"><h2>إشغال الملعب اليوم</h2></div><div class="progress-row"><span>المواعيد المحجوزة</span><strong id="occupancy">3 من 10</strong></div><div class="bar"><i id="occupancyBar"></i></div><div class="sub" style="margin-top:12px">تقدر تتابع الأوقات المشغولة من صفحة الحجوزات.</div></div>
    </div>
  </div>
</section>
<section id="bookings" class="section">
  <div class="page-head"><div><h1>إدارة الحجوزات</h1><p>تابع حجوزات الملعب وأضف حجوزات جديدة.</p></div><button class="btn" onclick="openModal()">＋ حجز جديد</button></div>
  <div class="panel"><div class="panel-head"><h2>سجل الحجوزات</h2><input id="search" placeholder="ابحث باسم الزبون..." style="max-width:210px;border:1px solid var(--line);padding:9px;border-radius:8px" oninput="renderBookings()"></div><div class="table-wrap"><table><thead><tr><th>الزبون</th><th>التاريخ</th><th>الوقت</th><th>السعر</th><th>المدفوع</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody id="allBookings"></tbody></table></div></div>
</section>
<section id="accounts" class="section">
  <div class="page-head"><div><h1>الحسابات</h1><p>ملخص المبالغ المستلمة والمتبقية.</p></div></div>
  <div class="stats">
    <div class="stat"><div><div class="label">إجمالي المستلم</div><div class="num" id="paidTotal">75,000</div><div class="hint">دينار عراقي</div></div><div class="stat-icon">💵</div></div>
    <div class="stat"><div><div class="label">إجمالي المتبقي</div><div class="num" id="dueTotal">15,000</div><div class="hint">دينار عراقي</div></div><div class="stat-icon">🧾</div></div>
  </div>
  <div class="panel"><div class="panel-head"><h2>تفاصيل الدفعات</h2></div><div class="table-wrap"><table><thead><tr><th>الزبون</th><th>التاريخ</th><th>قيمة الحجز</th><th>المدفوع</th><th>المتبقي</th></tr></thead><tbody id="accountRows"></tbody></table></div></div>
</section>
<section id="settings" class="section">
  <div class="page-head"><div><h1>إعدادات الملعب</h1><p>معلومات الملعب وأوقات العمل الافتراضية.</p></div></div>
  <div class="panel" style="max-width:650px"><div class="field"><label>اسم الملعب</label><input id="fieldName" value="ملعب الأبطال"></div><div class="form-grid" style="margin-top:14px"><div class="field"><label>وقت بداية الدوام</label><input type="time" value="15:00"></div><div class="field"><label>وقت نهاية الدوام</label><input type="time" value="02:00"></div><div class="field"><label>سعر الساعة الافتراضي (د.ع)</label><input type="number" value="25000"></div><div class="field"><label>مدة الحجز الافتراضية</label><select><option>ساعة واحدة</option><option>ساعة ونصف</option><option>ساعتان</option></select></div></div><button class="btn" style="margin-top:18px" onclick="toast('تم حفظ الإعدادات التجريبية')">حفظ الإعدادات</button></div>
</section>
</div></main></div>
<div class="modal-bg" id="modalBg"><div class="modal">
  <h2>إضافة حجز جديد</h2><p>أدخل معلومات الزبون وموعد الحجز.</p>
  <form id="bookingForm"><div class="form-grid">
    <div class="field"><label>اسم الزبون *</label><input id="customer" required placeholder="مثلاً: أحمد"></div>
    <div class="field"><label>رقم الهاتف</label><input id="phone" inputmode="tel" placeholder="07xxxxxxxxx"></div>
    <div class="field"><label>تاريخ الحجز *</label><input id="date" type="date" required></div>
    <div class="field"><label>وقت البداية *</label><input id="start" type="time" required value="17:00"></div>
    <div class="field"><label>وقت النهاية *</label><input id="end" type="time" required value="18:00"></div>
    <div class="field"><label>سعر الحجز (د.ع) *</label><input id="price" type="number" min="0" required value="25000"></div>
    <div class="field"><label>المبلغ المدفوع</label><input id="paid" type="number" min="0" value="25000"></div>
    <div class="field"><label>حالة الحجز</label><select id="status"><option value="confirmed">مؤكد</option><option value="pending">بانتظار التأكيد</option></select></div>
    <div class="field full"><label>ملاحظات</label><input id="notes" placeholder="اختياري"></div>
  </div><div class="modal-actions"><button class="btn" type="submit">حفظ الحجز</button><button class="btn secondary" type="button" onclick="closeModal()">إلغاء</button></div></form>
</div></div><div class="toast" id="toast"></div>
<script>
const today=new Date();
const iso=d=>{let x=new Date(d.getTime()-d.getTimezoneOffset()*60000);return x.toISOString().slice(0,10)};
document.getElementById('todayDate').textContent=today.toLocaleDateString('ar-IQ',{weekday:'long',day:'numeric',month:'long'});
document.getElementById('date').value=iso(today);
let bookings=[];
const money=n=>Number(n||0).toLocaleString('en-US');
const statusText=s=>s==='confirmed'?'مؤكد':s==='pending'?'بانتظار التأكيد':'ملغي';
function esc(s){return String(s||'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}
async function api(action,data={}){
 const res=await fetch('api.php?action='+encodeURIComponent(action),{
  method:action==='list'?'GET':'POST',
  headers:{'Content-Type':'application/json'},
  body:action==='list'?undefined:JSON.stringify(data)
 });
 const result=await res.json();
 if(!res.ok||!result.ok) throw new Error(result.error||'حدث خطأ غير متوقع');
 return result;
}
async function loadBookings(){try{const r=await api('list');bookings=r.bookings;render()}catch(e){toast(e.message)}}
function render(){
 const todays=bookings.filter(b=>b.date===iso(today)&&b.status!=='cancelled').sort((a,b)=>a.start.localeCompare(b.start));
 document.getElementById('todayCount').textContent=todays.length;
 document.getElementById('todayRevenue').textContent=money(todays.reduce((s,b)=>s+Number(b.paid),0));
 document.getElementById('remaining').textContent=money(todays.reduce((s,b)=>s+Math.max(0,Number(b.price)-Number(b.paid)),0));
 document.getElementById('occupancy').textContent=todays.length+' من 10';
 document.getElementById('occupancyBar').style.width=Math.min(100,todays.length*10)+'%';
 document.getElementById('todayList').innerHTML=todays.length?todays.map(b=>`<div class="booking"><div class="time">${esc(b.start)} - ${esc(b.end)}</div><div><div class="customer">${esc(b.name)}</div><div class="sub">${esc(b.phone||'لا يوجد رقم هاتف')} · ${money(b.price)} د.ع</div></div><span class="status ${esc(b.status)}">${statusText(b.status)}</span></div>`).join(''):'<div class="empty">ماكو حجوزات مسجلة لهذا اليوم.</div>';
 renderBookings();renderAccounts();
}
function renderBookings(){
 const q=(document.getElementById('search')?.value||'').toLowerCase();
 const list=bookings.filter(b=>b.name.toLowerCase().includes(q)).sort((a,b)=>(b.date+b.start).localeCompare(a.date+a.start));
 document.getElementById('allBookings').innerHTML=list.length?list.map(b=>`<tr><td><strong>${esc(b.name)}</strong><div class="sub">${esc(b.phone)}</div></td><td>${esc(b.date)}</td><td>${esc(b.start)} - ${esc(b.end)}</td><td>${money(b.price)} د.ع</td><td>${money(b.paid)} د.ع</td><td><span class="status ${esc(b.status)}">${statusText(b.status)}</span></td><td><button class="btn secondary" style="padding:7px 10px" onclick="deleteBooking(${Number(b.id)})">حذف</button></td></tr>`).join(''):'<tr><td colspan="7" class="empty">لا توجد حجوزات.</td></tr>';
}
function renderAccounts(){
 const active=bookings.filter(b=>b.status!=='cancelled');
 document.getElementById('paidTotal').textContent=money(active.reduce((s,b)=>s+Number(b.paid),0));
 document.getElementById('dueTotal').textContent=money(active.reduce((s,b)=>s+Math.max(0,Number(b.price)-Number(b.paid)),0));
 document.getElementById('accountRows').innerHTML=active.length?active.map(b=>`<tr><td>${esc(b.name)}</td><td>${esc(b.date)}</td><td>${money(b.price)}</td><td>${money(b.paid)}</td><td>${money(Math.max(0,b.price-b.paid))}</td></tr>`).join(''):'<tr><td colspan="5" class="empty">لا توجد بيانات مالية.</td></tr>';
}
function showPage(page){document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));document.getElementById(page).classList.add('active');document.querySelectorAll('.nav button').forEach(b=>b.classList.toggle('active',b.dataset.page===page));document.getElementById('topTitle').textContent=({home:'الرئيسية',bookings:'الحجوزات',accounts:'الحسابات',settings:'الإعدادات'})[page]}
document.querySelectorAll('.nav button').forEach(b=>b.addEventListener('click',()=>showPage(b.dataset.page)));
function openModal(){document.getElementById('modalBg').classList.add('show')}
function closeModal(){document.getElementById('modalBg').classList.remove('show')}
function toast(msg){let t=document.getElementById('toast');t.textContent=msg;t.style.display='block';setTimeout(()=>t.style.display='none',2400)}
async function deleteBooking(id){if(!confirm('متأكد تريد حذف هذا الحجز؟'))return;try{await api('delete',{id});await loadBookings();toast('تم حذف الحجز')}catch(e){toast(e.message)}}
document.getElementById('bookingForm').addEventListener('submit',async e=>{
 e.preventDefault();
 const b={name:document.getElementById('customer').value.trim(),phone:document.getElementById('phone').value.trim(),date:document.getElementById('date').value,start:document.getElementById('start').value,end:document.getElementById('end').value,price:Number(document.getElementById('price').value),paid:Number(document.getElementById('paid').value),status:document.getElementById('status').value,notes:document.getElementById('notes').value};
 if(!b.name||!b.date||!b.start||!b.end||b.end<=b.start){toast('تأكد من الاسم والتاريخ والأوقات');return}
 if(b.price<0||b.paid<0||b.paid>b.price){toast('تأكد من السعر والمبلغ المدفوع');return}
 try{await api('add',b);await loadBookings();closeModal();e.target.reset();document.getElementById('date').value=iso(today);document.getElementById('start').value='17:00';document.getElementById('end').value='18:00';document.getElementById('price').value=25000;document.getElementById('paid').value=25000;toast('تمت إضافة الحجز بنجاح')}catch(err){toast(err.message)}
});
loadBookings();
</script>
</body></html>