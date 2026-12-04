<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Comic extends Model {
    use HasFactory;
    protected $fillable = ['title','author','publisher','year','stock'];
    protected $hidden = ['created_at','updated_at'];
}