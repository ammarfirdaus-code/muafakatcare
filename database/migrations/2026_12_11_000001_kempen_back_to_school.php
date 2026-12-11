<?php

use App\Models\Kempen;
use App\Models\Program;
use Database\Seeders\KandunganAwalSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Kempen Puan Seri ditutup; Infak Back To School 2027 menjadi kempen utama (slaid pertama). */
    public function up(): void
    {
        if (! Schema::hasTable('programs') || Program::count() === 0) {
            return;
        }

        Kempen::where('slug', 'bantu-puan-seri')->update(['aktif' => false]);
        Kempen::updateOrCreate(['slug' => 'back-to-school-2027'], KandunganAwalSeeder::BACK_TO_SCHOOL + ['program_id' => null]);
    }

    public function down(): void
    {
        Kempen::where('slug', 'back-to-school-2027')->delete();
        Kempen::where('slug', 'bantu-puan-seri')->update(['aktif' => true]);
    }
};
