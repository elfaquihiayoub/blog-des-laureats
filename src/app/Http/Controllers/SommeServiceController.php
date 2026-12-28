<?php

namespace App\Http\Controllers;

use illuminate\Contracts\View\View;
use App\Services\CalculatriceService;

class sommeServiceController extends Controller
{
    private CalculatriceService $calculatriceService;
    public function __construct(CalculatriceService $calculatriceService)
    {
        $this->calculatriceService = $calculatriceService;
    }
    public function index(int $x,int $y):View{
        $somme=$this->calculatriceService->somme($x,$y);
        return view("somme",[
            "x"=>$x,
            "y"=>$y,
            "somme"=>$somme,
        ]);

    }
}
