<?php

// namespace App\Http\Controllers;

// use Illuminate\Contracts\View\View;

// class SommeController extends Controller
// {
//     public function index(int $x,int $y):View{
//         $somme=$x+$y;
//         return view("somme",[
//             "x"=>$x,
//             "y"=>$y,
//             "somme"=>$somme,

//         ]);

//     }
//     //
// }

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
class SommeController extends Controller{
    public function index(int $x,int $y):View{
        $somme=$x+$y;
        return view("somme",[
            "x"=>$x,
            "y"=>$y,
            "somme"=>$somme,
        ]);

    }
}
