<?php

namespace App\Models;

<<<<<<< HEAD
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
=======
use Database\Factories\UserFactory;
>>>>>>> 50fc6370342a2074ef0415a24af7e154cb59a969
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

<<<<<<< HEAD
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    protected $fillable = ['name','email','password','phone','address','role','is_active'];
=======
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password','phone','address','role','is_active'];

>>>>>>> 50fc6370342a2074ef0415a24af7e154cb59a969
    public function orders() { return $this->hasMany(Order::class, 'customer_id'); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
}
