<?php
require_once 'db.php';

$id = $_GET['id'] ?? 0;
$error = '';
$product = null;

// Получаем данные товара
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
}

if (!$product) {
    header("Location: index.php");
    exit();
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'] ?? '';
    $name = $_POST['name'] ?? '';
    $manufacturer_code = $_POST['manufacturer_code'] ?? '';
    $weight = $_POST['weight'] ?? 0;
    $color = $_POST['color'] ?? '';
    $type = $_POST['type'] ?? '';
    $warranty = $_POST['warranty'] ?? '';
    $price = $_POST['price'] ?? 0;
    
    if (!empty($code) && !empty($name)) {
        $stmt = $conn->prepare("UPDATE products SET code=?, name=?, manufacturer_code=?, weight=?, color=?, type=?, warranty=?, price=? WHERE id=?");
        $stmt->bind_param("sssdsssdi", $code, $name, $manufacturer_code, $weight, $color, $type, $warranty, $price, $id);
        
        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Ошибка при обновлении товара";
        }
        $stmt->close();
    } else {
        $error = "Заполните обязательные поля";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать товар</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Manrope:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #FF6B35;
            --secondary: #004E89;
            --accent: #F7B801;
            --dark: #1A1A2E;
            --light: #F5F5F5;
            --success: #00D9A5;
            --danger: #FF4757;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            animation: moveGrid 20s linear infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes moveGrid {
            0% { transform: translate(0, 0); }
            100% { transform: translate(30px, 30px); }
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem 3rem;
            margin-bottom: 2rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            font-family: 'Space Mono', monospace;
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            letter-spacing: -2px;
        }

        .subtitle {
            color: #666;
            font-size: 1rem;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.6s ease-out 0.2s backwards;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Space Mono', monospace;
        }

        input, select {
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-family: 'Manrope', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(0, 78, 137, 0.1);
        }

        .btn {
            padding: 1.2rem 2.5rem;
            border: none;
            border-radius: 12px;
            font-family: 'Space Mono', monospace;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary), var(--success));
            color: white;
            box-shadow: 0 5px 15px rgba(0, 78, 137, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 78, 137, 0.4);
        }

        .btn-secondary {
            background: #f0f0f0;
            color: var(--dark);
        }

        .btn-secondary:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }

        .button-group {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .alert-error {
            background: #ffe5e5;
            color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>✏️ РЕДАКТИРОВАНИЕ</h1>
            <p class="subtitle">Изменение данных товара</p>
        </header>

        <div class="form-container">
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="code">Код товара *</label>
                        <input type="text" id="code" name="code" value="<?php echo htmlspecialchars($product['code']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="manufacturer_code">Код производителя</label>
                        <input type="text" id="manufacturer_code" name="manufacturer_code" value="<?php echo htmlspecialchars($product['manufacturer_code']); ?>">
                    </div>

                    <div class="form-group full-width">
                        <label for="name">Наименование *</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="weight">Вес (кг)</label>
                        <input type="number" id="weight" name="weight" step="0.01" value="<?php echo $product['weight']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="price">Цена (₽)</label>
                        <input type="number" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="color">Цвет</label>
                        <input type="text" id="color" name="color" value="<?php echo htmlspecialchars($product['color']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="type">Тип</label>
                        <input type="text" id="type" name="type" value="<?php echo htmlspecialchars($product['type']); ?>">
                    </div>

                    <div class="form-group full-width">
                        <label for="warranty">Гарантия</label>
                        <input type="text" id="warranty" name="warranty" value="<?php echo htmlspecialchars($product['warranty']); ?>">
                    </div>
                </div>

                <div class="button-group">
                    <a href="index.php" class="btn btn-secondary">← Отмена</a>
                    <button type="submit" class="btn btn-primary">💾 Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
