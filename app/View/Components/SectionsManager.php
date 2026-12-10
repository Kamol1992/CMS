<?php

namespace App\View\Components;

use Illuminate\View\Component;

class SectionsManager extends Component
{
    public $owner;
    public $ownerType;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($owner)
    {
        $this->owner = $owner;
        $this->ownerType = strtolower(class_basename($owner));
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.sections-manager');
    }
}
