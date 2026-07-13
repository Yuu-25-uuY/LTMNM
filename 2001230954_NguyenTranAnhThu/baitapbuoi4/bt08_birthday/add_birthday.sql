-- Bài tập 08: Thêm cột birthday vào bảng students

-- Thêm cột birthday (nếu chưa có)
ALTER TABLE students ADD COLUMN birthday DATE NULL AFTER phone;

-- Cập nhật ngày sinh mẫu
UPDATE students SET birthday = '2001-05-15' WHERE email = 'a@example.com';
UPDATE students SET birthday = '2002-08-20' WHERE email = 'b@example.com';
UPDATE students SET birthday = '2000-12-10' WHERE email = 'c@example.com';
UPDATE students SET birthday = '2001-03-25' WHERE email = 'd@example.com';
UPDATE students SET birthday = '1999-07-04' WHERE email = 'e@example.com';
UPDATE students SET birthday = '2003-01-30' WHERE email = 'f@example.com';
UPDATE students SET birthday = '2001-09-18' WHERE email = 'g@example.com';
UPDATE students SET birthday = '2002-11-22' WHERE email = 'h@example.com';
UPDATE students SET birthday = '2000-06-14' WHERE email = 'i@example.com';
UPDATE students SET birthday = '2001-02-08' WHERE email = 'k@example.com';
