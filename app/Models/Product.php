<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $fillable = ['category_id','name','slug','description','price','stock','image','brand','sizes','featured'];
    public function category() { return $this->belongsTo(Category::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function wishlistedBy() { return $this->belongsToMany(User::class, 'wishlists')->withTimestamps(); }
    public function getSizesArrayAttribute() {
        return $this->sizes ? explode(',', $this->sizes) : [];
    }
}
