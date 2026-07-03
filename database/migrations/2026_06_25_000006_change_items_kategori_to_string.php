<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE items MODIFY kategori VARCHAR(255) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE items MODIFY kategori ENUM('Moving Head Beam','Moving Head Wash','LED PAR','LED BAR','Follow Spot','Smoke Machine','Hazer','Console','Rigging','Power Distribution') NOT NULL");
    }
};
