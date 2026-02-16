HƯỚNG DẪN CÀI ĐẶT THEME SAIGON HOUSE TRÊN LOCALHOST

Hiện tại, đây là bộ mã nguồn giao diện (Source Code), chưa phải là một website chạy được ngay.
Để chạy được WordPress trên máy tính cá nhân (Localhost), bạn cần cài đặt một phần mềm giả lập server.

CÁCH DỄ NHẤT: SỬ DỤNG PHẦN MỀM "LOCAL" (Khuyên dùng)
=====================================================

Bước 1: Tải và cài đặt phần mềm "Local"
- Tải tại: https://localwp.com/ (Miễn phí)
- Cài đặt như phần mềm bình thường.

Bước 2: Tạo một trang WordPress mới
- Mở "Local", bấm nút (+) hoặc "Create a new site".
- Đặt tên: "Saigon House".
- Bấm Continue -> Continue (dùng mặc định) -> Tạo User/Pass (admin/admin).
- Đợi nó chạy xong, bấm "Admin" để vào trang quản trị, hoặc "Open Site" để xem web.

Bước 3: Cài đặt Theme này
- Trong phần mềm "Local", chuột phải vào tên site "Saigon House" -> Chọn "Go to site folder".
- Máy sẽ mở thư mục, bạn đi vào: `app` -> `public` -> `wp-content` -> `themes`.
- Copy thư mục `saigonhouse-theme` mà mình vừa tạo vào đây.

Bước 4: Kích hoạt Theme
- Quay lại trang quản trị WordPress (http://saigonhouse.local/wp-admin).
- Vào menu: Appearance (Giao diện) -> Themes.
- Bạn sẽ thấy "Saigon House Theme", bấm "Activate" (Kích hoạt).

Bước 5: Cấu hình Trang chủ & Trang con
- Tạo trang mới (Pages -> Add New):
  + Tên: "Trang chủ" -> Publish.
  + Tên: "Dự toán" -> Ở cột bên phải tìm "Template" -> Chọn "Du Toan Chi Phi" -> Publish.
  + Tên: "Giới thiệu" -> Template: "Gioi Thieu" -> Publish.
  + Tên: "Liên hệ" -> Template: "Lien He" -> Publish.
  
- Cài đặt trang chủ:
  + Vào Settings (Cài đặt) -> Reading (Đọc).
  + Chọn "A static page" (Một trang tĩnh).
  + Homepage: Chọn "Trang chủ".
  + Save Changes.

Xong! Bây giờ ra ngoài trang chủ bạn sẽ thấy giao diện y hệt bản Next.js.

-----------------------------------------------------

CÁCH KHÁC: SỬ DỤNG XAMPP / WAMP (Dành cho người biết kỹ thuật)
=====================================================
1. Copy `saigonhouse-theme` vào `C:\xampp\htdocs\ten-web\wp-content\themes\`.
2. Truy cập localhost/ten-web/wp-admin để kích hoạt.

LƯU Ý QUAN TRỌNG:
- Vì đây là theme tự code (Custom Theme), các nội dung như "Dự án", "Dịch vụ" hiện tại đang fix cứng trong code (HTML) để giống mẫu.
- Để quản lý động (thêm sửa xóa dự án trong Admin), bạn cần cài thêm plugin "Advanced Custom Fields" hoặc code thêm Post Type (mình có thể hỗ trợ tiếp phần này nếu bạn cần).
