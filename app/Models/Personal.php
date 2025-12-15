<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personal extends Model
{
    use HasFactory;
    protected $connection = 'sqlsrv_secondary'; // Используем подключение secondary
    protected $table = 'PhoneSprOESK';

}
