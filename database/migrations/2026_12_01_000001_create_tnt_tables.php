<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('supplier_id')->default(7)->index();
            $table->string('supplier_name');
            $table->string('supplier_reg_no')->nullable();
            $table->unsignedInteger('brand_id')->nullable();
            $table->string('brand_name');
            $table->unsignedInteger('label_id')->nullable();
            $table->string('label_name');
            $table->string('label_code', 32)->nullable();
            $table->unsignedInteger('unit_id')->nullable();
            $table->string('unit_name', 32);
            $table->unsignedInteger('unit_order')->default(1);
            $table->unsignedInteger('no_of_bottles')->default(12);
            $table->string('financial_year', 16)->index();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['supplier_id', 'label_name', 'unit_name', 'financial_year'], 'master_unique_sku');
        });

        Schema::create('dispatches', function (Blueprint $table) {
            $table->id();
            $table->string('dispatch_id', 64)->unique();
            $table->date('dispatch_date');
            $table->string('detail_id', 64)->nullable();
            $table->string('permit_no', 64)->nullable();
            $table->string('depot')->nullable();
            $table->string('brand_name');
            $table->string('label_name');
            $table->string('unit_name', 32);
            $table->string('financial_year', 16)->index();
            $table->unsignedInteger('dispatch_qty')->default(0);
            $table->unsignedInteger('scanned_qty')->default(0);
            $table->string('status', 32)->default('Pending');
            $table->string('transmission', 64)->default('Pending Web/XML');
            $table->longText('raw_payload')->nullable();
            $table->timestamps();
        });

        Schema::create('tnt_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_no', 32)->unique();
            $table->string('hologram_no', 24)->nullable()->index();
            $table->string('dispatch_id', 64)->nullable()->index();
            $table->string('financial_year', 16)->index();
            $table->string('brand_name');
            $table->string('label_name');
            $table->string('unit_name', 32);
            $table->string('batch_no', 32)->nullable();
            $table->date('mfg_date')->nullable();
            $table->unsignedInteger('bottles')->default(12);
            $table->string('status', 24)->default('stock')->index();
            $table->date('case_date')->nullable();
            $table->timestamps();
        });

        Schema::create('wastage_logs', function (Blueprint $table) {
            $table->id();
            $table->string('log_code', 32)->unique();
            $table->date('wastage_date');
            $table->string('roll_no', 64);
            $table->string('series_from', 32);
            $table->string('series_to', 32);
            $table->unsignedInteger('qty')->default(0);
            $table->string('reason');
            $table->string('production_line', 64);
            $table->string('operator_name', 64);
            $table->timestamps();
        });

        Schema::create('printer_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('job_code', 32)->unique();
            $table->string('barcode_text', 64);
            $table->string('label_title');
            $table->unsignedInteger('copies')->default(1);
            $table->string('page_size', 32)->default('5.00 x 2.00 in');
            $table->string('status', 24)->default('Queued');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('printer_jobs');
        Schema::dropIfExists('wastage_logs');
        Schema::dropIfExists('tnt_cases');
        Schema::dropIfExists('dispatches');
        Schema::dropIfExists('master_items');
    }
};
