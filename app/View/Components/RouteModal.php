<?php

namespace App\View\Components;

use Illuminate\View\Component;

class RouteModal extends Component
{
    public $id;
    public $train_id;
    public $departure_time;
    public $arrival_time;
    public $action;
    public $method;
    public $title;
    public $buttonText;

    public function __construct($id = null, $train_id = null, $departure_time = null, $arrival_time = null, $action, $method = 'POST', $title, $buttonText)
    {
        $this->id = $id;
        $this->train_id = $train_id;
        $this->departure_time = $departure_time;
        $this->arrival_time = $arrival_time;
        $this->action = $action;
        $this->method = $method;
        $this->title = $title;
        $this->buttonText = $buttonText;
    }

    public function render()
    {
        return view('components.route-modal');
    }
}
