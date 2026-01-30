<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    public function up()
{
    Schema::create('produits', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->decimal('prix', 8, 2);
        $table->text('description')->nullable();
        $table->timestamps();
    });
}
}
