<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['menu_item_id', 'category_id', 'quantity'];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
