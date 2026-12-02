<?php

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

return new class {
    // Применение миграции (создание или изменение таблиц)
    public function up(): void
    {
        Capsule::schema()->create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('text');
        });
    }

    // Откат миграции (удаление таблиц или отмена изменений)
    public function down(): void
    {
        Capsule::schema()->dropIfExists('posts');
    }
};
