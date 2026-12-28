<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class alert2 extends Component
{
    public $class; 
    public function __construct($type = 'Info')
    {
    switch ($type) {
        case 'Info':
            $class = 'text-blue-800 rounded-lg bg-blue-50';
            break;
        case 'Danger':
            $class = 'text-red-800 rounded-lg bg-red-50';
            break;
        case 'Success':
            $class = 'text-green-800 rounded-lg bg-green-50';
            break;
        case 'Warning':
            $class = 'text-yellow-800 rounded-lg bg-yellow-50';
            break;
        case 'Dark':
            $class = 'text-gray-800 rounded-lg bg-gray-100';
            break;
        default:
            $class = 'text-blue-800 rounded-lg bg-blue-50';
            break;
    }
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert2');
    }
}
