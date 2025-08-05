<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Modal extends Component
{
    public $title;
    public $show;
    public $size;
    public $type;

    public function __construct($title = null, $show = false, $size = 'md', $type = 'default')
    {
        $this->title = $title;
        $this->show = $show;
        $this->size = $size;
        $this->type = $type;
    }

    public function render()
    {
        return view('components.modal');
    }
}
