<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Đăng ký - IT3220</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #8AAAE5;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        input[type="radio"],
        input[type="checkbox"] {
            margin-right: 5px;
        }
        .radio-group,
        .checkbox-group {
            margin-top: 8px;
        }
        .radio-group label,
        .checkbox-group label {
            display: inline-block;
            margin-right: 20px;
            font-weight: normal;
        }
        button {
            background-color: #8AAAE5;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #6b8bc3;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #f5c6cb;
            margin-bottom: 20px;
        }
        .result {
            background-color: #d4edda;
            color: #155724;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #c3e6cb;
            margin-bottom: 20px;
        }
        .result h2 {
            color: #155724;
            margin-top: 0;
        }
        .result ul {
            margin: 15px 0;
            padding-left: 20px;
        }
        .result li {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Form Đăng ký</h1>
        
        <?php
        // Xử lý khi form được submit
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $errors = [];
            
            // Lấy dữ liệu và validate
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
            $hobbies = isset($_POST['hobbies']) ? $_POST['hobbies'] : [];
            
            // Kiểm tra lỗi
            if (empty($name)) {
                $errors[] = "Họ tên không được để trống";
            }
            if (empty($email)) {
                $errors[] = "Email không được để trống";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email không hợp lệ";
            }
            
            // Hiển thị lỗi hoặc kết quả
            if (!empty($errors)) {
                echo '<div class="error">';
                echo '<h3> Có lỗi xảy ra:</h3>';
                echo '<ul>';
                foreach ($errors as $error) {
                    echo "<li" . htmlspecialchars($error) . "</li>";
                }
                echo '</ul>';
                echo '</div>';
            } else {
                // Hiển thị kết quả
                echo '<div class="result">';
                echo '<h2> Đăng ký thành công!</h2>';
                echo '<h3>Thông tin đã gửi:</h3>';
                echo '<ul>';
                echo '<li><strong>Họ tên:</strong> ' . htmlspecialchars($name) . '</li>';
                echo '<li><strong>Email:</strong> ' . htmlspecialchars($email) . '</li>';
                echo '<li><strong>Giới tính:</strong> ' . htmlspecialchars($gender) . '</li>';
                echo '<li><strong>Sở thích:</strong> ';
                if (!empty($hobbies)) {
                    echo htmlspecialchars(implode(', ', $hobbies));
                } else {
                    echo 'Không có';
                }
                echo '</li>';
                echo '</ul>';
                echo '<p style="margin-top: 15px;"><a href="register.php">← Quay lại form</a></p>';
                echo '</div>';
            }
        }
        ?>
        
        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="name">Họ tên: <span style="color: red;">*</span></label>
                <input type="text" id="name" name="name" placeholder="Nhập họ tên của bạn" 
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="email">Email: <span style="color: red;">*</span></label>
                <input type="email" id="email" name="email" placeholder="example@email.com"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label>Giới tính:</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="gender" value="Nam" 
                               <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Nam') ? 'checked' : ''; ?>>
                        Nam
                    </label>
                    <label>
                        <input type="radio" name="gender" value="Nữ"
                               <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Nữ') ? 'checked' : ''; ?>>
                        Nữ
                    </label>
                    <label>
                        <input type="radio" name="gender" value="Khác"
                               <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Khác') ? 'checked' : ''; ?>>
                        Khác
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Sở thích:</label>
                <div class="checkbox-group">
                    <label>
                        <input type="checkbox" name="hobbies[]" value="Đọc sách"
                               <?php echo (isset($_POST['hobbies']) && in_array('Đọc sách', $_POST['hobbies'])) ? 'checked' : ''; ?>>
                        Đọc sách
                    </label><br>
                    <label>
                        <input type="checkbox" name="hobbies[]" value="Thể thao"
                               <?php echo (isset($_POST['hobbies']) && in_array('Thể thao', $_POST['hobbies'])) ? 'checked' : ''; ?>>
                        Thể thao
                    </label><br>
                    <label>
                        <input type="checkbox" name="hobbies[]" value="Du lịch"
                               <?php echo (isset($_POST['hobbies']) && in_array('Du lịch', $_POST['hobbies'])) ? 'checked' : ''; ?>>
                        Du lịch
                    </label><br>
                    <label>
                        <input type="checkbox" name="hobbies[]" value="Âm nhạc"
                               <?php echo (isset($_POST['hobbies']) && in_array('Âm nhạc', $_POST['hobbies'])) ? 'checked' : ''; ?>>
                        Âm nhạc
                    </label><br>
                    <label>
                        <input type="checkbox" name="hobbies[]" value="Lập trình"
                               <?php echo (isset($_POST['hobbies']) && in_array('Lập trình', $_POST['hobbies'])) ? 'checked' : ''; ?>>
                        Lập trình
                    </label>
                </div>
            </div>
            
            <button type="submit">Đăng ký</button>
        </form>
    </div>
</body>
</html>