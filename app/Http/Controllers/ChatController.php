<?php
namespace App\Http\Controllers;
use App\Services\PharmacyHub\PharmacyHub;
use App\Models\Chat;
use App\Models\ChatMessages;
use App\Traits\ApiResponse;
use App\Models\Medication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Services\MDI\Partners\Messages;

class ChatController extends Controller {
  use ApiResponse;

  public function index(Request $request) {
		$breadCrumbItems = [
			[
				'label' => 'Home', 
				'url' => route('home')
			],
			[
				'label' => 'Chats'
			]
		];

		$pageAttributes = [
			'title' => 'Chats'
		];

		$filters = [
			'limit' => $request->input('limit', 10),
			'search' => $request->input('search', false),
			'orderby' => $request->input('orderby', 'created_at:desc')
		];

		$orderBy = [];

		foreach (explode(',', $filters['orderby']) as $_orderBy) {
			list($column, $direction) = explode(':', $_orderBy);
	
			$orderBy[$column] = [
				'column' => $column,
				'direction' => $direction
			];
		}

		try {
			$chats = Chat::select([
				'id', 
				'message_id', 
				'user_id',
				'patient_id',
				'doctor_id',
				'doctor_first_name',
				'doctor_last_name',
				'doctor_photo',
				'last_message',
				'created_at'
			])
			->orderBy($orderBy['created_at']['column'], $orderBy['created_at']['direction']);

			if (!in_array(auth()->user()->role->key, ['admin'])) {
				$chats = $chats->where('user_id', auth()->user()->id);
			}

			$chats = $chats->with([
				'user' => function($query) {
					$query->select([
						'id',
						'first_name',
						'last_name',
						'avatar'
					]);
				}
			])
			->get();

			$totalRecords = $chats->count();

			$filterChats = [];

			if (count($chats) > 0) {
				foreach ($chats as $chat) {
					$filterChats[] = [
						'id' => $chat['id'],
						'doctor' => [
							'id' => $chat['doctor_id'],
							'first_name' => $chat['doctor_first_name'],
							'last_name' => $chat['doctor_last_name'],
							'photo' => $chat['doctor_photo']
						],
						'patient' => [
							'id' => $chat['user']['id'],
							'first_name' => $chat['user']['first_name'],
							'last_name' => $chat['user']['last_name'],
							'photo' => $chat['user']['avatar']
						],
						'last_message' => $chat['last_message'],
						'created_at' => $chat['created_at']
					];
				}
			}

			return view('chats.index', [
				'breadCrumbItems' => $breadCrumbItems, 
				'pageAttributes' => $pageAttributes, 
				'filters' => $filters, 
				'chats' => $filterChats, 
				'total_records' => $totalRecords
			]);
		} catch (\Exception $e) {
			return view('chats.index', [
				'breadCrumbItems' => $breadCrumbItems, 
				'pageAttributes' => $pageAttributes, 
				'filters' => $filters, 
				'chats' => [], 
				'total_records' => 0
			]);
		}
  }

	public function messages($chatId, Request $request) {
		$filters = [
			'limit' => $request->input('limit', 10),
			'lastMessageId' => $request->input('last_message_id', null),
			'search' => $request->input('search', false),
			'orderby' => $request->input('orderby', 'created_at:desc')
		];

		try {
			$chat = Chat::select([
				'id', 
				'message_id', 
				'user_id',
				'patient_id',
				'doctor_id',
				'doctor_first_name',
				'doctor_last_name',
				'doctor_photo',
				'created_at'
			]);

			if (!in_array(auth()->user()->role->key, ['admin'])) {
				$chat = $chat->where('user_id', auth()->user()->id);
			}

			$chat = $chat->with([
				'user' => function($query) {
					$query->select([
						'id',
						'first_name',
						'last_name',
						'avatar'
					]);
				}
			])
			->with([
				'messages' => function($query) use ($filters) {
					$query->select([
						'id',
						'chat_id',
						'message',
						'is_sent_by_patient',
						'created_at'
					])
					->orderBy('created_at', 'asc');
				}
			])
			->where('id', $chatId)
			->first();

			$totalRecords = $chat['messages']->count();

			$filterChats = [];

			if (isset($chat['id']) && count($chat['messages']) > 0) {
				foreach ($chat['messages'] as $message) {
					$patient = $chat['user'];

					$chatId = $chat['id'];

					$doctor = $chat;

					$filterChats[] = [
						'id' => $message['id'],
						'chat_id' => $chatId,
						'is_sent_by_patient' => $message['is_sent_by_patient'],
						'doctor' => [
							'id' => $doctor['doctor_id'],
							'first_name' => $doctor['doctor_first_name'],
							'last_name' => $doctor['doctor_last_name'],
							'photo' => $doctor['doctor_photo']
						],
						'patient' => [
							'id' => $patient['id'],
							'first_name' => $patient['first_name'],
							'last_name' => $patient['last_name'],
							'photo' => $patient['avatar']
						],
						'message' => $message['message'],
						'created_at' => $message['created_at']
					];
				}
			}

			return $this->success([
				'messages' => view('chats.messages', [
					'chats' => $filterChats
				])
				->render(),
			], 'Messages fetched successfully');
		} catch (\Exception $e) {
			return $this->exception($e, $e->getMessage());
		}
	}

	public function send(Request $request) {
		$userId = auth()->user()->id;
		$patientId = auth()->user()->patient->patient_id;
		$chatId = $request->input('chat_id');
		$message = $request->input('message');

		// Begin database transaction
		DB::beginTransaction();

		try {
			$validator = Validator::make($request->all(), [
				'message' => 'required|min:1'
			], [
				'required' => 'The :attribute is required'
			]);

			if ($validator->fails()) {
				return $this->error($validator->errors(), $validator->errors()->first(), 422);
			}

			// Check if a chat already exists for the patient and doctor
			$chat = Chat::where('patient_id', $patientId)
				->where('user_id', $userId)
				->where('id', $chatId)
				->first();

			if (!isset($chat->id)) {
				// Rollback the transaction in case of an error
				DB::rollBack();

				return $this->exception(null, 'Invalid Chat ID');
			}

			$mdiService = new Messages();

			$sendMessage = $mdiService->sendMessage([
				'patientId' => $patientId,
				'channel' => 'patient',
				'message' => $message,
				//'messageId' => '0c96e923-ee8c-4b5e-a34d-43581bda60de'
			]);
			
			if ($sendMessage['success'] === false) {
				// Rollback the transaction in case of an error
				DB::rollBack();

				return $this->exception($sendMessage['exception'], $sendMessage['message']);
			}

			$sentMessageData = $sendMessage['data'];

			$messageData = $mdiService->getMessage([
				'patientId' => $patientId,
				'messageId' => $sentMessageData['id']
			]);

			$messageDetails = $messageData['data'];
			
			// Extract relevant details about the doctor and the message
			$lastMessage = $messageDetails['text'];

			// Update the existing chat with the latest message
			$chat->last_message = $lastMessage;
			$chat->save();

			// Create a new chat message entry
			$chatMessage = new ChatMessages();
			$chatMessage->fill([
				'chat_id' => $chatId,
				'message' => $lastMessage,
				'is_sent_by_patient' => true // true because the message is sent by the patient
			]);
			
			$chatMessage->save();

			// Commit the transaction if everything is successful
			DB::commit();

			return $this->success([
				'message' => view('chats.sent-message', [
					'chat' => [
						'id' => $chatMessage['id'],
						'chat_id' => $chatId,
						'is_sent_by_patient' => $chatMessage['is_sent_by_patient'],
						'patient' => [
							'id' => $userId,
							'first_name' => auth()->user()->first_name,
							'last_name' => auth()->user()->last_name,
							'photo' => auth()->user()->avatar
						],
						'message' => $chatMessage['message'],
						'created_at' => $chatMessage['created_at']
					]
				])
				->render(),
			], 'Message sent successfully');
		} catch (\Exception $e) {
			// Rollback the transaction in case of an error
			DB::rollBack();

			return $this->exception($e, $e->getMessage());
		}
	}

	public function delete($chatId, Request $request) {
		$userId = auth()->user()->id;
		$patientId = auth()->user()->patient->patient_id;
		$chatId = $request->input('chat_id');

		// Begin database transaction
		DB::beginTransaction();

		try {
			// Check if a chat already exists for the patient and doctor
			$chat = Chat::where('patient_id', $patientId)
				->where('user_id', $userId)
				->where('id', $chatId)
				->first();

			if (!isset($chat->id)) {
				return $this->exception(null, 'Invalid Chat Id');
			}

			$chat->messages()->delete();

			$chat->delete();

			// Commit the transaction if everything is successful
			DB::commit();

			return $this->success([$chat], 'Chat deleted successfully');
		} catch (\Exception $e) {
			// Rollback the transaction in case of an error
			DB::rollBack();

			return $this->exception($e, $e->getMessage());
		}
	}

	public function filterChats(Request $request) {
		$filters = [
			'search' => $request->input('search', false),
			'orderby' => $request->input('orderby', 'created_at:desc')
		];

		$orderBy = [];

		foreach (explode(',', $filters['orderby']) as $_orderBy) {
			list($column, $direction) = explode(':', $_orderBy);
	
			$orderBy[$column] = [
				'column' => $column,
				'direction' => $direction
			];
		}

		try {
			$chats = Chat::select([
				'id', 
				'message_id', 
				'user_id',
				'patient_id',
				'doctor_id',
				'doctor_first_name',
				'doctor_last_name',
				'doctor_photo',
				'last_message',
				'created_at'
			])
			->orderBy($orderBy['created_at']['column'], $orderBy['created_at']['direction']);

			if (!in_array(auth()->user()->role->key, ['admin'])) {
				$chats = $chats->where('user_id', auth()->user()->id);
			}

			$chats = $chats->with([
				'user' => function($query) {
					$query->select([
						'id',
						'first_name',
						'last_name',
						'avatar'
					]);
				}
			])
			->where(function($query) use ($filters) {
				$query->where('doctor_first_name', 'like', '%' . $filters['search'] . '%')
					->orWhere('doctor_last_name', 'like', '%' . $filters['search'] . '%');
			})
			->get();

			$totalRecords = $chats->count();

			$filterChats = [];

			if (count($chats) > 0) {
				foreach ($chats as $chat) {
					$filterChats[] = [
						'id' => $chat['id'],
						'doctor' => [
							'id' => $chat['doctor_id'],
							'first_name' => $chat['doctor_first_name'],
							'last_name' => $chat['doctor_last_name'],
							'photo' => $chat['doctor_photo']
						],
						'patient' => [
							'id' => $chat['user']['id'],
							'first_name' => $chat['user']['first_name'],
							'last_name' => $chat['user']['last_name'],
							'photo' => $chat['user']['avatar']
						],
						'last_message' => $chat['last_message'],
						'created_at' => $chat['created_at']
					];
				}
			}

			return $this->success([
				'chats' => view('chats.user-list', [
					'filters' => $filters,
					'chats' => $filterChats,
					'total_records' => $totalRecords
				])
				->render(),
			], 'Messages fetched successfully');
		} catch (\Exception $e) {
			return $this->exception($e, $e->getMessage());
		}
  }
}