@extends('layouts.master')

@section('title', $pageAttributes['title'])

@section('css')
  <style>
    .chat-container { display: flex; height: 85vh; border-radius: 8px; overflow: hidden; }
    .user-list { width: 30%; background: #fff; overflow-y: auto; padding: 15px; border-right: 1px solid #ddd; }
    .chat-box { width: 70%; display: flex; flex-direction: column; background: #fff; }
    .chat-messages { flex-grow: 1; overflow-y: auto; padding: 15px; display: flex; flex-direction: column; }
    .chat-input { border-top: 1px solid #ddd; padding: 10px; display: flex; background: #f8f9fa; position: sticky; bottom: 0; width: 100%; }
    .message-container { display: flex; margin-bottom: 10px; align-items: flex-start; }
    .message-bubble { padding: 12px; border-radius: 8px; max-width: 100%; position: relative; font-size: 14px; word-break: break-word; }
    .received .message-bubble { background-color: #007bff; color: white; }
    .message-time { font-size: 12px; color: #555; margin-top: 4px; }
    .chat-header { padding: 10px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; background: #f8f9fa; }
    .received { justify-content: flex-start; }
    .user-img { width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; object-fit: cover; }
    .menu-icon { cursor: pointer; }
    .dropdown-menu { right: 0; left: auto; }
    .user-chat-img { width: 40px !important; }
    .chat-user.active { background-color: #007bff; color: white; }
    .sent { background-color: #6FC377 !important }

    @media (max-width: 768px) {
      .chat-container { flex-direction: column; }
      .user-list { width: 100%; display: block; }
      .chat-box { width: 100%; display: none; }
      .chat-box.active { display: flex; }
      .back-button { display: block; cursor: pointer; margin-bottom: 10px; }
      .chat-input { position: sticky; bottom: 0; }
      .user-list.hidden { display: none; }
    }
  </style>
@endsection

@section('content')
  <div class="container mt-4">
    <div class="chat-container shadow">
      <div class="user-list p-3">
        <h5 class="mb-3">Messages</h5>
        <input type="text" class="form-control mb-3 rounded-pill" id="search-chats" placeholder="Search users...">
        <ul class="list-group chats-user-lists" id="chats-user-list">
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
        </ul>
        <div id="no-chats">
          @if (count($chats) < 1)
            <center><span>No chats found!</span></center>
          @endif
        </div>
      </div>
      <div class="chat-box d-flex flex-column"></div>
    </div>
  </div>
@endsection

@section('script')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pusher/4.3.1/pusher.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.0/dist/echo.iife.js"></script>

  <script>
    let currentChatID = null;

    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      }
    });

    document.querySelectorAll('.chat-user').forEach(user => {
      user.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
          document.querySelector('.chat-box').classList.add('active');
        
          document.querySelector('.user-list').classList.add('hidden');
        
          document.querySelector('.back-button').classList.remove('d-none');
        }
        
        document.querySelectorAll('.chat-user').forEach(u => u.classList.remove('active'));

        this.classList.add('active');
      });
    });

    window.addEventListener('resize', function() {
      if (window.innerWidth > 768) {
        document.querySelector('.chat-box').classList.remove('active');

        document.querySelector('.user-list').classList.remove('hidden');
        
        document.querySelector('.back-button').classList.add('d-none');
      }
    });

    $(document).ready(function() {
      const chatId = $('.chat-user').first().data('chat-id');

      $('.chat-user').first().addClass('active');

      getMessages(chatId);
    });
    
    const getMessages = (chatId) => {
      currentChatID = chatId;

      const getMessagesURL = "{{ route('chats.messages', ['chatId' => ':chatId']) }}".replace(':chatId', chatId);

      $.ajax({
        url: getMessagesURL,
        method: 'GET',
        success: function(response) {
          if (response.status) {
            $('.chat-box').empty().append(response.results.json.messages);

            subscribeToChatChannel(chatId);
          }
        },
        error: function(error) {
          console.error(error);

          toast.error('Error updating cancel order.');
        },
        complete: function() {
          $('.chat-box').show();
        }
      });
    }

    $(document).on('click', '.chat-user', function() {
      const chatId = $(this).data('chat-id');

      if (window.innerWidth <= 768) {
        $('.chat-box').addClass('active');
        
        $('.user-list').addClass('hidden');

        $('.back-button').removeClass('d-none');
      }

      $('.chat-user').removeClass('active');

      $(this).addClass('active');
      
      getMessages(chatId);
    });

    document.getElementById('search-chats').addEventListener('input', function () {
      const filterInput = document.getElementById('search-chats').value;

      const params = new URLSearchParams();
      params.append('search', filterInput);

      $.ajax({
        url: "{{ route('chats.filter') }}?" + params,
        method: 'GET',
        success: function(response) {
          if (response.status) {
            if ($('.chats-user-lists').children().length < 1) {
              $('.chat-box').empty();

              $('#no-chats').append('<center><span>No chats found!</span></center>');
            } else {
              $('#chats-user-list').empty().append(response.results.json.chats);

              $('#no-chats').empty();
              
              $('.chat-user').first().addClass('active');
              
              const chatId = $('.chat-user').first().data('chat-id');

              getMessages(chatId);
            }
          }
        },
        error: function(error) {
          console.error(error);
        }
      });
    });

    const subscribeToChatChannel = (chatId) => {
      if (!chatId) return;

      if (window.currentChatSubscription) {
        window.Echo.leave(`chat.${window.currentChatSubscription}`);
      }

      window.currentChatSubscription = chatId;

      // Listen for real-time messages
      window.Echo.private(`chat.${chatId}`)
      .listen('.message.received', (data) => {
        const message = data.message;

        const htmlMessage = data.htmlMessage;
        
        $(`.chat-messages-${chatId}`).append(htmlMessage);
      });
    }

    // Initialize Echo with Socket.io
    window.Echo = new Echo({
      broadcaster: "{{ env('BROADCAST_DRIVER') }}",
      key: "{{ env('PUSHER_APP_KEY') }}",
      wsHost: "{{ env('LARAVEL_WEBSOCKET_HOST') }}",
      wsPort: "{{ env('LARAVEL_WEBSOCKET_PORT') }}",
      wssPort: "{{ env('LARAVEL_WEBSOCKET_PORT') }}",
      forceTLS: false,
      disableStats: true,
      encrypted: false,
      authEndpoint: '{{ url("/broadcasting/auth") }}', // Ensure this route exists
      headers: {
        Authorization: `Bearer ${localStorage.getItem("token")}`, // Or use a cookie/session
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute("content")
      }
    });
  </script>
@endsection