<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Language;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Comment;
use App\Models\FavoriteDocument;
use App\Models\Purchasehistory;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
class DocumentController extends Controller{
    public function mydocument(){
        $user=auth()->user();
        $userid=$user->userid;
        $data=Document::where('userid','=',$userid)->get();
        return view('Document.MyDocument',compact('data','user'));
    }
    public function detail($alias,Document $document)
    {
        if(auth()->check()){
            $favoritedocument=FavoriteDocument::where('userid','=',auth()->user()->userid)->first();
        }else{
            $favoritedocument=null;
        }
        $categoryid=DocumentCategory::select('categoryid')->where('documentid','=',$document->documentid)->get();
        $documentrelated = Document::where('documentid', '!=', $document->documentid)
        ->whereHas('tbldocumentcategories', function ($query) use ($categoryid) {
            $query->whereIn('categoryid', $categoryid);
        })
        ->distinct()
        ->take(6)
        ->get();
        return view("Document.detail",compact('document','documentrelated','favoritedocument'));
    }
    public function preview(Document $document)
    {
        if($document->isactive&&$document->isapproved&&$document->approvalstatus){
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

            return view('document.preview', compact('pdfUrl', 'document', 'pdfName'));
        }else{
            abort(404, 'File not found');
        }

    }
    public function download(Document $document)
    {
        $user=auth()->user();
        $userid=$user->userid;
        $check=Purchasehistory::where('userid','=',$userid)->where('documentid','=',$document->documentid)->first();
        if($check==null){
            return back()->with('error', 'Cần mua tài liệu trước khi tải.');;
        }
        if($document->isactive&&$document->isapproved&&$document->approvalstatus){
            $filePath = public_path($document->documentpath);
            if (!File::exists($filePath)) {
                abort(404, 'File not found');
            }
            $document->increment('count_downloaded');
            $filename = basename($document->documentpath);
            return response()->download($filePath, $filename, [
                'Content-Type' => File::mimeType($filePath)
            ]);
        }else{
            abort(404, 'File not found');
        }
        
    }
    public function deletePreview(Request $request)
    {
        $pdfName = $request->input('pdfName');
        $filePath = public_path("public/preview/{$pdfName}");
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        return response()->json(['status' => true]);
    }

    public function viewpdf(Document $document)
    {
        $filePath = $document->documentpath;
        return view('Document.Viewpdf', compact('filePath'));
    }
    public function comment(Request $request)
    {
       try{
            $data=$request->only('documentid','detail');
            $data['userid']=auth()->user()->userid;
            comment::create( $data);
            return response()->json(['status' => true]);
       }catch(Exception){
            return response()->json(['status' => false]);
       }
    }
    public function create()
    {
        $author=Author::all();
        $publisher=Publisher::all();
        $category=Category::all();
        $language=Language::all();
        $user=auth()->user();
        return view("Document.UploadDocument",compact('author','publisher','category','language','user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $Document=$request->only(['title', 'authorid', 'publisherid', 'publishdate', 'pagecount', 'languageid', 'isactive', 'isnew', 'description', 'maindetail','paymentpoints']);
            $Document['userid']=auth()->user()->userid;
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
            $Document['isapproved']=0;
            $data=Document::create($Document);
            foreach (($request->categoryid ?? []) as $item) {
                $Documentcategory=array();
                $Documentcategory['documentid']=$data->documentid;
                $Documentcategory['categoryid']=$item;
                DocumentCategory::create($Documentcategory);
            }
            return redirect("/document/mydocument");
        }catch(Exception){
            return redirect("/document/mydocument");
        }
    }
    public function show($slug, $id)
    {
        $document = Document::findOrFail($id);
        return view('Document.Detail', compact('document'));
    }

    public function increaseView($id)
    {
        $key = 'viewed_document_' . $id;

        if (!session()->has($key)) {
            session()->put($key, true);

            $document = Document::find($id);
            if ($document) {
                $document->increment('count_viewed');
                return response()->json(['message' => 'View count incremented']);
            } else {
                return response()->json(['message' => 'Document not found'], 404);
            }
        }

        return response()->json(['message' => 'Already viewed']);
    }
    public function DocumentPurchase(Document $document)
    {
        $user=auth()->user();
        if($user->pointbalance>=$document->paymentpoints){
            $data['userid']=$user->userid;
            $data['documentid']=$document->documentid;
            $data['paymentpoints']=$document->paymentpoints;
            $user->pointbalance=$user->pointbalance-$document->paymentpoints;
            $user->save();
            Purchasehistory::create($data);
            return back()->with('success', 'Mua tài liệu thành công.');
    } else {
        return back()->with('error', 'Không đủ điểm để mua tài liệu này.');
    }
    }

}
?>