<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

class CollectData extends Model
{
    protected $table = 'collect_data';
    protected $fillable = ['name', 'email', 'title', 'details'];
}