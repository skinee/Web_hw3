<?php
include 'db.php';

// 检查 Cookie 中是否有登录标记
$isLoggedIn = isset($_COOKIE['user_login']);
$msg = "";

// 处理注册或登录逻辑
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

        // 处理新增学生数据的提交
    if (isset($_POST['add_student']) && $isLoggedIn) {
        $s_name = $_POST['student_name'];
        $s_gender = $_POST['student_gender'];
        
        // 插入数据库
        $sql_add = "INSERT INTO student (realname, gender) VALUES ('$s_name', '$s_gender')";
        if ($conn->query($sql_add) === TRUE) {
            $msg = "学生数据添加成功！";
        } else {
            $msg = "添加失败: " . $conn->error;
        }
    }

    if (isset($_POST['register'])) {
        // 注册逻辑
        $sql = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";
        if ($conn->query($sql) === TRUE) {
            $msg = "注册成功！请登录。";
        } else {
            $msg = "注册失败: " . $conn->error;
        }
    } elseif (isset($_POST['login'])) {
        // 登录逻辑
        $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            // 设置 Cookie，有效期 30秒，实现关闭网页后再打开仍有效
            setcookie("user_login", $user, time() + 60, "/");
            header("Location: index.php"); // 刷新页面
            exit;
        } else {
            $msg = "用户名或密码错误！";
        }
    }
}

// 处理退出登录
if (isset($_GET['logout'])) {
    setcookie("user_login", "", time() - 3600, "/");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>作业2 - 数据库交互</title>
    <meta charset="utf-8">
</head>
<body>
    <h1>系统展示</h1>

    <?php if (!$isLoggedIn): ?>
        <h3>注册 / 登录</h3>
        <p style="color:red;"><?php echo $msg; ?></p>
        <form method="post">
            用户名: <input type="text" name="username" required><br>
            密  码: <input type="password" name="password" required><br><br>
            <button type="submit" name="register">注册</button>
            <button type="submit" name="login">登录</button>
        </form>
    <?php else: ?>
        <p>欢迎您，<?php echo $_COOKIE['user_login']; ?>！ <a href="?logout=1">退出登录</a></p>

        <div style="background: #f0f0f0; padding: 15px; margin-bottom: 20px;">
        <h3>添加新学生</h3>
        <form method="post">
            姓名: <input type="text" name="student_name" required>
            性别: 
            <select name="student_gender">
                <option value="男">男</option>
                <option value="女">女</option>
            </select>
            <button type="submit" name="add_student">提交到数据库</button>
        </form>
    </div>
        
        <h3>学生信息列表（从数据库读取）</h3>
        <table border="1" cellpadding="10">
            <tr><th>ID</th><th>姓名</th><th>性别</th></tr>
            <?php
            $sql = "SELECT * FROM student";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['id']}</td><td>{$row['realname']}</td><td>{$row['gender']}</td></tr>";
                }
            } else {
                echo "<tr><td colspan='3'>暂无数据</td></tr>";
            }
            ?>
        </table>
    <?php endif; ?>
</body>
</html>