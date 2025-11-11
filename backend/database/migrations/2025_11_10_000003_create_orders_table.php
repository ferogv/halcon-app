<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('invoice_number',50)->unique();
            $table->string('customer_number',50);
            $table->string('customer_name',150);
            $table->json('fiscal_data')->nullable();
            $table->string('delivery_address',255);
            $table->text('notes')->nullable();
            $table->dateTime('ordered_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->enum('status', ['Ordered','In process','In route','Delivered'])->default('Ordered');
            $table->softDeletes(); // deleted_at
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['customer_number','invoice_number'], 'idx_orders_lookup');
            $table->index('status', 'idx_orders_status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
