<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    use HasFactory;

    protected $connection = 'sqlsrv_audit'; // Используем подключение secondary
    protected $table = 'View_audit_table';
}
