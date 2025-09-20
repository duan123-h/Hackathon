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
use Illuminate\Http\Request;
use Exception;

class FavoriteDocumentController extends Controller{
    public function index(){
        $user=auth()->user();
        $userid=$user->userid;
        $data=FavoriteDocument::with(['document'])->where('userid','=',$userid)->whereHas('document', function($query) {
            $query->where('isactive', true);
        })->get();
        return view('FavoriteDocument.index',compact('data','user'));
    }
    public function store(Request $request)
    {
        try{
            $data=$request->only('documentid');
            $data['userid']=auth()->user()->userid;
            FavoriteDocument::create($data);
            return back();
        }catch(Exception $e){
            return back();
        }

    }

    public function destroy(FavoriteDocument $favoritedocument)
    {
        try{
            $userid=auth()->user()->userid;
            if($favoritedocument->user->userid==$userid){
                $favoritedocument->delete();
            }
            return back();
        }catch(Exception $e){
            return back();
        }
    }
}
?>