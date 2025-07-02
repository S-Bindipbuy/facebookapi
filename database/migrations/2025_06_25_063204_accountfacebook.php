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
        Schema::create('facebookaccount',function(Blueprint $table){
            $table -> id();
             $table ->string("name");
            $table ->string("token");
            $table ->string("pageid");
            $table -> string("pictures");
             $table -> timestamp("expired");

            $table ->foreignIdFor(\App\Models\User::class);
            // $table ->string("type");
            $table ->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facebookaccount');
    }
};
