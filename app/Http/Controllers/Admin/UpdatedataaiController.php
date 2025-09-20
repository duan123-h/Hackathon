<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UpdatedataaiController extends Controller
{
    public function index(){
        return view('Admin.Updatedataai.index');
    }
}
