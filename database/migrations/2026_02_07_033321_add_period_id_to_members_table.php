<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom period_id (nullable dulu)
        Schema::table('members', function (Blueprint $table) {
            $table->foreignId('period_id')->nullable()->after('position')->constrained('periods')->onDelete('set null');
        });

        // 2. Ambil data period yang unik dari member
        $members = DB::table('members')->whereNotNull('period')->select('id', 'period')->get();

        foreach ($members as $member) {
            // Cari atau buat Period baru
            // Kita pakai firstOrCreate logic manual pakai DB facade biar aman
            $period = DB::table('periods')->where('name', $member->period)->first();

            if (!$period) {
                $periodId = DB::table('periods')->insertGetId([
                    'name' => $member->period,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $periodId = $period->id;
            }

            // Update member dengan period_id
            DB::table('members')->where('id', $member->id)->update(['period_id' => $periodId]);
        }

        // 3. Hapus kolom period yang lama
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn('period');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('period')->nullable()->after('position');
        });

        // Kembalikan data dari relation ke string (Opsional tapi bagus untuk rollback)
        $members = DB::table('members')->whereNotNull('period_id')->get();
        foreach ($members as $member) {
            $period = DB::table('periods')->where('id', $member->period_id)->first();
            if ($period) {
                DB::table('members')->where('id', $member->id)->update(['period' => $period->name]);
            }
        }

        Schema::table('members', function (Blueprint $table) {
            $table->dropForeign(['period_id']);
            $table->dropColumn('period_id');
        });
    }
};
