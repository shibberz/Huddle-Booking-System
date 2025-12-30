<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $table = 'users';

    public $timestamps = false;

    protected $fillable = [
        'name',         
        'email',
        'password',
        'user_type_id',    
        'id_number',       
        'college',         
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    public function userType()
    {
        
        return $this->belongsTo(UserType::class, 'user_type_id', 'user_type_id');
    }
}