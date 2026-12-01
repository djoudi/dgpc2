<?php
namespace App\Http\Controllers;
use App\Models\{Article,Category};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class ArticleController extends Controller {
 private const UNITS=['U','PCE','KG','L','M','BOITE','LOT','PAIRE'];
 public function index(Request $request){
  $filters=$request->validate(['search'=>'nullable|string|max:200','category_id'=>'nullable|integer|exists:categories,id','status'=>'nullable|in:0,1']);
  $query=Article::with('category');
  if(($s=$filters['search']??'')!=='') $query->where(fn($q)=>$q->where('reference','ilike','%'.$s.'%')->orWhere('designation','ilike','%'.$s.'%'));
  if(isset($filters['category_id'])) $query->where('category_id',$filters['category_id']);
  if(isset($filters['status'])) $query->where('is_active',$filters['status']==='1'||$filters['status']===1);
  return view('articles.index',['articles'=>$query->orderBy('id')->paginate(5)->withQueryString(),'categories'=>Category::orderBy('name')->get(),'stats'=>[Article::count(),Article::where('is_active',true)->count(),Article::where('is_active',false)->count(),Article::distinct()->count('category_id')]]);
 }
 public function create(){return view('articles.create',['article'=>new Article(['is_active'=>true]),'categories'=>Category::orderBy('name')->get(),'units'=>self::UNITS]);}
 public function store(Request $request){Article::create($this->validated($request));return redirect()->route('articles.index')->with('success','Article ajouté.');}
 public function show(Article $article){return view('articles.show',['article'=>$article->load('category')]);}
 public function edit(Article $article){return view('articles.edit',['article'=>$article,'categories'=>Category::orderBy('name')->get(),'units'=>self::UNITS]);}
 public function update(Request $request,Article $article){$article->update($this->validated($request,$article));return redirect()->route('articles.index')->with('success','Article modifié.');}
 public function destroy(Article $article){$article->delete();return redirect()->route('articles.index')->with('success','Article supprimé.');}
 private function validated(Request $request,?Article $article=null): array {
  $unique=Rule::unique('articles','reference');if($article)$unique->ignore($article);
  return $request->validate(['reference'=>['required','string','max:30',$unique],'designation'=>'required|string|max:200','category_id'=>'required|integer|exists:categories,id','description'=>'nullable|string','unit'=>['required',Rule::in(self::UNITS)],'unit_price'=>'required|numeric|min:0|max:9999999999.99|decimal:0,2','alert_threshold'=>'required|integer|min:0|max:2147483647','location'=>'nullable|string|max:100','is_active'=>'required|boolean']);
 }
}
