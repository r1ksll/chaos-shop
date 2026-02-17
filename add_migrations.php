<?php
// add_migrations.php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=chaos_shop', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "1. роверяем таблицу migrations...\n";
    
    // роверяем есть ли таблица migrations
    $stmt = $pdo->query("SHOW TABLES LIKE 'migrations'");
    if (!$stmt->fetch()) {
        echo "    Таблица migrations не существует\n";
        echo "   Создаем таблицу...\n";
        $pdo->exec('
            CREATE TABLE migrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                migration VARCHAR(255) NOT NULL,
                batch INT NOT NULL
            )
        ');
        echo "    Таблица migrations создана\n";
    } else {
        echo "    Таблица migrations существует\n";
    }
    
    echo "\n2. чищаем таблицу migrations...\n";
    $pdo->exec('DELETE FROM migrations');
    echo "    Таблица очищена\n";
    
    echo "\n3. обавляем миграции...\n";
    $migrations = [
        ['0001_01_01_000000_create_users_table', 1],
        ['0001_01_01_000001_create_cache_table', 1],
        ['0001_01_01_000002_create_jobs_table', 1],
        ['2026_02_10_171756_update_categories_table', 2],
        ['2026_02_10_171757_update_products_table', 2],
    ];
    
    $stmt = $pdo->prepare('INSERT INTO migrations (migration, batch) VALUES (?, ?)');
    foreach ($migrations as $migration) {
        $stmt->execute([$migration[0], $migration[1]]);
        echo "    обавлена: " . $migration[0] . "\n";
    }
    
    echo "\n4. роверяем...\n";
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM migrations');
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "   сего миграций в таблице: " . $result['count'] . "\n";
    
    echo "\n отово! Теперь можно запустить миграции.\n";
    
} catch (Exception $e) {
    echo " шибка: " . $e->getMessage() . "\n";
}
