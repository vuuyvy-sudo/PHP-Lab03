-- FoundIt — Campus Lost & Found (PHPLab03 Requirement)
-- Chạy toàn bộ file này trong phpMyAdmin (tab SQL) hoặc:
--   mysql -u root -p < database/schema.sql
-- Script tạo lại từ đầu: database foundit, bảng users + items, dữ liệu mẫu.

-- Bắt client gửi dữ liệu dạng UTF-8 (nếu thiếu, import bằng dòng lệnh có thể làm hỏng tiếng Việt).
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS foundit
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE foundit;

DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS users;

-- Bảng người dùng
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  full_name     VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','user') NOT NULL DEFAULT 'user',
  avatar        VARCHAR(100) NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Bảng tin "nhặt được đồ".
CREATE TABLE items (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,                    
  title       VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  category    VARCHAR(20)  NOT NULL,                     
  location    VARCHAR(100) NOT NULL,                     
  found_date  DATE NOT NULL,                             
  status      ENUM('open','returned') NOT NULL DEFAULT 'open',
  photo       VARCHAR(100) NOT NULL,                     
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_items_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_items_status_date (status, found_date),
  INDEX idx_items_category (category)
) ENGINE=InnoDB;

-- 3 tài khoản mẫu: admin (role admin — Phòng Công tác Sinh viên), student ("User A"), lan ("User B").
INSERT INTO users (id, username, email, full_name, password_hash, role) VALUES
 (1, 'admin',   'ctsv@foundit.local',    'Phòng Công tác Sinh viên', '$2y$10$vj.P0An0FRxZdFg6TILH4eYUmNkxJLHabChEIX4phIfPF6vLxtaXC', 'admin'),
 (2, 'student', 'student@foundit.local', 'Nguyễn Văn An',            '$2y$10$ODqH0fh7p4rfIL18quN.fOfDjwH2F66DhiEvEC2gWGUsfOnCesKoy', 'user'),
 (3, 'lan',     'lan@foundit.local',     'Trần Thị Lan',             '$2y$10$RBFIVoCuKgc997b2VDzE0OPS7NUAYEphsS3xuCGh9odeY6FwYwZTq', 'user');

-- 12 tin mẫu: 10 tin "open" (đủ để thấy phân trang 8 tin/trang) + 2 tin "returned".
-- Ảnh đã có sẵn trong uploads/items/.
INSERT INTO items (user_id, title, description, category, location, found_date, status, photo) VALUES
 (2, 'Đồng hồ Citizen dây da nâu',
     'Đồng hồ kim mặt trắng, dây da màu nâu, hiệu Citizen (giá trị khoảng 2.750.000 ₫). Nhặt ở bồn rửa tay, đang gửi tại phòng CTSV.',
     'other', 'Nhà vệ sinh tầng 3 toà B', '2026-12-14', 'open', 'seed_watch.jpg'),
 (3, 'Chuột không dây Microsoft kèm đầu thu USB',
     'Chuột không dây màu xám đen kèm đầu thu USB (giá khoảng 390.000 ₫). Để quên trên bàn máy số 12.',
     'electronics', 'Phòng máy D2.07', '2026-12-13', 'open', 'seed_mouse.jpg'),
 (2, 'Máy tính Casio fx-991EX',
     'Máy tính cầm tay Casio fx-991EX ClassWiz (giá khoảng 685.000 ₫), mặt sau có dán tên viết tắt "T.H". Nhặt sau ca thi sáng.',
     'electronics', 'Giảng đường G3', '2026-12-12', 'open', 'seed_calculator.jpg'),
 (3, 'USB SanDisk Cruzer 128MB màu bạc',
     'USB SanDisk màu bạc (giá khoảng 120.000 ₫). Có thể chứa bài báo cáo — chủ nhân mô tả đúng tên file để nhận lại.',
     'electronics', 'Thư viện trung tâm tầng 4', '2026-12-11', 'open', 'seed_usb.jpg'),
 (2, 'Hộ chiếu Việt Nam bìa xanh',
     'Hộ chiếu bìa xanh lá, bên trong có kẹp 2 tờ 200.000 ₫ (tổng 400.000 ₫). Chủ nhân mang CCCD đến phòng CTSV để đối chiếu.',
     'documents', 'Sảnh nhà A1', '2026-12-10', 'open', 'seed_passport.jpg'),
 (3, 'Kính cận gọng titan đen',
     'Kính cận gọng kim loại màu đen, mắt kính chống ánh sáng xanh (giá khoảng 1.450.000 ₫). Rơi dưới ghế hàng thứ ba.',
     'other', 'Hội trường lớn', '2026-12-09', 'open', 'seed_glasses.jpg'),
 (2, 'Khăn len đan tay màu cam đất',
     'Khăn quàng cổ len đan tay màu cam đất, còn kèm 2 que đan kim loại (giá khoảng 260.000 ₫). Bỏ quên trên ghế đá.',
     'clothing', 'Ghế đá sân bóng rổ', '2026-12-08', 'open', 'seed_scarf.jpg'),
 (3, 'Ví cầm tay nữ màu đỏ',
     'Ví cầm tay nữ màu đỏ có khoá kéo, bên trong có 535.000 ₫ tiền mặt và một thẻ ngân hàng. Chủ nhân mô tả đúng số tiền để nhận lại.',
     'wallet', 'Căng tin khu C', '2026-12-07', 'open', 'seed_purse.jpg'),
 (2, 'Mũ bảo hiểm fullface màu trắng',
     'Mũ bảo hiểm trùm đầu màu trắng hiệu Airoh, kính chắn gió trong suốt (giá khoảng 1.180.000 ₫). Để quên trên yên xe.',
     'other', 'Bãi giữ xe khu B', '2026-12-06', 'open', 'seed_helmet.jpg'),
 (3, 'Đồng hồ điện tử Casio G-Shock đen',
     'Đồng hồ điện tử Casio G-Shock DW-5600 màu đen, dây nhựa (giá khoảng 2.190.000 ₫). Nhặt ở phòng thay đồ.',
     'electronics', 'Nhà thi đấu đa năng', '2026-12-05', 'open', 'seed_gshock.jpg'),
 (2, 'Ví da nâu cũ khoá kim loại (đã trả)',
     'Ví da màu nâu sẫm, khoá gài kim loại, bên trong có 180.000 ₫. Đã trả lại cho chủ nhân ngày 03/12 sau khi mô tả đúng số tiền.',
     'wallet', 'Phòng tự học A3.01', '2026-11-30', 'returned', 'seed_clothpurse.jpg'),
 (3, 'Kính gọng tròn kèm hộp nâu (đã trả)',
     'Kính gọng tròn viền đồi mồi kèm hộp đựng màu nâu (giá khoảng 650.000 ₫). Đã trả lại cho sinh viên K22.',
     'other', 'Cổng ký túc xá K2', '2026-11-28', 'returned', 'seed_glasscase.jpg');
