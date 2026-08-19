<?php
// =========================================================================
// 1. KHỞI TẠO SESSION & CÀI ĐẶT TIÊU ĐỀ TRANG
// =========================================================================
// Kiểm tra nếu session chưa được bật thì tiến hành bắt đầu session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đặt tiêu đề cho trang web
$pageTitle = "Trợ lý AI - UBND Xã Mỹ Hương";

// Kiểm tra xem người dùng đã đăng nhập hay chưa dựa trên các biến Session phổ biến
$isLoggedIn = !empty($_SESSION['user']) 
           || !empty($_SESSION['user_id']) 
           || !empty($_SESSION['account']) 
           || !empty($_SESSION['username']) 
           || !empty($_SESSION['id']);

// =========================================================================
// 2. NHÚNG CÁC FILE CẤU HÌNH VÀ GIAO DIỆN CHUNG (HEADER / NAVBAR)
// =========================================================================
// Nhúng file kết nối Cơ sở dữ liệu
if (file_exists(__DIR__ . "/../config/database.php")) {
    require_once __DIR__ . "/../config/database.php";
}

// Nhúng file Header (Chứa các thẻ <head>, CSS chung)
if (file_exists(__DIR__ . "/../includes/header.php")) {
    require_once __DIR__ . "/../includes/header.php";
}

// Nhúng file Navbar (Thanh menu điều hướng trên cùng)
if (file_exists(__DIR__ . "/../includes/navbar.php")) {
    require_once __DIR__ . "/../includes/navbar.php";
}
?>

<!-- File CSS riêng biệt dành cho trang Chatbot AI -->
<link href="../public/css/chatbot.css" rel="stylesheet">

<!-- Hiệu ứng nền nước/ánh sáng trang trí -->
<div class="river-glow"></div>

<!-- =========================================================================
     3. PHẦN BANNER / TIÊU ĐỀ TRÊN CÙNG (HERO SECTION)
     ========================================================================= -->
<div class="top-emblem-row text-center pt-4" style="position: relative; z-index: 1;">
  <!-- Biểu tượng Huy hiệu / Tòa nhà hành chính -->
  <div class="emblem mb-2">
    <svg viewBox="0 0 24 24" width="40" height="40" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M12 2L3 7v2h18V7l-9-5z" fill="#0d6efd" opacity="0.85"/>
      <path d="M4 10v9h2v-9H4zm14 0v9h2v-9h-2zM9 10v9h2v-9H9zm4 0v9h2v-9h-2z" fill="#0d6efd" opacity="0.85"/>
      <path d="M3 21h18v1.5H3V21z" fill="#0d6efd" opacity="0.85"/>
    </svg>
  </div>
  <div class="eyebrow text-uppercase text-muted fw-bold small">Tư vấn dịch vụ công trực tuyến</div>
  <h2 class="hero-title fw-bold text-primary">UBND Xã Mỹ Hương</h2>
  <p class="hero-sub text-secondary">Đồng hành cùng người dân trong từng thủ tục hành chính</p>
</div>

<!-- =========================================================================
     4. KHUNG KHU VỰC TRÒ CHUYỆN (MAIN CHAT CONTAINER)
     ========================================================================= -->
<main class="container py-3" style="min-height: 60vh; position: relative; z-index: 1;">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <!-- Card chứa toàn bộ giao diện khung Chat -->
      <div class="card shadow border-0 rounded-4">

        <!-- Header của Khung Chat -->
        <div class="card-header bg-primary text-white p-3 rounded-top-4">
          <h5 class="mb-0 d-flex align-items-center gap-2">
            <span class="header-icon">
              <!-- Biểu tượng AI / Chip vi xử lý -->
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2a1 1 0 011 1v1.06A8.002 8.002 0 0119.94 11H21a1 1 0 110 2h-1.06A8.002 8.002 0 0113 19.94V21a1 1 0 11-2 0v-1.06A8.002 8.002 0 014.06 13H3a1 1 0 110-2h1.06A8.002 8.002 0 0111 4.06V3a1 1 0 011-1z" stroke="#fff" stroke-width="2"/>
                <circle cx="12" cy="12" r="3" stroke="#fff" stroke-width="2"/>
              </svg>
            </span>
            <div>
              <strong>Trợ lý AI UBND Xã Mỹ Hương</strong>
              <div class="header-status small font-normal text-white-50" style="font-size: 0.8rem;">
                <span class="status-dot"></span> Tra cứu dữ liệu CSDL tự động 24/7
              </div>
            </div>
          </h5>
        </div>

        <!-- Body của Khung Chat -->
        <div class="card-body p-4">

          <?php if (!$isLoggedIn): ?>
            <!-- TH1: NẾU CHƯA ĐĂNG NHẬP -> Hiển thị cảnh báo và nút Đăng nhập -->
            <div class="alert alert-warning text-center p-4 rounded-3 my-3">
              <i class="bi bi-exclamation-triangle-fill fs-2 text-warning d-block mb-2"></i>
              <h5 class="fw-bold">Yêu cầu đăng nhập</h5>
              <p class="mb-3 text-muted">Anh/chị vui lòng đăng nhập tài khoản để gửi câu hỏi cho Trợ lý AI.</p>
              
              <a href="/smart-gov-portal/user/login.php" class="btn btn-primary px-4 rounded-pill fw-bold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập ngay
              </a>
            </div>

          <?php else: ?>
            <!-- TH2: NẾU ĐÃ ĐĂNG NHẬP -> Hiển thị màn hình Chat -->

            <!-- Vùng cuộn hiển thị các tin nhắn hội thoại -->
            <div id="messages" class="messages mb-3" style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
              <!-- Tin nhắn chào mừng mặc định của Trợ lý AI -->
              <div style="display: flex; gap: 10px; margin-bottom: 15px; align-items: flex-start; justify-content: flex-start;">
                <div style="width: 35px; height: 35px; border-radius: 50%; background-color: #0d6efd; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold; flex-shrink: 0;">AI</div>
                <div style="max-width: 75%; display: flex; flex-direction: column; align-items: flex-start;">
                  <div style="padding: 10px 14px; border-radius: 16px 16px 16px 2px; background-color: #f8f9fa; color: #212529; border: 1px solid #dee2e6; font-size: 0.9rem; line-height: 1.4;">
                    Xin chào! Tôi là trợ lý ảo của UBND Xã Mỹ Hương. Tôi có thể tra cứu toàn bộ cơ sở dữ liệu về thủ tục, tin tức, tài liệu. Anh/chị cần hỗ trợ gì ạ?
                  </div>
                  <div style="font-size: 0.7rem; color: #6c757d; margin-top: 4px;">Trợ lý AI</div>
                </div>
              </div>
            </div>

            <!-- Các nút gợi ý câu hỏi nhanh -->
            <div class="suggestions d-flex flex-wrap gap-2 mb-3" id="suggestions">
              <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="quickSend('Thủ tục làm giấy khai sinh cần những gì?')">📄 Giấy khai sinh</button>
              <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="quickSend('Giờ làm việc của UBND xã?')">🕐 Giờ làm việc</button>
              <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="quickSend('Cách liên hệ cán bộ tiếp dân?')">📞 Liên hệ cán bộ</button>
              <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="quickSend('Thủ tục chứng thực bản sao?')">🖋️ Chứng thực bản sao</button>
            </div>

            <!-- Khung nhập văn bản và nút Gửi -->
            <div class="input-zone">
              <div class="input-group">
                <input
                  type="text"
                  id="message"
                  class="form-control"
                  placeholder="Nhập câu hỏi của anh/chị..."
                  onkeydown="if(event.key==='Enter') sendMessage()">

                <button class="btn btn-primary d-flex align-items-center gap-1" onclick="sendMessage()">
                  Gửi
                  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 12h15M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
              </div>
            </div>
          <?php endif; ?>

        </div>
      </div>

      <!-- Ghi chú chân trang -->
      <p class="footnote text-center text-muted small mt-3">
        Thông tin do trợ lý AI cung cấp mang tính tham khảo · Vui lòng liên hệ Bộ phận Một cửa để được xác nhận chính thức
      </p>

    </div>
  </div>
</main>

<!-- =========================================================================
     5. XỬ LÝ JAVASCRIPT KHI NGƯỜI DÙNG ĐÃ ĐĂNG NHẬP
     ========================================================================= -->
<?php if ($isLoggedIn): ?>
<script>
// Khai báo các biến DOM element và đường dẫn file xử lý API backend
const messagesEl = document.getElementById('messages');
const inputEl = document.getElementById('message');
const apiPath = '/smart-gov-portal/ai/chat_ai.php';

/**
 * Hàm lấy thời gian hiện tại dưới dạng định dạng HH:MM (ví dụ: 14:30)
 */
function timeNow() {
  const d = new Date();
  return d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
}

/**
 * Hàm chống lỗi XSS: Mã hóa các ký tự đặc biệt trong HTML
 */
function escapeHtml(str) {
  if (!str) return '';
  return str.replace(/[&<>'"]/g, tag => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
  }[tag] || tag));
}

/**
 * Hàm định dạng văn bản: Chuyển dấu xuống dòng \n thành <br> và **chữ đậm** thành <strong>
 */
function formatMarkdown(text) {
  return escapeHtml(text)
    .replace(/\n/g, '<br>')
    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
}

/**
 * Hàm vẽ và thêm một bong bóng tin nhắn (Bubble) vào khung chat
 * @param {string} text - Nội dung tin nhắn
 * @param {string} sender - Người gửi ('user' hoặc 'bot')
 * @param {string|null} timeStr - Thời gian tùy chọn
 */
function appendMessage(text, sender, timeStr = null) {
  if (!text) return;
  const isUser = sender === 'user';
  
  // Tạo dòng chứa tin nhắn (flexbox)
  const row = document.createElement('div');
  row.style.display = 'flex';
  row.style.gap = '10px';
  row.style.marginBottom = '15px';
  row.style.alignItems = 'flex-start';
  row.style.justifyContent = isUser ? 'flex-end' : 'flex-start'; // User căn phải, AI căn trái

  // Tạo Avatar đại diện (Tròn)
  const avatar = document.createElement('div');
  avatar.style.width = '35px';
  avatar.style.height = '35px';
  avatar.style.borderRadius = '50%';
  avatar.style.display = 'flex';
  avatar.style.alignItems = 'center';
  avatar.style.justifyContent = 'center';
  avatar.style.color = '#fff';
  avatar.style.fontSize = '0.75rem';
  avatar.style.fontWeight = 'bold';
  avatar.style.flexShrink = '0';
  avatar.style.backgroundColor = isUser ? '#0d6efd' : '#198754'; // User màu xanh dương, AI màu xanh lá
  avatar.textContent = isUser ? 'Bạn' : 'AI';

  // Cột chứa khung nội dung và thông tin người gửi
  const col = document.createElement('div');
  col.style.maxWidth = '75%';
  col.style.display = 'flex';
  col.style.flexDirection = 'column';
  col.style.alignItems = isUser ? 'flex-end' : 'flex-start';

  // Khung bong bóng chứa văn bản (Bubble)
  const bubble = document.createElement('div');
  bubble.style.padding = '10px 14px';
  bubble.style.borderRadius = isUser ? '16px 16px 2px 16px' : '16px 16px 16px 2px';
  bubble.style.fontSize = '0.9rem';
  bubble.style.lineHeight = '1.4';
  bubble.style.wordBreak = 'break-word';
  
  if (isUser) {
    bubble.style.backgroundColor = '#0d6efd';
    bubble.style.color = '#ffffff';
    bubble.textContent = text;
  } else {
    bubble.style.backgroundColor = '#f8f9fa';
    bubble.style.color = '#212529';
    bubble.style.border = '1px solid #dee2e6';
    bubble.innerHTML = formatMarkdown(text);
  }

  // Dòng thông tin thời gian + nhãn người gửi bên dưới tin nhắn
  const meta = document.createElement('div');
  meta.style.fontSize = '0.7rem';
  meta.style.color = '#6c757d';
  meta.style.marginTop = '4px';
  meta.textContent = (isUser ? 'Bạn · ' : 'Hệ thống · ') + (timeStr || timeNow());

  // Lắp ráp các thành phần HTML
  col.appendChild(bubble);
  col.appendChild(meta);

  if (isUser) {
    row.appendChild(col);
    row.appendChild(avatar);
  } else {
    row.appendChild(avatar);
    row.appendChild(col);
  }

  // Đưa vào giao diện và tự động cuộn xuống cuối cùng
  messagesEl.appendChild(row);
  messagesEl.scrollTop = messagesEl.scrollHeight;
}

/**
 * Tự động gọi API tải toàn bộ lịch sử trò chuyện khi người dụng tải/mở trang
 */
document.addEventListener("DOMContentLoaded", function () {
  loadHistory();
});

/**
 * Hàm lấy dữ liệu lịch sử chat từ file PHP Backend
 */
function loadHistory() {
  fetch(apiPath, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'get_history' }) // Gửi yêu cầu lấy lịch sử
  })
  .then(res => res.json())
  .then(data => {
    if (data.success && Array.isArray(data.history) && data.history.length > 0) {
      data.history.forEach(item => {
        // 1. Hiển thị câu hỏi của người dùng
        if (item.question) {
          appendMessage(item.question, 'user', item.time_str);
        }

        // 2. Hiển thị câu trả lời từ AI hoặc Admin
        if (item.admin_response) {
          let prefix = (item.status === 'answered') ? '🔰 **Cán bộ / Admin trả lời:**\n' : '';
          appendMessage(prefix + item.admin_response, 'bot', item.time_str);
        }
      });
    }
  })
  .catch(err => console.error("Lỗi tải lịch sử chat:", err));
}

/**
 * Hiển thị hiệu ứng "Đang tra cứu dữ liệu..." tạm thời trong lúc chờ AI phản hồi
 */
function showTyping() {
  const row = document.createElement('div');
  row.style.display = 'flex';
  row.style.gap = '10px';
  row.style.marginBottom = '15px';
  row.id = 'typing-indicator';

  const avatar = document.createElement('div');
  avatar.style.width = '35px';
  avatar.style.height = '35px';
  avatar.style.borderRadius = '50%';
  avatar.style.backgroundColor = '#0d6efd';
  avatar.style.color = '#fff';
  avatar.style.display = 'flex';
  avatar.style.alignItems = 'center';
  avatar.style.justifyContent = 'center';
  avatar.style.fontSize = '0.75rem';
  avatar.style.fontWeight = 'bold';
  avatar.textContent = 'AI';

  const bubble = document.createElement('div');
  bubble.style.padding = '10px 14px';
  bubble.style.borderRadius = '16px 16px 16px 2px';
  bubble.style.backgroundColor = '#f8f9fa';
  bubble.style.border = '1px solid #dee2e6';
  bubble.style.fontSize = '0.85rem';
  bubble.style.color = '#6c757d';
  bubble.innerHTML = '<i>Đang tra cứu dữ liệu...</i>';

  row.appendChild(avatar);
  row.appendChild(bubble);
  messagesEl.appendChild(row);
  messagesEl.scrollTop = messagesEl.scrollHeight;
}

/**
 * Xóa hiệu ứng "Đang tra cứu dữ liệu..." sau khi đã nhận được câu trả lời
 */
function removeTyping() {
  const el = document.getElementById('typing-indicator');
  if(el) el.remove();
}

/**
 * Hàm gửi tin nhắn chính khi bấm nút Gửi hoặc gõ phím Enter
 */
function sendMessage() {
  const text = inputEl.value.trim();
  if(!text) return; // Nếu khung nhập rỗng thì không thực hiện

  // 1. Hiển thị tin nhắn người dùng lên giao diện
  appendMessage(text, 'user');
  inputEl.value = ''; // Làm sạch ô nhập
  showTyping(); // Bật hiệu ứng chờ AI trả lời

  // 2. Gửi request dạng AJAX / Fetch lên server PHP
  fetch(apiPath, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ message: text })
  })
  .then(async res => {
    const rawText = await res.text();
    if (!res.ok) throw new Error(`Lỗi HTTP ${res.status}`);
    try {
      return JSON.parse(rawText);
    } catch (e) {
      throw new Error("Phản hồi không phải JSON.");
    }
  })
  .then(data => {
    removeTyping(); // Tắt hiệu ứng chờ
    
    // Nếu phiên làm việc hết hạn -> Yêu cầu đăng nhập lại
    if(data.require_login) {
      alert(data.message);
      window.location.reload();
      return;
    }
    
    // Hiển thị phản hồi từ AI hoặc Admin
    if(data.success) {
      appendMessage(data.reply, 'bot');
    } else {
      appendMessage(data.message || 'Chưa tìm thấy dữ liệu phù hợp.', 'bot');
    }
  })
  .catch((err) => {
    removeTyping();
    console.error("Fetch Error:", err);
    appendMessage('Lỗi kết nối: ' + err.message, 'bot');
  });
}

/**
 * Hàm gửi nhanh khi người dùng click vào các nút gợi ý câu hỏi
 * @param {string} text - Nội dung câu hỏi gợi ý
 */
function quickSend(text) {
  inputEl.value = text;
  sendMessage();
}
</script>
<?php endif; ?>

<!-- =========================================================================
     6. NHÚNG FOOTER CỦA TRANG WEB
     ========================================================================= -->
<?php 
if (file_exists(__DIR__ . "/../includes/footer.php")) {
    require_once __DIR__ . "/../includes/footer.php"; 
}
?>