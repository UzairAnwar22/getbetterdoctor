<div class="chat-header d-flex align-items-center justify-content-between">
  <i class="ri-arrow-left-line back-button d-none"></i>
  <h5>{{ $chats[0]['doctor']['first_name'] . ' ' . $chats[0]['doctor']['last_name'] }}</h5>
  <div class="dropdown">
    <i class="ri-more-2-line menu-icon" data-bs-toggle="dropdown"></i>
    <ul class="dropdown-menu">
      <li>
        <button class="dropdown-item" type="button" id="delete-chat"><i class="ri-delete-bin-5-line"></i> Delete Chat</button>
      </li>
    </ul>
  </div>
</div>
<div class="chat-messages chat-messages-{{ $chats[0]['chat_id'] }}" id="chatMessages">
  @foreach($chats as $index => $chat)
    <div class="message-container received">
      @if($chat['is_sent_by_patient'] === 1)
        @if(isset($chat['patient']['image']))
          <img src="{{ $chat['patient']['image'] }}" class="user-img" alt="User">
        @else
          <div class="user-img user-chat-img bg-primary text-white d-flex align-items-center justify-content-center {{ $chat['is_sent_by_patient'] === 1 ? 'sent' : '' }}">{{ strtoupper(substr($chat['patient']['first_name'], 0, 1) . substr($chat['patient']['last_name'], 0, 1)) }}</div>
        @endif
      @else
        @if(isset($chat['doctor']['image']))
          <img src="{{ $chat['doctor']['image'] }}" class="user-img" alt="User">
        @else
          <div class="user-img user-chat-img bg-primary text-white d-flex align-items-center justify-content-center">{{ strtoupper(substr($chat['doctor']['first_name'], 0, 1) . substr($chat['doctor']['last_name'], 0, 1)) }}</div>
        @endif
      @endif
      <div>
        <div class="message-bubble {{ $chat['is_sent_by_patient'] === 1 ? 'sent' : '' }}">{{ $chat['message'] }}</div>
        <div class="message-time">{{ $chat['created_at'] }}</div>
      </div>
    </div>
  @endforeach
</div>
<div class="chat-input d-flex">
  <input type="text" id="message" class="form-control rounded-pill" placeholder="Type a message...">
  <input type="text" id="chat-id" class="form-control rounded-pill" value="{{ $chats[0]['chat_id'] }}" hidden>
  <button class="btn btn-primary ms-3" id="send-message"><i class="ri-send-plane-2-line"></i> Send</button>
</div>

<script>
  document.querySelector('.back-button').addEventListener('click', function() {
    if (window.innerWidth <= 768) {
      document.querySelector('.chat-box').classList.remove('active');
      document.querySelector('.user-list').classList.remove('hidden');
      
      this.classList.add('d-none');
    }
  });

  document.getElementById('message').addEventListener('keypress', function (event) {
    if (event.key === 'Enter' && !event.shiftKey) {
      event.preventDefault();

      document.getElementById('send-message').click();
    }
});

  document.getElementById('send-message').addEventListener('click', function () {
    const message = document.getElementById('message').value;
    const chatId = document.getElementById('chat-id').value;

    $.ajax({
      url: '{{ route("chats.messages.send") }}',
      method: 'POST',
      data: {
        chat_id: chatId,
        message: message
      },
      success: function(response) {
        if (response.status) {
          $('#chatMessages').append(response.results.json.message);

          document.getElementById('message').value = '';
        }
      },
      error: function(error) {
        console.error(error);
      }
    });
  });

  document.getElementById('delete-chat').addEventListener('click', function () {
    const chatId = document.getElementById('chat-id').value;

    const deleteChatURL = "{{ route('chats.delete', ['chatId' => ':chatId']) }}".replace(':chatId', chatId);

    $.ajax({
      url: deleteChatURL,
      method: 'DELETE',
      data: {
        chat_id: chatId
      },
      success: function(response) {
        if (response.status) {
          location.reload();
        }
      },
      error: function(error) {
        console.error(error);
      }
    });
  });
</script>