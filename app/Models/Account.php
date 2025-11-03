<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Deposit; 
use Illuminate\Database\Eloquent\SoftDeletes;


class Account extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $dates = ['deleted_at'];
    protected $fillable = ['user_id', 'team_id', 'created_by', 'account_name'];

    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
 