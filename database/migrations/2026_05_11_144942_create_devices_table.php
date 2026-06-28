<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {

            $table->id();

            // رقم الكرت
            $table->string('ticket_number')->unique();

            // اسم العميل
            $table->string('customer_name');

            // رقم الهاتف
           $table->string('phone')->nullable();

            // نوع الجهاز
            $table->string('device_name');

            // وصف العطل
            $table->text('problem');

            // التكلفة
            $table->decimal('cost', 10, 2)->nullable();

            // حالة الإصلاح
            $table->enum('status', [
                'قيد الفحص',
                'جاري الإصلاح',
                'تم الإصلاح',
                'تم التسليم'
            ])->default('قيد الفحص');

            // ملاحظات إضافية
            $table->text('notes')->nullable();


$table->date('receive_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};