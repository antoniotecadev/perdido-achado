<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documento', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_cliente', false, true)->index();
            $table->bigInteger('id_tipdoc', false, true)->index();
            $table->string('local', 100);
            $table->enum('estado', ['0', '1']);
            $table->enum('aprovacao', ['0', '1'])->default('0');
            $table->string('numero', 30);
            $table->string('descricao', 100)->nullable()->default(null);
            $table->string('nome_imagem');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('document');
    }
}
