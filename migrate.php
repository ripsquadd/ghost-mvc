<?php

declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

// Директория для хранения файлов миграций
$migrationsDir = __DIR__ . '/database/migrations';
if (!is_dir($migrationsDir)) {
    mkdir($migrationsDir, 0777, true);
}

// Считываем команду из аргументов терминала (по умолчанию — 'up')
$command = $argv[1] ?? 'up';

// =========================================================================
// 1. ГЕНЕРАТОР НОВОЙ МИГРАЦИИ: php migrate.php make create_posts_table
// =========================================================================
if ($command === 'make') {
    $name = $argv[2] ?? null;
    if (!$name) {
        echo "Ошибка: укажите имя миграции. Пример: php migrate.php make create_posts_table\n";
        exit(1);
    }

    // Если имя вида create_<имя_таблицы>_table, автоматически подставляем имя таблицы
    $tableName = 'table_name';
    if (preg_match('/^create_(.+)_table$/', $name, $matches)) {
        $tableName = $matches[1];
    }

    // Формируем имя файла с текущей датой и временем для строгой очередности запуска
    $fileName = date('Y_m_d_His') . '_' . $name . '.php';

    // Шаблон класса новой миграции
    $template = <<<PHP
<?php

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

return new class {
    // Применение миграции (создание или изменение таблиц)
    public function up(): void
    {
        Capsule::schema()->create('{$tableName}', function (Blueprint \$table) {
            \$table->id();
            // Добавьте нужные столбцы здесь
        });
    }

    // Откат миграции (удаление таблиц или отмена изменений)
    public function down(): void
    {
        Capsule::schema()->dropIfExists('{$tableName}');
    }
};

PHP;

    file_put_contents($migrationsDir . '/' . $fileName, $template);
    echo "Создана миграция: database/migrations/{$fileName}\n";
    exit(0);
}

// Инициализируем ядро приложения (подключает Composer, конфиги и соединение с БД)
require_once __DIR__ . '/core/bootstrap.php';

$schema = Capsule::schema();

// Создаем служебную таблицу migrations для учета уже выполненных миграций
if (!$schema->hasTable('migrations')) {
    $schema->create('migrations', function (Blueprint $table) {
        $table->id();
        $table->string('migration');
        $table->integer('batch');
    });
}

// =========================================================================
// 2. ОТКАТ ПОСЛЕДНЕГО ПАКЕТА МИГРАЦИЙ: php migrate.php rollback
// =========================================================================
if ($command === 'rollback') {
    // Находим номер последнего запуска (batch)
    $lastBatch = Capsule::table('migrations')->max('batch');
    if (!$lastBatch) {
        echo "Нечего откатывать.\n";
        exit(0);
    }

    // Выбираем все миграции последнего пакета в обратном порядке
    $applied = Capsule::table('migrations')
        ->where('batch', $lastBatch)
        ->orderByDesc('id')
        ->get();

    foreach ($applied as $record) {
        $filePath = $migrationsDir . '/' . $record->migration . '.php';
        if (file_exists($filePath)) {
            $migration = require $filePath;
            $migration->down();
            Capsule::table('migrations')->where('id', $record->id)->delete();
            echo "Откат выполнен: {$record->migration}\n";
        }
    }
    exit(0);
}

// =========================================================================
// 3. НАКАТ ВСЕХ НОВЫХ МИГРАЦИЙ: php migrate.php
// =========================================================================
$files = glob($migrationsDir . '/*.php') ?: [];
sort($files);

// Получаем список названий уже примененных миграций из БД
$appliedNames = Capsule::table('migrations')->pluck('migration')->toArray();
$nextBatch = ((int) Capsule::table('migrations')->max('batch')) + 1;
$count = 0;

foreach ($files as $file) {
    $name = pathinfo($file, PATHINFO_FILENAME);

    // Пропускаем миграции, которые уже были выполнены ранее
    if (in_array($name, $appliedNames, true)) {
        continue;
    }

    // Подключаем файл и запускаем метод up()
    $migration = require $file;
    $migration->up();

    // Фиксируем выполненную миграцию в служебной таблице
    Capsule::table('migrations')->insert([
        'migration' => $name,
        'batch' => $nextBatch,
    ]);

    echo "Миграция применена: {$name}\n";
    $count++;
}

if ($count === 0) {
    echo "Новых миграций нет. База данных актуальна.\n";
}
