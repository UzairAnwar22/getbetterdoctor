<?php
namespace App\Events;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;
use App\Models\ChatMessages;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MessageReceived implements ShouldBroadcastNow {
	use InteractsWithSockets, SerializesModels;

	public $message;
	public $htmlMessage;
	public $chatId;

	/**
		* Create a new event instance.
		*/
	public function __construct(ChatMessages $message) {
		$this->message = $message;

		$this->chatId = $message->chat->id;

		// Render the Blade template as HTML
		$this->htmlMessage = view('chats.received-message', [
			'chat' => [
				'id' => $message['id'],
				'chat_id' => $message->chat->id,
				'is_sent_by_patient' => $message['is_sent_by_patient'],
				'doctor' => [
					'id' => $message->chat->doctor_id,
					'first_name' => $message->chat->doctor_first_name,
					'last_name' => $message->chat->doctor_last_name,
					'photo' => $message->chat->doctor_photo
				],
				'message' => $message['message'],
				'created_at' => $message['created_at']
			]
		])->render();
	}

	/**
		* Get the channel the event should broadcast on.
		*/
	public function broadcastOn() {
		return new PrivateChannel('chat.' . $this->chatId); // Private channel for each user
	}

	public function broadcastAs(): string {
		return 'message.received';
	}
}