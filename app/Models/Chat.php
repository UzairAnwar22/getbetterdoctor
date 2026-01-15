<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model{
  use HasFactory;

  protected $table = 'chats';

  protected $fillable = [
    'message_id',
    'user_id',
    'patient_id',
    'doctor_id',
    'doctor_first_name',
    'doctor_last_name',
    'doctor_photo',
    'last_message'
  ];

  public function user() {
    return $this->belongsTo(User::class, 'user_id', 'id');
  }

  public function patient() {
    return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
  }

  public function messages() {
    return $this->hasMany(ChatMessages::class, 'chat_id', 'id');
  }
}