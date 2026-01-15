<div class="message-container received">
  @if(isset($chat['doctor']['image']))
    <img src="{{ $chat['doctor']['image'] }}" class="user-img" alt="User">
  @else
    <div class="user-img user-chat-img bg-primary text-white d-flex align-items-center justify-content-center">{{ strtoupper(substr($chat['doctor']['first_name'], 0, 1) . substr($chat['doctor']['last_name'], 0, 1)) }}</div>
  @endif
  <div>
    <div class="message-bubble">{{ $chat['message'] }}</div>
    <div class="message-time">{{ $chat['created_at'] }}</div>
  </div>
</div>