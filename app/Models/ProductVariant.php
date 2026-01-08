<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class ProductVariant extends Model
{
    protected $fillable = [
        'product_id','color_id','size_id','stock','price'
    ];
}