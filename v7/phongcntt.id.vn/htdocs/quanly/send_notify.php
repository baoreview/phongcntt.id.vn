<?php
// ===== CẤU HÌNH =====
$PROJECT_ID    = "cntt-a8030";
$SA_FILE       = __DIR__ . "/service_account.json";

function getAccessToken($sa_file){
  $sa = json_decode(file_get_contents($sa_file), true);
  $header  = base64_encode(json_encode(["alg"=>"RS256","typ"=>"JWT"]));
  $now     = time();
  $claim   = base64_encode(json_encode([
    "iss"   => $sa['client_email'],
    "scope" => "https://www.googleapis.com/auth/firebase.messaging",
    "aud"   => "https://oauth2.googleapis.com/token",
    "iat"   => $now,
    "exp"   => $now + 3600
  ]));
  $header  = str_replace(['+','/','='], ['-','_',''], $header);
  $claim   = str_replace(['+','/','='], ['-','_',''], $claim);
  $sign_input = "$header.$claim";
  openssl_sign($sign_input, $sig, $sa['private_key'], OPENSSL_ALGO_SHA256);
  $sig = str_replace(['+','/','='], ['-','_',''], base64_encode($sig));
  $jwt = "$sign_input.$sig";
  $ch = curl_init("https://oauth2.googleapis.com/token");
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
    "assertion"  => $jwt
  ]));
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $res = json_decode(curl_exec($ch), true);
  curl_close($ch);
  return $res['access_token'] ?? null;
}

function sendNotification($token, $title, $body, $linkUrl, $project_id, $access_token){
  $url = "https://fcm.googleapis.com/v1/projects/$project_id/messages:send";
  $data = [
    "message" => [
      "token" => $token,
      "notification" => [
          "title" => $title,
          "body" => $body
      ],
      "data" => [
        "click_url" => !empty($linkUrl) ? $linkUrl : "https://phongcntt.id.vn/"
      ],
      "webpush" => [
        "notification" => [
          "icon" => "https://phongcntt.id.vn/favicon.png"
        ]
      ]
    ]
  ];
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $access_token",
    "Content-Type: application/json"
  ]);
  curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $res = curl_exec($ch);
  curl_close($ch);
  return $res;
}

$msg = "";
if($_POST['send'] ?? false){
  $title    = trim($_POST['title'] ?? 'Thông báo CNTT');
  $body     = trim($_POST['body']  ?? '');
  $linkUrl  = trim($_POST['link_url'] ?? 'https://phongcntt.id.vn/');
  $tokens = file_exists('tokens.txt') ? file('tokens.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

  if(empty($tokens)){
    $msg = "<p style='color:orange'>⚠️ Chưa có thiết bị nào đăng ký nhận thông báo!</p>";
  } else {
    $access_token = getAccessToken($SA_FILE);
    $count = 0;
    $firebase_response = "";
    foreach($tokens as $token){
      $firebase_response = sendNotification($token, $title, $body, $linkUrl, $PROJECT_ID, $access_token);
      $count++;
    }
    $msg = "<p style='color:green;font-weight:bold;font-size:18px'>✅ Đã gửi lệnh đi!</p>
            <div style='background:#fce4e4; border:1px solid #fcc2c3; padding:12px; border-radius:6px; font-size:13px; word-wrap:break-word; margin-bottom: 15px;'>
              <b>Log phản hồi từ Google:</b><br><br>" . htmlspecialchars($firebase_response) . "
            </div>";
  }
}
$so_thiet_bi = file_exists('tokens.txt') ? count(file('tokens.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)) : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gửi Thông Báo Website_CNTT</title>
<style>
*{box-sizing:border-box}
body{font-family:Arial;background:#f0f4f8;margin:0;padding:20px;}
.box{max-width:520px;margin:30px auto;background:#fff;padding:25px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1);}
h2{color:#0b57d0;text-align:center;margin-bottom:5px;}
.so-tb{text-align:center;color:#666;font-size:13px;margin-bottom:20px;}
input,textarea{width:100%;padding:12px;margin:6px 0 14px;border:1px solid #ddd;border-radius:8px;font-size:15px;}
textarea{height:120px;resize:vertical;}
button{width:100%;background:#0b57d0;color:#fff;padding:14px;border:none;border-radius:8px;font-size:16px;font-weight:bold;cursor:pointer;transition:0.2s; margin-top: 10px;}
button:hover{background:#0945a0;transform:scale(1.02);}
label {font-size: 14px; font-weight: bold; color: #333;}
</style>
</head>
<body>
<div class="box">
  <h2>📢 Gửi Thông Báo CNTT</h2>
  <p class="so-tb">🔔 Đang có <b><?= $so_thiet_bi ?></b> thiết bị đăng ký nhận thông báo</p>
  <?= $msg ?>
  <form method="POST">
    <label>Tiêu đề thông báo:</label>
    <input name="title" placeholder="Tiêu đề" required value="CNTT Thông Báo">
    
    <label>Nội dung thông báo:</label>
    <textarea name="body" placeholder="Nội dung thông báo..." required></textarea>
    
    <label>Đường link sẽ mở khi bấm vào thông báo:</label>
    <input name="link_url" placeholder="Trang web sẽ mở ra..." value="https://phongcntt.id.vn/">
    
    <button name="send" value="1">🔔 Gửi đến tất cả thiết bị</button>
  </form>
</div>
</body>
</html>