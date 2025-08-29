<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\UserTyping;
use App\Models\Message;
use App\Models\User;
use Illuminate\Container\Attributes\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Cache as FacadesCache;
use Illuminate\Support\Facades\Facade;

class ChatController extends Controller
{
    public function index(){
       $users = User::where('id', '!=', Auth::id())->get();

        return view('users',compact('users'));
    }


    public function chat($recieverId){
        $reciever = User::find($recieverId);

        $messages =Message::where(function($query) use ($recieverId){
          $query->where('sender_id',Auth::id())->where('receiver_id',$recieverId);

        })->orWhere(function ($query)use ($recieverId){
            $query->where('sender_id',$recieverId)->where('receiver_id',Auth::id());
        })->get();
        return view('chat',compact('reciever','messages'));
    }
////////////////////////////////////////////////////////////////////

    public function sendMessage( Request $request ,$recieverId){
        /// save message to database
       $message = Message::create([
        'sender_id'=> Auth::id(),
        'receiver_id' => $recieverId,
        'message' => $request['message']
       ]);
       /// fire the event
       Broadcast(new MessageSent($message))->toOthers();

       return response()->json(['status'=> 'message sent']);

    }



    public function typing(){
          Broadcast(new UserTyping(Auth::id()))->toOthers();
             return response()->json(['status'=> 'Typing ... ']);
    }



    public function setOnline(){
      FacadesCache::put('user-is-online-'. Auth::id(), true, now()->addMinutes(5));
       return response()->json(['status'=> 'Online .. ']); }

  public function setOffline(){
    FacadesCache::forget('user-is-online-'. Auth::id());
       return response()->json(['status'=> 'Offline .. ']);
    }

}


