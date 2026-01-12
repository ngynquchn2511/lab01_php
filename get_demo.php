<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET Demo - IT3220</title>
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
        .result {
            background-color: #e8f4f8;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #8AAAE5;
        }
        .instruction {
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            border-left: 4px solid #ffc107;
        }
        code {
            background-color: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        a {
            color: #8AAAE5;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Demo phương thức GET</h1>
        
        <?php
        if (isset($_GET['name']) && isset($_GET['age'])) {
            $name = htmlspecialchars($_GET['name']);
            $age = htmlspecialchars($_GET['age']);
            
            echo '<div class="result">';
            echo '<h2>Kết quả:</h2>';
            echo '<p style="font-size: 18px;">Xin chào <strong>' . $name . '</strong>, tuổi: <strong>' . $age . '</strong></p>';
            echo '<p style="color: #666; margin-top: 15px;">Dữ liệu được truyền qua URL (Query String)</p>';
            echo '</div>';
        } else {
            echo '<div class="instruction">';
            echo '<h2> Hướng dẫn sử dụng:</h2>';
            echo '<p>Vui lòng truy cập URL theo định dạng:</p>';
            echo '<p><code>get_demo.php?name=TenBanTen&age=Tuoi</code></p>';
            echo '</div>';
        }
        ?>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
            <h3>Thông tin kỹ thuật:</h3>
            <p><strong>Phương thức:</strong> GET</p>
            <p><strong>URL hiện tại:</strong> <code><?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></code></p>
        </div>
    </div>
</body>
</html>