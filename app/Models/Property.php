<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;// استدعاء نموذج Eloquent
use App\Models\PropertyMessage;

class Property extends Model
{
    protected $fillable = [// تحديد الحقول التي يمكن تعبئتها بشكل جماعي
        'title',
        'description',
        'price',
        'property_type',
        'listing_type',
        'city',
        'district',
        'address',
        'area',
        'rooms',
        'bathrooms',
        'image',
        'status',
        'user_id',
    ];

    public function images()
    {
        return $this->hasMany(PropertyImage::class);// علاقة واحد إلى متعدد مع نموذج PropertyImage
    }

    public function messages()
{
    return $this->hasMany(PropertyMessage::class);
}
}