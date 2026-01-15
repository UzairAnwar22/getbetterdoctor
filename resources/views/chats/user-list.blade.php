@if (count($chats) > 0)
  @foreach($chats as $chat)
    <li class="list-group-item d-flex align-items-center chat-user rounded-pill" data-chat-id="{{ $chat['id'] }}">
      @if(isset($chat['doctor']['image']))
        <img src="{{ $chat['doctor']['image'] }}" class="user-img" alt="User">
      @else
        <div class="user-img bg-primary text-white d-flex align-items-center justify-content-center">{{ strtoupper(substr($chat['doctor']['first_name'], 0, 1) . substr($chat['doctor']['last_name'], 0, 1)) }}</div>
      @endif
      <div>
        <span>{{ $chat['doctor']['first_name'] . ' ' . $chat['doctor']['last_name'] }}</span><br>
        <span style="font-size: 12px;">{{ substr($chat['last_message'], 0, 37) }}</span><br>
        <span style="font-size: 12px;">{{ $chat['created_at'] }}</span>
      </div>
    </li>
  @endforeach
@endif