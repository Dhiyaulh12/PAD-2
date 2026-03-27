class ContentController extends Controller
{
    public function index(){ return Content::latest()->get(); }

    public function store(Request $r){
        $data=$r->validate([
            'title'=>'required',
            'description'=>'required',
            'type'=>'required|in:article,video',
            'media_url'=>'required'
        ]);
        $data['user_id']=auth()->id();
        return Content::create($data);
    }

    public function update(Request $r,$id){
        $c=Content::findOrFail($id);
        $c->update($r->all());
        return $c;
    }

    public function destroy($id){
        Content::destroy($id);
        return ['message'=>'deleted'];
    }
}