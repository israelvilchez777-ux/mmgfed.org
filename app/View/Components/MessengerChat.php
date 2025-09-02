<?php

namespace App\View\Components;

use Illuminate\View\Component;

class MessengerChat extends Component
{
    public $pageId;
    public $themeColor;
    public $loggedInGreeting;
    public $loggedOutGreeting;

    public function __construct($pageId, $themeColor = '#0084ff', $loggedInGreeting = null, $loggedOutGreeting = null)
    {
        $this->pageId = $pageId;
        $this->themeColor = $themeColor;
        $this->loggedInGreeting = $loggedInGreeting;
        $this->loggedOutGreeting = $loggedOutGreeting;
    }

    public function render()
    {
        return view('components.messenger-chat');
    }
}
