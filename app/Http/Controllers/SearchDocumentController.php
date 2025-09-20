<?php
namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Document;

class SearchDocumentController extends Controller{
    public function search(Request $request) {
        $documents = Document::where('title', 'like', '%' . $request->keyword . '%')->get();
        return view('Document.SearchDocument', compact('documents'));
    }

}
?>