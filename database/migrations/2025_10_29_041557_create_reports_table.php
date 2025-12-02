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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('visitDate')->nullable();
            $table->string('visitTime')->nullable();
            $table->string('ticketId')->nullable();
            $table->string('companyName')->nullable();
            $table->string('clientId')->nullable();
            $table->string('address')->nullable();
            $table->string('contactPerson')->nullable();
            $table->string('contactNumber')->nullable();
            $table->string('email')->nullable();
            $table->string('connectionType')->nullable();
            $table->text('problemDescription')->nullable();
            $table->text('identifiedProblem')->nullable();
            $table->text('resolutionSteps')->nullable();
            $table->string('equipmentChanged')->nullable();
            $table->string('status')->nullable();
            $table->text('followUp')->nullable();
            $table->string('timeSpent')->nullable();
            $table->string('nextVisit')->nullable();
            $table->text('clientComments')->nullable();
            $table->string('clientSignature')->nullable();
            $table->text('issueCategory')->nullable(); // Checkbox values
            $table->text('diagnostics')->nullable();   // Checkbox values
            $table->text('diagnosticResults')->nullable();
            $table->dateTime('issueStartTime')->nullable();
            $table->string('priority')->nullable();
            $table->integer('technician_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
