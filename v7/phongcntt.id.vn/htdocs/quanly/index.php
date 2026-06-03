<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Lịch Trực PRO</title>

<style>
/* ===== RESET & LAYOUT ===== */
* { box-sizing: border-box }
body { font-family: Arial; background: #f0f2f5; margin: 0 }
.container { max-width: 1100px; margin: auto; padding: 15px }
h2 { text-align: center; color: #0b57d0 }

/* ===== CARD KHUNG ===== */
.card {
  background: #fff;
  padding: 15px;
  border-radius: 10px;
  margin-bottom: 15px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* ===== GRID 2 CỘT CHO EHC / HARDWARE ===== */
.grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap: 10px; }

/* ===== INPUT / TEXTAREA ===== */
input, textarea {
  width: 100%; padding: 10px; margin: 5px 0;
  border: 1px solid #ccc; border-radius: 6px;
}

/* ===== BUTTONS ===== */
.btn        { padding: 12px; border: none; border-radius: 8px; cursor: pointer; margin-top: 10px; }
.btn-add    { background: #28a745; color: #fff; width: 100% }
.btn-save   { background: #0b57d0; color: #fff; width: 100% }
.btn-del    { background: red;     color: #fff; width: 100% }

/* ===== ẨN / HIỆN (login / admin) ===== */
.hidden { display: none }

/* ===== DEBUG BOX (thông tin tự động) ===== */
.debug {
  background: #000; color: #0f0;
  padding: 10px; font-size: 12px;
  border-radius: 6px; margin-top: 10px;
}

/* ===== TOGGLE THÔNG BÁO PERSIST ===== */
.toggle-row {
  display: flex; align-items: center; gap: 10px; margin: 8px 0;
}
.toggle-row label { font-weight: bold; color: #333; cursor: pointer; }
/* Switch CSS */
.switch { position: relative; display: inline-block; width: 46px; height: 26px; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider-sw {
  position: absolute; cursor: pointer; inset: 0;
  background: #ccc; border-radius: 26px; transition: 0.3s;
}
.slider-sw:before {
  content: ""; position: absolute;
  height: 20px; width: 20px; left: 3px; bottom: 3px;
  background: white; border-radius: 50%; transition: 0.3s;
}
input:checked + .slider-sw             { background: #0b57d0; }
input:checked + .slider-sw:before      { transform: translateX(20px); }
</style>
</head>
<body>

<div class="container">

<!-- ===== FORM ĐĂNG NHẬP ===== -->
<div id="loginBox">
  <h2>🔐 Đăng nhập</h2>
  <input id="user" placeholder="Tài khoản">
  <input id="pass" type="password" placeholder="Mật khẩu">
  <button class="btn btn-save" onclick="login()">Đăng nhập</button>
</div>

<!-- ===== PANEL QUẢN LÝ (hiện sau khi đăng nhập) ===== -->
<div id="adminBox" class="hidden">

  <h2>⚙️ Quản lý vòng trực 24H</h2>

  <!-- ── NGƯỜI TRỰC HIỆN TẠI ── -->
  <div class="card">
    <h3>👤 Người trực hiện tại</h3>

    <!-- Nút đăng bài -->
    <a href="/quanly/dangbai.php" style="text-decoration:none">
      <button class="btn btn-save" style="background:#6f42c1;">Đăng Bài</button>
    </a>

    <!-- Toggle tự động / nhập tay -->
    <button id="toggleAuto" class="btn btn-save">🟢 Tự Động: BẬT</button>

    <!-- Ô nhập tên & SĐT (readonly khi chế độ Tự Động) -->
    <input id="mainName"  placeholder="Tên">
    <input id="mainPhone" placeholder="SĐT">
  </div>

  <!-- ── DANH SÁCH VÒNG TRỰC ── -->
  <div class="card">
    <h3>📌 Danh sách trực (Tên|SĐT|STT)</h3>
    <textarea id="loop" rows="12"></textarea>
  </div>

  <!-- ── NHẠC NỀN ── -->
  <div class="card">
    <h3>📁 Nhạc Nền (TẢI LÊN NHỚ ĐỔI TÊN THÀNH: nhacnen.mp3)</h3>
    <input type="file" id="musicFile" accept="audio/*">
    <button class="btn btn-save" onclick="uploadMusic()">📤 Upload</button>
    <h4>📂 Nhạc Đang Có</h4>
    <b>ĐỔI NHẠC NHỚ ĐỔI TÊN NHẠC HIỆN CÓ THÀNH TÊN BẤT KỲ</b>
    <div id="musicList"></div>
  </div>

  <!-- ── CHÂN TRANG ── -->
  <div class="card">
    <h3>📝 Chân Trang</h3>
    <p style="color:#888;font-size:13px;margin:0 0 6px">
      Dùng dấu <b>;</b> để xuống dòng. Ví dụ: <i>Dòng 1;Dòng 2;Dòng 3</i>
    </p>
    <input id="footerInput" placeholder="Nhập nội dung chân trang (dùng ; để xuống dòng)">
  </div>

  <!-- ── THÔNG BÁO KHI VÀO WEB ── -->
  <div class="card" style="border-left:4px solid #0b57d0;">
    <h3>🔔 Thông Báo Khi Vào Web</h3>
    <p style="color:#666;font-size:13px;margin:0 0 8px">
      Nội dung hiện dưới dạng bong bóng khi người dùng mở trang chủ.<br>
      Để trống nếu không muốn hiện thông báo.
    </p>

    <!-- Nội dung thông báo -->
    <textarea id="notifInput" rows="3" placeholder="Nhập nội dung thông báo..."></textarea>

    <!-- Số giây tự đóng -->
    <label style="font-weight:bold;color:#333;">⏱ Số giây hiển thị:</label>
    <input id="notifSeconds" type="number" min="1" max="300" value="5"
      style="width:100px;display:inline-block;"
      placeholder="Giây (mặc định 5)">
    <span style="color:#888;font-size:13px;margin-left:6px">giây (1–300)</span>

    <!-- Toggle hiển thị mãi (chỉ tắt khi bấm X) -->
    <div class="toggle-row" style="margin-top:12px;">
      <label class="switch">
        <input type="checkbox" id="notifPersist" onchange="onPersistChange()">
        <span class="slider-sw"></span>
      </label>
      <label for="notifPersist" id="persistLabel">
        📌 Hiển thị mãi (người dùng phải bấm ✕ để tắt)
      </label>
    </div>
    <!-- Ghi chú khi bật persist -->
    <p id="persistNote" style="display:none;color:#e65100;font-size:13px;margin:4px 0 0;">
      ⚠️ Chế độ này bật: bong bóng sẽ KHÔNG tự tắt, chỉ tắt khi người dùng bấm ✕.<br>
      Số giây phía trên sẽ bị bỏ qua.
    </p>
  </div>

  <!-- ── EHC ── -->
  <div class="card">
    <h3>💻 EHC</h3>
    <div id="ehcList" class="grid"></div>
    <button class="btn btn-add" onclick="addEHC()">+ Thêm</button>
  </div>

  <!-- ── HARDWARE ── -->
  <div class="card">
    <h3>🖥 Hardware</h3>
    <div id="hwList" class="grid"></div>
    <button class="btn btn-add" onclick="addHW()">+ Thêm</button>
  </div>

  <!-- Nút lưu toàn bộ -->
  <button class="btn btn-save" onclick="save()">💾 Lưu</button>

  <!-- Debug box: thông tin tự động -->
  <div class="debug" id="debugBox"></div>

</div><!-- end #adminBox -->
</div><!-- end .container -->

<!-- POPUP CHẶN DEVTOOLS -->
<div id="overlay" style="position:fixed;top:0;left:0;width:100%;height:100%;backdrop-filter:blur(5px);background:rgba(0,0,0,0.3);display:none;z-index:9998;"></div>
<div id="popup"   style="position:fixed;top:50%;left:50%;transform:translate(-50%,-50%) scale(0.8);background:#1e1e1e;color:#fff;padding:25px 35px;border-radius:12px;font-size:18px;text-align:center;z-index:9999;opacity:0;transition:all 0.3s ease;box-shadow:0 10px 30px rgba(0,0,0,0.5);">
  <div style="font-size:30px;margin-bottom:10px;">🚫</div>
  Bạn Không Có Quyền Hạn Này
</div>

<script>
/* =========================================================
   ĐĂNG NHẬP – kiểm tra tài khoản / mật khẩu
========================================================= */
function login(){
  if(document.getElementById('user').value === "baoit" &&
     document.getElementById('pass').value === "Baocntt@"){
    document.getElementById('loginBox').classList.add("hidden");
    document.getElementById('adminBox').classList.remove("hidden");
    loadData();
    loadMusicList();
    applyMode();
  } else {
    alert("Sai tài khoản!");
  }
}

/* =========================================================
   UPLOAD NHẠC NỀN
========================================================= */
async function uploadMusic(){
  var file = document.getElementById('musicFile').files[0];
  if(!file) return alert("Chưa chọn file!");
  var form = new FormData();
  form.append("music", file);
  await fetch("upload_music.php", { method: "POST", body: form });
  alert("Upload thành công!");
  loadMusicList();
}

// Hiển thị danh sách file nhạc đang có
async function loadMusicList(){
  try{
    var res   = await fetch("list_music.php?t=" + Date.now());
    var files = await res.json();
    document.getElementById('musicList').innerHTML = files.map(function(f){
      return '<div style="padding:6px;margin:5px 0;background:#eee;border-radius:6px">' +
        '🎵 ' + f +
        ' <button onclick="renameMusic(\''+f+'\')">✏️</button>' +
        '</div>';
    }).join('');
  }catch(e){
    document.getElementById('musicList').innerHTML = "Không load được file";
  }
}

// Đổi tên file nhạc
async function renameMusic(oldName){
  var newName = prompt("Tên mới:", oldName);
  if(!newName) return;
  await fetch("rename_music.php", {
    method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify({old: oldName, new: newName})
  });
  loadMusicList();
}

/* =========================================================
   TOGGLE CHẾ ĐỘ TỰ ĐỘNG / NHẬP TAY
========================================================= */
var isAuto = true;

function applyMode(){
  var btn = document.getElementById('toggleAuto');
  btn.innerHTML   = isAuto ? "🟢 Tự Động: BẬT" : "🟡 Nhập Tay: BẬT";
  btn.style.background = isAuto ? "#0b57d0" : "#ff9800";
  document.getElementById('mainName').readOnly  = isAuto;
  document.getElementById('mainPhone').readOnly = isAuto;
}

document.getElementById('toggleAuto').onclick = function(){
  isAuto = !isAuto;
  applyMode();
  // Khi bật tự động: xóa main khỏi data.json để trang chủ tự tính
  if(isAuto) clearMainInJson();
};

async function clearMainInJson(){
  try{
    var res  = await fetch("data.json?t=" + Date.now());
    var data = await res.json();
    data.main = "";
    await fetch("save.php", {
      method:  "POST",
      headers: {"Content-Type": "application/json"},
      body:    JSON.stringify(data)
    });
    document.getElementById('debugBox').innerHTML += "<br>✅ Đã bật tự động - trang chủ tự tính lịch trực";
  }catch(e){}
}

/* =========================================================
   TOGGLE THÔNG BÁO PERSIST (hiển thị mãi)
   Khi bật: ẩn ghi chú, hiện cảnh báo
========================================================= */
function onPersistChange(){
  var checked = document.getElementById('notifPersist').checked;
  document.getElementById('notifSeconds').disabled = checked;
  document.getElementById('persistNote').style.display = checked ? 'block' : 'none';
}

/* =========================================================
   TẠO CARD NHÂN VIÊN (EHC / Hardware)
========================================================= */
function createEHC(d){
  d = d || {};
  var div = document.createElement("div");
  div.className = "card";
  div.innerHTML =
    '<input placeholder="Tên"  value="'+(d.name ||"")+'">' +
    '<input placeholder="SĐT"  value="'+(d.phone||"")+'">' +
    '<button class="btn btn-del" onclick="this.parentElement.remove()">Xóa</button>';
  return div;
}

function createHW(d){
  d = d || {};
  var div = document.createElement("div");
  div.className = "card";
  div.innerHTML =
    '<input placeholder="Tên"  value="'+(d.name             ||"")+'">' +
    '<input placeholder="SĐT"  value="'+(d.phone            ||"")+'">' +
    '<input placeholder="Khoa" value="'+((d.desc||[]).join(", "))+'">' +
    '<button class="btn btn-del" onclick="this.parentElement.remove()">Xóa</button>';
  return div;
}

function addEHC(){ document.getElementById('ehcList').appendChild(createEHC()); }
function addHW(){  document.getElementById('hwList').appendChild(createHW());  }

/* =========================================================
   LOAD DỮ LIỆU TỪ data.json VÀO FORM
========================================================= */
async function loadData(){
  var res  = await fetch("data.json?t=" + Date.now());
  var data = await res.json();

  // Người trực
  var m = (data.main||"").split(" - ");
  document.getElementById('mainName').value  = m[0] || "";
  document.getElementById('mainPhone').value = m[1] || "";

  // Danh sách vòng trực
  document.getElementById('loop').value = (data.loop||[])
    .map(function(e){ return e.name+"|"+e.phone+"|"+e.stt; })
    .join("\n");

  // EHC
  document.getElementById('ehcList').innerHTML = "";
  (data.ehc||[]).forEach(function(e){ document.getElementById('ehcList').appendChild(createEHC(e)); });

  // Hardware
  document.getElementById('hwList').innerHTML = "";
  (data.hardware||[]).forEach(function(e){ document.getElementById('hwList').appendChild(createHW(e)); });

  // Chân trang (hiển thị nguyên dấu ";" để admin chỉnh)
  document.getElementById('footerInput').value = data.footer || "";

  // Thông báo
  document.getElementById('notifInput').value        = data.notification   || "";
  document.getElementById('notifSeconds').value      = data.notifSeconds   || 5;
  document.getElementById('notifPersist').checked    = data.notifPersist   === true;
  // Áp dụng trạng thái persist ngay khi load
  onPersistChange();
}

/* =========================================================
   LƯU DỮ LIỆU VỀ data.json
========================================================= */
async function save(showAlert){
  if(showAlert === undefined) showAlert = true;

  // Đọc danh sách EHC
  var getEHC = function(){
    return Array.from(document.getElementById('ehcList').children).map(function(c){
      var i = c.querySelectorAll("input");
      return { name: i[0].value, phone: i[1].value };
    });
  };

  // Đọc danh sách Hardware
  var getHW = function(){
    return Array.from(document.getElementById('hwList').children).map(function(c){
      var i = c.querySelectorAll("input");
      return {
        name:  i[0].value,
        phone: i[1].value,
        desc:  i[2].value.split(",").map(function(x){ return x.trim(); }).filter(Boolean)
      };
    });
  };

  var list = parseLoop(document.getElementById('loop').value);

  var data = {
    // Nếu tự động: lưu main rỗng, trang chủ tự tính theo HTML
    // Nếu nhập tay: lưu tên - SĐT đã nhập
    main:     isAuto ? "" : (document.getElementById('mainName').value + " - " + document.getElementById('mainPhone').value),
    loop:     list,
    ehc:      getEHC(),
    hardware: getHW(),
    // Chân trang (lưu nguyên, trang chủ sẽ split theo ";")
    footer:   document.getElementById('footerInput').value,
    // Thông báo bong bóng
    notification:   document.getElementById('notifInput').value,
    notifSeconds:   parseInt(document.getElementById('notifSeconds').value) || 5,
    notifPersist:   document.getElementById('notifPersist').checked
  };

  await fetch("save.php", {
    method:  "POST",
    headers: {"Content-Type": "application/json"},
    body:    JSON.stringify(data)
  });

  if(showAlert) alert("Đã lưu!");
}

/* =========================================================
   PARSE DANH SÁCH VÒNG TRỰC từ textarea
   Định dạng mỗi dòng: Tên|SĐT|STT
========================================================= */
function parseLoop(text){
  return text.split("\n")
    .map(function(x){ return x.trim(); })
    .filter(Boolean)
    .map(function(l){
      var p = l.split("|");
      return { name: p[0], phone: p[1], stt: Number(p[2])||0 };
    })
    .sort(function(a,b){ return a.stt - b.stt; });
}

/* =========================================================
   TÍNH NGƯỜI TRỰC HIỆN TẠI (dùng cho debug + auto mode)
========================================================= */
function getCurrentLoop(list){
  if(list.length === 0) return null;
  var now  = new Date();
  var base = new Date();
  base.setHours(8,0,0,0);
  if(now < base) base.setDate(base.getDate() - 1);
  var start = new Date("2026-05-18T08:00:00");
  var days  = Math.floor((base - start) / (1000*60*60*24));
  var index = ((days % list.length) + list.length) % list.length;
  return { user: list[index], index: index, days: days, base: base, now: now };
}

/* =========================================================
   DEBUG BOX + AUTO MODE: cập nhật mỗi 2 giây
========================================================= */
setInterval(function(){
  var list   = parseLoop(document.getElementById('loop').value);
  var result = getCurrentLoop(list);
  if(!result) return;

  // Nếu chế độ tự động: cập nhật ô nhập tên/SĐT
  if(isAuto){
    document.getElementById('mainName').value  = result.user.name;
    document.getElementById('mainPhone').value = result.user.phone;
  }

  // Hiển thị debug
  document.getElementById('debugBox').innerHTML =
    '🕒 ' + result.now.toLocaleString('vi-VN') + '<br>' +
    '📆 Ngày lệch: ' + result.days + '<br>' +
    '🔢 Thứ Tự: '   + (result.index+1) + '<br>' +
    '👤 Người trực: ' + result.user.name;
}, 2000);

/* =========================================================
   AUTO SAVE 8:00 HÀNG NGÀY
   Lưu tự động lúc 8h sáng, mỗi ngày chỉ lưu 1 lần
========================================================= */
setInterval(async function(){
  var now  = new Date();
  var date = now.getFullYear() + "-" +
    String(now.getMonth()+1).padStart(2,'0') + "-" +
    String(now.getDate()).padStart(2,'0');
  var is8AM   = (now.getHours() === 8 && now.getMinutes() === 0);
  var lastSave = localStorage.getItem("lastAutoSaveDate");

  if(is8AM && lastSave !== date){
    var list   = parseLoop(document.getElementById('loop').value);
    var result = getCurrentLoop(list);
    if(result && isAuto){
      document.getElementById('mainName').value  = result.user.name;
      document.getElementById('mainPhone').value = result.user.phone;
    }
    await save(false);
    localStorage.setItem("lastAutoSaveDate", date);
    console.log("✅ Auto saved at 8:00 AM");
  }
}, 30000);

/* =========================================================
   CHẶN DEVTOOLS (F12, Ctrl+U, Ctrl+Shift+I/J/C, chuột phải)
========================================================= */
function showPopup(){
  var p = document.getElementById("popup"), o = document.getElementById("overlay");
  o.style.display = "block"; p.style.opacity = "1";
  p.style.transform = "translate(-50%,-50%) scale(1)";
  setTimeout(function(){
    p.style.opacity = "0";
    p.style.transform = "translate(-50%,-50%) scale(0.8)";
    o.style.display = "none";
  }, 2000);
}
document.addEventListener("contextmenu", function(e){ e.preventDefault(); showPopup(); });
document.addEventListener("keydown", function(e){
  if(e.key === "F12"){ e.preventDefault(); showPopup(); }
  if(e.ctrlKey && e.key.toLowerCase() === "u"){ e.preventDefault(); showPopup(); }
  if(e.ctrlKey && e.shiftKey && ["i","j","c"].includes(e.key.toLowerCase())){ e.preventDefault(); showPopup(); }
});
setInterval(function(){
  if(window.outerWidth-window.innerWidth > 160 || window.outerHeight-window.innerHeight > 160) showPopup();
}, 1500);
</script>

</body>
</html>
