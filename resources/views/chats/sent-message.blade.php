<div class="message-container received">
  @if(isset($chat['patient']['image']))
    <img src="{{ $chat['patient']['image'] }}" class="user-img" alt="User">
  @else
    <div class="user-img user-chat-img bg-primary text-white d-flex align-items-center justify-content-center sent">{{ strtoupper(substr($chat['patient']['first_name'], 0, 1) . substr($chat['patient']['last_name'], 0, 1)) }}</div>
  @endif
  <div>
    <div class="message-bubble sent">{{ $chat['message'] }}</div>
    <div class="message-time">{{ $chat['created_at'] }}</div>
  </div>
</div>