<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Article extends Model { protected $fillable=['category_id','reference','designation','description','unit','unit_price','alert_threshold','location','is_active']; protected $casts=['is_active'=>'boolean','unit_price'=>'decimal:2']; public function category(){return $this->belongsTo(Category::class);} }
