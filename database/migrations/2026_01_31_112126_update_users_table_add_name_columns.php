
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            // Drop old name column
            $table->dropColumn('name');

            // Add new name-related columns
            $table->string('lastname', 50)->after('id');
            $table->string('firstname', 50)->after('lastname');
            $table->string('middle_initial', 1)->nullable()->after('firstname');
            $table->string('prefix', 5)->nullable()->after('middle_initial'); // Jr, Sr
            $table->string('address', 255)->after('prefix');
            $table->enum('sex', ['Male', 'Female'])->after('address');
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            // Rollback: drop new columns and restore old name column
            $table->dropColumn(['lastname', 'firstname', 'middle_initial', 'prefix']);
            $table->string('name')->after('id');
        });
    }
};