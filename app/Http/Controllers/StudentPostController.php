class StudentPostController extends Controller
{
    public function index(){ return StudentPost::latest()->get(); }
    public function show($id){ return StudentPost::findOrFail($id); }

    public function store(Request $r){
        $data=$r->validate(['title'=>'required','content'=>'required']);
        $data['user_id']=auth()->id();
        return StudentPost::create($data);
    }

    public function update(Request $r,$id){
        $post=StudentPost::findOrFail($id);
        $post->update($r->all());
        return $post;
    }

    public function destroy($id){
        StudentPost::destroy($id);
        return ['message'=>'deleted'];
    }
}