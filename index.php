<?php
$host = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'todo_db';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: 'rootpassword';

$max_retries = 10;
$retry = 0;
while ($retry < $max_retries) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        break;
    } catch(PDOException $e) {
        $retry++;
        sleep(2);
        if ($retry >= $max_retries) {
            die("Connection failed after $max_retries attempts: " . $e->getMessage());
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_task'])) {
        $title = $_POST['title'];
        $points = rand(10, 25);
        $stmt = $pdo->prepare("INSERT INTO tasks (title, points) VALUES (?, ?)");
        $stmt->execute([$title, $points]);
        header('Location: index.php');
        exit;
    }
    
    if (isset($_POST['toggle_task'])) {
        $id = $_POST['task_id'];
        $stmt = $pdo->prepare("UPDATE tasks SET completed = NOT completed WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: index.php');
        exit;
    }
    
    if (isset($_POST['delete_task'])) {
        $id = $_POST['task_id'];
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: index.php');
        exit;
    }
}

$tasks = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$total_points = $pdo->query("SELECT SUM(points) as total FROM tasks WHERE completed = 1")->fetch()['total'] ?? 0;
$level = floor($total_points / 50) + 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✨ Cute Quest To-Do ✨</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Fredoka', sans-serif;
            background: linear-gradient(135deg, #ffeef8 0%, #ffcce5 50%, #ffb3d9 100%);
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        .stars {
            position: fixed;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        
        .star {
            position: absolute;
            color: #fff;
            opacity: 0.6;
            animation: twinkle 2s infinite;
        }
        
        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.2); }
        }
        
        .container {
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .header {
            background: linear-gradient(135deg, #ff6ec7 0%, #ff9ed5 100%);
            padding: 30px;
            border-radius: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(255, 110, 199, 0.4);
            margin-bottom: 30px;
            border: 5px solid #fff;
        }
        
        h1 {
            color: white;
            font-size: 2.5em;
            text-shadow: 3px 3px 0px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        
        .stats {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }
        
        .stat-box {
            background: white;
            padding: 15px 25px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-label {
            font-size: 0.8em;
            color: #999;
        }
        
        .stat-value {
            font-size: 1.8em;
            color: #ff6ec7;
            font-weight: 600;
        }
        
        .add-task-form {
            background: white;
            padding: 25px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            border: 4px solid #ffd4ed;
        }
        
        .input-group {
            display: flex;
            gap: 10px;
        }
        
        input[type="text"] {
            flex: 1;
            padding: 15px 20px;
            border: 3px solid #ffcce5;
            border-radius: 20px;
            font-size: 16px;
            font-family: 'Fredoka', sans-serif;
            transition: all 0.3s;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: #ff6ec7;
            transform: scale(1.02);
        }
        
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 20px;
            font-family: 'Fredoka', sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-add {
            background: linear-gradient(135deg, #ff6ec7 0%, #ff9ed5 100%);
            color: white;
        }
        
        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 110, 199, 0.4);
        }
        
        .tasks-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .task-item {
            background: white;
            padding: 20px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border: 3px solid #ffd4ed;
            transition: all 0.3s;
        }
        
        .task-item:hover {
            transform: translateX(5px);
            box-shadow: 0 8px 25px rgba(255, 110, 199, 0.3);
        }
        
        .task-item.completed {
            background: linear-gradient(135deg, #d4f1f4 0%, #c8e6c9 100%);
            border-color: #81c784;
            opacity: 0.8;
        }
        
        .task-checkbox {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 3px solid #ff6ec7;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            transition: all 0.3s;
        }
        
        .task-item.completed .task-checkbox {
            background: #4caf50;
            border-color: #4caf50;
        }
        
        .task-checkbox:hover {
            transform: scale(1.1);
        }
        
        .task-content {
            flex: 1;
        }
        
        .task-title {
            font-size: 1.1em;
            color: #333;
        }
        
        .task-item.completed .task-title {
            text-decoration: line-through;
            color: #999;
        }
        
        .task-points {
            background: #fff176;
            color: #f57f17;
            padding: 5px 15px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.9em;
        }
        
        .btn-delete {
            background: #ff6b6b;
            color: white;
            padding: 10px 15px;
            font-size: 14px;
        }
        
        .btn-delete:hover {
            background: #ff5252;
        }
        
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #999;
            font-size: 1.2em;
        }
        
        .checkmark {
            color: white;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="stars">
        <div class="star" style="top: 10%; left: 20%;">⭐</div>
        <div class="star" style="top: 30%; left: 80%; animation-delay: 0.5s;">✨</div>
        <div class="star" style="top: 60%; left: 10%; animation-delay: 1s;">🌟</div>
        <div class="star" style="top: 80%; left: 70%; animation-delay: 1.5s;">💫</div>
        <div class="star" style="top: 20%; left: 50%; animation-delay: 0.8s;">⭐</div>
    </div>

    <div class="container">
        <div class="header">
            <h1>✨ Cute Quest To-Do ✨</h1>
            <div class="stats">
                <div class="stat-box">
                    <div class="stat-label">Level</div>
                    <div class="stat-value">🏆 <?= $level ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Total Points</div>
                    <div class="stat-value">⭐ <?= $total_points ?></div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Tasks</div>
                    <div class="stat-value">📝 <?= count($tasks) ?></div>
                </div>
            </div>
        </div>

        <div class="add-task-form">
            <form method="POST" class="input-group">
                <input type="text" name="title" placeholder="Add a new quest... 🎯" required>
                <button type="submit" name="add_task" class="btn btn-add">Add ✨</button>
            </form>
        </div>

        <div class="tasks-list">
            <?php if (empty($tasks)): ?>
                <div class="empty-state">
                    <div>🎀 No quests yet!</div>
                    <div style="font-size: 0.8em; margin-top: 10px;">Add your first task to start earning points!</div>
                </div>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <div class="task-item <?= $task['completed'] ? 'completed' : '' ?>">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                            <button type="submit" name="toggle_task" class="task-checkbox" style="border: none; box-shadow: none;">
                                <?= $task['completed'] ? '<span class="checkmark">✓</span>' : '' ?>
                            </button>
                        </form>
                        
                        <div class="task-content">
                            <div class="task-title"><?= htmlspecialchars($task['title']) ?></div>
                        </div>
                        
                        <div class="task-points">+<?= $task['points'] ?> pts</div>
                        
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                            <button type="submit" name="delete_task" class="btn btn-delete" onclick="return confirm('Delete this quest?')">🗑️</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>