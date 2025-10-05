<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    // Definisikan field yang bisa diisi melalui mass assignment
    protected $fillable = ['book_id', 'borrower_name', 'borrowed_at', 'returned_at'];

    // Definisikan relasi dengan model Book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
