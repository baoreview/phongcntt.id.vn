<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mini CMS có đăng nhập</title>

<!-- Quill -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<style>
body{
  font-family: Arial;
  background:#f4f6f8;
  margin:0;
  padding:15px;
}

/* container chung */
.container{
  max-width:900px;
  margin:auto;
  background:#fff;
  padding:15px;
  border-radius:10px;
  box-sizing:border-box;
}

/* responsive input */
input,select,button{
  width:100%;
  padding:12px;
  margin:8px 0;
  font-size:16px;
  box-sizing:border-box;
}

/* button */
button{
  background:#007bff;
  color:#fff;
  border:none;
  cursor:pointer;
  border-radius:6px;
}
button:hover{background:#0056b3}

/* editor */
#editor{
  height:220px;
  background:#fff;
}

/* bài viết */
.item{
  padding:12px;
  border-bottom:1px solid #ddd;
  word-break:break-word;
}

.item img{max-width:100%}

small{color:#666}

/* nút sửa/xóa */
.action-btn{
  width:auto !important;
  padding:6px 10px !important;
  margin-right:5px;
  font-size:14px;
  border-radius:6px;
}

.edit-btn{background:#28a745}
.delete-btn{background:#dc3545}

/* LOGIN BOX */
#loginBox{
  max-width:400px;
  margin:100px auto;
  text-align:center;
}

/* RESPONSIVE MOBILE */
@media (max-width:600px){
  body{padding:10px}
  .container{padding:12px}
  #editor{height:180px}
}
</style>
</head>

<body>

<!-- ===== LOGIN ===== -->
<div id="loginBox" class="container">
  <h2>Đăng nhập</h2>
  <input id="user" placeholder="Tên đăng nhập">
  <input id="pass" type="password" placeholder="Mật khẩu">
  <button onclick="login()">Đăng nhập</button>
  <p id="loginError" style="color:red"></p>
</div>

<!-- ===== APP ===== -->
<div id="app" class="container" style="display:none;">

<h2>Đăng bài</h2>

<input id="title" placeholder="Tiêu đề bài viết">

<div id="editor"></div>

<select id="page">
  <option value="1">Trang 1</option>
  <option value="2">Trang 2</option>
  <option value="3">Trang 3</option>
  <option value="4">Trang 4</option>
</select>

<button onclick="postArticle()">Đăng bài</button>

<hr>

<h3>Bài đã đăng</h3>
<div id="list"></div>

<br>
<button onclick="logout()" style="background:#444">Đăng xuất</button>

</div>

<script>

// ===== LOGIN =====
const USERNAME = "Quantri";
const PASSWORD = "Pass@1122";

if(localStorage.getItem("logged") === "true"){
  showApp();
}

function login(){
  let u = document.getElementById("user").value;
  let p = document.getElementById("pass").value;

  if(u === USERNAME && p === PASSWORD){
    localStorage.setItem("logged","true");
    showApp();
  } else {
    document.getElementById("loginError").innerText = "Sai tài khoản hoặc mật khẩu!";
  }
}

function logout(){
  localStorage.removeItem("logged");
  location.reload();
}

function showApp(){
  document.getElementById("loginBox").style.display = "none";
  document.getElementById("app").style.display = "block";
}

// ===== QUILL =====
var quill = new Quill('#editor', {
  theme: 'snow',
  placeholder: 'Nhập nội dung...',
  modules: {
    toolbar: [
      ['bold', 'italic', 'underline'],
      [{ 'header': [1,2,false] }],
      [{ 'list': 'ordered'}, { 'list': 'bullet' }],
      ['link', 'image']
    ]
  }
});

// ===== DATA =====
function getPosts(){
  return JSON.parse(localStorage.getItem("posts") || "[]");
}

function savePosts(data){
  localStorage.setItem("posts", JSON.stringify(data));
}

// ===== POST =====
function postArticle(){
  let title = document.getElementById("title").value;
  let content = quill.root.innerHTML;
  let page = document.getElementById("page").value;

  if(!title || content === "<p><br></p>") {
    alert("Nhập đầy đủ!");
    return;
  }

  let posts = getPosts();

  posts.push({
    id: Date.now(),
    title,
    content,
    page
  });

  savePosts(posts);
  render();

  document.getElementById("title").value = "";
  quill.root.innerHTML = "";
}

// ===== DELETE =====
function deletePost(id){
  if(!confirm("Xóa bài này?")) return;

  let posts = getPosts().filter(p => p.id !== id);
  savePosts(posts);
  render();
}

// ===== EDIT =====
function editPost(id){
  let posts = getPosts();
  let post = posts.find(p => p.id === id);

  let newTitle = prompt("Sửa tiêu đề:", post.title);
  if(newTitle === null) return;

  let newContent = prompt("Sửa nội dung HTML:", post.content);
  if(newContent === null) return;

  post.title = newTitle;
  post.content = newContent;

  savePosts(posts);
  render();
}

// ===== RENDER =====
function render(){
  let posts = getPosts();
  let html = "";

  posts.slice().reverse().forEach(p=>{
    html += `
      <div class="item">
        <b>${p.title}</b><br>
        <small>Trang ${p.page}</small>
        <div>${p.content}</div>

        <div style="margin-top:10px">
          <button class="action-btn edit-btn" onclick="editPost(${p.id})">Sửa</button>
          <button class="action-btn delete-btn" onclick="deletePost(${p.id})">Xóa</button>
        </div>
      </div>
    `;
  });

  document.getElementById("list").innerHTML = html;
}

render();

</script>

    
    <style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
}

/* Overlay blur */
#overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    backdrop-filter: blur(5px);
    background: rgba(0,0,0,0.3);
    display: none;
    z-index: 9998;
}

/* Popup */
#popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.8);
    background: #1e1e1e;
    color: #fff;
    padding: 25px 35px;
    border-radius: 12px;
    font-size: 18px;
    text-align: center;
    z-index: 9999;
    opacity: 0;
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}

#popup.show {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1);
}

.icon {
    font-size: 30px;
    margin-bottom: 10px;
}
</style>



<div id="overlay"></div>

<div id="popup">
    <div class="icon">🚫</div>
    Bạn Không Có Quyền Hạn Này
</div>

<script>
function showPopup() {
    const popup = document.getElementById("popup");
    const overlay = document.getElementById("overlay");

    overlay.style.display = "block";
    popup.classList.add("show");

    setTimeout(() => {
        popup.classList.remove("show");
        overlay.style.display = "none";
    }, 2000);
}

// Chặn chuột phải
document.addEventListener("contextmenu", function(e) {
    e.preventDefault();
    showPopup();
});

// Chặn phím
document.addEventListener("keydown", function(e) {

    // F12
    if (e.key === "F12") {
        e.preventDefault();
        showPopup();
    }

    // Ctrl + U
    if (e.ctrlKey && e.key.toLowerCase() === "u") {
        e.preventDefault();
        showPopup();
    }

    // Ctrl + Shift + I/J/C
    if (e.ctrlKey && e.shiftKey &&
        ["i","j","c"].includes(e.key.toLowerCase())) {
        e.preventDefault();
        showPopup();
    }
});

// Phát hiện DevTools (tương đối)
setInterval(function() {
    if (window.outerWidth - window.innerWidth > 160 ||
        window.outerHeight - window.innerHeight > 160) {
        showPopup();
    }
}, 1500);
</script>
    
</body>
</html>