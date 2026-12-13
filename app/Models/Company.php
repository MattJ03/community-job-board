<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Company extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    protected $fillable = ['name', 'number_of_employees', 'industry', 'phone_number', 'email', 'logo', 'password'];
    protected $appends = ['account_type'];

    public function getAccountTypeAttribute() {
        return 'company';
    }

    public function listings() {
        return $this->hasMany(Listing::class);
    }

    public function industries() {
        return $this->belongsTo(Industry::class, 'industry');
    }

}
