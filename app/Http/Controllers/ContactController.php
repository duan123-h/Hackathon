<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Menu;
use App\Models\Movie;
use App\Models\MovieCategory;
use App\Models\Document;
use Illuminate\Http\Request;
use Exception;

class ContactController extends Controller{
    public function index()
    {
        return view("Contact.index");
    }
    public function store(Request $request)
		{			
			try
			{
				$data=$request->only('name','phone','email','message');
                Contact::create($data);
				return response()->json(['status' => true]);
			}
			catch(Exception)
			{
				return response()->json(['status' => false]);
			}

		}
}
?>