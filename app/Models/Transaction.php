<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    
    protected $table = 'transactions';


    protected $fillable = ['user_id','comment', 'account_id', 'category_id', 'type', 'amount','created_by', 'image_id', 'file_number','job_complete'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function expenses(){
        return $this->hasMany(Expense::class);
    }
}
