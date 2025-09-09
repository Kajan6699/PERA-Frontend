<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_messages', 'status')) {
                $table->string('status', 20)->default('New')->index()->after('message');
            }
            // if (!Schema::hasColumn('contact_messages', 'replied_at')) {
            //     $table->timestamp('replied_at')->nullable()->after('status');
            // }
            // Optional: speed up queries by date
            // $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (Schema::hasColumn('contact_messages', 'status')) {
                $table->dropIndex(['status']); // drops index if named by columns
                $table->dropColumn('status');
            }
            // if (Schema::hasColumn('contact_messages', 'replied_at')) {
            //     $table->dropColumn('replied_at');
            // }
            // $table->dropIndex(['created_at']); // only if you added it above
        });
    }
};
