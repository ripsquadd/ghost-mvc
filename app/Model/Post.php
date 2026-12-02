<?php

namespace Model;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Отключаем автоматические поля created_at и updated_at
    public $timestamps = false;
}