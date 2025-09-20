<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Movie;
use App\Models\MovieCategory;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Comment;
use App\Models\FavoriteDocument;
use App\Models\Purchasehistory;
use Illuminate\Http\Request;
use Exception;

class PurchasehistoryController extends Controller{
    public function index(){
        $user=auth()->user();
        $userid=$user->userid;
        $data=Purchasehistory::with(['document','user'])->where('userid','=',$userid)->get();
        return view('Purchasehistory.index',compact('data','user'));
    }
}
?>