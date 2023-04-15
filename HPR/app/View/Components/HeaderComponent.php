<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Category;

class HeaderComponent extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public $categoryMan;
    public $categoryWoman;
    public function __construct()
    {
        $categories = Category::all();

        $this->categoryMan = array();
        $this->categoryWoman = array();

        for ($i=0; $i < count($categories); $i++) {
            if ($categories[$i]['parent_category_id'] == 1){
                array_push($this->categoryMan, $categories[$i]);
            }
            else if ($categories[$i]['parent_category_id'] == 2){
                array_push($this->categoryWoman, $categories[$i]);
            }
        }
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.header-component');
    }
}
