<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Services\HelperService;
use Symfony\Component\Console\Helper\Helper;
use App\Facades\helperf;
class welcomController extends Controller
{
    protected $helper;
    public function __construct(HelperService $helper)
    {
        $this->helper =$helper;
    }
    // public function index(){
    //     $helper =App::make('Helper');
    //     return $helper->greet('ahmed');
    // }
    public function index( ){
        return $this->helper->greet('ahmed');
    }

    public function myfasad(){
        return helperf::greet('Ammar');
    }
}
