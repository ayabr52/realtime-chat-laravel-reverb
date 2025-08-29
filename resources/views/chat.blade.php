<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <title>Chat with {{ $reciever->name }}</title>

    @vite(['resources/js/app.js'])
</head>
<body>
   <div class="container mt-5">
    <h1>Chat with {{ $reciever->name }}</h1>
    <div id="chat-box" class="border p-3" style="height: 400px; overflow-y:scroll;">
        @foreach ($messages as $message )
          <div class="mb-2 {{ $message->sender_id == auth()->id() ? 'text-end' : 'text-start' }}">
            <span class="badge {{ $message->sender_id == auth()->id() ? 'bg-primary' : 'bg-secondary'}}">
                {{ $message->message }}
        </span></div>
        @endforeach
    </div>
        <div id="typing-indicator" class="mt-2 text-muted" style="display: none;"> {{ $reciever->name  }} is typing </div>
    <form id="message-form" class="mt-3">
        @csrf
    <div class="input-group">
    <input type="text" id="message-input" class="form-control "  placeholder="Type a message ....">
    <button type="submit" class="btn btn-primary"> send </button>
    </div>
    </form>
   </div>

   <script>
    document.addEventListener('DOMContentLoaded',function(){

    let recieverId = {{ $reciever->id }};
    let senderId = {{ auth()->id() }};

let chatBox = document.getElementById('chat-box');
let messageForm = document.getElementById('message-form');
let messageInput = document.getElementById('message-input');
let typingIndicator = document.getElementById('typing-indicator');

fetch('/online',
{
    method : 'POST',
    headers : {
        'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
    }

})

// subscripe to chat channel
window.Echo.private('chat.'+ senderId)
         .listen('MessageSent',(e) => {
            console.log(e);

         })


    ///////////// subscripe to typing chanel

window.Echo.private('typing.'+ recieverId)
         .listen('UserTyping',(e) => {
            console.log(e);

         });

         messageForm.addEventListener('submit', function(e){
    e.preventDefault();
    const message = messageInput.value;
    if(message){
        fetch(`/chat/${recieverId}/send`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({message})
        });

        const messageDiv = document.createElement('div');
        messageDiv.className = 'mb-2 text-end';
        messageDiv.innerHTML = `<span class="badge bg-primary">${message}</span>`;
        chatBox.appendChild(messageDiv);
        chatBox.scrollTop = chatBox.scrollHeight;
        messageInput.value = '';
    }
});

         });
   </script>
</body>
</html>
