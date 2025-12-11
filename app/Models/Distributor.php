<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Distributor extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'grievance_email',
        'contact',
        'grievance_contact',
        'address',
        'country',
        'map_screenshot',
        'map_link',
    ];  
}
