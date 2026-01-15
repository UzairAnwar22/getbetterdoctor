<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatMessages extends Model{
  use HasFactory;

  protected $table = 'chat_messages';

  protected $fillable = [
    'chat_id',
    'message_id',
    'message',
    'is_sent_by_patient'
  ];

  public function chat() {
    return $this->belongsTo(Chat::class, 'chat_id', 'id');
  }
}