<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('distributor_requests', function (Blueprint $table) {
            $table->string('status')->default('new')->change();
        });

        DB::table('distributor_requests')->where('status', 'pending')->update(['status' => 'new']);
    }

    public function down(): void
    {
        DB::table('distributor_requests')->whereIn('status', ['new', 'in_progress', 'resolved', 'archived'])
            ->update(['status' => 'pending']);

        Schema::table('distributor_requests', function (Blueprint $table) {
            $table->enum('status', ['pending', 'reviewed', 'approved', 'rejected'])->default('pending')->change();
        });
    }
};
