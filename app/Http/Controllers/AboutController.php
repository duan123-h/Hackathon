<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Movie;
use App\Models\MovieCategory;
use App\Models\Document;

class AboutController extends Controller{
    public function index()
    {
        return view("About.index");
    }
}
?>