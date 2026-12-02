<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseRow extends Model
{
    protected $table = 'expense_rows';

    protected $fillable = ['payee', 'amount', 'category', 'cash', 'note'];

    protected $casts = ['amount' => 'decimal:2', 'cash' => 'boolean'];
}
