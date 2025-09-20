<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Category;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Publisher;
use App\Models\Language;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminDocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data=Document::with(['tbldocumentcategories.category','publisher','author','user'])->where('isapproved','=',1)->where('approvalstatus','=',1)->get();
        //echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return view('Admin.Document.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $author=Author::all();
        $publisher=Publisher::all();
        $category=Category::all();
        $language=Language::all();
        return view("Admin.Document.Create",compact('author','publisher','category','language'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $Document=$request->only(['title', 'authorid', 'publisherid', 'publishdate', 'pagecount', 'languageid', 'isactive', 'isnew', 'description', 'maindetail','paymentpoints']);
            $Document['userid']=auth('admin')->user()->userid;
            if ($request->has('image')) {
                $filename = $request->image->hashName();
                $request->image->move(public_path('uploads/images/documents'),$filename);
                $Document['image']="/uploads/images/documents/".$filename;
            }
            if ($request->has('document')) {
                $filename = $request->document->hashName();
                $request->document->move(public_path('uploads/documents'),$filename);
                $Document['documentpath']="/uploads/documents/".$filename;
            }
            $data=Document::create($Document);
            foreach (($request->categoryid ?? []) as $item) {
                $Documentcategory=array();
                $Documentcategory['documentid']=$data->documentid;
                $Documentcategory['categoryid']=$item;
                DocumentCategory::create($Documentcategory);
            }
            return redirect("/admin/document");
        }catch(Exception){
            return redirect("/admin/document");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        $author=Author::all();
        $publisher=Publisher::all();
        $category=Category::all();
        $language=Language::all();
        return view("Admin.Document.Show",compact('author','publisher','category','document','language'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        $author=Author::all();
        $publisher=Publisher::all();
        $category=Category::all();
        $language=Language::all();
        return view("Admin.Document.Edit",compact('author','publisher','category','document','language'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        try{
            $data=$request->only(['title', 'authorid', 'publisherid', 'publishdate', 'pagecount', 'languageid', 'image', 'isactive', 'isnew', 'description', 'maindetail','paymentpoints']);
            if ($request->has('image')) {
                if (File::exists(public_path($document->image))) {
                    File::delete(public_path($document->image));
                }
                $filename = $request->image->hashName();
                $request->image->move(public_path('uploads/images/documents'),$filename);
                $data['image']="/uploads/images/documents/".$filename;
            }
            if ($request->has('document')) {
                if (File::exists(public_path($document->documentpath))) {
                    File::delete(public_path($document->documentpath));
                }
                $filename = $request->document->hashName();
                $request->document->move(public_path('uploads/documents'),$filename);
                $data['documentpath']="/uploads/documents/".$filename;
            }
            if($document->tblDocumentcategories->count()!=0){
                DocumentCategory::where('documentid',$document->documentid)->delete();
            }
            foreach (($request->categoryid ?? []) as $item) {
                $Documentcategory=array();
                $Documentcategory['documentid']=$document->documentid;
                $Documentcategory['categoryid']=$item;
                DocumentCategory::create($Documentcategory);
            }
            $document->update($data);
            return redirect("/admin/document");
        }catch(Exception){
            return redirect("/admin/document");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        try{
            if($document->tblDocumentcategories->count()!=0){
                DocumentCategory::where('documentid',$document->documentid)->delete();
            }
            $document->delete();
            return redirect("/admin/document");
        }catch(Exception){
            return redirect("/admin/document");
        }
    }
    public function isactive(Document $document)
    {
        $document->isactive=!$document->isactive;
        $document->save();
        return redirect("/admin/document");
    }
    public function approve(Request $request,Document $document)
    {
        $paymentpoints=10;
        $document->isapproved=1;
        $document->save();
        if ($request->has('paymentpoints')) {
            $paymentpoints=$request->paymentpoints;
        }
        $user=User::where('userid','=',$document->userid)->first();
        $user->pointbalance=$user->pointbalance+$paymentpoints;
        $user->save();
        return redirect("/admin/document/pending");
    }
    public function reject(Document $document)
    {
        $document->approvalstatus = 0; 
        $document->isapproved = 1;
        $document->save();
        return redirect("/admin/document/pending");
    }
    public function indexapproved()
    {
        $data=Document::with(['tbldocumentcategories.category','publisher','author','user'])->where('isapproved','=',0)->get();
        return view('Admin.Document.indexapproved',compact('data'));
    }
    public function preview(Document $document)
    {
        $filePath = public_path($document->documentpath);
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        $pdfName = Str::uuid() . '.pdf';
        $outputDir = public_path('preview');
        $outputPath = $outputDir . DIRECTORY_SEPARATOR . $pdfName;

        if (!file_exists($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        if ($extension !== 'pdf') {
            $sofficePath = '"C:\\Program Files\\LibreOffice\\program\\soffice.exe"';
            $command = $sofficePath
                . ' --headless --convert-to pdf --outdir '
                . escapeshellarg($outputDir)
                . ' '
                . escapeshellarg($filePath);

            exec($command);

            $convertedPath = $outputDir . DIRECTORY_SEPARATOR . pathinfo($filePath, PATHINFO_FILENAME) . '.pdf';

            if (file_exists($convertedPath)) {
                rename($convertedPath, $outputPath);
            } else {
                abort(500, 'File conversion failed.');
            }
        } else {
            copy($filePath, $outputPath);
        }
        $pdfUrl = asset("preview/{$pdfName}");

        return view('Admin.Document.preview', compact('pdfUrl', 'document', 'pdfName'));

    }
}
