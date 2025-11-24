<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class UserActivity implements ShouldBroadcast
{
    public $user;
    public $action; // 'online', 'typing', 'away'

    public function __construct($user, $action = 'online')
    {
        $this->user = $user;
        $this->action = $action;
    }

    public function broadcastOn()
    {
        return new PresenceChannel('chat.active-users');
    }

    public function broadcastAs()
    {
        return 'user.activity';
    }
}
