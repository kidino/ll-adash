<?php

namespace App\View\Components\Admin;

use Illuminate\View\Component;
use Illuminate\View\View;

class Breadcrumb extends Component
{
    public $title;

    public $links;

    public $actions;

    public function __construct($title = '', $links = [], $actions = [])
    {
        $this->title = $title;
        $this->links = $links;
        $this->actions = $actions;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|string
     */
    public function render()
    {
        return view('components.admin.breadcrumb');
    }
}
