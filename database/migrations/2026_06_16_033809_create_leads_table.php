<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('account_id');
            $table->unsignedInteger('organisation_id')->nullable();
            $table->unsignedInteger('team_id')->nullable();
            $table->string('activity', 70)->nullable();
            $table->string('status', 60)->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('firstname', 120)->nullable();
            $table->string('lastname', 120)->nullable();
            
            // Fix: Increase postcode length to 20 to handle international postcodes
            $table->string('postcode', 20)->nullable();  // Changed from 6 to 20
            $table->string('housenumber', 10)->nullable(); // Increased from 5 to 10
            $table->string('suffix', 10)->nullable(); // Increased from 6 to 10
            $table->string('streetname', 120)->nullable(); // Increased from 80 to 120
            $table->string('city', 100)->nullable(); // Increased from 80 to 100
            $table->string('country', 2)->default('NL');
            $table->date('birthdate')->nullable();
            
            // Increase email length to handle longer emails
            $table->string('email', 255)->nullable(); // Changed from 120 to 255
            $table->string('phone', 20)->nullable(); // Increased from 15 to 20
            
            $table->enum('business', ['0', '1'])->default('0');
            $table->string('company_name', 200)->nullable(); // Increased from 120 to 200
            $table->string('contact_person', 200)->nullable(); // Increased from 120 to 200
            $table->text('data')->nullable();
            $table->text('attachments')->nullable();
            $table->text('history')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->string('created_ip', 45)->nullable();
            $table->unsignedInteger('planned_user_id')->nullable();
            $table->date('planned_date')->nullable();
            $table->unsignedInteger('planned_by')->nullable();
            $table->timestamp('planned_at')->nullable();
            $table->timestamp('planned_from')->nullable();
            $table->timestamp('planned_to')->nullable();
            $table->smallInteger('planned_duration')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('completed_team_id')->nullable();
            $table->unsignedInteger('completed_by')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Add indexes for performance
            $table->index('email');
            $table->index('account_id');
            $table->index('status');
            $table->index('organisation_id');
            $table->index('team_id');
            $table->index('planned_date');
            $table->index(['status', 'planned_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};