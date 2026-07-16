<?php
session_start();

$pageTitle = "Trợ lý AI";

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>AI Hỗ trợ người dân</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="/smart-gov-portal/public/css/chatbot.css" rel="stylesheet">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UBND Xã Mỹ Hương</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,500;1,500&display=swap" rel="stylesheet">

</head>
m
<body>

<div class="river-glow"></div>

<div class="top-emblem-row">
  <div class="emblem">
    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M12 2L3 7v2h18V7l-9-5z" fill="#1a1408" opacity="0.85"/>
      <path d="M4 10v9h2v-9H4zm14 0v9h2v-9h-2zM9 10v9h2v-9H9zm4 0v9h2v-9h-2z" fill="#1a1408" opacity="0.85"/>
      <path d="M3 21h18v1.5H3V21z" fill="#1a1408" opacity="0.85"/>
    </svg>
  </div>
  <div class="eyebrow">Tư vấn dịch vụ công trực tuyến</div>
  <div class="hero-title">UBND Xã Mỹ Hương</div>
  <p class="hero-sub">Đồng hành cùng người dân trong từng thủ tục hành chính</p>

  <svg class="wave-divider" viewBox="0 0 1200 60" preserveAspectRatio="none">
    <path d="M0,30 C150,60 350,0 600,30 C850,60 1050,0 1200,30 L1200,60 L0,60 Z" fill="rgba(127,214,239,0.06)"/>
    <path d="M0,38 C150,10 350,55 600,25 C850,-5 1050,45 1200,15" stroke="rgba(216,184,120,0.35)" stroke-width="1.5" fill="none"/>
  </svg>
</div>

<main class="container py-4" style="min-height:60vh;">
<div class="row justify-content-center">
<div class="col-lg-8">

<div class="card shadow border-0 rounded-4">

  <div class="card-header text-white">
    <h3 class="mb-0">
      <span class="header-icon">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2a1 1 0 011 1v1.06A8.002 8.002 0 0119.94 11H21a1 1 0 110 2h-1.06A8.002 8.002 0 0113 19.94V21a1 1 0 11-2 0v-1.06A8.002 8.002 0 014.06 13H3a1 1 0 110-2h1.06A8.002 8.002 0 0111 4.06V3a1 1 0 011-1z" stroke="#fff" stroke-width="1.4"/>
          <circle cx="12" cy="12" r="3" stroke="#fff" stroke-width="1.4"/>
        </svg>
      </span>
      <span>
        Trợ lý AI UBND Xã Mỹ Hương
        <div class="header-status"><span class="status-dot"></span>    phản hồi trong giây lát</div>
      </span>
    </h3>
  </div>

  <div class="card-body">

    <div id="messages" class="messages">
      <div class="msg-row bot">
        <div class="avatar bot">AI</div>
        <div>
          <div class="bubble bot">
            Xin chào! Tôi là trợ lý ảo của UBND Xã Mỹ Hương. Tôi có thể hỗ trợ tra cứu thủ tục hành chính, giờ làm việc và thông tin liên hệ các bộ phận. Anh/chị cần hỗ trợ vấn đề gì ạ?
          </div>
        </div>
      </div>
    </div>

    <div class="suggestions" id="suggestions">
      <div class="chip" onclick="quickSend('Thủ tục làm giấy khai sinh cần những gì?')">📄 Giấy khai sinh</div>
      <div class="chip" onclick="quickSend('Giờ làm việc của UBND xã?')">🕐 Giờ làm việc</div>
      <div class="chip" onclick="quickSend('Cách liên hệ cán bộ tiếp dân?')">📞 Liên hệ cán bộ</div>
      <div class="chip" onclick="quickSend('Thủ tục chứng thực bản sao?')">🖋️ Chứng thực bản sao</div>
    </div>

    <div class="input-zone">
      <div class="input-group">
        <input
          type="text"
          id="message"
          class="form-control"
          placeholder="Nhập câu hỏi của anh/chị..."
          onkeydown="if(event.key==='Enter') sendMessage()">

        <button class="btn btn-primary" onclick="sendMessage()">
          Gửi
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4 12h15M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>
    </div>

  </div>
</div>

<p class="footnote">Thông tin do trợ lý AI cung cấp mang tính tham khảo · Vui lòng liên hệ Bộ phận Một cửa để được xác nhận chính thức</p>

</div>
</div>
</main>

<script>
const messagesEl = document.getElementById('messages');
const inputEl = document.getElementById('message');

const REPLIES = {
  default: "Cảm ơn câu hỏi của anh/chị. Bộ phận Một cửa UBND Xã Mỹ Hương sẽ hỗ trợ trực tiếp thủ tục này. Anh/chị có thể đến trụ sở trong giờ hành chính hoặc để lại thông tin để cán bộ liên hệ hỗ trợ.",
  "giấy khai sinh": "Hồ sơ đăng ký khai sinh gồm: (1) Tờ khai đăng ký khai sinh theo mẫu, (2) Giấy chứng sinh do cơ sở y tế cấp, (3) CCCD/hộ chiếu của cha mẹ, (4) Giấy chứng nhận kết hôn (nếu có). Thời gian giải quyết: trong ngày làm việc.",
  "giờ làm việc": "UBND Xã Mỹ Hương làm việc từ Thứ Hai đến Thứ Sáu: buổi sáng 7h30–11h30, buổi chiều 13h30–17h00. Bộ phận Một cửa tiếp nhận hồ sơ liên tục trong giờ hành chính.",
  "liên hệ cán bộ": "Anh/chị có thể liên hệ Bộ phận Một cửa qua số điện thoại niêm yết tại trụ sở UBND xã, hoặc đến trực tiếp quầy tiếp dân tầng 1 để được cán bộ chuyên trách hướng dẫn cụ thể.",
  "chứng thực bản sao": "Hồ sơ chứng thực bản sao từ bản chính cần: bản chính giấy tờ cần chứng thực và bản photo tương ứng. Lệ phí và thời gian trả kết quả được niêm yết công khai tại Bộ phận Một cửa."
};

function timeNow(){
  const d = new Date();
  return d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
}

function appendMessage(text, sender){
  const row = document.createElement('div');
  row.className = 'msg-row ' + sender;

  const avatar = document.createElement('div');
  avatar.className = 'avatar ' + sender;
  avatar.textContent = sender === 'bot' ? 'AI' : 'Bạn';
  avatar.style.fontSize = sender === 'user' ? '0.68rem' : '0.8rem';

  const col = document.createElement('div');
  const bubble = document.createElement('div');
  bubble.className = 'bubble ' + sender;
  bubble.textContent = text;

  const meta = document.createElement('div');
  meta.className = 'msg-meta';
  meta.textContent = (sender === 'bot' ? 'Trợ lý AI · ' : 'Bạn · ') + timeNow();

  col.appendChild(bubble);
  col.appendChild(meta);
  row.appendChild(avatar);
  row.appendChild(col);
  messagesEl.appendChild(row);
  messagesEl.scrollTop = messagesEl.scrollHeight;
}

function showTyping(){
  const row = document.createElement('div');
  row.className = 'msg-row bot';
  row.id = 'typing-indicator';

  const avatar = document.createElement('div');
  avatar.className = 'avatar bot';
  avatar.textContent = 'AI';

  const bubble = document.createElement('div');
  bubble.className = 'bubble bot typing-row';
  bubble.innerHTML = '<span></span><span></span><span></span>';

  row.appendChild(avatar);
  row.appendChild(bubble);
  messagesEl.appendChild(row);
  messagesEl.scrollTop = messagesEl.scrollHeight;
}

function removeTyping(){
  const el = document.getElementById('typing-indicator');
  if(el) el.remove();
}

function getReply(text){
  const lower = text.toLowerCase();
  for(const key in REPLIES){
    if(key !== 'default' && lower.includes(key)) return REPLIES[key];
  }
  return REPLIES.default;
}

function sendMessage(){
  const text = inputEl.value.trim();
  if(!text) return;
  appendMessage(text, 'user');
  inputEl.value = '';

  showTyping();
  setTimeout(() => {
    removeTyping();
    appendMessage(getReply(text), 'bot');
  }, 900 + Math.random() * 500);
}

function quickSend(text){
  inputEl.value = text;
  sendMessage();
}
</script>
<script src="../public/js/chatbot.js"></script>

<?php require_once "../includes/footer.php"; ?>
</body>
</html>


