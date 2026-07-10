<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();// وصف العقار

            $table->decimal('price', 12, 2);// سعر العقار

            // apartment, villa, land, shop
            $table->string('property_type');// نوع العقار

            $table->string('listing_type'); // sale, rent

            $table->string('city');
            $table->string('district')->nullable();// الحي
            $table->string('address')->nullable();// العنوان التفصيلي

            $table->integer('area')->nullable(); // المساحة
            $table->integer('rooms')->nullable(); // عدد الغرف
            $table->integer('bathrooms')->nullable(); // عدد الحمامات

            $table->string('image')->nullable(); // صورة العقار

            $table->string('status')->default('available'); // متاح، مباع، مؤجر

            $table->foreignId('user_id') // صاحب العقار
            ->nullable()    // يمكن أن يكون العقار بدون صاحب
            ->constrained() // يربط الجدول بجدول المستخدمين
            ->nullOnDelete(); // إذا تم حذف المستخدم، يتم تعيين user_id إلى null

            $table->timestamps(); // تاريخ الإنشاء والتحديث

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');// حذف جدول العقارات إذا كان موجودًا
    }
};
