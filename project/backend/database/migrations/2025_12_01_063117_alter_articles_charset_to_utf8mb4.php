<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterArticlesCharsetToUtf8mb4 extends Migration
{
    /**
     * Run the migrations.
     *
     * Convert articles table to utf8mb4 + accent-insensitive collation.
     *
     * @return void
     */
    public function up()
    {
        DB::statement(
            "ALTER TABLE articles 
             CONVERT TO CHARACTER SET utf8mb4 
             COLLATE utf8mb4_unicode_ci"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement(
            "ALTER TABLE articles 
             CONVERT TO CHARACTER SET latin1 
             COLLATE latin1_general_ci"
        );
    }
}
